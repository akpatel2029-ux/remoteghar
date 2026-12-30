<?php

namespace Tests\Feature;

use App\Mail\CertificateApprovedMail;
use App\Mail\QueryTicketCreatedMail;
use App\Mail\QueryTicketSolvedMail;
use App\Mail\RegistrationWelcomeMail;
use App\Models\Certification;
use App\Models\Project;
use App\Models\Query;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RemoteGharTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_load_with_projects_first_home_and_about_text(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Remote Ghar AI');
        $home->assertSee('Projects Open Now');
        $home->assertSee('22+ Indian languages');
        $home->assertSee('ONLINE · INDIA');
        $home->assertSee('BHARAT AI NETWORK');
        $home->assertSee('Share Your Feedback');
        $home->assertDontSee('heroGlobeCanvas');

        $home->assertSee('Hindi & Hinglish RLHF Preference Ranking');

        $this->get('/projects')->assertStatus(200)->assertSee('Hindi & Hinglish RLHF Preference Ranking');
        $this->get('/team')->assertStatus(200)->assertSee('Your Team');
        $this->get('/vendor')->assertStatus(200)->assertSee('Apply as Vendor');
        $this->get('/live-chat')->assertStatus(200)->assertSee('Remote Ghar AI Support Desk');
        $this->get('/certification')->assertStatus(200)->assertSee('Apply for Certificate');
        $this->get('/about')
            ->assertStatus(200)
            ->assertSee('Remote work needs structure, trust and clear delivery.')
            ->assertSee('Simple for candidates. Controlled for teams.');
        $this->get('/contact')->assertStatus(200);
    }

    public function test_media_logo_endpoint_serves_image(): void
    {
        $this->get('/media/Logo.jfif')->assertStatus(200);
    }

    public function test_public_feedback_submission_saves_and_displays_on_home(): void
    {
        $res = $this->postJson('/feedback', [
            'name' => 'Priya Sharma',
            'role' => 'AI Trainer · Rajasthan',
            'rating' => 5,
            'message' => 'Great platform with fast UPI payouts and clear Hindi project guidelines.',
        ]);

        $res->assertStatus(200)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('feedbacks', [
            'name' => 'Priya Sharma',
            'role' => 'AI Trainer · Rajasthan',
            'rating' => 5,
            'is_approved' => true,
        ]);

        $this->get('/')->assertStatus(200)->assertSee('Priya Sharma');
    }

    public function test_simple_registration_sends_welcome_email_and_allows_simple_password(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Karan Patel',
            'email' => 'karan@example.com',
            'password' => '1234567',
        ])->assertRedirect('/');

        $this->assertAuthenticated();

        Mail::assertSent(RegistrationWelcomeMail::class, function ($mail) {
            return $mail->hasTo('karan@example.com');
        });

        // Re-registering with an existing non-admin email updates credentials and sends welcome email
        $this->post('/logout');
        $this->post('/register', [
            'name' => 'Karan Patel Updated',
            'email' => 'karan@example.com',
            'password' => 'newpass123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_certificate_apply_and_admin_approve_sends_email_and_shows_certificate(): void
    {
        Mail::fake();

        $this->post('/certification/apply', [
            'applicant_name' => 'Meera Joshi',
            'applicant_email' => 'meera@example.com',
            'language' => 'Hindi Audio',
        ])->assertRedirect();

        $cert = Certification::first();
        $this->assertNotNull($cert);
        $this->assertEquals('pending', $cert->status);

        $this->post('/admin/login', [
            'email' => 'admin@gmail.com',
            'password' => 'admin',
        ])->assertRedirect('/admin');

        $this->put("/admin/certifications/{$cert->id}/approve")->assertRedirect();

        $cert->refresh();
        $this->assertEquals('passed', $cert->status);
        $this->assertNotNull($cert->certificate_code);

        Mail::assertSent(CertificateApprovedMail::class, function ($mail) {
            return $mail->hasTo('meera@example.com');
        });

        $this->get('/certification?email=meera@example.com')
            ->assertStatus(200)
            ->assertSee($cert->certificate_code)
            ->assertSee('Meera Joshi');
    }

    public function test_admin_can_login_add_project_team_and_logout(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@gmail.com',
            'password' => 'admin',
        ])->assertRedirect('/admin');

        $this->post('/admin/projects', [
            'title' => 'Hindi Voice QA Project',
            'category' => 'Audio',
            'language' => 'Hindi',
            'service_type' => 'AI Data & Training',
            'task_rate' => 80,
            'description' => 'Record short Hindi phrases.',
            'status' => 'upcoming',
            'start_date' => '2026-12-26',
            'end_date' => '2027-01-20',
            'deadline' => '2027-01-15',
            'whatsapp_group_link' => 'https://chat.whatsapp.com/testgroup123',
        ])->assertRedirect();

        $project = Project::where('title', 'Hindi Voice QA Project')->first();
        $this->assertNotNull($project);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Hindi Voice QA Project');

        $this->postJson("/projects/{$project->id}/apply")
            ->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'join_group_link' => 'https://chat.whatsapp.com/testgroup123',
            ]);

        $this->post('/admin/team', [
            'name' => 'Sarfraz Khan',
            'role' => 'Founder & Lead',
            'bio' => 'Leading Remote Ghar AI operations across India.',
        ])->assertRedirect();

        $this->get('/team')
            ->assertStatus(200)
            ->assertSee('Sarfraz Khan');

        $this->post('/admin/logout')->assertRedirect('/admin');
        $this->assertGuest();

        $this->get('/admin/logout')->assertRedirect('/admin');
        $this->get('/logout')->assertRedirect('/');
    }

    public function test_vendor_apply_live_chat_and_auth_login_logout_work(): void
    {
        $this->post('/vendor-apply', [
            'name' => 'Apex Ops',
            'email' => 'apex@example.com',
            'whatsapp' => '9876501234',
            'team_size' => '15 Members',
        ])->assertRedirect();

        $this->getJson('/vendor-status?q=apex@example.com')
            ->assertStatus(200)
            ->assertJson([
                'found' => true,
                'name' => 'Apex Ops',
                'team_size' => '15 Members',
                'status' => 'Pending',
            ]);

        $this->postJson('/live-chat', [
            'name' => 'Rohan',
            'contact' => '9876543211',
            'question' => 'How do I join a project group?',
        ])->assertStatus(200)->assertJson(['ok' => true]);

        $this->getJson('/api/live-chat/messages')
            ->assertStatus(200)
            ->assertSee('How do I join a project group?');

        $user = User::create([
            'name' => 'Test User',
            'email' => 'user1@example.com',
            'password' => Hash::make('1234567'),
            'role' => 'trainer',
            'is_admin' => false,
        ]);

        $this->post('/login', [
            'email' => 'user1@example.com',
            'password' => '1234567',
        ])->assertRedirect('/trainer/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_query_generates_ticket_and_admin_solve_sends_solution_email(): void
    {
        Mail::fake();

        $response = $this->post('/query-submit', [
            'name' => 'Aarti Sharma',
            'persona_type' => 'general',
            'contact' => 'aarti@example.com',
            'question' => 'How do I receive my project payout?',
        ]);
        $response->assertRedirect();

        $query = Query::where('contact', 'aarti@example.com')->first();
        $this->assertNotNull($query);
        $this->assertStringStartsWith('RG-TKT-', $query->ticket_id);
        $response->assertSessionHas('success', fn ($msg) => str_contains($msg, $query->ticket_id));

        Mail::assertSent(QueryTicketCreatedMail::class, function ($mail) use ($query) {
            return $mail->hasTo('aarti@example.com')
                && $mail->queryRecord->ticket_id === $query->ticket_id;
        });

        $this->post('/admin/login', [
            'email' => 'admin@gmail.com',
            'password' => 'admin',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Open Google Sheet')
            ->assertSee('Mail Pass / Fail')
            ->assertSee('Mail Delivery Logs')
            ->assertSee($query->ticket_id);

        $solveResponse = $this->put("/admin/queries/{$query->id}", [
            'admin_answer' => 'Payouts are processed every Friday via Bank-to-Bank or UPI.',
            'status' => 'resolved',
        ]);
        $solveResponse->assertRedirect();
        $solveResponse->assertSessionHas('success', fn ($msg) => str_contains($msg, $query->ticket_id));

        $query->refresh();
        $this->assertEquals('resolved', $query->status);
        $this->assertNotNull($query->resolved_at);

        Mail::assertSent(QueryTicketSolvedMail::class, function ($mail) use ($query) {
            return $mail->hasTo('aarti@example.com')
                && $mail->queryRecord->ticket_id === $query->ticket_id;
        });

        $rendered = view('emails.query-ticket-solved', ['queryRecord' => $query])->render();
        $this->assertStringContainsString($query->ticket_id, $rendered);
        $this->assertStringContainsString('Payouts are processed every Friday via Bank-to-Bank or UPI.', $rendered);
        $this->assertStringNotContainsString('http://localhost', $rendered);

        $this->assertDatabaseHas('mail_logs', [
            'to_email' => 'aarti@example.com',
            'type' => 'ticket_created',
            'status' => 'passed',
        ]);
        $this->assertDatabaseHas('mail_logs', [
            'to_email' => 'aarti@example.com',
            'type' => 'ticket_solved',
            'status' => 'passed',
        ]);
    }
}
