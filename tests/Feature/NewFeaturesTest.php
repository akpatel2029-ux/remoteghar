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

        $this->get('/lead')
            ->assertStatus(200)
            ->assertSee('Rohan Sharma')
            ->assertSee('9876543210');

        $this->post('/lead/bulk-import', [
            'bulk_text' => "Name,Phone,City\nSita Devi,9988776655,Delhi\nMohit Kumar,9123456780,Mumbai",
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', ['name' => 'Sita Devi', 'phone' => '9988776655']);
        $this->assertDatabaseHas('leads', ['name' => 'Mohit Kumar', 'phone' => '9123456780']);

        $this->post("/lead/{$lead->id}/track", [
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

    public function test_collect_payment_details_vendor_panel_and_hr_credentials(): void
    {
        Mail::fake();

        // 1. Collect Payment Details public form
        $this->get('/collect-payment-details')->assertStatus(200)->assertSee('Collect Payment');
        $this->post('/collect-payment-details', [
            'name' => 'Neha Gupta',
            'email' => 'neha@example.com',
            'whatsapp' => '9876543211',
            'upi_id' => 'neha@okaxis',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('payment_details', [
            'email' => 'neha@example.com',
            'upi_id' => 'neha@okaxis',
        ]);

        // 2. Admin approves vendor, assigns project, sets vendor password, and updates HR password
        $admin = User::where('email', 'admin@gmail.com')->first();
        $this->actingAs($admin);

        $vendorApp = \App\Models\VendorApplication::create([
            'name' => 'Apex Data Vendor',
            'email' => 'apex@vendor.com',
            'whatsapp' => '9998887776',
            'experience' => '3 years',
            'team_size' => '50',
            'status' => 'pending',
        ]);

        $project = Project::first();
        $this->put("/admin/vendors/{$vendorApp->id}", [
            'status' => 'approved',
            'assigned_project_id' => $project->id,
            'vendor_password' => 'vpass123',
            'admin_note' => 'Approved for Hindi RLHF',
        ])->assertSessionHas('success');

        $hr = User::where('email', 'hr@gmail.com')->first();
        $this->post('/admin/hr-credentials', [
            'hr_user_id' => $hr->id,
            'email' => 'hr@gmail.com',
            'new_password' => 'hradmin99',
        ])->assertSessionHas('success');

        $this->assertTrue(Hash::check('hradmin99', $hr->fresh()->password));

        // 3. Bulk Mail from Admin
        $this->post('/admin/bulk-mail', [
            'pasted_emails' => "one@example.com, two@example.com\nthree@example.com",
            'subject' => 'Bulk Project Invite',
            'message_body' => 'Join our new AI project.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('mail_logs', ['to_email' => 'one@example.com', 'type' => 'bulk_mail']);
        $this->assertDatabaseHas('mail_logs', ['to_email' => 'three@example.com', 'type' => 'bulk_mail']);

        // 4. Approved Vendor logs into /vendor/panel
        $this->post('/logout');
        $this->post('/vendor/login', [
            'email' => 'apex@vendor.com',
            'password' => 'vpass123',
        ])->assertRedirect('/vendor/panel');

        $this->get('/vendor/panel')
            ->assertStatus(200)
            ->assertSee('Apex Data Vendor')
            ->assertSee($project->title);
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

    public function test_panel_isolation_pdf_certificate_excel_export_and_live_query_chat(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $admin = User::where('email', 'admin@gmail.com')->first();
        $hr = User::where('email', 'hr@gmail.com')->first();

        // 1. Admin panel uses isolated panel layout (no public navbar/footer) and no HR/Vendor panel buttons
        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('ADMIN CONTROL CENTER')
            ->assertDontSee('Create Candidate Account')
            ->assertDontSee('APPLY AS VENDOR');

        // 2. Role isolation: Admin cannot open HR dashboard directly as HR
        $this->actingAs($admin)
            ->get('/hr')
            ->assertStatus(200)
            ->assertSee('HR Sign In');

        // 3. HR panel uses isolated panel layout
        $this->actingAs($hr)
            ->get('/hr')
            ->assertStatus(200)
            ->assertSee('HR Operations')
            ->assertDontSee('Create Candidate Account')
            ->assertDontSee('APPLY AS VENDOR');

        // 4. Direct PDF certificate download
        $cert = Certification::create([
            'user_id' => $admin->id,
            'applicant_name' => 'Riya Sharma',
            'applicant_email' => 'riya@example.com',
            'level' => 1,
            'language' => 'Hindi / Hinglish',
            'status' => 'passed',
            'certificate_code' => 'REMOTEGHARAI-RIYA-2612-ABCD',
            'issued_at' => now(),
        ]);

        $pdfRes = $this->get("/certification/{$cert->id}/download");
        $pdfRes->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $pdfRes->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', $pdfRes->getContent());

        // 5. Admin Excel (.xlsx) data export
        $this->actingAs($admin);
        $xlsxRes = $this->get('/admin/export-data?dataset=users');
        $xlsxRes->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $xlsxRes->headers->get('Content-Type')
        );
        $this->assertStringStartsWith('PK', $xlsxRes->getContent());

        $xlsxAllRes = $this->get('/admin/export-data?dataset=all');
        $xlsxAllRes->assertStatus(200);
        $this->assertStringStartsWith('PK', $xlsxAllRes->getContent());

        // 6. Admin Live Query Chatting View feed & JSON reply
        $query = \App\Models\Query::create([
            'ticket_id' => 'RG-TKT-00999',
            'name' => 'Live User',
            'persona_type' => 'live_chat',
            'contact' => 'liveuser@example.com',
            'question' => 'When will my payout arrive?',
            'status' => 'pending',
            'is_public' => true,
        ]);

        $this->getJson('/admin/queries/feed')
            ->assertStatus(200)
            ->assertJsonFragment(['ticket_id' => 'RG-TKT-00999']);

        $this->putJson("/admin/queries/{$query->id}", [
            'admin_answer' => 'Your payout is scheduled for today.',
            'status' => 'resolved',
        ])->assertStatus(200)
          ->assertJsonFragment(['ok' => true, 'status' => 'resolved']);
    }
}
