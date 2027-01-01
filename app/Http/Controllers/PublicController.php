<?php

namespace App\Http\Controllers;

use App\Mail\QueryTicketCreatedMail;
use App\Models\BlogPost;
use App\Models\Certification;
use App\Models\Feedback;
use App\Models\GapAudit;
use App\Models\Project;
use App\Models\Query;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\TaskAssignment;
use App\Models\TeamMember;
use App\Models\UpcomingTask;
use App\Models\User;
use App\Models\VendorApplication;
use App\Services\GoogleSheetSyncService;
use App\Services\MailerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class PublicController extends Controller
{
    private function sharedData(): array
    {
        GoogleSheetSyncService::ensureAutoSynced();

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
        $data['projects'] = Project::orderByRaw("CASE status WHEN 'available' THEN 1 WHEN 'in_progress' THEN 2 WHEN 'upcoming' THEN 3 ELSE 4 END")
            ->orderBy('deadline')
            ->get();
        $data['liveProjects'] = $data['projects'];
        $data['feedbacks'] = Feedback::where('is_approved', true)->latest()->take(12)->get();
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

    public function careers(): View
    {
        return view('pages.careers', $this->sharedData());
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

    public function certification(Request $request): View
    {
        $data = $this->sharedData();
        $queryEmail = trim((string) $request->query('email', ''));
        $lookupEmail = $queryEmail !== '' ? $queryEmail : (Auth::check() ? Auth::user()->email : '');

        $certifications = collect();
        if ($queryEmail !== '') {
            $certifications = Certification::where('applicant_email', $queryEmail)
                ->latest()
                ->get();
        } elseif (Auth::check()) {
            $certifications = Certification::where('user_id', Auth::id())
                ->orWhere('applicant_email', Auth::user()->email)
                ->latest()
                ->get();
        }

        $data['certifications'] = $certifications;
        $data['lookupEmail'] = $lookupEmail;
        $data['projects'] = Project::orderBy('title')->get();

        return view('pages.certification', $data);
    }

    public function applyCertification(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'applicant_name' => [Auth::check() ? 'nullable' : 'required', 'string', 'max:120'],
            'applicant_email' => [Auth::check() ? 'nullable' : 'required', 'email', 'max:150'],
            'language' => ['required', 'string', 'max:120'],
            'project_name' => ['nullable', 'string', 'max:180'],
        ]);

        $user = Auth::user();
        $name = $user ? $user->name : $validated['applicant_name'];
        $email = $user ? $user->email : $validated['applicant_email'];

        if (!$user) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => bcrypt('1234567'),
                    'role' => 'trainer',
                    'is_admin' => false,
                ]
            );
        }

        $cert = Certification::create([
            'user_id' => $user->id,
            'applicant_name' => $name,
            'applicant_email' => $email,
            'level' => 1,
            'language' => $validated['language'],
            'project_name' => $validated['project_name'] ?? null,
            'score' => 100,
            'status' => 'pending',
        ]);

        GoogleSheetSyncService::upsertRow('Certifications', GoogleSheetSyncService::formatCertificationRow($cert));

        return redirect()->route('certification', ['email' => $email])
            ->with('success', 'Certificate application submitted! Once Admin approves, your certificate will show here and be emailed to ' . $email . '.');
    }

    public function downloadCertificate(Certification $certification)
    {
        abort_unless($certification->status === 'passed', 403, 'Certificate not approved yet.');
        $recipientName = $certification->applicant_name ?? ($certification->user->name ?? 'Candidate');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('emails.certificate-attachment', [
            'certification' => $certification,
            'recipientName' => $recipientName,
        ])->setPaper('a4', 'landscape');

        $filename = 'RemoteGharAI-Certificate-' . ($certification->certificate_code ?? $certification->id) . '.pdf';
        return $pdf->download($filename);
    }

    public function team(): View
    {
        $data = $this->sharedData();
        $data['teamMembers'] = TeamMember::where('is_active', true)->orderBy('sort_order')->latest()->get();
        return view('pages.team', $data);
    }

    public function vendor(): View|RedirectResponse
    {
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->role === 'vendor') {
            return redirect()->route('vendor.panel');
        }
        return view('pages.vendor', $this->sharedData());
    }

    public function vendorStatus(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json(['found' => false]);
        }

        $vendor = VendorApplication::where('email', $q)
            ->orWhere('whatsapp', $q)
            ->latest()
            ->first();

        if (!$vendor) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found' => true,
            'name' => $vendor->name,
            'team_size' => $vendor->team_size,
            'status' => ucfirst($vendor->status),
            'admin_note' => $vendor->admin_note,
        ]);
    }

    public function liveChat(): View
    {
        $data = $this->sharedData();
        $data['messages'] = Query::where('persona_type', 'live_chat')
            ->latest()
            ->take(25)
            ->get()
            ->reverse()
            ->values();
        return view('pages.live-chat', $data);
    }

    public function liveChatMessages(): JsonResponse
    {
        $messages = Query::where('persona_type', 'live_chat')
            ->latest()
            ->take(25)
            ->get()
            ->reverse()
            ->values()
            ->map(fn ($m) => [
                'id' => $m->id,
                'ticket_id' => $m->ticket_id,
                'name' => $m->name,
                'question' => $m->question,
                'admin_answer' => $m->admin_answer,
                'status' => $m->status,
                'time' => optional($m->created_at)->format('d M, H:i'),
            ]);

        return response()->json(['messages' => $messages]);
    }

    public function storeLiveChat(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:150'],
            'question' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        $query = Query::create([
            'ticket_id' => Query::generateTicketId(),
            'name' => $validated['name'],
            'persona_type' => 'live_chat',
            'contact' => $validated['contact'],
            'project_name' => 'Live Chat',
            'question' => $validated['question'],
            'status' => 'pending',
            'is_public' => true,
        ]);

        GoogleSheetSyncService::upsertRow('Queries', GoogleSheetSyncService::formatQueryRow($query));

        $emailSent = $this->sendTicketCreatedEmail($query);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'ticket_id' => $query->ticket_id,
                'email_sent' => $emailSent,
                'notice' => 'Ticket ' . $query->ticket_id . ' generated!' . ($emailSent ? ' Confirmation email sent.' : ''),
                'message' => [
                    'id' => $query->id,
                    'ticket_id' => $query->ticket_id,
                    'name' => $query->name,
                    'question' => $query->question,
                    'admin_answer' => $query->admin_answer,
                    'status' => $query->status,
                    'time' => optional($query->created_at)->format('d M, H:i'),
                ],
            ]);
        }

        return back()->with('success', 'Ticket ' . $query->ticket_id . ' generated! Our team will reply shortly.' . ($emailSent ? ' Confirmation sent to your email.' : ''));
    }

    public function applyProject(Request $request, Project $project): JsonResponse|RedirectResponse
    {
        $assignedTask = null;
        if (Auth::check() && !Auth::user()->is_admin) {
            $user = Auth::user();
            $existing = TaskAssignment::where('user_id', $user->id)
                ->where('project_id', $project->id)
                ->whereIn('status', ['assigned', 'submitted'])
                ->first();

            if (!$existing) {
                TaskAssignment::create([
                    'user_id' => $user->id,
                    'project_id' => $project->id,
                    'title' => $project->title . ' — Batch Task',
                    'instructions' => $project->description,
                    'status' => 'assigned',
                    'payout_amount' => $project->task_rate ?? 50,
                ]);
            }

            $assignedTask = \App\Models\TranscriptionTask::assignNextOpenTask($user, $project);
        }

        $dashboardUrl = route('trainer.dashboard') . '#transcription-tasks';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'project_id' => $project->id,
                'project_title' => $project->title,
                'join_group_link' => $project->whatsapp_group_link,
                'dashboard_url' => Auth::check() ? $dashboardUrl : route('login'),
                'requires_login' => !Auth::check(),
                'assigned_task_id' => $assignedTask?->id,
                'message' => $assignedTask
                    ? "Task ready (Segment #{$assignedTask->segment_id})! Open your dashboard to start working."
                    : ($project->whatsapp_group_link
                        ? 'Application recorded! Click Start Task or Join Group below.'
                        : 'Application recorded for ' . $project->title . '!'),
            ]);
        }

        return back()
            ->with('applied_project_id', $project->id)
            ->with('join_group_link', $project->whatsapp_group_link)
            ->with('success', $assignedTask
                ? 'Applied! Segment #' . $assignedTask->segment_id . ' is now active in your Trainer Dashboard.'
                : ('Applied for "' . $project->title . '"! ' . ($project->whatsapp_group_link ? 'Use the Join Group link below or open your dashboard.' : 'Open your Trainer Dashboard to work on tasks.')));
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

        $query = Query::create([
            'ticket_id' => Query::generateTicketId(),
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

        GoogleSheetSyncService::upsertRow('Queries', GoogleSheetSyncService::formatQueryRow($query));

        $emailSent = $this->sendTicketCreatedEmail($query);

        return back()->with(
            'success',
            'Ticket ' . $query->ticket_id . ' generated! Your inquiry has been received by Remote Ghar AI.'
            . ($emailSent ? ' Ticket confirmation has been sent to your email.' : ' Our team will respond shortly.')
        );
    }

    private function sendTicketCreatedEmail(Query $query): bool
    {
        $email = $query->extractEmail();
        if (!$email) {
            return false;
        }

        return MailerService::send(
            $email,
            'Support Ticket Generated [' . ($query->ticket_id ?? 'RG-TKT') . '] — Remote Ghar AI',
            new QueryTicketCreatedMail($query),
            'emails.query-ticket-created',
            ['queryRecord' => $query],
            'ticket_created'
        );
    }

    public function storeFeedback(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'min:5', 'max:1200'],
        ]);

        $feedback = Feedback::create([
            'name' => trim($validated['name']),
            'role' => trim((string) ($validated['role'] ?? '')) ?: 'AI Contributor · India',
            'rating' => (int) $validated['rating'],
            'message' => trim($validated['message']),
            'is_approved' => true,
        ]);

        GoogleSheetSyncService::upsertRow('Feedbacks', GoogleSheetSyncService::formatFeedbackRow($feedback));

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Thank you! Your feedback has been published and synced.',
                'feedback' => $feedback,
            ]);
        }

        return back()
            ->with('feedback_success', 'Thank you! Your feedback has been published and synced to Google Sheets.')
            ->with('success', 'Thank you for your feedback!');
    }

    public function storeVendor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'team_size' => ['required', 'string', 'max:50'],
            'experience' => ['nullable', 'string', 'max:100'],
            'skills' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:1500'],
        ]);

        $vendor = VendorApplication::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'team_size' => $validated['team_size'],
            'experience' => $validated['experience'] ?? 'Not specified',
            'skills' => $validated['skills'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        GoogleSheetSyncService::upsertRow('VendorApplications', GoogleSheetSyncService::formatVendorRow($vendor));

        return back()
            ->with('vendor_success', 'Vendor application submitted! Once Admin approves your application, our team will contact you on WhatsApp.')
            ->with('success', 'Vendor application submitted! Admin will approve and contact you.');
    }

    public function storeSubscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'mobile' => ['nullable', 'string', 'max:30'],
        ]);

        $sub = Subscriber::firstOrCreate(
            ['email' => $validated['email']],
            ['mobile' => $validated['mobile'] ?? 'N/A']
        );

        GoogleSheetSyncService::upsertRow('Subscribers', [
            $sub->id,
            $sub->email,
            $sub->mobile,
            optional($sub->created_at)->toDateTimeString(),
        ]);

        return back()->with('success', 'Subscribed to Remote Ghar AI updates.');
    }

    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $pages = [
            ['title' => 'Active Projects', 'url' => route('projects.index'), 'tag' => 'PROJECTS'],
            ['title' => 'Your Team', 'url' => route('team'), 'tag' => 'TEAM'],
            ['title' => 'Get Certificate', 'url' => route('certification'), 'tag' => 'CERTIFY'],
            ['title' => 'Apply as Vendor', 'url' => route('vendor'), 'tag' => 'VENDOR'],
            ['title' => 'Live Chat with Team', 'url' => route('live-chat'), 'tag' => 'CHAT'],
            ['title' => 'About Remote Ghar AI', 'url' => route('about'), 'tag' => 'ABOUT'],
            ['title' => 'How It Works (5 Method)', 'url' => route('how-it-works'), 'tag' => 'METHOD'],
            ['title' => 'FAQ — Questions & Answers', 'url' => route('faq'), 'tag' => 'FAQ'],
            ['title' => 'Contact Us', 'url' => route('contact'), 'tag' => 'CONTACT'],
        ];

        $results = array_values(array_filter($pages, function ($item) use ($q) {
            if ($q === '') return true;
            return str_contains(strtolower($item['title']), strtolower($q)) || str_contains(strtolower($item['tag']), strtolower($q));
        }));

        return response()->json(['results' => array_slice($results, 0, 8)]);
    }

    public function chatbot(Request $request): JsonResponse
    {
        $raw = trim((string) $request->input('message', ''));
        $msg = strtolower($raw);

        $liveProjects = Project::whereIn('status', ['available', 'in_progress', 'upcoming'])
            ->orderByRaw("CASE status WHEN 'available' THEN 1 WHEN 'in_progress' THEN 2 ELSE 3 END")
            ->take(5)
            ->get();

        // Check if user pasted an email to check certificate status
        if (filter_var($raw, FILTER_VALIDATE_EMAIL)) {
            $cert = Certification::whereRaw('LOWER(applicant_email) = ?', [strtolower($raw)])->latest()->first();
            if ($cert) {
                $actions = [['label' => 'Open Certification Page ↗', 'url' => route('certification'), 'primary' => true]];
                if ($cert->status === 'approved') {
                    $actions[] = ['label' => 'Download Certificate ↓', 'url' => route('certification.download', $cert), 'primary' => false];
                }
                return response()->json([
                    'reply' => "Certificate found for **{$cert->applicant_name}** ({$cert->level} · {$cert->language}):\n• Status: **" . strtoupper($cert->status) . "**\n• Code: `{$cert->certificate_code}`",
                    'actions' => $actions,
                ]);
            }
            return response()->json([
                'reply' => "No certificate application found for `{$raw}` yet. You can apply for your AI Trainer Certificate in under 2 minutes!",
                'actions' => [
                    ['label' => 'Apply for Certificate →', 'url' => route('certification'), 'primary' => true],
                    ['label' => 'Live Chat with Agent', 'url' => route('live-chat'), 'primary' => false],
                ],
            ]);
        }

        // Live Chat / Agent / Support intent (checked before generic "live" projects)
        if (preg_match('/agent|human|live chat|support|help|call|talk|whatsapp|contact|issue/', $msg)) {
            return response()->json([
                'reply' => "You can connect directly with our **Live Support Agent** on the Live Chat page (real-time ticket + instant reply) or reach us on WhatsApp.",
                'actions' => [
                    ['label' => 'Open Live Chat with Agent →', 'url' => route('live-chat'), 'primary' => true],
                    ['label' => 'Contact Us', 'url' => route('contact'), 'primary' => false],
                ],
            ]);
        }

        // Live Projects intent
        if (preg_match('/project|work|job|task|kaam|earning|rate|available|live/', $msg)) {
            if ($liveProjects->isEmpty()) {
                $reply = "Right now new multilingual AI projects are being onboarded. You can register as a trainer or check back on the Projects page.";
            } else {
                $lines = ["Here are our **Live AI Projects** ({$liveProjects->count()} active):"];
                foreach ($liveProjects as $p) {
                    $rate = number_format((float) ($p->task_rate ?? 50), 0);
                    $lines[] = "• **{$p->title}** ({$p->language}) — ₹{$rate}/task [" . strtoupper($p->status) . "]";
                }
                $reply = implode("\n", $lines);
            }

            $actions = [['label' => 'View All Live Projects →', 'url' => route('projects.index'), 'primary' => true]];
            if ($liveProjects->first()) {
                $actions[] = ['label' => 'Open Top Project ↗', 'url' => route('projects.show', $liveProjects->first()), 'primary' => false];
            }
            $actions[] = ['label' => 'Live Chat with Agent', 'url' => route('live-chat'), 'primary' => false];

            return response()->json(['reply' => $reply, 'actions' => $actions]);
        }

        // Certificate intent
        if (preg_match('/cert|certificate|badge|verify|diploma|praman/', $msg)) {
            return response()->json([
                'reply' => "**Remote Ghar AI Certification**:\n1. Open the Get Certificate page and submit your details & language skill.\n2. Admin reviews and approves your certificate.\n3. Download your verified PDF Certificate anytime!\n\n*Tip: Type your email address here to check your certificate status instantly.*",
                'actions' => [
                    ['label' => 'Get Certificate Now →', 'url' => route('certification'), 'primary' => true],
                    ['label' => 'Live Chat with Agent', 'url' => route('live-chat'), 'primary' => false],
                ],
            ]);
        }

        // Vendor intent
        if (preg_match('/vendor|agency|team|partner|qr/', $msg)) {
            return response()->json([
                'reply' => "**Vendor & Agency Partners**:\nApply as a Vendor with your team size. Once approved by Admin, your **Vendor Panel** unlocks with:\n• My Team Members & UPI details\n• Work Data & Amount logging\n• Instant UPI QR Code generation\n• Due / Done / Failed payment tracking",
                'actions' => [
                    ['label' => 'Apply as Vendor →', 'url' => route('vendor'), 'primary' => true],
                    ['label' => 'Vendor Panel Login', 'url' => route('vendor.login'), 'primary' => false],
                ],
            ]);
        }

        // Payout / UPI intent
        if (preg_match('/pay|upi|bank|money|payout|withdraw|salary|baki|due/', $msg)) {
            return response()->json([
                'reply' => "**Payouts & UPI**:\nAll trainer & vendor payouts are settled via **Bank-to-Bank (IMPS/NEFT) or UPI**. You can submit or update your payment details anytime.",
                'actions' => [
                    ['label' => 'Submit Payment Details →', 'url' => route('payment-details.form'), 'primary' => true],
                    ['label' => 'Trainer Dashboard', 'url' => route('login'), 'primary' => false],
                ],
            ]);
        }

        // Team intent
        if (preg_match('/who|team|member|people|floor/', $msg)) {
            $teamCount = TeamMember::where('is_active', true)->count();
            return response()->json([
                'reply' => "Meet our floor of **500+ annotators and QC specialists** across 26 languages ({$teamCount} featured team members on our Team page)!",
                'actions' => [
                    ['label' => 'Meet Your Team →', 'url' => route('team'), 'primary' => true],
                ],
            ]);
        }

        // Default intelligent response
        return response()->json([
            'reply' => "Welcome to **Remote Ghar AI**! I can help you with:\n• **Live Projects** ({$liveProjects->count()} open right now)\n• **Get Certificate** & status check (just paste your email)\n• **Live Chat with Agent**\n• **Vendor Program & Payouts**",
            'actions' => [
                ['label' => '🚀 Live Projects', 'url' => route('projects.index'), 'primary' => true],
                ['label' => '🎓 Get Certificate', 'url' => route('certification'), 'primary' => false],
                ['label' => '💬 Live Chat with Agent', 'url' => route('live-chat'), 'primary' => false],
            ],
        ]);
    }

    public function faq(): View
    {
        return view('pages.faq', $this->sharedData());
    }

    public function projectShow(Project $project): View
    {
        $data = $this->sharedData();
        $data['project'] = $project;
        return view('pages.project-show', $data);
    }

    public function media(string $filename)
    {
        $safe = basename($filename);
        foreach ([public_path('img/' . $safe), base_path('Img/' . $safe), public_path('img/team/' . $safe)] as $path) {
            if (is_file($path)) {
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $headers = ['Cache-Control' => 'public, max-age=86400'];
                if ($ext === 'jfif') {
                    $headers['Content-Type'] = 'image/jpeg';
                }
                return Response::file($path, $headers);
            }
        }
        abort(404);
    }
}
