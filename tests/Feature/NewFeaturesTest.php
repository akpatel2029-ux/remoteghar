<?php

namespace Tests\Feature;

use App\Models\Certification;
use App\Models\Lead;
use App\Models\MailLog;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_hr_login_dashboard_hiring_mail_and_password_change(): void
    {
        Mail::fake();

        $this->get('/hr')->assertStatus(200)->assertSee('HR Sign In');

        $this->post('/hr/login', [
            'email' => 'hr@gmail.com',
            'password' => 'admin',
        ])->assertRedirect('/hr');

        $this->get('/hr')->assertStatus(200)->assertSee('HR Operations');

        $this->post('/hr/hiring-mail', [
            'candidate_name' => 'Aman Verma',
            'to_email' => 'aman@example.com',
            'position_title' => 'Hindi RLHF Trainer',
            'subject' => 'Interview Call — Remote Ghar AI',
            'message_body' => 'Please join our interview call tomorrow at 11 AM.',
        ])->assertRedirect();

        $this->assertDatabaseHas('mail_logs', [
            'to_email' => 'aman@example.com',
            'type' => 'hiring',
            'status' => 'passed',
        ]);

        // Wrong current password should fail
        $this->post('/hr/password', [
            'current_password' => 'wrongpass',
            'new_password' => 'newpass123',
            'new_password_confirmation' => 'newpass123',
        ])->assertSessionHasErrors('current_password');

        // Correct current password should update
        $this->post('/hr/password', [
            'current_password' => 'admin',
            'new_password' => 'hrnew123',
            'new_password_confirmation' => 'hrnew123',
        ])->assertSessionHas('success');

        $hr = User::where('email', 'hr@gmail.com')->first();
        $this->assertTrue(Hash::check('hrnew123', $hr->password));
    }

    public function test_public_lids_board_works_without_login_and_tracks_calls(): void
    {
        $lead = Lead::create([
            'name' => 'Rohan Sharma',
            'phone' => '9876543210',
            'city' => 'Jaipur',
            'status' => 'new',
            'call_count' => 0,
        ]);

        $this->get('/lids')
            ->assertStatus(200)
            ->assertSee('Rohan Sharma')
            ->assertSee('9876543210');

        $this->post("/lids/{$lead->id}/track", [
            'status' => 'interested',
            'assigned_to' => 'Priya',
            'notes' => 'Interested in Hindi project',
            'increment_call' => '1',
        ])->assertRedirect();

        $lead->refresh();
        $this->assertSame('interested', $lead->status);
        $this->assertSame(1, $lead->call_count);
        $this->assertSame('Priya', $lead->assigned_to);
    }

    public function test_admin_account_mail_settings_and_unique_certificate_code(): void
    {
        Mail::fake();

        $admin = User::where('email', 'admin@gmail.com')->first();
        $this->actingAs($admin);

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Registered Users')
            ->assertSee('Mail Connection');

        $this->post('/admin/mail-settings', [
            'mail_username' => 'custom@remoteghar.com',
            'mail_password' => 'app-pass-1234',
            'mail_from_name' => 'Remote Ghar Team',
        ])->assertSessionHas('success');

        $this->assertSame('custom@remoteghar.com', SiteSetting::getValue('mail_username'));
        $this->assertSame('app-pass-1234', SiteSetting::getValue('mail_password'));

        $cert = Certification::create([
            'user_id' => $admin->id,
            'applicant_name' => 'Kiran Patel',
            'applicant_email' => 'kiran.patel@example.com',
            'level' => 1,
            'language' => 'Hindi / Hinglish',
            'status' => 'pending',
        ]);

        $this->put("/admin/certifications/{$cert->id}/approve")->assertRedirect();
        $cert->refresh();

        $this->assertSame('passed', $cert->status);
        $this->assertStringStartsWith('REMOTEGHARAI-KIRA-', $cert->certificate_code);

        $this->get('/certification?email=kiran.patel@example.com')
            ->assertStatus(200)
            ->assertSee('Congratulations!')
            ->assertSee($cert->certificate_code);
    }

    public function test_faq_and_project_detail_pages_load(): void
    {
        $this->get('/faq')->assertStatus(200)->assertSee('FREQUENTLY ASKED QUESTIONS');
        $project = Project::first();
        $this->get("/projects/{$project->id}")->assertStatus(200)->assertSee($project->title);
    }
}
