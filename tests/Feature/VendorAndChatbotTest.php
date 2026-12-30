<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use App\Models\VendorApplication;
use App\Models\VendorTeamMember;
use App\Models\VendorWorkEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VendorAndChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_team_page_displays_seeded_team_members(): void
    {
        $this->seed();

        $res = $this->get(route('team'));
        $res->assertStatus(200);
        $res->assertSee('Karthik Reddy A');
        $res->assertSee('Irfan Alam');
        $res->assertSee('karthik-reddy-a.jpg');
    }

    public function test_vendor_panel_team_work_upi_bank_and_admin_visibility(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $project = Project::first();

        $vendorApp = VendorApplication::create([
            'name' => 'Alpha Data Agency',
            'email' => 'alpha@vendor.test',
            'whatsapp' => '9876543210',
            'experience' => '2 years',
            'team_size' => '15',
            'status' => 'pending',
        ]);

        // Admin approves vendor and sets password
        $this->actingAs($admin)->put(route('admin.vendors.update', $vendorApp), [
            'status' => 'approved',
            'assigned_project_id' => $project?->id,
            'vendor_password' => 'secret123',
        ])->assertRedirect();

        $vendorUser = User::where('email', 'alpha@vendor.test')->firstOrFail();
        $this->assertEquals('vendor', $vendorUser->role);

        // Vendor logs in and opens panel
        $this->post(route('vendor.login.post'), [
            'email' => 'alpha@vendor.test',
            'password' => 'secret123',
        ])->assertRedirect(route('vendor.panel'));

        $this->actingAs($vendorUser)->get(route('vendor.panel'))
            ->assertStatus(200)
            ->assertSee('My Team & UPI')
            ->assertSee('Work Data & QR Pay');

        // Vendor updates profile with UPI & Bank details
        $this->actingAs($vendorUser)->post(route('vendor.profile.update'), [
            'name' => 'Alpha Data Agency',
            'phone' => '9876543210',
            'upi_id' => 'alpha@okaxis',
            'bank_account' => '123456789012',
            'ifsc_code' => 'HDFC0001234',
            'account_holder_name' => 'Alpha Agency',
            'bank_name' => 'HDFC Bank',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $vendorUser->id,
            'upi_id' => 'alpha@okaxis',
            'bank_account' => '123456789012',
        ]);

        // Vendor adds a team member with UPI
        $this->actingAs($vendorUser)->post(route('vendor.team.store'), [
            'name' => 'Rohan Kumar',
            'phone' => '9988776655',
            'role' => 'Audio Annotator',
            'upi_id' => 'rohan@okicici',
        ])->assertRedirect();

        $member = VendorTeamMember::where('vendor_user_id', $vendorUser->id)->firstOrFail();

        // Vendor logs work entry with amount & due status
        $this->actingAs($vendorUser)->post(route('vendor.work.store'), [
            'vendor_team_member_id' => $member->id,
            'project_id' => $project?->id,
            'work_title' => '100 Hindi Audio Clips',
            'work_data' => '100 clips verified QA 98%',
            'amount' => 1500,
            'payment_status' => 'due',
        ])->assertRedirect();

        $entry = VendorWorkEntry::where('vendor_user_id', $vendorUser->id)->firstOrFail();
        $this->assertEquals('rohan@okicici', $entry->worker_upi);
        $this->assertEquals('due', $entry->payment_status);

        // Vendor updates status to done
        $this->actingAs($vendorUser)->put(route('vendor.work.update', $entry), [
            'payment_status' => 'done',
            'utr_ref' => 'UTR998877',
        ])->assertRedirect();

        $this->assertDatabaseHas('vendor_work_entries', [
            'id' => $entry->id,
            'payment_status' => 'done',
            'utr_ref' => 'UTR998877',
        ]);

        // Admin sees vendor work & support links
        $this->actingAs($admin)->get(route('admin.index'))
            ->assertStatus(200)
            ->assertSee('100 Hindi Audio Clips')
            ->assertSee('arpitkpatel2025@gmail.com')
            ->assertSee('9879146009');
    }

    public function test_ai_chatbot_endpoint_connects_to_user_features(): void
    {
        $this->seed();

        $this->postJson(route('api.chatbot'), ['message' => 'Show live projects'])
            ->assertStatus(200)
            ->assertJsonStructure(['reply', 'actions']);

        $this->postJson(route('api.chatbot'), ['message' => 'How to get certificate'])
            ->assertStatus(200)
            ->assertJsonFragment(['label' => 'Get Certificate Now →']);

        $this->postJson(route('api.chatbot'), ['message' => 'Live chat with agent'])
            ->assertStatus(200)
            ->assertJsonFragment(['label' => 'Open Live Chat with Agent →']);
    }
}
