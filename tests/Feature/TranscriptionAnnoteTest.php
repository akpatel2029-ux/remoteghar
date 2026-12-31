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
        $dashboard->assertSee('20/20 jobs left today');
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
}
