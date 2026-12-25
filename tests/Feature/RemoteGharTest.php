<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RemoteGharTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_public_pages_load_and_hide_admin_link(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Test Web');
        $home->assertSee('Testing Website 2026 • India');
        $home->assertSee('8228847398');
        $home->assertSee('remotegharai');
        $home->assertSee('Subscribe for Upcoming Updates');
        $home->assertDontSee('/admin');

        $this->get('/projects')->assertStatus(200)->assertSee('Available Projects');
        $this->get('/tasks')->assertStatus(200)->assertSee('Upcoming Tasks');
        $this->get('/team')->assertStatus(200)->assertSee('Our Team');
        $this->get('/vendor')->assertStatus(200)->assertSee('Apply as a Vendor');
        $this->get('/support')->assertStatus(200)->assertSee('Queries Desk');
    }

    public function test_media_logo_endpoint_serves_image(): void
    {
        $this->get('/media/Logo.jfif')->assertStatus(200);
    }

    public function test_subscriber_form_and_admin_visibility(): void
    {
        $res = $this->post('/subscribe-updates', [
            'email' => 'user1@example.com',
            'mobile' => '9876543210',
        ]);
        $res->assertRedirect();

        $this->post('/admin/login', [
            'email' => 'admin@gmail.com',
            'password' => 'admin',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Admin Control Center')
            ->assertSee('user1@example.com')
            ->assertSee('9876543210');

        $this->get('/admin/subscribers/export')->assertStatus(200);
    }

    public function test_query_feedback_and_vendor_flows_work(): void
    {
        $this->post('/query-submit', [
            'name' => 'Aarav',
            'contact' => '9876543211',
            'project_name' => 'General Inquiry',
            'question' => 'When does the next batch open?',
        ])->assertRedirect('/support');

        $this->post('/feedback-submit', [
            'name' => 'Priya',
            'role' => 'Contributor',
            'rating' => 5,
            'message' => 'Smooth onboarding and quick WhatsApp support.',
        ])->assertRedirect('/support');

        $this->post('/vendor-apply', [
            'name' => 'Apex Ops',
            'email' => 'apex@example.com',
            'whatsapp' => '9876501234',
            'experience' => '3 Years',
            'team_size' => '15 Members',
        ])->assertRedirect('/vendor');

        $this->getJson('/vendor-status?q=apex@example.com')
            ->assertStatus(200)
            ->assertJson([
                'found' => true,
                'name' => 'Apex Ops',
                'status' => 'Pending',
            ]);
    }
}
