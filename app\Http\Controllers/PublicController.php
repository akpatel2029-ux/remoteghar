<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Feedback;
use App\Models\GapAudit;
use App\Models\Project;
use App\Models\Query;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\TeamMember;
use App\Models\UpcomingTask;
use App\Models\User;
use App\Models\VendorApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class PublicController extends Controller
{
    private function sharedData(): array
    {
        $settings = SiteSetting::allAsArray();
        $projects = Project::orderByRaw("CASE status WHEN 'available' THEN 1 WHEN 'in_progress' THEN 2 WHEN 'upcoming' THEN 3 ELSE 4 END")
            ->orderBy('deadline')
            ->get();

        $stats = [
            'available_projects' => $projects->where('status', 'available')->count(),
            'total_projects' => $projects->count(),
            'upcoming_tasks' => UpcomingTask::whereIn('status', ['upcoming', 'in_progress'])->count(),
            'trainers_count' => User::where('role', 'trainer')->count(),
            'resolved_queries' => Query::whereIn('status', ['answered', 'resolved'])->count(),
            'gap_audits' => GapAudit::count(),
        ];

        return compact('settings', 'stats');
    }

    public function index(): View
    {
        $data = $this->sharedData();
        $data['liveProjects'] = Project::whereIn('status', ['available', 'in_progress'])
            ->orderByDesc('is_featured')
            ->latest()
            ->take(4)
            ->get();
        $data['feedbacks'] = Feedback::where('is_approved', true)->latest()->take(6)->get();
        return view('home', $data);
    }

    public function about(): View
    {
        $data = $this->sharedData();
        $data['teamMembers'] = TeamMember::where('is_active', true)->orderBy('sort_order')->get();
        return view('pages.about', $data);
    }

    public function services(): View
    {
        return view('pages.services', $this->sharedData());
    }

    public function serviceDetail(string $slug): View
    {
        $services = [
            'ai-data-collection' => [
                'code' => '01 / DATA COLLECTION',
                'title' => 'AI Data Collection',
                'tagline' => 'Multilingual speech, image, video, and text collection across 22+ Indian languages and Tier-1 to Tier-3 geographies.',
                'highlights' => [
                    'Audio & Speech Data Collection (ASR, IVR, conversational & noisy environments)',
                    'Image & Video Data Collection (retail shelves, documents, traffic, gestures)',
                    'Native text prompts & domain-specific instruction corpora',
                    'Demographic & dialect balancing across India',
                ],
                'metrics' => ['22+ Languages', '95%+ SNR Pass', '4-Layer QA', 'Custom Consent & PII Safe'],
            ],
            'data-annotation' => [
                'code' => '02 / ANNOTATION',
                'title' => 'Data Annotation',
                'tagline' => 'Precision labeling for NLP, Computer Vision, and Audio pipelines with human-in-the-loop verification.',
                'highlights' => [
                    'Bounding boxes, polygons, semantic segmentation & 3D cuboids',
                    'NER, intent classification, sentiment & code-mixed Hinglish tagging',
                    'Speaker diarization, timestamped transcription & emotion tagging',
                    'Inter-annotator agreement (IAA) kappa >= 0.80',
                ],
                'metrics' => ['0.80+ Kappa', '<5% Rework', 'Pixel-Accurate', 'JSON / COCO / CoNLL'],
            ],
            'ai-model-training' => [
                'code' => '03 / MODEL TRAINING',
                'title' => 'AI Model Training & RLHF',
                'tagline' => 'Reinforcement Learning from Human Feedback (RLHF), SFT, and preference ranking by vetted Indian domain trainers.',
                'highlights' => [
                    'Pairwise & multi-response RLHF preference ranking',
                    'Supervised Fine-Tuning (SFT) prompt-response authoring',
                    'Rubric-based reasoning, coding, and math step verification',
                    'Multilingual & Indic cultural alignment',
                ],
                'metrics' => ['95%+ Accuracy', '4-Layer QA', 'Custom Rubrics', '5-Day Pilot'],
            ],
            'ai-evaluation' => [
                'code' => '04 / EVALUATION',
                'title' => 'AI Model Evaluation & Red-Teaming',
                'tagline' => 'Rigorous adversarial testing, hallucination audits, translation scoring, and safety benchmarks before production launch.',
                'highlights' => [
                    'Safety red-teaming & prompt-injection stress testing',
                    'Multilingual translation fluency & cultural adequacy audits',
                    'RAG faithfulness, citation accuracy & groundedness checks',
                    'Automated + human side-by-side model benchmarking',
                ],
                'metrics' => ['Adversarial QA', 'Safety Benchmarks', 'Detailed Failure Reports', 'Fast Turnaround'],
            ],
        ];

        abort_unless(isset($services[$slug]), 404);
        $data = $this->sharedData();
        $data['service'] = $services[$slug];
        $data['slug'] = $slug;
        return view('pages.service-detail', $data);
    }

    public function caseStudies(): View
    {
        return view('pages.case-studies', $this->sharedData());
    }

    public function methodology(): View
    {
        return view('pages.methodology', $this->sharedData());
    }

    public function aiTrainers(): View
    {
        return view('pages.ai-trainers', $this->sharedData());
    }

    public function projects(): View
    {
        $data = $this->sharedData();
        $data['projects'] = Project::with('tasks')
            ->orderByRaw("CASE status WHEN 'available' THEN 1 WHEN 'in_progress' THEN 2 WHEN 'upcoming' THEN 3 ELSE 4 END")
            ->orderBy('deadline')
            ->get();
        $data['upcomingTasks'] = UpcomingTask::with('project')
            ->whereIn('status', ['upcoming', 'in_progress'])
            ->orderBy('due_date')
            ->get();
        return view('pages.projects', $data);
    }

    public function certification(): View
    {
        return view('pages.certification', $this->sharedData());
    }

    public function blog(): View
    {
        $data = $this->sharedData();
        $data['posts'] = BlogPost::where('is_published', true)->orderByDesc('published_at')->get();
        return view('pages.blog', $data);
    }

    public function blogShow(string $slug): View
    {
        $data = $this->sharedData();
        $data['post'] = BlogPost::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $data['related'] = BlogPost::where('is_published', true)->where('id', '!=', $data['post']->id)->take(3)->get();
        return view('pages.blog-show', $data);
    }

    public function contact(): View
    {
        $data = $this->sharedData();
        $data['projects'] = Project::orderBy('title')->get();
        return view('pages.contact', $data);
    }

    public function privacy(): View
    {
        return view('pages.privacy', $this->sharedData());
    }

    public function terms(): View
    {
        return view('pages.terms', $this->sharedData());
    }

    public function storeGapAudit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'min:5', 'max:300'],
        ]);

        $promptLower = strtolower($validated['prompt']);
        $service = 'AI Model Training & RLHF';
        $diagnosis = 'Detected linguistic/alignment drift. Recommended: 100-task native RLHF pilot with 4-layer QA (Auto QA + AI cross-check + Peer review + Expert human sign-off) to lift accuracy above 95%.';

        if (str_contains($promptLower, 'asr') || str_contains($promptLower, 'voice') || str_contains($promptLower, 'audio') || str_contains($promptLower, 'accent') || str_contains($promptLower, 'speech')) {
            $service = 'Audio & Speech Data Collection';
            $diagnosis = 'Detected acoustic/accent coverage gap. Recommended: Multi-dialect Indian speech collection + verbatim phonetic transcription with SNR gating and 0.80+ IAA kappa.';
        } elseif (str_contains($promptLower, 'image') || str_contains($promptLower, 'video') || str_contains($promptLower, 'bbox') || str_contains($promptLower, 'vision')) {
            $service = 'Data Annotation (Computer Vision)';
            $diagnosis = 'Detected visual edge-case gap. Recommended: Frame-accurate bounding box / polygon annotation with dual-pass human verification (<5% rework).';
        } elseif (str_contains($promptLower, 'safety') || str_contains($promptLower, 'hallucinat') || str_contains($promptLower, 'eval') || str_contains($promptLower, 'red')) {
            $service = 'AI Model Evaluation & Red-Teaming';
            $diagnosis = 'Detected safety/grounding vulnerability. Recommended: Adversarial red-teaming and multilingual faithfulness evaluation across regional edge cases.';
        }

        $audit = GapAudit::create([
            'prompt' => $validated['prompt'],
            'diagnosis' => $diagnosis,
            'recommended_service' => $service,
        ]);

        return response()->json([
            'ok' => true,
            'total_audits' => GapAudit::count(),
            'audit' => $audit,
        ]);
    }

    public function storeQuery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'persona_type' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:120'],
            'service_interest' => ['nullable', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:150'],
            'project_name' => ['nullable', 'string', 'max:150'],
            'question' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        Query::create([
            'name' => $validated['name'],
            'persona_type' => $validated['persona_type'] ?? 'client',
            'company' => $validated['company'] ?? null,
            'service_interest' => $validated['service_interest'] ?? null,
            'contact' => $validated['contact'],
            'project_name' => $validated['project_name'] ?? null,
            'question' => $validated['question'],
            'status' => 'pending',
            'is_public' => false,
        ]);

        return back()->with('success', 'Thank you! Your inquiry has been received by Remote Ghar AI LLP. Our team will respond shortly.');
    }

    public function storeVendor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'experience' => ['required', 'string', 'max:100'],
            'team_size' => ['required', 'string', 'max:50'],
            'skills' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:1500'],
        ]);

        VendorApplication::create($validated);

        return back()->with('success', 'Partner/Vendor application submitted! Our operations team will review and reach out.');
    }

    public function storeSubscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        Subscriber::firstOrCreate(['email' => $validated['email']]);

        return back()->with('success', 'Subscribed to Remote Ghar AI LLP updates.');
    }

    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $pages = [
            ['title' => 'Our Services', 'url' => route('services.index'), 'tag' => 'SERVICES'],
            ['title' => 'AI Data Collection', 'url' => route('services.detail', 'ai-data-collection'), 'tag' => 'SERVICE'],
            ['title' => 'Data Annotation', 'url' => route('services.detail', 'data-annotation'), 'tag' => 'SERVICE'],
            ['title' => 'AI Model Training & RLHF', 'url' => route('services.detail', 'ai-model-training'), 'tag' => 'SERVICE'],
            ['title' => 'AI Evaluation & Red-Teaming', 'url' => route('services.detail', 'ai-evaluation'), 'tag' => 'SERVICE'],
            ['title' => 'Case Studies', 'url' => route('case-studies'), 'tag' => 'PROOF'],
            ['title' => 'Our Methodology (5-Phase)', 'url' => route('methodology'), 'tag' => 'METHOD'],
            ['title' => 'Become an AI Trainer', 'url' => route('ai-trainers'), 'tag' => 'EARN'],
            ['title' => 'Active Projects', 'url' => route('projects.index'), 'tag' => 'PROJECTS'],
            ['title' => 'Trainer Certification', 'url' => route('certification'), 'tag' => 'CERTIFY'],
            ['title' => 'About Remote Ghar AI LLP', 'url' => route('about'), 'tag' => 'COMPANY'],
            ['title' => 'Blog & Research', 'url' => route('blog.index'), 'tag' => 'BLOG'],
            ['title' => 'Contact Us', 'url' => route('contact'), 'tag' => 'CONTACT'],
        ];

        $results = array_values(array_filter($pages, function ($item) use ($q) {
            if ($q === '') return true;
            return str_contains(strtolower($item['title']), strtolower($q)) || str_contains(strtolower($item['tag']), strtolower($q));
        }));

        return response()->json(['results' => array_slice($results, 0, 8)]);
    }

    public function media(string $filename)
    {
        $safe = basename($filename);
        foreach ([base_path('Img/' . $safe), public_path('img/' . $safe)] as $path) {
            if (is_file($path)) {
                return Response::file($path);
            }
        }
        abort(404);
    }
}
