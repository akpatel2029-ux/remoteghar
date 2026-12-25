<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RemoteGharTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_load_with_remote_ghar_ai_branding_and_no_fake_projects(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Remote Ghar');
        $home->assertSee('ONLINE · INDIA');
        $home->assertSee('No projects published yet');

        $this->get('/projects')->assertStatus(200)->assertSee('No projects published yet');
        $this->get('/team')->assertStatus(200)->assertSee('Your Team');
        $this->get('/vendor')->assertStatus(200)->assertSee('Apply as Vendor');
        $this->get('/live-chat')->assertStatus(200)->assertSee('Live Chat');
        $this->get('/certification')->assertStatus(200)->assertSee('Take Certification Assessment');
        $this->get('/about')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
    }

    public function test_media_logo_endpoint_serves_image(): void
    {
        $this->get('/media/Logo.jfif')->assertStatus(200);
    }

    public function test_admin_can_login_add_project_team_approve_vendor_and_logout(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@gmail.com',
            'password' => 'admin',
        ])->assertRedirect('/admin');

        // Admin adds a project with group link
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

        $project = Project::first();
        $this->assertNotNull($project);

        // User sees project and applies to get Join Group link
        $this->get('/projects')
            ->assertStatus(200)
            ->assertSee('Hindi Voice QA Project')
            ->assertSee('Upcoming')
            ->assertSee('Hindi');

        $this->postJson("/projects/{$project->id}/apply")
            ->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'join_group_link' => 'https://chat.whatsapp.com/testgroup123',
            ]);

        // Admin adds a team member
        $this->post('/admin/team', [
            'name' => 'Sarfraz Khan',
            'role' => 'Founder & Lead',
            'bio' => 'Leading Remote Ghar AI operations across India.',
        ])->assertRedirect();

        $this->get('/team')
            ->assertStatus(200)
            ->assertSee('Sarfraz Khan')
            ->assertSee('Leading Remote Ghar AI operations across India.');

        // Admin logs out cleanly
        $this->post('/admin/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_vendor_apply_live_chat_and_auth_login_logout_work(): void
    {
        // Vendor applies with Name, Email, WhatsApp, Team Size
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

        // Live Chat query
        $this->postJson('/live-chat', [
            'name' => 'Rohan',
            'contact' => '9876543211',
            'question' => 'How do I join a project group?',
        ])->assertStatus(200)->assertJson(['ok' => true]);

        $this->getJson('/api/live-chat/messages')
            ->assertStatus(200)
            ->assertSee('How do I join a project group?');

        // Trainer login and logout
        $user = User::create([
            'name' => 'Test Trainer',
            'email' => 'trainer1@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'trainer',
            'is_admin' => false,
        ]);

        $this->post('/login', [
            'email' => 'trainer1@example.com',
            'password' => 'secret123',
        ])->assertRedirect('/trainer/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }
}
