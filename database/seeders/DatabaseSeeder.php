<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Project;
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
                'city' => 'Jaipur',
                'is_verified' => true,
            ]
        );

        // Demo Trainer Account for testing
        User::updateOrCreate(
            ['email' => 'trainer@remoteghar.com'],
            [
                'name' => 'Aarav Sharma',
                'password' => Hash::make('trainer123'),
                'is_admin' => false,
                'role' => 'trainer',
                'phone' => '9876543210',
                'city' => 'Jaipur',
                'languages' => 'Hindi, English, Hinglish',
                'skills' => 'RLHF, Data Annotation, Audio Transcription',
                'tier' => 'Silver',
                'certification_level' => 2,
                'upi_id' => 'aarav@upi',
                'is_verified' => true,
            ]
        );

        // Remote Ghar AI LLP Site Settings
        $settings = [
            'site_name' => 'REMOTE GHAR AI LLP',
            'brand_subtitle' => 'The Human Layer Behind AI • India',
            'logo_file' => 'Logo.jfif',
            'whatsapp_number' => '8228847398',
            'instagram_handle' => 'remotegharai',
            'support_email' => 'mdsarfraz@remoteghar.com',
            'footer_text' => '© 2026 REMOTE GHAR AI LLP · INDIA',
            'google_sheet_webhook_url' => 'https://script.google.com/macros/s/AKfycbx_46Jiqe97BysW8KptK6lBqAKPDkhJV5__ytbL5y-UmMtwkC4kzyj4BWB2veTJUfFaPQ/exec',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Seed Blog Posts if empty
        if (BlogPost::count() === 0) {
            $posts = [
                [
                    'slug' => 'why-indian-languages-break-global-llms',
                    'title' => 'Why Indian Languages Break Global LLMs (And How Native RLHF Fixes Them)',
                    'category' => 'RLHF & ALIGNMENT',
                    'language_tag' => 'EN / HI',
                    'excerpt' => 'Literal translations fail code-mixed Hinglish, Tanglish, and regional idioms. Native human preference ranking is the missing layer.',
                    'content' => "Global foundation models are overwhelmingly pre-trained on English corpora. When deployed in India, they encounter code-switching, regional honorifics, and cultural context that literal translation pipelines miss.\n\nAt Remote Ghar AI LLP, our 4-layer QA pipeline pairs native speakers from tier-2 and tier-3 cities with structured rubrics—measuring helpfulness, harmlessness, and cultural naturalness across 22+ Indian languages.\n\nKey findings from our internal evaluations show that native preference ranking reduces awkward literalism by over 60% compared to translated English RLHF datasets.",
                    'author' => 'Remote Ghar Research',
                    'read_time' => '6 min read',
                    'published_at' => now()->subDays(12),
                ],
                [
                    'slug' => 'building-four-layer-qa-for-speech-datasets',
                    'title' => 'Four Layers of QA: Designing High-Kappa Audio & Speech Collection in India',
                    'category' => 'AUDIO & SPEECH',
                    'language_tag' => 'MULTILINGUAL',
                    'excerpt' => 'How automated SNR checks, AI cross-validation, peer review, and domain linguists keep IAA kappa above 0.80.',
                    'content' => "Collecting clean speech data across noisy real-world environments—railway stations, local markets, and home offices—requires strict acoustic and transcription gates.\n\nEvery audio clip collected at Remote Ghar AI LLP passes through four sequential gates: automated signal-to-noise ratio (SNR) validation, AI-assisted phoneme alignment, native peer review, and final linguist sign-off.\n\nThis ensures ASR models learn authentic Indian accents without inheriting background artifacts or inconsistent punctuation.",
                    'author' => 'Remote Ghar Audio Lab',
                    'read_time' => '5 min read',
                    'published_at' => now()->subDays(8),
                ],
                [
                    'slug' => 'ai-ko-sikhao-apni-bhasha-mein-career-guide',
                    'title' => 'AI को सिखाओ, अपनी भाषा में कमाओ: A Complete Guide for Indian AI Trainers',
                    'category' => 'AI TRAINERS',
                    'language_tag' => 'HINGLISH',
                    'excerpt' => 'How students, linguists, and domain experts across India build verified remote income through RLHF, annotation, and evaluation.',
                    'content' => "Remote Ghar AI LLP empowers contributors across India to work remotely on real AI training projects—from Hindi and Tamil RLHF to image bounding boxes and voice recording.\n\nTrainers start with a quick certification test, unlock Bronze to Platinum tiers based on QA accuracy, and receive transparent payouts directly via UPI, IMPS, or NEFT.",
                    'author' => 'Trainer Operations Team',
                    'read_time' => '4 min read',
                    'published_at' => now()->subDays(4),
                ],
                [
                    'slug' => 'multimodal-video-annotation-autonomous-retail',
                    'title' => 'Frame-Accurate Image & Video Annotation for Indian Retail and Mobility AI',
                    'category' => 'COMPUTER VISION',
                    'language_tag' => 'EN',
                    'excerpt' => 'Handling dense traffic scenes, regional signage, and low-light edge cases with human-in-the-loop verification.',
                    'content' => "Standard Western computer vision benchmarks rarely capture Indian street density, auto-rickshaws, or regional script signboards.\n\nOur annotation teams deliver pixel-accurate polygons, 3D cuboids, and temporal action labels with under 5% rework rate.",
                    'author' => 'Vision QA Team',
                    'read_time' => '5 min read',
                    'published_at' => now()->subDays(2),
                ],
            ];

            foreach ($posts as $post) {
                BlogPost::create($post);
            }
        }

        // Seed 2 starter Projects if none exist so /projects and homepage live programmes work out-of-the-box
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
    }
}
