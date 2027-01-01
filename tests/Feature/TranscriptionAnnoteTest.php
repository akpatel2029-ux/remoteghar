<?php

namespace Tests\Feature;

use App\Jobs\ProcessAudioTranscriptionJob;
use App\Models\SiteSetting;
use App\Models\TranscriptionJob;
use App\Models\User;
use App\Services\AudioTranscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TranscriptionAnnoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_transcription_annote_tab_and_upload_audio_for_background_processing(): void
    {
        Queue::fake();
        Storage::fake('local');

        $admin = User::factory()->create([
            'is_admin' => true,
            'role' => 'admin',
            'is_verified' => true,
        ]);

        $dashboard = $this->actingAs($admin)->get(route('admin.index'));
        $dashboard->assertOk();
        $dashboard->assertSee('transcription[annote]', false);
        $dashboard->assertSee('UPCOMING · UNDER UPGRADE');
        $dashboard->assertSee('FREE BUILT-IN (No API Key)');
        $dashboard->assertSee('100/100 jobs left today');
        $dashboard->assertSee('English (en-IN)');
        $dashboard->assertSee('Hindi (hi-IN)');
        $dashboard->assertSee('Gujarati (gu-IN)');

        $audio = UploadedFile::fake()->create('sample_call.mp3', 256, 'audio/mpeg');

        $res = $this->actingAs($admin)
            ->postJson(route('admin.transcriptions.upload'), [
                'language_code' => 'hi-IN',
                'audio_file' => $audio,
            ]);

        $res->assertOk()->assertJsonPath('ok', true);

        $job = TranscriptionJob::first();
        $this->assertNotNull($job);
        $this->assertSame('HIN_001', $job->audio_id);
        $this->assertSame('Hindi', $job->language);
        $this->assertSame('hi-IN', $job->language_code);
        $this->assertSame('pending', $job->status);

        Queue::assertPushed(ProcessAudioTranscriptionJob::class, function ($pushed) use ($job) {
            return $pushed->transcriptionJobId === $job->id;
        });
    }

    public function test_transcription_service_produces_exact_annote_json_and_enforces_segment_limits(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('transcriptions/test_eng.mp3', 'fake-mp3-binary');

        SiteSetting::setValue('transcription_gemini_api_key', 'test-gemini-key');

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'duration' => 30.5,
                                'segments' => [
                                    [
                                        'segment_id' => 1,
                                        'start' => 0.0,
                                        'end' => 4.2,
                                        'speaker_id' => 'speaker_1',
                                        'text' => 'Good morning, how are you today?',
                                        'tags' => ['speech', 'greeting'],
                                    ],
                                    [
                                        'segment_id' => 2,
                                        'start' => 4.3,
                                        'end' => 4.5, // <= 0.5s, should be normalized > 0.5s
                                        'speaker_id' => 'speaker_2',
                                        'text' => 'Hmm.',
                                        'tags' => ['speech'],
                                    ],
                                    [
                                        'segment_id' => 3,
                                        'start' => 5.0,
                                        'end' => 30.5, // > 15s (25.5s), should be split into <= 15s chunks
                                        'speaker_id' => 'speaker_2',
                                        'text' => 'I am doing very well today thank you for asking and I wanted to share all the details about our project progress with your team right now.',
                                        'tags' => ['speech'],
                                    ],
                                ],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $job = TranscriptionJob::create([
            'audio_id' => 'ENG_001',
            'original_filename' => 'test_eng.mp3',
            'file_path' => 'transcriptions/test_eng.mp3',
            'mime_type' => 'audio/mpeg',
            'file_size' => 15,
            'language' => 'English',
            'language_code' => 'en-IN',
            'status' => 'pending',
        ]);

        $processed = app(AudioTranscriptionService::class)->processJob($job);

        $this->assertSame('completed', $processed->status);
        $output = $processed->result_json;
        $this->assertIsArray($output);
        $this->assertCount(1, $output);
        $this->assertSame('English', $output[0]['language']);
        $this->assertSame('en-IN', $output[0]['language_code']);
        $this->assertSame('ENG_001', $output[0]['audio_id']);
        $this->assertEquals(30.5, $output[0]['duration']);

        $segments = $output[0]['segments'];
        $this->assertGreaterThanOrEqual(4, count($segments));

        foreach ($segments as $idx => $seg) {
            $this->assertSame($idx + 1, $seg['segment_id']);
            $dur = $seg['end'] - $seg['start'];
            $this->assertGreaterThan(0.5, $dur, "Segment {$seg['segment_id']} must be > 0.5s");
            $this->assertLessThanOrEqual(15.0, $dur, "Segment {$seg['segment_id']} must be <= 15.0s");
        }

        // Verify download endpoint
        $admin = User::factory()->create(['is_admin' => true, 'role' => 'admin']);
        $dl = $this->actingAs($admin)->get(route('admin.transcriptions.download', $processed));
        $dl->assertOk();
        $dl->assertHeader('Content-Type', 'application/json; charset=utf-8');
        $decoded = json_decode($dl->getContent(), true);
        $this->assertSame('ENG_001', $decoded[0]['audio_id']);
    }

    public function test_non_admin_cannot_access_transcription_endpoints(): void
    {
        $trainer = User::factory()->create(['is_admin' => false, 'role' => 'trainer']);

        $this->actingAs($trainer)->getJson(route('admin.transcriptions.feed'))->assertForbidden();
    }

    public function test_admin_can_allot_segments_with_hourly_rate_and_trainer_fix_updates_json_and_earnings(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'role' => 'admin']);
        $trainer = User::factory()->create(['is_admin' => false, 'role' => 'trainer']);

        $job = TranscriptionJob::create([
            'audio_id' => 'HIN_002',
            'original_filename' => 'hindi_sample.m4a',
            'file_path' => 'transcriptions/hindi_sample.m4a',
            'language' => 'Hindi',
            'language_code' => 'hi-IN',
            'duration' => 13.0,
            'status' => 'completed',
            'segments_json' => [
                ['segment_id' => 1, 'start' => 0.0, 'end' => 10.0, 'speaker_id' => 'speaker_1', 'text' => 'namaste kaise ho', 'tags' => ['speech']],
                ['segment_id' => 2, 'start' => 10.0, 'end' => 13.0, 'speaker_id' => 'speaker_2', 'text' => 'theek hoon', 'tags' => ['speech']],
            ],
            'result_json' => [[
                'language' => 'Hindi',
                'language_code' => 'hi-IN',
                'audio_id' => 'HIN_002',
                'duration' => 13.0,
                'segments' => [
                    ['segment_id' => 1, 'start' => 0.0, 'end' => 10.0, 'speaker_id' => 'speaker_1', 'text' => 'namaste kaise ho', 'tags' => ['speech']],
                    ['segment_id' => 2, 'start' => 10.0, 'end' => 13.0, 'speaker_id' => 'speaker_2', 'text' => 'theek hoon', 'tags' => ['speech']],
                ],
            ]],
        ]);

        // ₹360/hr => 10s = ₹1.00, 3s = ₹0.30
        $this->actingAs($admin)->post(route('admin.transcriptions.allot', $job), [
            'hourly_rate' => 360,
            'assigned_user_id' => $trainer->id,
        ])->assertRedirect();

        $task1 = \App\Models\TranscriptionTask::where('segment_id', 1)->firstOrFail();
        $task2 = \App\Models\TranscriptionTask::where('segment_id', 2)->firstOrFail();

        $this->assertEquals(10.0, $task1->duration_seconds);
        $this->assertEquals(1.00, $task1->earned_amount);
        $this->assertEquals(3.0, $task2->duration_seconds);
        $this->assertEquals(0.30, $task2->earned_amount);

        // Trainer submits fix for segment 1
        $this->actingAs($trainer)->post(route('trainer.transcription-tasks.submit', $task1), [
            'corrected_text' => 'नमस्ते, कैसे हो?',
            'corrected_tags' => 'speech, greeting, question',
        ])->assertRedirect();

        $this->assertSame('submitted', $task1->fresh()->status);

        // Admin approves fix -> updates job JSON & trainer earnings
        $this->actingAs($admin)->put(route('admin.transcription-tasks.review', $task1), [
            'action' => 'approve',
        ])->assertRedirect();

        $this->assertSame('approved', $task1->fresh()->status);
        $updatedJob = $job->fresh();
        $this->assertSame('नमस्ते, कैसे हो?', $updatedJob->segments_json[0]['text']);
        $this->assertSame('नमस्ते, कैसे हो?', $updatedJob->result_json[0]['segments'][0]['text']);

        $trainerDash = $this->actingAs($trainer)->get(route('trainer.dashboard'));
        $trainerDash->assertOk();
        $trainerDash->assertSee('Earned: ₹1.00');
    }

    public function test_open_transcription_tasks_transfer_to_live_project_and_auto_allot_one_by_one_across_users(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'role' => 'admin']);
        $applicant1 = User::factory()->create(['name' => 'Worker One', 'is_admin' => false, 'role' => 'trainer']);
        $applicant2 = User::factory()->create(['name' => 'Worker Two', 'is_admin' => false, 'role' => 'trainer']);

        $job = TranscriptionJob::create([
            'audio_id' => 'GUJ_005',
            'original_filename' => 'gujarati_call.m4a',
            'file_path' => 'transcriptions/gujarati_call.m4a',
            'language' => 'Gujarati',
            'language_code' => 'gu-IN',
            'duration' => 15.0,
            'status' => 'completed',
            'segments_json' => [
                ['segment_id' => 1, 'start' => 0.0, 'end' => 6.0, 'speaker_id' => 'speaker_1', 'text' => 'કેમ છો?', 'tags' => ['speech', 'question']],
                ['segment_id' => 2, 'start' => 6.0, 'end' => 10.0, 'speaker_id' => 'speaker_2', 'text' => 'મજામાં છું.', 'tags' => ['speech']],
                ['segment_id' => 3, 'start' => 10.0, 'end' => 15.0, 'speaker_id' => 'speaker_1', 'text' => 'સારું ચાલો.', 'tags' => ['speech']],
            ],
        ]);

        // Allot as Open (no assigned_user_id) -> creates a Live Project & open tasks
        $this->actingAs($admin)->post(route('admin.transcriptions.allot', $job), [
            'hourly_rate' => 360,
        ])->assertRedirect();

        $job->refresh();
        $this->assertNotNull($job->project_id);
        $project = \App\Models\Project::findOrFail($job->project_id);
        $this->assertSame('available', $project->status);

        // User 1 applies -> gets Segment #1 only (1-by-1)
        $this->actingAs($applicant1)->postJson(route('projects.apply', $project))->assertOk();
        $task1 = \App\Models\TranscriptionTask::where('transcription_job_id', $job->id)
            ->where('assigned_user_id', $applicant1->id)
            ->firstOrFail();
        $this->assertSame(1, $task1->segment_id);

        // User 2 applies (no admin link needed) -> gets Segment #2 concurrently
        $this->actingAs($applicant2)->postJson(route('projects.apply', $project))->assertOk();
        $task2 = \App\Models\TranscriptionTask::where('transcription_job_id', $job->id)
            ->where('assigned_user_id', $applicant2->id)
            ->firstOrFail();
        $this->assertSame(2, $task2->segment_id);

        // User 1 submits Segment #1 -> Segment #3 automatically unlocks for User 1 (bari bari)
        $this->actingAs($applicant1)->post(route('trainer.transcription-tasks.submit', $task1), [
            'corrected_text' => 'કેમ છો ભાઈ?',
        ])->assertRedirect();

        $this->assertSame('submitted', $task1->fresh()->status);
        $task3 = \App\Models\TranscriptionTask::where('transcription_job_id', $job->id)
            ->where('segment_id', 3)
            ->firstOrFail();
        $this->assertSame($applicant1->id, $task3->assigned_user_id);
        $this->assertSame('assigned', $task3->status);

        // Admin approves Segment #1 and checks User Work Summary
        $this->actingAs($admin)->put(route('admin.transcription-tasks.review', $task1), [
            'action' => 'approve',
        ])->assertRedirect();

        $adminDash = $this->actingAs($admin)->get(route('admin.index'));
        $adminDash->assertOk();
        $adminDash->assertSee('User Work Summary');
        $adminDash->assertSee('Worker One');
        $adminDash->assertSee('Worker Two');
        $adminDash->assertSee('6.0s');
    }

    public function test_transcription_falls_back_across_models_and_enforces_language_script(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('transcriptions/HIN_010.mp3', 'fake-mp3-binary');

        SiteSetting::setValue('transcription_gemini_api_key', 'test-gemini-key');
        SiteSetting::setValue('transcription_groq_api_key', 'test-groq-key');

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => 'quota exceeded'], 429),
            'api.groq.com/*' => Http::response([
                'duration' => 6.0,
                'segments' => [
                    [
                        'start' => 0.0,
                        'end' => 3.5,
                        'text' => 'नमस्ते السلام عليكم कैसे हो?',
                    ],
                ],
            ], 200),
        ]);

        $job = TranscriptionJob::create([
            'audio_id' => 'HIN_010',
            'original_filename' => 'hindi_test.mp3',
            'file_path' => 'transcriptions/HIN_010.mp3',
            'mime_type' => 'audio/mpeg',
            'file_size' => 15,
            'language' => 'Hindi',
            'language_code' => 'hi-IN',
            'status' => 'pending',
        ]);

        $processed = app(AudioTranscriptionService::class)->processJob($job);

        $this->assertSame('completed', $processed->status);
        $this->assertStringStartsWith('groq:', (string) $processed->provider);
        $text = $processed->segments_json[0]['text'];
        $this->assertStringContainsString('नमस्ते', $text);
        $this->assertStringNotContainsString('السلام', $text);
    }

    public function test_admin_can_send_selected_transcriptions_to_client_with_audio_link_and_json_and_history(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        Storage::fake('local');
        Storage::disk('local')->put('transcriptions/ENG_050.mp3', 'fake-audio-bytes');

        $admin = User::factory()->create(['is_admin' => true, 'role' => 'admin']);

        $job = TranscriptionJob::create([
            'audio_id' => 'ENG_050',
            'original_filename' => 'client_call.mp3',
            'file_path' => 'transcriptions/ENG_050.mp3',
            'mime_type' => 'audio/mpeg',
            'file_size' => 16,
            'language' => 'English',
            'language_code' => 'en-IN',
            'duration' => 5.0,
            'status' => 'completed',
            'audio_share_token' => 'secret-token-123',
            'segments_json' => [
                ['segment_id' => 1, 'start' => 0.0, 'end' => 5.0, 'speaker_id' => 'speaker_1', 'text' => 'Hello client.', 'tags' => ['speech']],
            ],
            'result_json' => [[
                'language' => 'English',
                'language_code' => 'en-IN',
                'audio_id' => 'ENG_050',
                'duration' => 5.0,
                'segments' => [
                    ['segment_id' => 1, 'start' => 0.0, 'end' => 5.0, 'speaker_id' => 'speaker_1', 'text' => 'Hello client.', 'tags' => ['speech']],
                ],
            ]],
        ]);

        $res = $this->actingAs($admin)->postJson(route('admin.transcriptions.send-client-mail'), [
            'client_email' => 'client@example.com',
            'client_name' => 'Acme Client',
            'message' => 'Please review audio and JSON.',
            'job_ids' => [$job->id],
        ]);

        $res->assertOk()->assertJsonPath('ok', true);

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\TranscriptionClientDeliveryMail::class, function ($mail) {
            return $mail->hasTo('client@example.com') && count($mail->jsonAttachments) === 1;
        });

        $history = \App\Models\TranscriptionClientMail::first();
        $this->assertNotNull($history);
        $this->assertSame('client@example.com', $history->client_email);
        $this->assertSame('ENG_050', $history->audio_ids_text);
        $this->assertSame('passed', $history->status);

        // Public audio route works with valid token and rejects invalid token
        $this->get(route('transcriptions.public-audio', ['transcriptionJob' => $job->id, 'token' => 'secret-token-123']))
            ->assertOk();
        $this->get(route('transcriptions.public-audio', ['transcriptionJob' => $job->id, 'token' => 'wrong-token']))
            ->assertForbidden();
    }

    public function test_gemini_thinking_parts_are_skipped_and_processing_job_is_not_double_executed(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('transcriptions/ENG_099.mp3', 'fake-mp3-binary');

        SiteSetting::setValue('transcription_gemini_api_key', 'test-gemini-key');

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [
                            ['thought' => true, 'text' => 'Thinking about audio...'],
                            [
                                'text' => json_encode([
                                    'duration' => 4.2,
                                    'segments' => [
                                        [
                                            'segment_id' => 1,
                                            'start' => 0.0,
                                            'end' => 4.2,
                                            'speaker_id' => 'speaker_1',
                                            'text' => 'Hello, this is a clean test.',
                                            'tags' => ['speech', 'greeting'],
                                        ],
                                    ],
                                ]),
                            ],
                        ],
                    ],
                ]],
            ], 200),
        ]);

        $job = TranscriptionJob::create([
            'audio_id' => 'ENG_099',
            'original_filename' => 'clean_test.mp3',
            'file_path' => 'transcriptions/ENG_099.mp3',
            'mime_type' => 'audio/mpeg',
            'file_size' => 15,
            'language' => 'English',
            'language_code' => 'en-IN',
            'status' => 'pending',
        ]);

        $service = app(AudioTranscriptionService::class);
        $processed = $service->processJob($job);

        $this->assertSame('completed', $processed->status);
        $this->assertSame('Hello, this is a clean test.', $processed->segments_json[0]['text']);

        // Calling processJob again on a completed job is a safe no-op (atomic claim)
        $reprocessed = $service->processJob($processed);
        $this->assertSame('completed', $reprocessed->status);
        Http::assertSentCount(1);
    }

    public function test_admin_can_reject_segment_with_notes_and_trainer_can_stream_segment_audio(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('transcriptions/ENG_101.mp3', 'fake-audio-content');

        $admin = User::factory()->create(['is_admin' => true, 'role' => 'admin']);
        $trainer = User::factory()->create(['is_admin' => false, 'role' => 'trainer']);

        $job = TranscriptionJob::create([
            'audio_id' => 'ENG_101',
            'original_filename' => 'call_101.mp3',
            'file_path' => 'transcriptions/ENG_101.mp3',
            'mime_type' => 'audio/mpeg',
            'language' => 'English',
            'language_code' => 'en-IN',
            'duration' => 8.0,
            'status' => 'completed',
            'segments_json' => [
                ['segment_id' => 1, 'start' => 0.0, 'end' => 8.0, 'speaker_id' => 'speaker_1', 'text' => 'Helo world', 'tags' => ['speech']],
            ],
        ]);

        $this->actingAs($admin)->post(route('admin.transcriptions.allot', $job), [
            'hourly_rate' => 360,
            'assigned_user_id' => $trainer->id,
        ])->assertRedirect();

        $task = \App\Models\TranscriptionTask::where('transcription_job_id', $job->id)->firstOrFail();

        $this->actingAs($trainer)->get(route('transcription-tasks.audio', $task))->assertOk();

        $this->actingAs($trainer)->post(route('trainer.transcription-tasks.submit', $task), [
            'corrected_text' => 'Helo world!',
        ])->assertRedirect();

        $this->actingAs($admin)->put(route('admin.transcription-tasks.review', $task), [
            'action' => 'reject',
            'admin_notes' => 'Spelling of Hello is still wrong.',
        ])->assertRedirect();

        $this->assertSame('rejected', $task->fresh()->status);

        $trainerDash = $this->actingAs($trainer)->get(route('trainer.dashboard'));
        $trainerDash->assertOk();
        $trainerDash->assertSee('Spelling of Hello is still wrong.');
    }
}
