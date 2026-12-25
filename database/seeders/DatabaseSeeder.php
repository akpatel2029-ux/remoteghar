<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Account
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Sarfraz Admin',
                'password' => Hash::make('admin'),
                'is_admin' => true,
                'role' => 'admin',
                'city' => 'India',
                'is_verified' => true,
            ]
        );

        // Remote Ghar AI Site Settings (no fake projects, trainers, or reviews auto-filled)
        $settings = [
            'site_name' => 'Remote Ghar AI',
            'brand_subtitle' => 'The Human Layer Behind AI • India',
            'logo_file' => 'Logo.jfif',
            'whatsapp_number' => '8228847398',
            'instagram_handle' => 'remotegharai',
            'support_email' => 'mdsarfraz@remoteghar.com',
            'footer_text' => '© 2026 Remote Ghar AI · INDIA',
            'google_sheet_webhook_url' => 'https://script.google.com/macros/s/AKfycbx_46Jiqe97BysW8KptK6lBqAKPDkhJV5__ytbL5y-UmMtwkC4kzyj4BWB2veTJUfFaPQ/exec',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
