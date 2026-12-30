<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\User;
use App\Services\GoogleSheetSyncService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Account (firstOrCreate so password/profile changes are never overwritten on restart)
        User::firstOrCreate(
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

        // HR Department Account (firstOrCreate so password/profile changes are preserved)
        User::firstOrCreate(
            ['email' => 'hr@gmail.com'],
            [
                'name' => 'HR Department',
                'password' => Hash::make('admin'),
                'is_admin' => false,
                'role' => 'hr',
                'city' => 'India',
                'is_verified' => true,
            ]
        );

        // Remote Ghar AI Site Settings
        $settings = [
            'site_name' => 'Remote Ghar AI',
            'brand_subtitle' => 'The Human Layer Behind AI • India',
            'logo_file' => 'Logo.jfif',
            'whatsapp_number' => '8228847398',
            'instagram_handle' => 'remotegharai',
            'support_email' => 'mdsarfraz@remoteghar.com',
            'footer_text' => '© 2026 Remote Ghar AI · INDIA',
            'google_sheet_webhook_url' => GoogleSheetSyncService::DEFAULT_WEBHOOK_URL,
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        // Automatically upgrade legacy broken Apps Script URL if still stored
        SiteSetting::where('key', 'google_sheet_webhook_url')
            ->where('value', GoogleSheetSyncService::LEGACY_WEBHOOK_URL)
            ->update(['value' => GoogleSheetSyncService::DEFAULT_WEBHOOK_URL]);

        // Seed starter Projects only if DB is still empty after Google Sheet restore
        if (Project::count() === 0) {
            Project::create([
                'title' => 'Hindi & Hinglish RLHF Preference Ranking',
                'category' => 'RLHF & Alignment',
                'language' => 'Hindi / Hinglish',
                'service_type' => 'AI Model Training',
                'task_rate' => 75.00,
                'description' => 'Evaluate and rank dual LLM responses for naturalness, factual accuracy, and cultural nuance in everyday Hindi and Hinglish prompts.',
                'status' => 'available',
                'start_date' => now()->subDays(2),
                'end_date' => now()->addDays(25),
                'deadline' => now()->addDays(20),
                'positions_info' => '45+ Native Trainers',
                'is_featured' => true,
            ]);
            Project::create([
                'title' => 'Regional Voice & Speech Collection (22 Languages)',
                'category' => 'Audio & Speech Data',
                'language' => 'Tamil, Telugu, Bengali, Marathi',
                'service_type' => 'AI Data Collection',
                'task_rate' => 60.00,
                'description' => 'Studio-clean and conversational indoor/outdoor speech recording and verbatim phonetic transcription for Indic ASR models.',
                'status' => 'available',
                'start_date' => now()->subDays(1),
                'end_date' => now()->addDays(30),
                'deadline' => now()->addDays(28),
                'positions_info' => '120+ Voice Contributors',
                'is_featured' => true,
            ]);
        }

        // Seed starter Blog Posts if empty
        if (BlogPost::count() === 0) {
            $posts = [
                [
                    'slug' => 'why-indian-languages-break-global-llms',
                    'title' => 'Why Indian Languages Break Global LLMs (And How Native RLHF Fixes Them)',
                    'category' => 'RLHF & ALIGNMENT',
                    'language_tag' => 'EN / HI',
                    'excerpt' => 'Literal translations fail code-mixed Hinglish, Tanglish, and regional idioms. Native human preference ranking is the missing layer.',
                    'content' => "Global foundation models are overwhelmingly pre-trained on English corpora. When deployed in India, they encounter code-switching, regional honorifics, and cultural context that literal translation pipelines miss.\n\nAt Remote Ghar AI, our 4-layer QA pipeline pairs native speakers from tier-2 and tier-3 cities with structured rubrics—measuring helpfulness, harmlessness, and cultural naturalness across 22+ Indian languages.",
                    'author' => 'Remote Ghar Research',
                    'read_time' => '6 min read',
                    'published_at' => now()->subDays(12),
                ],
                [
                    'slug' => 'ai-ko-sikhao-apni-bhasha-mein-career-guide',
                    'title' => 'AI को सिखाओ, अपनी भाषा में कमाओ: A Complete Guide for Indian AI Trainers',
                    'category' => 'AI TRAINERS',
                    'language_tag' => 'HINGLISH',
                    'excerpt' => 'How students, linguists, and domain experts across India build verified remote income through RLHF, annotation, and evaluation.',
                    'content' => "Remote Ghar AI empowers contributors across India to work remotely on real AI training projects—from Hindi and Tamil RLHF to image bounding boxes and voice recording.\n\nTrainers start with a quick certification test, unlock Bronze to Platinum tiers based on QA accuracy, and receive transparent payouts directly via Bank-to-Bank & UPI.",
                    'author' => 'Trainer Operations Team',
                    'read_time' => '4 min read',
                    'published_at' => now()->subDays(4),
                ],
            ];

            foreach ($posts as $post) {
                BlogPost::create($post);
            }
        }

        // Seed Team Members from RemoteGhar Team Floor if empty
        if (TeamMember::count() === 0) {
            $teamRoster = [
                ['Karthik Reddy A', 'Annotator & QC Specialist', 'karthik-reddy-a.jpg'],
                ['Ankit Sarkar', 'Annotator & QC Specialist', 'ankit-sarkar.jpg'],
                ['Ashwarya Tak', 'Annotator & QC Specialist', 'ashwarya-tak.jpg'],
                ['Farjana Khatun', 'Annotator & QC Specialist', 'farjana-khatun.jpg'],
                ['Harshawardhan Dipak Bharane', 'Annotator & QC Specialist', 'harshawardhan-dipak-bharane.jpg'],
                ['Hetvi Gadhiya', 'Annotator & QC Specialist', 'hetvi-gadhiya.jpg'],
                ['Koushik Biswas', 'Annotator & QC Specialist', 'koushik-biswas.jpg'],
                ['Niharika Kamal', 'Annotator & QC Specialist', 'niharika-kamal.jpg'],
                ['Nishanta Kakati', 'Annotator & QC Specialist', 'nishanta-kakati.jpg'],
                ['Nikky Jain D', 'Annotator & QC Specialist', 'nikky-jain-d.jpg'],
                ['Nuktha Khan', 'Annotator & QC Specialist', 'nuktha-khan.jpg'],
                ['Sameer Kalandar Attar', 'Annotator & QC Specialist', 'sameer-kalandar-attar.jpg'],
                ['Saqib Ahmad Dar', 'Annotator & QC Specialist', 'saqib-ahmad-dar.jpg'],
                ['Safine Yeasmine', 'Annotator & QC Specialist', 'safine-yeasmine.jpg'],
                ['Somitro Narzary', 'Annotator & QC Specialist', 'somitro-narzary.jpg'],
                ['Zahoor Ahmad', 'Annotator & QC Specialist', 'zahoor-ahmad.jpg'],
                ['Abhi Jadhav', 'Annotator & QC Specialist', 'abhi-jadhav.jpg'],
                ['Ansari', 'Annotator & QC Specialist', 'ansari.jpg'],
                ['Hemangi', 'Annotator & QC Specialist', 'hemangi.jpg'],
                ['Irfan Alam', 'Annotator & QC Specialist', 'irfan-alam.jpg'],
            ];

            foreach ($teamRoster as $idx => [$tName, $tRole, $tImg]) {
                TeamMember::create([
                    'name' => $tName,
                    'role' => $tRole,
                    'type' => 'our_team',
                    'image' => $tImg,
                    'bio' => 'Multilingual AI data annotation, audio/video collection & quality specialist at Remote Ghar AI.',
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }
        }
    }
}
