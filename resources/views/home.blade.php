@extends('layouts.app')

@section('title', ($settings['site_name'] ?? 'Remote Ghar AI') . ' — The Human Layer Behind AI')

@push('styles')
<style>
    @keyframes rg-pipe-flow {
        0% { stroke-dashoffset: 64; }
        100% { stroke-dashoffset: 0; }
    }
    @keyframes rg-feedback-flow {
        0% { stroke-dashoffset: 0; }
        100% { stroke-dashoffset: -48; }
    }
    @keyframes rg-node-pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(14, 165, 233, 0.35), 0 0 18px rgba(14, 165, 233, 0.12); }
        50% { box-shadow: 0 0 0 6px rgba(14, 165, 233, 0), 0 0 24px rgba(14, 165, 233, 0.25); }
    }
    .rg-pipe-dots {
        stroke-dasharray: 2 14;
        stroke-linecap: round;
        animation: rg-pipe-flow 2.2s linear infinite;
    }
    .rg-feedback-dash {
        stroke-dasharray: 4 6;
        animation: rg-feedback-flow 2.4s linear infinite;
    }
    .rg-stage-ring {
        animation: rg-node-pulse 3.2s ease-in-out infinite;
    }
</style>
@endpush

@section('content')
{{-- 1. TRAINPLEX HERO SECTION (CLEAN LOGO + HEADLINE + 3D INDIA GLOBE) --}}
<section class="pt-28 sm:pt-36 pb-12 sm:pb-16 px-4 sm:px-6 overflow-hidden">
    <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
        {{-- Left Copy Column --}}
        <div class="lg:col-span-7 min-w-0 order-2 lg:order-1">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/15 bg-white/[0.03] font-mono text-[10px] sm:text-[11px] tracking-[0.12em] uppercase text-[#ffffff]/80 mb-6">
                <span class="w-2 h-2 rounded-full bg-[#0ea5e9] rg-live-dot shrink-0"></span>
                <span>BASED IN INDIA · REMOTE GHAR AI</span>
            </div>

            <h1 class="rg-display-xl text-[#ffffff] break-words">
                The human<br>
                layer.<br>
                <span class="text-[#0ea5e9]">Behind AI.</span>
            </h1>

            <p class="mt-6 font-mono text-sm sm:text-[15px] text-[#ffffff]/75 max-w-xl leading-relaxed">
                RLHF, data collection, annotation &amp; evaluation in <strong class="text-white">22+ Indian languages</strong>.
                Built for accuracy, scale, and verified human intelligence.
            </p>
            <p class="mt-2 font-mono text-xs sm:text-sm text-white/90 min-h-[1.5rem]">
                <span id="rgTypewriter" class="font-semibold"></span><span class="text-[#0ea5e9] animate-pulse">|</span>
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#projects-home" class="rg-pill-btn px-6 py-3.5 text-xs sm:text-sm bg-[#0ea5e9] hover:bg-[#0284c7] text-[#ffffff] shadow-lg shadow-[#0ea5e9]/25">
                    Explore Projects →
                </a>
                <a href="#partners" class="rg-pill-btn px-6 py-3.5 text-xs sm:text-sm border border-white/25 hover:border-[#0ea5e9] hover:bg-white/5 text-[#ffffff]">
                    Partners &amp; Vendors
                </a>
                <a href="{{ route('live-chat') }}" class="rg-pill-btn px-5 py-3.5 text-xs sm:text-sm border border-white/15 bg-white/[0.03] hover:border-[#0ea5e9] text-[#ffffff]">
                    💬 Live Chat with Team
                </a>
            </div>
        </div>

        {{-- Right 3D Dot-Matrix Globe Column (INDIA) --}}
        <div class="lg:col-span-5 flex flex-col items-center justify-center order-1 lg:order-2">
            <div class="relative w-full max-w-[320px] sm:max-w-[400px] aspect-square flex items-center justify-center">
                <canvas id="heroGlobeCanvas" class="w-full h-full"></canvas>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#102a43]/90 border border-white/15 font-mono text-[10px] tracking-[0.12em] uppercase text-[#ffffff]/80 whitespace-nowrap">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 rg-live-dot"></span>
                    <span>ONLINE · INDIA</span>
                </div>
            </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. TRAINPLEX INDIC SCRIPTS & METRICS BAR WITH ANIMATED FLOW LINE --}}
<section class="py-6 px-4 sm:px-6 overflow-hidden relative">
    <div class="max-w-[1280px] mx-auto relative">
        <div class="rg-flow-line w-full mb-5 opacity-75"></div>
        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-xs">
        <span class="hidden md:inline font-sans text-[#ffffff]/35">বাংলা</span>
        <span class="hidden sm:inline font-sans text-[#ffffff]/35">தமிழ்</span>
        <div class="inline-flex flex-wrap items-center justify-center gap-2 sm:gap-3 px-4 py-2 rounded-full border border-white/15 bg-[#102a43]/90 font-mono text-[10px] sm:text-[11px] tracking-[0.08em] text-[#ffffff]/85 text-center">
            <span>22+ LANGUAGES</span>
            <span class="text-white/25">·</span>
            <span>VERIFIED AI TRAINERS</span>
            <span class="text-white/25">·</span>
            <span>4-LAYER QA</span>
            <span class="text-white/25">·</span>
            <span class="text-[#f5b90a]">★ 95%+</span>
            <span class="text-[#f5b90a]">★ 0.80+ kappa</span>
        </div>
        <span class="hidden sm:inline font-sans text-[#ffffff]/35">मराठी</span>
        <span class="hidden md:inline font-sans text-[#ffffff]/35">తెలుగు</span>
        </div>

        {{-- Running All Languages Marquee --}}
        <div class="rg-marquee-wrap overflow-hidden mt-4 py-2 border-y border-white/10 bg-white/[0.02]">
            <div class="rg-marquee-track gap-3 px-4 font-mono text-[11px] uppercase tracking-wider text-white/80">
                @for($lLoop = 0; $lLoop < 2; $lLoop++)
                    @foreach(['Hindi · हिन्दी', 'English', 'Hinglish', 'Bengali · বাংলা', 'Tamil · தமிழ்', 'Telugu · తెలుగు', 'Marathi · मराठी', 'Gujarati · ગુજરાતી', 'Kannada · ಕನ್ನಡ', 'Malayalam · മലയാളം', 'Punjabi · ਪੰਜਾਬੀ', 'Odia · ଓଡ଼ିଆ', 'Urdu · اردو', 'Assamese · অসমীয়া', 'Maithili · मैथिली', 'Konkani · कोंकणी', 'Nepali · नेपाली', 'Sanskrit · संस्कृत', 'Kashmiri · कॉशुर', 'Sindhi · سنڌي', 'Dogri · डोगरी', 'Manipuri · মৈতৈলোন্', 'Santali · ᱥᱟᱱᱛᱟᱲᱤ'] as $langItem)
                        <span class="shrink-0 px-3.5 py-1.5 rounded-full border border-[#0ea5e9]/30 bg-[#102a43]/90 text-white">
                            <span class="text-[#38bdf8] mr-1">•</span>{{ $langItem }}
                        </span>
                    @endforeach
                @endfor
            </div>
        </div>

        <div class="rg-flow-line w-full mt-4 opacity-75"></div>
    </div>
</section>

{{-- 2B. TRUSTED BY PARTNER LOGOS MARQUEE (MATCHED TO RTC.REMOTEGHAR.COM) --}}
<section class="py-6 px-4 sm:px-6 overflow-hidden">
    <div class="max-w-[1280px] mx-auto">
        <p class="text-center font-mono text-[11px] tracking-[0.18em] uppercase text-white/60 mb-4">
            TRUSTED BY LEADING AI &amp; DATA TEAMS
        </p>
        <div class="rg-marquee-wrap overflow-hidden py-3 border-y border-white/10 bg-white/[0.02] rounded-2xl">
            <div class="rg-marquee-track rg-marquee-fast gap-4 px-4 items-center">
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
                        <div class="shrink-0 h-14 w-36 sm:w-44 rounded-xl bg-white/95 border border-white/20 px-4 py-2.5 flex items-center justify-center shadow-sm">
                            <img src="{{ asset('img/partners/' . $logo['file']) }}" alt="{{ $logo['name'] }} logo"
                                 class="max-h-8 max-w-full object-contain">
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>
</section>

{{-- 2C. AI DATA SERVICES SHOWCASE (FROM REMOTEGHAR.COM) --}}
<section class="py-10 sm:py-14 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <p class="rg-eyebrow mb-2">[ AI DATA SERVICES ]</p>
                <h2 class="rg-display-m text-white">Human data for <span class="text-[#0ea5e9]">every AI model.</span></h2>
                <p class="mt-2 text-xs sm:text-sm text-white/70 max-w-2xl">One workforce, six specialties, 22+ languages — collected and checked by real people.</p>
            </div>
            <a href="{{ route('services.index') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/20 hover:border-[#0ea5e9] text-white self-start md:self-auto">
                Explore All Services →
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach([
                ['code' => 'DATA COLLECTION', 'tag' => 'Speech & Voice', 'title' => 'Speech & Voice Data', 'desc' => "Scripted and spontaneous speech, pair conversations, kids' and accented voices across 22+ languages."],
                ['code' => 'DATA COLLECTION', 'tag' => 'Multimodal', 'title' => 'Egocentric Video', 'desc' => 'First-person capture on iPhone for robotics, AR, and real-world computer vision models.'],
                ['code' => 'LINGUISTIC QA', 'tag' => 'Verbatim', 'title' => 'Transcription & QA', 'desc' => 'Verbatim and clean transcripts with timestamps, speaker diarization, and multi-pass review.'],
                ['code' => 'ANNOTATION', 'tag' => 'Precision', 'title' => 'Data Annotation', 'desc' => 'Image, video, and text labeling: bounding boxes, segmentation, entities, and intent.'],
                ['code' => 'MODEL TUNING', 'tag' => 'Alignment', 'title' => 'RLHF & Evaluation', 'desc' => 'Rank, rate, and rewrite model outputs to improve helpfulness, reasoning, and safety.'],
                ['code' => 'EVALUATION', 'tag' => 'Native', 'title' => 'Localization', 'desc' => 'Native translators and reviewers across Indian and global languages with cultural accuracy.'],
            ] as $srv)
                <a href="{{ route('services.index') }}" class="group rounded-2xl border border-white/10 bg-[#102a43]/85 p-5 hover:border-[#0ea5e9]/60 transition-colors flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between font-mono text-[10px] mb-2.5">
                            <span class="text-[#0ea5e9] uppercase tracking-wider">{{ $srv['code'] }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-white/5 border border-white/10 text-white/70">{{ $srv['tag'] }}</span>
                        </div>
                        <h3 class="font-mono font-bold text-base text-white group-hover:text-[#38bdf8] transition-colors">{{ $srv['title'] }}</h3>
                        <p class="mt-2 text-xs text-white/70 leading-relaxed">{{ $srv['desc'] }}</p>
                    </div>
                    <div class="mt-4 font-mono text-[11px] text-[#0ea5e9]">View specialty →</div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. PRIMARY PROJECTS HOME SECTION (LIVE DATABASE PROJECTS) --}}
<section id="projects-home" class="py-12 sm:py-16 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <p class="rg-eyebrow mb-2">[ ACTIVE &amp; UPCOMING PROJECTS ]</p>
                <h2 class="rg-display-m text-[#ffffff]">Projects Open Now</h2>
                <p class="mt-2 text-xs sm:text-sm text-[#ffffff]/65">
                    Explore active &amp; upcoming AI projects. Click <strong class="text-[#0ea5e9]">Apply This Project</strong> to get the Join Group link.
                </p>
            </div>
            <a href="{{ route('projects.index') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/20 hover:border-[#0ea5e9] text-white self-start md:self-auto">
                All Projects →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($projects as $project)
                @php
                    $statusLabel = match($project->status) {
                        'upcoming' => 'Upcoming',
                        'completed' => 'Completed / Over',
                        default => 'Ongoing (Chal Raha Hai)',
                    };
                    $statusColor = match($project->status) {
                        'upcoming' => 'bg-amber-500/15 border-amber-400/30 text-amber-300',
                        'completed' => 'bg-white/10 border-white/20 text-[#ffffff]/70',
                        default => 'bg-emerald-500/15 border-emerald-400/30 text-emerald-300',
                    };
                @endphp
                <div class="rounded-2xl border border-white/10 bg-[#102a43]/85 p-6 hover:border-[#0ea5e9]/50 transition-colors flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full border font-mono text-[10px] uppercase {{ $statusColor }}">
                                {{ $statusLabel }}
                            </span>
                            <span class="px-3 py-1 rounded-full bg-[#0ea5e9]/15 border border-[#0ea5e9]/30 font-mono text-[10px] text-[#0ea5e9]">
                                Language: {{ $project->language }}
                            </span>
                        </div>
                        <h3 class="font-mono font-bold text-lg sm:text-xl text-white">
                            <a href="{{ route('projects.show', $project) }}" class="hover:text-[#38bdf8] transition-colors">{{ $project->title }}</a>
                        </h3>
                        <p class="mt-2 text-xs sm:text-sm text-[#ffffff]/70 leading-relaxed">{{ $project->description }}</p>

                        <div class="mt-4 grid grid-cols-2 gap-2.5 text-[11px] font-mono">
                            <div class="rounded-xl bg-[#0b1f3a]/80 border border-white/10 p-2.5">
                                <span class="text-[#ffffff]/50 block">START DATE</span>
                                <strong class="text-white">{{ optional($project->start_date)->format('d M Y') }}</strong>
                            </div>
                            <div class="rounded-xl bg-[#0b1f3a]/80 border border-white/10 p-2.5">
                                <span class="text-[#ffffff]/50 block">OVER / END DATE</span>
                                <strong class="text-[#0ea5e9]">{{ optional($project->end_date)->format('d M Y') }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-white/10 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
                            <div>
                                <span class="text-[#ffffff]/60">Rate:</span>
                                <strong class="text-white">₹{{ number_format($project->task_rate ?? 50, 0) }}/task</strong>
                                <span class="mx-2 text-white/20">·</span>
                                <span class="text-[#38bdf8]">Verified Project</span>
                            </div>

                            @if($project->status !== 'completed')
                                <button type="button"
                                        onclick="homeApplyProject({{ $project->id }}, this)"
                                        class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] text-white hover:bg-[#0284c7]">
                                    Apply This Project →
                                </button>
                            @else
                                <span class="font-mono text-xs text-[#ffffff]/45">Project Closed</span>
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
                                    <span class="text-[#ffffff]/60 font-mono text-[11px]">Group link will be shared by Admin soon.</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-white/10 bg-[#102a43]/60 p-10 text-center text-sm text-[#ffffff]/60">
                    No projects published yet. Projects added by Admin will appear here automatically.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Organic Torn-Edge SVG Transition to White #method Section (TrainPlex Home Section) --}}
<div class="w-full overflow-hidden leading-none">
    <svg viewBox="0 0 1440 90" preserveAspectRatio="none" class="w-full h-12 sm:h-20 block fill-white">
        <path d="M0,38 C120,76 240,12 360,44 C480,76 600,18 720,42 C840,66 960,14 1080,46 C1200,78 1320,22 1440,40 L1440,90 L0,90 Z"></path>
    </svg>
</div>

{{-- 4. TRAINPLEX-STYLE "THE 5 METHOD" (CRISP WHITE CONTRAST SECTION) --}}
<section id="method" class="bg-white text-[#0b1f3a] py-16 sm:py-24 px-4 sm:px-6">
    <div class="max-w-[1280px] mx-auto">
        <div class="text-center max-w-2xl mx-auto">
            <p class="font-mono text-[11px] tracking-[0.14em] uppercase text-[#1464b4]/60 mb-3">[ THE FRAMEWORK ]</p>
            <h2 class="rg-display-l text-[#0b1f3a]">The 5 method.</h2>
            <p class="mt-5 font-mono text-xs sm:text-sm text-[#0b1f3a]/70 leading-relaxed">
                AI moves faster every quarter. A model is only as good as the humans who trained it. We're the human layer that closes that gap — a five-phase method built on India's languages, people, and rigor.
            </p>
            <div class="mt-7 flex flex-wrap items-center justify-center gap-2 sm:gap-3 font-mono text-[11px] tracking-[0.12em] uppercase">
                @foreach(['SCOPE', 'COLLECT', 'ANNOTATE', 'VERIFY', 'DELIVER'] as $idx => $phase)
                    <button type="button" onclick="selectMethodPhase({{ $idx }})" data-phase-btn="{{ $idx }}"
                            class="phase-btn px-3 py-1.5 rounded-full border transition-colors {{ $idx === 0 ? 'bg-[#0b1f3a] text-white border-[#0b1f3a]' : 'border-[#0b1f3a]/15 text-[#0b1f3a]/70 hover:border-[#0ea5e9] hover:text-[#0ea5e9]' }}">
                        {{ $phase }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- 5 Phase Cards Grid with Animated Connecting Line --}}
        <div class="mt-12 relative">
            <div class="hidden lg:block rg-flow-line-light absolute left-8 right-8 top-6 z-0"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 relative z-10">
            @php
                $phases = [
                    ['num' => '01', 'name' => 'SCOPE', 'title' => 'Rubric & Taxonomy Design', 'desc' => 'Define annotation guidelines, edge-case rules, language dialects, and target IAA kappa before a single task runs.'],
                    ['num' => '02', 'name' => 'COLLECT', 'title' => 'Native Multi-Modal Sourcing', 'desc' => 'Source authentic speech, video, image, and text across 22+ Indian languages with consent and PII compliance.'],
                    ['num' => '03', 'name' => 'ANNOTATE', 'title' => 'Certified Human Labeling', 'desc' => 'Vetted trainers execute RLHF ranking, bounding boxes, NER, and transcription inside structured workflows.'],
                    ['num' => '04', 'name' => 'VERIFY', 'title' => '4-Layer Quality Gate', 'desc' => 'Automated rules, AI cross-check, peer review, and expert linguist sign-off guarantee 95%+ accuracy.'],
                    ['num' => '05', 'name' => 'DELIVER', 'title' => 'Model-Ready Export', 'desc' => 'Clean JSONL, COCO, WAV, or Parquet delivery with full audit trail, kappa metrics, and error breakdown.'],
                ];
            @endphp
            @foreach($phases as $idx => $p)
                <div onclick="selectMethodPhase({{ $idx }})" data-phase-card="{{ $idx }}"
                     class="phase-card cursor-pointer rounded-2xl p-5 border transition-all {{ $idx === 0 ? 'bg-[#0b1f3a] text-[#ffffff] border-[#0b1f3a] shadow-xl' : 'bg-[#f0f7ff] text-[#0b1f3a] border-[#0b1f3a]/10 hover:border-[#0ea5e9]/50' }}">
                    <div class="flex items-center justify-between font-mono text-[11px] mb-4">
                        <span class="text-[#0ea5e9] font-bold">PHASE {{ $p['num'] }}</span>
                        <span class="opacity-60">{{ $p['name'] }}</span>
                    </div>
                    <h3 class="font-mono font-bold text-base mb-2">{{ $p['title'] }}</h3>
                    <p class="text-xs leading-relaxed opacity-75">{{ $p['desc'] }}</p>
                </div>
            @endforeach
            </div>
            </div>
        </div>
    </div>
</section>

{{-- Wave Back to Dark --}}
<div class="w-full overflow-hidden leading-none bg-white">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="w-full h-10 sm:h-16 block fill-[#0b1f3a]">
        <path d="M0,40 C180,8 360,68 540,36 C720,4 900,66 1080,34 C1260,2 1350,48 1440,32 L1440,80 L0,80 Z"></path>
    </svg>
</div>

{{-- 5. NEEVLABS-INSPIRED REAL-WORLD DATA PIPELINE (IN ITS PROPER PIPELINE SECTION) --}}
<section id="pipeline" class="relative py-16 sm:py-24 px-4 sm:px-6 overflow-hidden">
    <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        {{-- Left Copy --}}
        <div class="lg:col-span-6 min-w-0">
            <p class="rg-eyebrow mb-3">[ HOW A DATASET IS MADE ]</p>
            <h2 class="rg-display-l break-words">
                <span class="text-[#0ea5e9]">Real-world data</span><br>
                <span class="text-[#ffffff]">for physical AI.</span>
            </h2>
            <p class="mt-5 text-sm sm:text-base text-[#ffffff]/75 max-w-xl leading-relaxed">
                Video, audio, and sensor data from places where people really work — validated, processed, synced on one clock, and tagged by sense through our 4-layer QA pipeline.
            </p>
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="{{ route('projects.index') }}" class="rg-pill-btn px-6 py-3 text-xs sm:text-sm bg-[#0ea5e9] hover:bg-[#0284c7] text-white shadow-lg shadow-[#0ea5e9]/25">
                    <span>Explore data catalogue</span>
                    <span aria-hidden="true">↗</span>
                </a>
                <a href="{{ route('services.index') }}" class="rg-pill-btn px-5 py-3 text-xs sm:text-sm border border-white/20 hover:border-[#0ea5e9] text-[#ffffff]">
                    All AI Services →
                </a>
            </div>
        </div>

        {{-- Right Animated Vertical Pipeline --}}
        <div class="lg:col-span-6">
            <div class="relative rounded-3xl border border-white/12 bg-[#08172b]/95 p-5 sm:p-7 shadow-2xl overflow-hidden">
                {{-- Top 4 Modality Nodes: SOUND, SIGHT, MOTION, TOUCH --}}
                <div class="grid grid-cols-4 gap-2 text-center relative z-10">
                    @foreach([
                        ['label' => 'SOUND', 'icon' => 'M4 12h2m2-5v10m4-13v16m4-11v6m4-3h2'],
                        ['label' => 'SIGHT', 'icon' => 'M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6zm10 3a3 3 0 100-6 3 3 0 000 6z'],
                        ['label' => 'MOTION', 'icon' => 'M12 3v12m0 0l4-4m-4 4l-4-4M5 20h14'],
                        ['label' => 'TOUCH', 'icon' => 'M9 11V6a1.5 1.5 0 013 0v5m0-3a1.5 1.5 0 013 0v4m0-2a1.5 1.5 0 013 0v4a5 5 0 01-5 5h-2a5 5 0 01-5-5v-3a1.5 1.5 0 013 0'],
                    ] as $sense)
                        <div class="flex flex-col items-center gap-1.5">
                            <div class="w-10 h-10 rounded-full border border-white/20 bg-[#102a43] flex items-center justify-center text-[#ffffff]/85 hover:border-[#0ea5e9] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $sense['icon'] }}"/>
                                </svg>
                            </div>
                            <span class="font-mono text-[9px] tracking-[0.14em] text-[#ffffff]/60">{{ $sense['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Funnel Graphic --}}
                <div class="relative mt-2 mb-3 flex flex-col items-center">
                    <svg viewBox="0 0 320 68" class="w-full max-w-[300px] h-16 overflow-visible">
                        <path d="M40 0 C40 22, 120 18, 145 34" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2"/>
                        <path d="M120 0 C120 18, 145 20, 154 34" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2"/>
                        <path d="M200 0 C200 18, 175 20, 166 34" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2"/>
                        <path d="M280 0 C280 22, 200 18, 175 34" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2"/>
                        <polygon points="105,22 215,22 172,58 148,58" fill="#102a43" stroke="rgba(255,255,255,0.35)" stroke-width="1.2"/>
                        <ellipse cx="160" cy="22" rx="55" ry="6" fill="#0b1f3a" stroke="rgba(255,255,255,0.35)" stroke-width="1.2"/>
                        <circle cx="152" cy="36" r="2.2" fill="#0ea5e9"/>
                        <circle cx="167" cy="43" r="2.5" fill="#0ea5e9"/>
                        <circle cx="159" cy="51" r="2" fill="#f5b90a"/>
                    </svg>
                    <span class="px-2.5 py-0.5 rounded bg-white/[0.06] border border-white/10 font-mono text-[10px] text-[#ffffff]/85 -mt-1">
                        How a Physical AI dataset is made
                    </span>
                </div>

                {{-- Vertical Stepped Pipeline Stages --}}
                <div class="relative mt-4 space-y-5 pl-2 pr-6">
                    <div class="pointer-events-none absolute left-[28px] top-4 bottom-4 w-px bg-white/15"></div>
                    <svg class="pointer-events-none absolute left-[27px] top-4 h-[calc(100%-2rem)] w-1" preserveAspectRatio="none" viewBox="0 0 4 200">
                        <line x1="2" y1="0" x2="2" y2="200" stroke="#0ea5e9" stroke-width="2.5" class="rg-pipe-dots"/>
                    </svg>

                    <div class="pointer-events-none absolute right-2 top-8 bottom-8 w-8 hidden sm:flex flex-col items-end justify-center">
                        <svg viewBox="0 0 36 220" class="w-full h-full overflow-visible">
                            <path d="M2 210 L28 210 L28 12 L4 12" fill="none" stroke="rgba(14,165,233,0.55)" stroke-width="1.4" class="rg-feedback-dash"/>
                            <polygon points="4,12 10,8 10,16" fill="#0ea5e9"/>
                        </svg>
                        <span class="font-mono text-[8px] tracking-[0.22em] text-[#0ea5e9]/80 uppercase -rotate-90 origin-center absolute right-[-14px]">
                            FEEDBACK
                        </span>
                    </div>

                    @php
                        $pipelineStages = [
                            [
                                'num' => '01',
                                'title' => 'Validate',
                                'desc' => 'Quality gates per stream',
                                'icon' => 'M12 3l7 4v5c0 4.5-3 8.2-7 9.5C8 20.2 5 16.5 5 12V7l7-4zm-2 9l1.8 1.8L15.5 10',
                                'quarantine' => true,
                            ],
                            [
                                'num' => '02',
                                'title' => 'Process',
                                'desc' => 'Clean, segment, privacy pass',
                                'icon' => 'M12 8a4 4 0 100 8 4 4 0 000-8zm0-5v2m0 14v2m9-9h-2M5 12H3m15.36-6.36l-1.41 1.41M7.05 16.95l-1.41 1.41m12.72 0l-1.41-1.41M7.05 7.05L5.64 5.64',
                                'quarantine' => false,
                            ],
                            [
                                'num' => '03',
                                'title' => 'Sync',
                                'desc' => 'One clock for every sense',
                                'icon' => 'M12 7v5l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z',
                                'quarantine' => false,
                            ],
                            [
                                'num' => '04',
                                'title' => 'Label',
                                'desc' => 'Tagged by sense & human QA',
                                'icon' => 'M7 7h.01M3 11l8.586 8.586a2 2 0 002.828 0l6.172-6.172a2 2 0 000-2.828L12 2H5a2 2 0 00-2 2v7z',
                                'quarantine' => false,
                            ],
                        ];
                    @endphp

                    @foreach($pipelineStages as $stage)
                        <div class="relative flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="relative z-10 w-10 h-10 rounded-full border border-white/25 bg-[#102a43] flex items-center justify-center text-[#ffffff] shrink-0 rg-stage-ring">
                                    <svg class="w-4 h-4 text-[#0ea5e9]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stage['icon'] }}"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-[10px] text-[#0ea5e9] font-bold">{{ $stage['num'] }}</span>
                                        <h3 class="font-mono font-bold text-sm text-white">{{ $stage['title'] }}</h3>
                                    </div>
                                    <p class="text-[11px] text-[#ffffff]/65 truncate">{{ $stage['desc'] }}</p>
                                </div>
                            </div>

                            @if($stage['quarantine'])
                                <div class="shrink-0 flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-dashed border-[#0ea5e9]/45 bg-[#0ea5e9]/[0.08] font-mono text-[9px] text-[#7dd3fc]">
                                    <span>×</span>
                                    <span>QUARANTINE</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. TRAINPLEX PARTNERS & ECOSYSTEM SECTION (#partners) --}}
<section id="partners" class="py-16 sm:py-24 px-4 sm:px-6 border-t border-white/10 overflow-hidden">
    <div class="max-w-[1280px] mx-auto">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div>
                <p class="rg-eyebrow mb-3">[ PARTNERS &amp; ECOSYSTEM ]</p>
                <h2 class="rg-display-m text-[#ffffff] max-w-2xl">
                    Trusted by AI teams &amp; <span class="text-[#0ea5e9]">delivery partners.</span>
                </h2>
                <p class="mt-3 text-xs sm:text-sm text-[#ffffff]/70 max-w-xl leading-relaxed">
                    Whether you are an AI lab needing clean Indic &amp; multimodal datasets or a regional vendor team ready to execute live projects with Bank &amp; UPI settlements, our partner network scales with you.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('vendor') }}" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                    Apply as Vendor Partner →
                </a>
                <a href="{{ route('contact') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/20 hover:border-[#0ea5e9] text-white">
                    Enterprise Inquiry ↗
                </a>
            </div>
        </div>

        {{-- Partner Capabilities Marquee --}}
        <div class="rg-marquee-wrap overflow-hidden py-4 mb-10 border-y border-white/10 bg-white/[0.02]">
            <div class="rg-marquee-track gap-4 px-4">
                @for($pLoop = 0; $pLoop < 2; $pLoop++)
                    @foreach([
                        ['tag' => 'AI LABS', 'name' => 'Frontier LLM & RLHF Teams'],
                        ['tag' => 'ROBOTICS', 'name' => 'Physical AI & Sensor Partners'],
                        ['tag' => 'SPEECH', 'name' => 'Indic ASR & Voice Platforms'],
                        ['tag' => 'VENDORS', 'name' => 'Tier-1 to Tier-3 Data Hubs'],
                        ['tag' => 'VISION', 'name' => 'Computer Vision & Annotation'],
                        ['tag' => 'ENTERPRISE', 'name' => 'Multilingual Evaluation Suites'],
                    ] as $partner)
                        <div class="w-[240px] sm:w-[270px] shrink-0 rounded-2xl border border-white/10 bg-[#102a43]/85 px-5 py-4 flex flex-col justify-between">
                            <span class="font-mono text-[10px] tracking-[0.14em] text-[#0ea5e9] uppercase">{{ $partner['tag'] }}</span>
                            <span class="mt-1.5 font-mono font-semibold text-sm text-white">{{ $partner['name'] }}</span>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>

        {{-- 2-Column Partner Tracks with Connecting Flow Line --}}
        <div class="relative">
            <div class="hidden md:block rg-flow-line w-full mb-6 opacity-60"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="rounded-3xl border border-white/15 bg-[#102a43]/90 p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between font-mono text-[11px] mb-4">
                        <span class="text-[#0ea5e9] uppercase tracking-[0.12em]">TRACK 01 / VENDOR PARTNERS</span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-[10px]">BANK &amp; UPI</span>
                    </div>
                    <h3 class="font-mono font-bold text-xl text-white">Delivery &amp; Team Partners</h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-[#ffffff]/75 leading-relaxed">
                        Onboard your 10–500+ contributor team on Remote Ghar AI. Get priority access to ongoing language, RLHF, and multimodal projects with transparent payouts and direct Admin coordination.
                    </p>
                    <ul class="mt-4 space-y-2 text-xs font-mono text-[#ffffff]/80">
                        <li>• Instant WhatsApp group &amp; project onboarding</li>
                        <li>• Verified certificates for top contributors</li>
                        <li>• Live approval status &amp; dedicated support</li>
                    </ul>
                </div>
                <div class="mt-6 pt-4 border-t border-white/10">
                    <a href="{{ route('vendor') }}" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                        Apply as Vendor →
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-white/15 bg-[#102a43]/90 p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between font-mono text-[11px] mb-4">
                        <span class="text-[#0ea5e9] uppercase tracking-[0.12em]">TRACK 02 / DATA PARTNERS</span>
                        <span class="px-2.5 py-1 rounded-full bg-[#0ea5e9]/15 border border-[#0ea5e9]/30 text-[#0ea5e9] text-[10px]">0.80+ KAPPA</span>
                    </div>
                    <h3 class="font-mono font-bold text-xl text-white">AI Labs &amp; Enterprise Partners</h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-[#ffffff]/75 leading-relaxed">
                        Commission custom datasets across 22+ Indian languages and real-world environments — validated through our 4-layer QA pipeline and delivered in JSONL, COCO, WAV, or Parquet.
                    </p>
                    <ul class="mt-4 space-y-2 text-xs font-mono text-[#ffffff]/80">
                        <li>• 5-day pilot turnaround with custom rubrics</li>
                        <li>• Consent-backed &amp; privacy-passed streams</li>
                        <li>• Human-in-the-loop RLHF &amp; red-teaming</li>
                    </ul>
                </div>
                <div class="mt-6 pt-4 border-t border-white/10">
                    <a href="{{ route('contact') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/25 hover:border-[#0ea5e9] text-white">
                        Partner With Us →
                    </a>
                </div>
            </div>
            </div>
        </div>
    </div>
</section>

{{-- 7. REAL DATABASE FEEDBACKS (ONLY IF APPROVED IN DB) --}}
@if($feedbacks->isNotEmpty())
<section class="py-12 px-4 sm:px-6 border-t border-white/10 overflow-hidden">
    <div class="max-w-[1280px] mx-auto mb-6">
        <p class="rg-eyebrow">[ COMMUNITY FEEDBACK ]</p>
    </div>
    <div class="rg-marquee-wrap overflow-hidden">
        <div class="rg-marquee-track gap-5 px-4">
            @for($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                @foreach($feedbacks as $fb)
                    <div class="w-[290px] sm:w-[360px] shrink-0 rounded-2xl border border-white/10 bg-[#102a43]/85 p-5 sm:p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="font-mono text-[10px] tracking-[0.12em] uppercase text-[#ffffff]/60">{{ $fb->role ?? 'VERIFIED MEMBER' }}</span>
                                <span class="text-[#f5b90a] text-xs">{{ str_repeat('★', (int) ($fb->rating ?? 5)) }}</span>
                            </div>
                            <p class="font-serif italic text-base sm:text-lg text-[#ffffff]/90 leading-snug">“{{ $fb->message }}”</p>
                        </div>
                        <div class="mt-5 pt-3 border-t border-white/10">
                            <div class="font-mono text-[10px] text-[#0ea5e9] uppercase">{{ $fb->name }}</div>
                        </div>
                    </div>
                @endforeach
            @endfor
        </div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
    // Typewriter Subtitle
    (function initTypewriter() {
        const el = document.getElementById('rgTypewriter');
        if (!el) return;
        const phrases = [
            'Discover projects, apply & join the group.',
            'Admin-verified certificates sent to your email.',
            'Live chat with our team anytime.'
        ];
        let p = 0, c = 0, del = false;
        function tick() {
            const word = phrases[p];
            el.textContent = del ? word.slice(0, --c) : word.slice(0, ++c);
            if (!del && c === word.length) { del = true; setTimeout(tick, 1800); return; }
            if (del && c === 0) { del = false; p = (p + 1) % phrases.length; }
            setTimeout(tick, del ? 28 : 48);
        }
        tick();
    })();

    // Hero 3D Dot-Matrix Globe (INDIA)
    (function initHeroGlobe() {
        const canvas = document.getElementById('heroGlobeCanvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const size = 420;
        canvas.width = size;
        canvas.height = size;
        const pts = [];
        for (let i = 0; i < 320; i++) {
            const phi = Math.acos(1 - 2 * (i + 0.5) / 320);
            const theta = Math.PI * (1 + Math.sqrt(5)) * i;
            pts.push({
                x: Math.sin(phi) * Math.cos(theta),
                y: Math.sin(phi) * Math.sin(theta),
                z: Math.cos(phi),
                orange: i % 11 === 0
            });
        }
        let rot = 0;
        function render() {
            ctx.clearRect(0, 0, size, size);
            rot += 0.005;
            const c = Math.cos(rot), s = Math.sin(rot);
            for (const pt of pts) {
                const rx = pt.x * c - pt.z * s;
                const rz = pt.x * s + pt.z * c;
                const depth = (rz + 1.5) / 2.5;
                const x = size / 2 + rx * 155;
                const y = size / 2 + pt.y * 155;
                ctx.beginPath();
                ctx.arc(x, y, pt.orange ? 2.6 * depth : 1.5 * depth, 0, Math.PI * 2);
                ctx.fillStyle = pt.orange
                    ? `rgba(14, 165, 233, ${0.35 + depth * 0.65})`
                    : `rgba(255, 255, 255, ${0.12 + depth * 0.55})`;
                ctx.fill();
            }
            requestAnimationFrame(render);
        }
        render();
    })();

    // Interactive "The 5 method" phase selector
    function selectMethodPhase(idx) {
        const btns = document.querySelectorAll('.phase-btn');
        const cards = document.querySelectorAll('.phase-card');
        btns.forEach((btn, i) => {
            if (i === idx) {
                btn.className = 'phase-btn px-3 py-1.5 rounded-full border transition-colors bg-[#0b1f3a] text-white border-[#0b1f3a]';
            } else {
                btn.className = 'phase-btn px-3 py-1.5 rounded-full border transition-colors border-[#0b1f3a]/15 text-[#0b1f3a]/70 hover:border-[#0ea5e9] hover:text-[#0ea5e9]';
            }
        });
        cards.forEach((card, i) => {
            if (i === idx) {
                card.className = 'phase-card cursor-pointer rounded-2xl p-5 border transition-all bg-[#0b1f3a] text-[#ffffff] border-[#0b1f3a] shadow-xl';
            } else {
                card.className = 'phase-card cursor-pointer rounded-2xl p-5 border transition-all bg-[#f0f7ff] text-[#0b1f3a] border-[#0b1f3a]/10 hover:border-[#0ea5e9]/50';
            }
        });
    }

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
</script>
@endpush
