@extends('layouts.app')

@section('title', ($settings['site_name'] ?? 'Remote Ghar AI') . ' — Bharat AI Workforce & Indic Data Platform')

@push('styles')
<style>
    /* Interactive Bharat Map State Styles */
    .rg-state-path {
        fill: rgba(20, 100, 180, 0.28);
        stroke: rgba(125, 211, 252, 0.42);
        stroke-width: 1.05;
        stroke-linejoin: round;
        cursor: pointer;
        transition: fill 0.2s ease, stroke 0.2s ease, filter 0.2s ease;
        outline: none;
    }
    .rg-state-path[data-featured="1"] {
        fill: rgba(14, 165, 233, 0.34);
    }
    .rg-state-path:hover,
    .rg-state-path:focus-visible {
        fill: rgba(245, 158, 11, 0.55);
        stroke: #fde68a;
        stroke-width: 1.6;
        filter: drop-shadow(0 0 8px rgba(245, 158, 11, 0.45));
    }
    .rg-state-path.is-active {
        fill: rgba(14, 165, 233, 0.78);
        stroke: #ffffff;
        stroke-width: 1.75;
        filter: drop-shadow(0 0 12px rgba(14, 165, 233, 0.65));
    }

    .rg-state-pill.is-active {
        background: rgba(14, 165, 233, 0.22);
        border-color: rgba(14, 165, 233, 0.75);
        color: #ffffff;
    }

    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    /* Unique Remote Ghar AI Glass & Grid Accents */
    .rg-bento-card {
        background: linear-gradient(155deg, rgba(16, 42, 67, 0.92) 0%, rgba(11, 31, 58, 0.96) 100%);
        border: 1px solid rgba(255, 255, 255, 0.10);
        transition: border-color 0.22s ease, transform 0.22s ease, box-shadow 0.22s ease;
    }
    .rg-bento-card:hover {
        border-color: rgba(14, 165, 233, 0.48);
        box-shadow: 0 16px 36px rgba(2, 132, 199, 0.12);
    }

    .rg-star-btn {
        transition: transform 0.15s ease, color 0.15s ease;
    }
    .rg-star-btn:hover {
        transform: scale(1.18);
    }
</style>
@endpush

@section('content')
{{-- 1. UNIQUE BHARAT-FIRST HERO SECTION WITH INTERACTIVE ALL-STATES INDIA MAP --}}
<section class="pt-28 sm:pt-32 pb-12 sm:pb-16 px-4 sm:px-6 overflow-hidden relative">
    <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
        {{-- Left Brand & Value Proposition --}}
        <div class="lg:col-span-6 min-w-0 order-2 lg:order-1">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-[#f59e0b]/35 bg-[#f59e0b]/10 font-mono text-[10px] sm:text-[11px] tracking-[0.12em] uppercase text-[#fde68a] mb-5">
                <span class="w-2 h-2 rounded-full bg-emerald-400 rg-live-dot shrink-0"></span>
                <span>BHARAT AI WORKFORCE · REMOTE GHAR AI</span>
            </div>

            <h1 class="rg-display-xl text-white break-words">
                Bharat's AI<br>
                talent &amp;<br>
                <span class="bg-gradient-to-r from-[#38bdf8] via-[#0ea5e9] to-[#f5b90a] bg-clip-text text-transparent">indic data hub.</span>
            </h1>

            <p class="mt-5 text-sm sm:text-base text-white/80 max-w-xl leading-relaxed">
                Powering next-generation AI models with verified human contributors across <strong class="text-white">36 Indian States &amp; UTs</strong> and <strong class="text-[#7dd3fc]">22+ Indian languages</strong> — from regional voice &amp; multimodal capture to RLHF &amp; evaluation.
            </p>

            <p class="mt-2.5 font-mono text-xs sm:text-sm text-[#7dd3fc] min-h-[1.5rem]">
                <span id="rgTypewriter" class="font-semibold"></span><span class="text-[#f5b90a] animate-pulse">|</span>
            </p>

            {{-- Compact Bento Metrics --}}
            <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <div class="rounded-2xl border border-white/10 bg-[#102a43]/80 px-3.5 py-3">
                    <div class="font-mono font-bold text-lg text-[#0ea5e9]">{{ max(1, $stats['available_projects'] ?? 0) }}+</div>
                    <div class="font-mono text-[10px] uppercase tracking-wider text-white/60">Live Projects</div>
                </div>
                <div class="rounded-2xl border border-white/10 bg-[#102a43]/80 px-3.5 py-3">
                    <div class="font-mono font-bold text-lg text-white">36</div>
                    <div class="font-mono text-[10px] uppercase tracking-wider text-white/60">States &amp; UTs</div>
                </div>
                <div class="rounded-2xl border border-white/10 bg-[#102a43]/80 px-3.5 py-3">
                    <div class="font-mono font-bold text-lg text-[#f5b90a]">22+</div>
                    <div class="font-mono text-[10px] uppercase tracking-wider text-white/60">Indic Languages</div>
                </div>
                <div class="rounded-2xl border border-white/10 bg-[#102a43]/80 px-3.5 py-3">
                    <div class="font-mono font-bold text-lg text-emerald-400">4-Layer</div>
                    <div class="font-mono text-[10px] uppercase tracking-wider text-white/60">Quality Check</div>
                </div>
            </div>

            {{-- Hero CTAs --}}
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="#projects-home" class="rg-pill-btn px-6 py-3.5 text-xs sm:text-sm bg-[#0ea5e9] hover:bg-[#0284c7] text-white shadow-lg shadow-[#0ea5e9]/25">
                    Explore Projects →
                </a>
                <a href="#feedback-section" class="rg-pill-btn px-5 py-3.5 text-xs sm:text-sm border border-[#f5b90a]/45 bg-[#f5b90a]/10 hover:bg-[#f5b90a]/20 text-[#fde68a]">
                    ★ Share Feedback
                </a>
                <a href="{{ route('live-chat') }}" class="rg-pill-btn px-5 py-3.5 text-xs sm:text-sm border border-white/20 hover:border-[#0ea5e9] text-white">
                    💬 Live Chat
                </a>
            </div>
        </div>

        {{-- Right Interactive All-States India Map (Bharat Ka Naksha) --}}
        <div class="lg:col-span-6 order-1 lg:order-2">
            @include('partials.india-map')
        </div>
    </div>
</section>

{{-- 2. BENTO GRID: INDIC LANGUAGES + AI SPECIALTIES + TRUSTED PARTNERS --}}
<section class="py-10 sm:py-14 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-[1280px] mx-auto space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Left Bento: 22+ Indian Languages Showcase --}}
            <div class="lg:col-span-5 rg-bento-card rounded-3xl p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#0ea5e9]">[ PAN-INDIA COVERAGE ]</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#0ea5e9]/15 border border-[#0ea5e9]/30 font-mono text-[10px] text-[#7dd3fc]">TIER 1 TO TIER 3</span>
                    </div>
                    <h2 class="font-mono font-bold text-xl sm:text-2xl text-white leading-snug">
                        Every dialect, script &amp; accent across Bharat.
                    </h2>
                    <p class="mt-2.5 text-xs sm:text-sm text-white/70 leading-relaxed">
                        Native speakers from metros, towns, and rural districts contribute clean audio, text, and vision datasets with consent and demographic balance.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach(['हिन्दी Hindi', 'বাংলা Bengali', 'தமிழ் Tamil', 'తెలుగు Telugu', 'मराठी Marathi', 'ગુજરાતી Gujarati', 'ಕನ್ನಡ Kannada', 'മലയാളം Malayalam', 'ਪੰਜਾਬੀ Punjabi', 'ଓଡ଼ିଆ Odia', 'اردو Urdu', 'অসমীয়া Assamese', 'मैथिली Maithili', 'Hinglish', 'कोंकणी Konkani', 'ᱥᱟᱱᱛᱟᱲᱤ Santali'] as $lang)
                            <span class="px-2.5 py-1 rounded-lg border border-white/10 bg-[#0b1f3a]/80 font-sans text-[11px] text-white/85">
                                {{ $lang }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs font-mono">
                    <span class="text-white/60">60,000+ Vetted Contributors</span>
                    <a href="{{ route('certification') }}" class="text-[#f5b90a] hover:underline">Get Certified →</a>
                </div>
            </div>

            {{-- Right Bento: 4 Core AI Capabilities --}}
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach([
                    ['num' => '01', 'tag' => 'ASR & VOICE', 'title' => 'Speech & Audio Collection', 'desc' => 'Scripted, spontaneous, IVR, and noisy-environment voice data across 22+ Indian languages with 95%+ SNR pass rate.', 'metric' => '95%+ SNR Pass'],
                    ['num' => '02', 'tag' => 'MULTIMODAL', 'title' => 'Vision & Video Annotation', 'desc' => 'Egocentric video, retail shelves, documents, bounding boxes, polygons, and frame-accurate segmentation.', 'metric' => '<5% Rework'],
                    ['num' => '03', 'tag' => 'ALIGNMENT', 'title' => 'RLHF & Indic LLM Tuning', 'desc' => 'Pairwise preference ranking, SFT prompt authoring, reasoning verification, and cultural alignment by domain experts.', 'metric' => '0.80+ Kappa'],
                    ['num' => '04', 'tag' => 'SAFETY QA', 'title' => 'Model Evaluation & Red-Team', 'desc' => 'Adversarial prompt-injection testing, RAG groundedness audits, and regional translation fluency scoring.', 'metric' => '5-Day Pilot'],
                ] as $cap)
                    <a href="{{ route('services.index') }}" class="rg-bento-card rounded-3xl p-5 sm:p-6 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between font-mono text-[10px] mb-3">
                                <span class="text-[#0ea5e9] font-bold">{{ $cap['num'] }} / {{ $cap['tag'] }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-white/5 border border-white/10 text-[#f5b90a]">{{ $cap['metric'] }}</span>
                            </div>
                            <h3 class="font-mono font-bold text-base sm:text-lg text-white group-hover:text-[#38bdf8] transition-colors">
                                {{ $cap['title'] }}
                            </h3>
                            <p class="mt-2 text-xs text-white/70 leading-relaxed">{{ $cap['desc'] }}</p>
                        </div>
                        <div class="mt-4 font-mono text-[11px] text-[#7dd3fc] group-hover:translate-x-1 transition-transform">
                            Explore specialty →
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Partner Logos Marquee --}}
        <div class="rounded-2xl border border-white/10 bg-[#08172b]/70 p-4">
            <p class="text-center font-mono text-[10px] tracking-[0.18em] uppercase text-white/55 mb-3">
                TRUSTED BY GLOBAL AI &amp; LOCALIZATION TEAMS
            </p>
            <div class="rg-marquee-wrap overflow-hidden">
                <div class="rg-marquee-track rg-marquee-fast gap-4 items-center">
                    @for($tLoop = 0; $tLoop < 2; $tLoop++)
                        @foreach([
                            ['file' => 'appen.png', 'name' => 'Appen'],
                            ['file' => 'bayan-tech.png', 'name' => 'Bayan Tech'],
                            ['file' => 'joshtalks.png', 'name' => 'Josh Talks'],
                            ['file' => 'languageline.png', 'name' => 'LanguageLine'],
                            ['file' => 'lionbridge.png', 'name' => 'Lionbridge'],
                            ['file' => 'midlocalize.png', 'name' => 'MidLocalize'],
                            ['file' => 'oneforma.png', 'name' => 'OneForma'],
                            ['file' => 'scale.png', 'name' => 'Scale'],
                            ['file' => 'uber.png', 'name' => 'Uber'],
                            ['file' => 'welocalize.png', 'name' => 'Welocalize'],
                        ] as $logo)
                            <div class="shrink-0 h-12 w-32 sm:w-40 rounded-xl bg-white/95 border border-white/20 px-3 py-2 flex items-center justify-center">
                                <img src="{{ asset('img/partners/' . $logo['file']) }}" alt="{{ $logo['name'] }} logo" class="max-h-7 max-w-full object-contain">
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. LIVE PROJECTS BOARD (#projects-home) --}}
<section id="projects-home" class="py-12 sm:py-16 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <p class="rg-eyebrow mb-2">[ LIVE OPPORTUNITIES ]</p>
                <h2 class="rg-display-m text-white">Projects Open Now</h2>
                <p class="mt-2 text-xs sm:text-sm text-white/65">
                    Pick a live or upcoming AI project. Click <strong class="text-[#0ea5e9]">Apply This Project</strong> to unlock the instant Join Group link.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="filterHomeProjects('all', this)" class="rg-proj-filter px-3.5 py-1.5 rounded-full font-mono text-[11px] bg-[#0ea5e9] text-white border border-[#0ea5e9]">All</button>
                <button type="button" onclick="filterHomeProjects('ongoing', this)" class="rg-proj-filter px-3.5 py-1.5 rounded-full font-mono text-[11px] bg-white/5 text-white/75 border border-white/15 hover:border-[#0ea5e9]">Ongoing</button>
                <button type="button" onclick="filterHomeProjects('upcoming', this)" class="rg-proj-filter px-3.5 py-1.5 rounded-full font-mono text-[11px] bg-white/5 text-white/75 border border-white/15 hover:border-[#0ea5e9]">Upcoming</button>
                <a href="{{ route('projects.index') }}" class="rg-pill-btn px-4 py-1.5 text-[11px] border border-white/20 hover:border-[#0ea5e9] text-white ml-1">
                    Full Board →
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="rgHomeProjectsGrid">
            @forelse($projects as $project)
                @php
                    $filterGroup = $project->status === 'upcoming' ? 'upcoming' : ($project->status === 'completed' ? 'completed' : 'ongoing');
                    $statusLabel = match($project->status) {
                        'upcoming' => 'Upcoming',
                        'completed' => 'Completed / Over',
                        default => 'Ongoing (Active)',
                    };
                    $statusColor = match($project->status) {
                        'upcoming' => 'bg-amber-500/15 border-amber-400/30 text-amber-300',
                        'completed' => 'bg-white/10 border-white/20 text-white/70',
                        default => 'bg-emerald-500/15 border-emerald-400/30 text-emerald-300',
                    };
                @endphp
                <div data-proj-status="{{ $filterGroup }}" class="rg-bento-card rounded-3xl p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full border font-mono text-[10px] uppercase {{ $statusColor }}">
                                {{ $statusLabel }}
                            </span>
                            <span class="px-3 py-1 rounded-full bg-[#0ea5e9]/15 border border-[#0ea5e9]/30 font-mono text-[10px] text-[#7dd3fc]">
                                {{ $project->language }}
                            </span>
                        </div>
                        <h3 class="font-mono font-bold text-lg sm:text-xl text-white">
                            <a href="{{ route('projects.show', $project) }}" class="hover:text-[#38bdf8] transition-colors">{{ $project->title }}</a>
                        </h3>
                        <p class="mt-2 text-xs sm:text-sm text-white/70 leading-relaxed">{{ $project->description }}</p>

                        <div class="mt-4 grid grid-cols-3 gap-2 text-[11px] font-mono">
                            <div class="rounded-xl bg-[#0b1f3a]/85 border border-white/10 p-2.5">
                                <span class="text-white/45 block text-[9px]">START</span>
                                <strong class="text-white">{{ optional($project->start_date)->format('d M Y') }}</strong>
                            </div>
                            <div class="rounded-xl bg-[#0b1f3a]/85 border border-white/10 p-2.5">
                                <span class="text-white/45 block text-[9px]">END DATE</span>
                                <strong class="text-[#38bdf8]">{{ optional($project->end_date)->format('d M Y') }}</strong>
                            </div>
                            <div class="rounded-xl bg-[#0b1f3a]/85 border border-white/10 p-2.5">
                                <span class="text-white/45 block text-[9px]">RATE</span>
                                <strong class="text-[#f5b90a]">₹{{ number_format($project->task_rate ?? 50, 0) }}/task</strong>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-white/10 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
                            <span class="text-emerald-300 text-[11px]">✓ Verified Remote Ghar Project</span>

                            @if($project->status !== 'completed')
                                <button type="button"
                                        onclick="homeApplyProject({{ $project->id }}, this)"
                                        class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] text-white hover:bg-[#0284c7]">
                                    Apply This Project →
                                </button>
                            @else
                                <span class="font-mono text-xs text-white/45">Project Closed</span>
                            @endif
                        </div>

                        <div id="home-join-group-{{ $project->id }}" class="hidden rounded-xl bg-emerald-500/10 border border-emerald-400/30 p-3.5 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-emerald-300 font-semibold">Applied! Join the project group:</span>
                                @if($project->whatsapp_group_link)
                                    <a href="{{ $project->whatsapp_group_link }}" target="_blank" rel="noopener"
                                       class="rg-pill-btn px-4 py-1.5 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                                        Join Group →
                                    </a>
                                @else
                                    <span class="text-white/60 font-mono text-[11px]">Group link will be shared by Admin soon.</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-white/10 bg-[#102a43]/60 p-10 text-center text-sm text-white/60">
                    No projects published yet. Projects added by Admin will appear here automatically.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 4. UNIQUE 4-STEP BHARAT WORKFLOW TRACK --}}
<section id="how-it-works" class="py-12 sm:py-16 px-4 sm:px-6 border-t border-white/10 bg-[#08172b]/55">
    <div class="max-w-[1280px] mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <p class="rg-eyebrow mb-2">[ HOW REMOTE GHAR AI WORKS ]</p>
                <h2 class="rg-display-m text-white">From signup to <span class="text-[#0ea5e9]">verified payout.</span></h2>
            </div>
            <a href="{{ route('how-it-works') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/20 hover:border-[#0ea5e9] text-white self-start md:self-auto">
                Detailed Methodology →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach([
                ['step' => '01', 'title' => 'Register & Certify', 'desc' => 'Create your contributor profile, pick your Indian state & languages, and complete certification.', 'badge' => '2 MIN SETUP'],
                ['step' => '02', 'title' => 'Join Live Project', 'desc' => 'Apply to open speech, annotation, or RLHF projects and join the dedicated WhatsApp coordination group.', 'badge' => 'INSTANT LINK'],
                ['step' => '03', 'title' => '4-Layer Quality QA', 'desc' => 'Automated SNR/format checks, peer consensus, and senior linguist audits ensure 95%+ dataset accuracy.', 'badge' => '0.80+ KAPPA'],
                ['step' => '04', 'title' => 'Bank & UPI Payout', 'desc' => 'Track approved tasks on your dashboard and receive transparent settlements via Bank Transfer or UPI.', 'badge' => 'DIRECT PAYOUT'],
            ] as $w)
                <div class="rg-bento-card rounded-3xl p-6 relative overflow-hidden">
                    <div class="flex items-center justify-between font-mono text-[10px] mb-4">
                        <span class="px-2.5 py-1 rounded-full bg-[#0ea5e9]/15 border border-[#0ea5e9]/30 text-[#0ea5e9] font-bold">STEP {{ $w['step'] }}</span>
                        <span class="text-white/50">{{ $w['badge'] }}</span>
                    </div>
                    <h3 class="font-mono font-bold text-base text-white">{{ $w['title'] }}</h3>
                    <p class="mt-2 text-xs text-white/70 leading-relaxed">{{ $w['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. DUAL ECOSYSTEM: VENDORS & AI LABS (#partners) --}}
<section id="partners" class="py-12 sm:py-16 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-[1280px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rg-bento-card rounded-3xl p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between font-mono text-[11px] mb-4">
                    <span class="text-[#0ea5e9] uppercase tracking-[0.12em]">TRACK 01 / VENDOR PARTNERS</span>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-[10px]">BANK &amp; UPI</span>
                </div>
                <h3 class="font-mono font-bold text-xl text-white">Delivery &amp; Regional Teams</h3>
                <p class="mt-2.5 text-xs sm:text-sm text-white/75 leading-relaxed">
                    Onboard your 10–500+ contributor team across any Indian state. Get priority access to ongoing language, RLHF, and multimodal projects with transparent payouts.
                </p>
                <ul class="mt-4 space-y-2 text-xs font-mono text-white/80">
                    <li>• Instant WhatsApp group &amp; project onboarding</li>
                    <li>• Admin-verified PDF certificates for top contributors</li>
                    <li>• Dedicated HR &amp; Payment settlement tracking</li>
                </ul>
            </div>
            <div class="mt-6 pt-4 border-t border-white/10 flex flex-wrap gap-3">
                <a href="{{ route('vendor') }}" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                    Apply as Vendor →
                </a>
                <a href="{{ route('vendor.status') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/20 hover:border-[#0ea5e9] text-white">
                    Check Status
                </a>
            </div>
        </div>

        <div class="rg-bento-card rounded-3xl p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between font-mono text-[11px] mb-4">
                    <span class="text-[#f5b90a] uppercase tracking-[0.12em]">TRACK 02 / AI LABS &amp; ENTERPRISE</span>
                    <span class="px-2.5 py-1 rounded-full bg-[#f5b90a]/15 border border-[#f5b90a]/30 text-[#fde68a] text-[10px]">5-DAY PILOT</span>
                </div>
                <h3 class="font-mono font-bold text-xl text-white">Custom Indic &amp; Multimodal Data</h3>
                <p class="mt-2.5 text-xs sm:text-sm text-white/75 leading-relaxed">
                    Commission custom datasets across 22+ Indian languages and real-world environments — validated through our 4-layer QA pipeline and delivered in JSONL, COCO, WAV, or Parquet.
                </p>
                <ul class="mt-4 space-y-2 text-xs font-mono text-white/80">
                    <li>• State-level dialect &amp; demographic balancing</li>
                    <li>• Consent-backed &amp; PII-safe collection workflows</li>
                    <li>• Human-in-the-loop RLHF &amp; red-teaming</li>
                </ul>
            </div>
            <div class="mt-6 pt-4 border-t border-white/10 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/25 hover:border-[#0ea5e9] text-white">
                    Partner With Us →
                </a>
                <a href="{{ route('live-chat') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/15 hover:border-[#0ea5e9] text-white/85">
                    Talk to Team
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 6. COMMUNITY FEEDBACK + INTERACTIVE FEEDBACK SUBMISSION (#feedback-section) --}}
<section id="feedback-section" class="py-12 sm:py-16 px-4 sm:px-6 border-t border-white/10 bg-[#08172b]/45">
    <div class="max-w-[1280px] mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <p class="rg-eyebrow mb-2">[ COMMUNITY VOICE &amp; FEEDBACK ]</p>
                <h2 class="rg-display-m text-white">What Bharat's AI <span class="text-[#f5b90a]">contributors say.</span></h2>
                <p class="mt-2 text-xs sm:text-sm text-white/65">
                    Read real reviews from our trainers, vendors, and partners — or share your own experience below.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left: Approved Feedback Cards --}}
            <div class="lg:col-span-7">
                <div id="rgFeedbackGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($feedbacks as $fb)
                        <div class="rg-bento-card rounded-2xl p-5 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="font-mono text-[10px] tracking-[0.1em] uppercase text-[#7dd3fc] truncate">{{ $fb->role ?: 'AI Contributor' }}</span>
                                    <span class="text-[#f5b90a] text-xs shrink-0">{{ str_repeat('★', max(1, min(5, (int) ($fb->rating ?? 5)))) }}</span>
                                </div>
                                <p class="text-xs sm:text-sm text-white/90 leading-relaxed">“{{ $fb->message }}”</p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between">
                                <span class="font-mono text-[11px] text-white font-semibold">{{ $fb->name }}</span>
                                <span class="font-mono text-[10px] text-white/45">{{ optional($fb->created_at)->format('d M Y') }}</span>
                            </div>
                        </div>
                    @empty
                        <div id="rgFeedbackEmpty" class="col-span-full rg-bento-card rounded-2xl p-8 text-center">
                            <div class="font-mono text-sm text-white/80 font-semibold">Be the first to share your feedback!</div>
                            <p class="mt-1.5 text-xs text-white/55">Your review helps contributors and AI teams across India discover Remote Ghar AI.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Right: Share Feedback Form --}}
            <div class="lg:col-span-5 rg-bento-card rounded-3xl p-6 sm:p-7">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-mono font-bold text-lg text-white">Share Your Feedback</h3>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 font-mono text-[10px] text-emerald-300">LIVE SYNC</span>
                </div>

                @if(session('feedback_success'))
                    <div class="mb-4 rounded-xl bg-emerald-500/15 border border-emerald-400/35 px-4 py-3 text-xs text-emerald-200">
                        {{ session('feedback_success') }}
                    </div>
                @endif

                <div id="rgFeedbackAjaxMsg" class="hidden mb-4 rounded-xl px-4 py-3 text-xs"></div>

                <form id="rgFeedbackForm" action="{{ route('feedback.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="fb_name" class="block font-mono text-[11px] uppercase tracking-wider text-white/70 mb-1.5">Your Name *</label>
                        <input id="fb_name" type="text" name="name" required maxlength="120" placeholder="e.g. Aarav Patel"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#0b1f3a] border border-white/15 text-sm text-white placeholder-white/35 focus:border-[#0ea5e9] focus:outline-none">
                    </div>

                    <div>
                        <label for="fb_role" class="block font-mono text-[11px] uppercase tracking-wider text-white/70 mb-1.5">Role / State</label>
                        <input id="fb_role" type="text" name="role" maxlength="120" placeholder="e.g. AI Trainer · Gujarat"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#0b1f3a] border border-white/15 text-sm text-white placeholder-white/35 focus:border-[#0ea5e9] focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-mono text-[11px] uppercase tracking-wider text-white/70 mb-1.5">Rating *</label>
                        <input type="hidden" name="rating" id="fb_rating" value="5">
                        <div class="flex items-center gap-1.5" id="rgStarPicker" role="radiogroup" aria-label="Rating">
                            @for($s = 1; $s <= 5; $s++)
                                <button type="button" data-star="{{ $s }}" class="rg-star-btn text-2xl leading-none text-[#f5b90a]" aria-label="{{ $s }} stars">★</button>
                            @endfor
                            <span id="rgStarLabel" class="ml-2 font-mono text-xs text-white/70">5 / 5 Excellent</span>
                        </div>
                    </div>

                    <div>
                        <label for="fb_message" class="block font-mono text-[11px] uppercase tracking-wider text-white/70 mb-1.5">Your Feedback *</label>
                        <textarea id="fb_message" name="message" rows="3" required minlength="5" maxlength="1200" placeholder="Share your experience with projects, support, or payouts..."
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#0b1f3a] border border-white/15 text-sm text-white placeholder-white/35 focus:border-[#0ea5e9] focus:outline-none"></textarea>
                    </div>

                    <button type="submit" id="rgFeedbackSubmit" class="w-full rg-pill-btn py-3 text-xs sm:text-sm bg-[#0ea5e9] hover:bg-[#0284c7] text-white shadow-lg shadow-[#0ea5e9]/20">
                        Submit Feedback →
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // 1. Typewriter Subtitle
    (function initTypewriter() {
        const el = document.getElementById('rgTypewriter');
        if (!el) return;
        const phrases = [
            'Discover projects, apply & join the group.',
            '36 States & UTs · 22+ Indian languages.',
            'Admin-verified certificates sent to your email.',
            'Live chat with our team anytime.'
        ];
        let p = 0, c = 0, del = false;
        function tick() {
            const word = phrases[p];
            el.textContent = del ? word.slice(0, --c) : word.slice(0, ++c);
            if (!del && c === word.length) { del = true; setTimeout(tick, 1800); return; }
            if (del && c === 0) { del = false; p = (p + 1) % phrases.length; }
            setTimeout(tick, del ? 28 : 46);
        }
        tick();
    })();

    // 2. Interactive Bharat States Map (All 36 States & UTs)
    (function initBharatMap() {
        const wrap = document.getElementById('rgIndiaMapWrap');
        if (!wrap) return;

        const paths = Array.from(wrap.querySelectorAll('.rg-state-path'));
        const pills = Array.from(wrap.querySelectorAll('.rg-state-pill'));
        const nameEl = document.getElementById('rgMapStateName');
        const hubEl = document.getElementById('rgMapStateHub');
        const langsEl = document.getElementById('rgMapStateLangs');

        let isHovering = false;
        const spotlightOrder = ['Delhi NCR', 'Maharashtra', 'Karnataka', 'Gujarat', 'Uttar Pradesh', 'Tamil Nadu', 'Telangana', 'West Bengal', 'Rajasthan', 'Bihar', 'Kerala', 'Assam'];
        let spotlightIdx = 0;

        function activateState(stateName) {
            const target = paths.find(p => p.dataset.state === stateName);
            if (!target) return;

            paths.forEach(p => p.classList.toggle('is-active', p === target));
            pills.forEach(btn => btn.classList.toggle('is-active', btn.dataset.pickState === stateName));

            if (nameEl) nameEl.textContent = target.dataset.state || stateName;
            if (hubEl) hubEl.textContent = target.dataset.hub || 'India Contributor Hub';
            if (langsEl) langsEl.textContent = 'Languages: ' + (target.dataset.languages || 'Hindi, English');
        }

        paths.forEach(path => {
            const selectThis = () => activateState(path.dataset.state);
            path.addEventListener('mouseenter', selectThis);
            path.addEventListener('click', selectThis);
            path.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    selectThis();
                }
            });
        });

        pills.forEach(btn => {
            btn.addEventListener('click', () => activateState(btn.dataset.pickState));
        });

        wrap.addEventListener('pointerenter', () => { isHovering = true; });
        wrap.addEventListener('pointerleave', () => { isHovering = false; });

        setInterval(() => {
            if (isHovering) return;
            spotlightIdx = (spotlightIdx + 1) % spotlightOrder.length;
            activateState(spotlightOrder[spotlightIdx]);
        }, 3600);
    })();

    // 3. Project Status Filter
    function filterHomeProjects(status, btn) {
        document.querySelectorAll('.rg-proj-filter').forEach(b => {
            b.className = 'rg-proj-filter px-3.5 py-1.5 rounded-full font-mono text-[11px] bg-white/5 text-white/75 border border-white/15 hover:border-[#0ea5e9]';
        });
        btn.className = 'rg-proj-filter px-3.5 py-1.5 rounded-full font-mono text-[11px] bg-[#0ea5e9] text-white border border-[#0ea5e9]';

        document.querySelectorAll('#rgHomeProjectsGrid > [data-proj-status]').forEach(card => {
            const match = status === 'all' || card.dataset.projStatus === status;
            card.classList.toggle('hidden', !match);
        });
    }

    // 4. Apply Project
    async function homeApplyProject(projectId, btn) {
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Applying...';

        try {
            const res = await fetch(`/projects/${projectId}/apply`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            });
            await res.json();
            const box = document.getElementById(`home-join-group-${projectId}`);
            if (box) box.classList.remove('hidden');
            btn.textContent = 'Applied ✓';
            btn.classList.remove('bg-[#0ea5e9]', 'hover:bg-[#0284c7]');
            btn.classList.add('bg-emerald-700');
        } catch (e) {
            btn.disabled = false;
            btn.textContent = originalText;
        }
    }

    // 5. Interactive Star Picker + AJAX Feedback Submission
    (function initFeedbackWidget() {
        const ratingInput = document.getElementById('fb_rating');
        const starBtns = Array.from(document.querySelectorAll('#rgStarPicker [data-star]'));
        const starLabel = document.getElementById('rgStarLabel');
        const labels = { 1: '1 / 5 Needs Work', 2: '2 / 5 Fair', 3: '3 / 5 Good', 4: '4 / 5 Very Good', 5: '5 / 5 Excellent' };

        function setRating(val) {
            if (ratingInput) ratingInput.value = val;
            starBtns.forEach(b => {
                const s = parseInt(b.dataset.star, 10);
                b.classList.toggle('text-[#f5b90a]', s <= val);
                b.classList.toggle('text-white/20', s > val);
            });
            if (starLabel) starLabel.textContent = labels[val] || `${val} / 5`;
        }

        starBtns.forEach(btn => {
            btn.addEventListener('click', () => setRating(parseInt(btn.dataset.star, 10)));
        });

        const form = document.getElementById('rgFeedbackForm');
        const submitBtn = document.getElementById('rgFeedbackSubmit');
        const msgBox = document.getElementById('rgFeedbackAjaxMsg');
        const grid = document.getElementById('rgFeedbackGrid');
        const emptyBox = document.getElementById('rgFeedbackEmpty');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const orig = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
            if (msgBox) msgBox.classList.add('hidden');

            try {
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    throw new Error(data.message || 'Please check your input and try again.');
                }

                if (emptyBox) emptyBox.remove();
                if (grid && data.feedback) {
                    const fb = data.feedback;
                    const card = document.createElement('div');
                    card.className = 'rg-bento-card rounded-2xl p-5 flex flex-col justify-between';
                    const stars = '★'.repeat(Math.max(1, Math.min(5, parseInt(fb.rating || 5, 10))));
                    card.innerHTML = `
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="font-mono text-[10px] tracking-[0.1em] uppercase text-[#7dd3fc] truncate"></span>
                                <span class="text-[#f5b90a] text-xs shrink-0">${stars}</span>
                            </div>
                            <p class="text-xs sm:text-sm text-white/90 leading-relaxed"></p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between">
                            <span class="font-mono text-[11px] text-white font-semibold"></span>
                            <span class="font-mono text-[10px] text-emerald-300">Just now</span>
                        </div>
                    `;
                    card.querySelector('span.uppercase').textContent = fb.role || 'AI Contributor · India';
                    card.querySelector('p').textContent = `“${fb.message}”`;
                    card.querySelector('.font-semibold').textContent = fb.name;
                    grid.prepend(card);
                }

                form.reset();
                setRating(5);
                if (msgBox) {
                    msgBox.className = 'mb-4 rounded-xl bg-emerald-500/15 border border-emerald-400/35 px-4 py-3 text-xs text-emerald-200';
                    msgBox.textContent = data.message || 'Thank you! Your feedback has been published.';
                    msgBox.classList.remove('hidden');
                }
            } catch (err) {
                if (msgBox) {
                    msgBox.className = 'mb-4 rounded-xl bg-rose-500/15 border border-rose-400/35 px-4 py-3 text-xs text-rose-200';
                    msgBox.textContent = err.message || 'Could not submit feedback.';
                    msgBox.classList.remove('hidden');
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = orig;
            }
        });
    })();
</script>
@endpush
