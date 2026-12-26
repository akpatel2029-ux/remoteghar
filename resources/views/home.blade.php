@extends('layouts.app')

@section('title', ($settings['site_name'] ?? 'Remote Ghar AI') . ' — Real-World Data & Live Projects')

@push('styles')
<style>
    @keyframes rg-logo-float {
        0%, 100% { transform: translateY(0px) scale(1) rotate(0deg); }
        50% { transform: translateY(-5px) scale(1.03) rotate(1deg); }
    }
    @keyframes rg-brand-shimmer {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    @keyframes rg-pipe-flow {
        0% { stroke-dashoffset: 64; }
        100% { stroke-dashoffset: 0; }
    }
    @keyframes rg-feedback-flow {
        0% { stroke-dashoffset: 0; }
        100% { stroke-dashoffset: -48; }
    }
    @keyframes rg-node-pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(254, 80, 21, 0.35), 0 0 18px rgba(254, 80, 21, 0.12); }
        50% { box-shadow: 0 0 0 6px rgba(254, 80, 21, 0), 0 0 24px rgba(254, 80, 21, 0.25); }
    }
    .rg-logo-animate {
        animation: rg-logo-float 3.8s ease-in-out infinite;
    }
    .rg-brand-unique {
        background: linear-gradient(90deg, #ffffff, #fe5015, #f5b90a, #ffffff);
        background-size: 250% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: rg-brand-shimmer 5s linear infinite;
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
@php
    $logoFile = basename($settings['logo_file'] ?? 'Logo.jfif');
    $logoUrl = is_file(public_path('img/' . $logoFile)) ? asset('img/' . $logoFile) : route('media.show', ['filename' => $logoFile]);
@endphp

{{-- 1. NEEVLABS-INSPIRED HERO + DATASET PIPELINE + REMOTE GHAR AI --}}
<section class="relative pt-28 sm:pt-32 pb-12 sm:pb-16 px-4 sm:px-6 overflow-hidden">
    {{-- Subtle Monochrome Robotics / AI Backdrop Glow --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-24 left-1/4 w-[520px] h-[520px] rounded-full bg-[#fe5015]/[0.06] blur-[120px]"></div>
        <div class="absolute top-20 left-6 w-[380px] h-[380px] opacity-[0.07]">
            <svg viewBox="0 0 240 240" fill="none" class="w-full h-full stroke-[#f5f3ef]">
                <circle cx="120" cy="120" r="88" stroke-width="1" stroke-dasharray="4 6"/>
                <circle cx="120" cy="120" r="56" stroke-width="1.5"/>
                <path d="M40 180 L92 128 L138 144 L196 68" stroke-width="2"/>
                <circle cx="92" cy="128" r="8" fill="#f5f3ef"/>
                <circle cx="138" cy="144" r="8" fill="#fe5015"/>
                <circle cx="196" cy="68" r="10" stroke-width="2"/>
            </svg>
        </div>
    </div>

    <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center relative z-10">
        {{-- Left Copy Column (Neevlabs Style + Remote Ghar AI) --}}
        <div class="lg:col-span-7 min-w-0 order-2 lg:order-1">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/15 bg-white/[0.03] font-mono text-[10px] sm:text-[11px] tracking-[0.12em] uppercase text-[#f5f3ef]/80 mb-5">
                <span class="w-2 h-2 rounded-full bg-[#fe5015] rg-live-dot shrink-0"></span>
                <span>BASED IN INDIA · REMOTE GHAR AI · ONLINE · INDIA</span>
            </div>

            <h1 class="rg-display-xl break-words">
                <span class="text-[#fe5015]">Real-world data</span><br>
                <span class="text-[#f5f3ef]">for physical &amp;</span><br>
                <span class="rg-brand-unique">language AI.</span>
            </h1>

            <p class="mt-5 text-sm sm:text-base text-[#f5f3ef]/80 max-w-xl leading-relaxed">
                Video, speech, RLHF &amp; annotation data from places where people really work — across <strong class="text-white">22+ Indian languages</strong>.
            </p>
            <p class="mt-2 font-mono text-xs sm:text-sm text-[#f5f3ef]/75 max-w-xl leading-relaxed">
                Every project payment via <strong class="text-[#fe5015]">Bank-to-Bank &amp; UPI</strong>.
                <span id="rgTypewriter" class="text-white font-semibold block mt-1"></span>
            </p>

            {{-- Primary CTAs (Neevlabs Pill + Live Chat) --}}
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="#projects-home" class="rg-pill-btn px-6 py-3.5 text-xs sm:text-sm bg-[#fe5015] hover:bg-[#e5450e] text-white shadow-lg shadow-[#fe5015]/25">
                    <span>Explore data catalogue</span>
                    <span aria-hidden="true">↗</span>
                </a>
                <a href="#partners" class="rg-pill-btn px-5 py-3.5 text-xs sm:text-sm border border-white/25 hover:border-[#fe5015] text-[#f5f3ef]">
                    Partners &amp; Vendors ↗
                </a>
                <a href="{{ route('live-chat') }}" class="rg-pill-btn px-5 py-3.5 text-xs sm:text-sm border border-white/15 bg-white/[0.03] hover:border-[#fe5015] text-[#f5f3ef]">
                    💬 Live Chat
                </a>
            </div>

            {{-- Compact Remote Ghar AI Live Showcase Card --}}
            <div class="mt-7 rounded-2xl border border-[#fe5015]/30 bg-[#13132b]/90 p-4 max-w-xl shadow-xl shadow-[#fe5015]/10">
                <div class="flex items-center gap-4">
                    <div class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-2xl overflow-hidden border-2 border-[#fe5015] shrink-0 bg-[#0f0f24] rg-logo-animate">
                        <img src="{{ $logoUrl }}" alt="Remote Ghar AI Logo" id="rgLogoSlideImg" class="w-full h-full object-cover transition-all duration-700">
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#fe5015] font-bold">REMOTE GHAR AI · LIVE</span>
                            <div class="flex items-center gap-1" id="rgLogoDots">
                                <span class="w-3 h-1 rounded-full bg-[#fe5015] transition-all"></span>
                                <span class="w-1.5 h-1 rounded-full bg-white/30 transition-all"></span>
                                <span class="w-1.5 h-1 rounded-full bg-white/30 transition-all"></span>
                            </div>
                        </div>
                        <h2 id="rgLogoSlideTitle" class="mt-1 font-mono font-bold text-sm text-white truncate transition-opacity duration-500">
                            Remote Ghar AI — Structured Remote Work
                        </h2>
                        <p id="rgLogoSlideDesc" class="mt-0.5 text-xs text-[#f5f3ef]/70 truncate transition-opacity duration-500">
                            Apply directly to projects &amp; get instant group links.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Neevlabs-Style Animated Vertical Dataset Pipeline --}}
        <div class="lg:col-span-5 order-1 lg:order-2">
            <div class="relative rounded-3xl border border-white/12 bg-[#0b0b1a]/95 p-5 sm:p-6 shadow-2xl overflow-hidden">
                {{-- Top 4 Modality Nodes: SOUND, SIGHT, MOTION, TOUCH --}}
                <div class="grid grid-cols-4 gap-2 text-center relative z-10">
                    @foreach([
                        ['label' => 'SOUND', 'icon' => 'M4 12h2m2-5v10m4-13v16m4-11v6m4-3h2'],
                        ['label' => 'SIGHT', 'icon' => 'M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6zm10 3a3 3 0 100-6 3 3 0 000 6z'],
                        ['label' => 'MOTION', 'icon' => 'M12 3v12m0 0l4-4m-4 4l-4-4M5 20h14'],
                        ['label' => 'TOUCH', 'icon' => 'M9 11V6a1.5 1.5 0 013 0v5m0-3a1.5 1.5 0 013 0v4m0-2a1.5 1.5 0 013 0v4a5 5 0 01-5 5h-2a5 5 0 01-5-5v-3a1.5 1.5 0 013 0'],
                    ] as $sense)
                        <div class="flex flex-col items-center gap-1.5">
                            <div class="w-10 h-10 rounded-full border border-white/20 bg-[#13132b] flex items-center justify-center text-[#f5f3ef]/85 hover:border-[#fe5015] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $sense['icon'] }}"/>
                                </svg>
                            </div>
                            <span class="font-mono text-[9px] tracking-[0.14em] text-[#f5f3ef]/60">{{ $sense['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Funnel Graphic --}}
                <div class="relative mt-2 mb-3 flex flex-col items-center">
                    <svg viewBox="0 0 320 68" class="w-full max-w-[300px] h-16 overflow-visible">
                        {{-- Converging stream lines --}}
                        <path d="M40 0 C40 22, 120 18, 145 34" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2"/>
                        <path d="M120 0 C120 18, 145 20, 154 34" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2"/>
                        <path d="M200 0 C200 18, 175 20, 166 34" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2"/>
                        <path d="M280 0 C280 22, 200 18, 175 34" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2"/>
                        {{-- Funnel body --}}
                        <polygon points="105,22 215,22 172,58 148,58" fill="#13132b" stroke="rgba(255,255,255,0.35)" stroke-width="1.2"/>
                        <ellipse cx="160" cy="22" rx="55" ry="6" fill="#0f0f24" stroke="rgba(255,255,255,0.35)" stroke-width="1.2"/>
                        <circle cx="152" cy="36" r="2.2" fill="#fe5015"/>
                        <circle cx="167" cy="43" r="2.5" fill="#fe5015"/>
                        <circle cx="159" cy="51" r="2" fill="#f5b90a"/>
                    </svg>
                    <span class="px-2.5 py-0.5 rounded bg-white/[0.06] border border-white/10 font-mono text-[10px] text-[#f5f3ef]/85 -mt-1">
                        How a Remote Ghar AI dataset is made
                    </span>
                </div>

                {{-- Vertical Stepped Pipeline Stages --}}
                <div class="relative mt-4 space-y-5 pl-2 pr-6">
                    {{-- Vertical Glowing Connector Line --}}
                    <div class="pointer-events-none absolute left-[28px] top-4 bottom-4 w-px bg-white/15"></div>
                    <svg class="pointer-events-none absolute left-[27px] top-4 h-[calc(100%-2rem)] w-1" preserveAspectRatio="none" viewBox="0 0 4 200">
                        <line x1="2" y1="0" x2="2" y2="200" stroke="#fe5015" stroke-width="2.5" class="rg-pipe-dots"/>
                    </svg>

                    {{-- Right-side Dashed FEEDBACK Return Loop --}}
                    <div class="pointer-events-none absolute right-2 top-8 bottom-8 w-8 hidden sm:flex flex-col items-end justify-center">
                        <svg viewBox="0 0 36 220" class="w-full h-full overflow-visible">
                            <path d="M2 210 L28 210 L28 12 L4 12" fill="none" stroke="rgba(254,80,21,0.55)" stroke-width="1.4" class="rg-feedback-dash"/>
                            <polygon points="4,12 10,8 10,16" fill="#fe5015"/>
                        </svg>
                        <span class="font-mono text-[8px] tracking-[0.22em] text-[#fe5015]/80 uppercase -rotate-90 origin-center absolute right-[-14px]">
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
                                <div class="relative z-10 w-10 h-10 rounded-full border border-white/25 bg-[#13132b] flex items-center justify-center text-[#f5f3ef] shrink-0 rg-stage-ring">
                                    <svg class="w-4 h-4 text-[#fe5015]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stage['icon'] }}"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-[10px] text-[#fe5015] font-bold">{{ $stage['num'] }}</span>
                                        <h3 class="font-mono font-bold text-sm text-white">{{ $stage['title'] }}</h3>
                                    </div>
                                    <p class="text-[11px] text-[#f5f3ef]/65 truncate">{{ $stage['desc'] }}</p>
                                </div>
                            </div>

                            @if($stage['quarantine'])
                                <div class="shrink-0 flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-dashed border-[#fe5015]/45 bg-[#fe5015]/[0.08] font-mono text-[9px] text-[#ff8a5f]">
                                    <span>×</span>
                                    <span>QUARANTINE</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 pt-3 border-t border-white/10 flex items-center justify-between font-mono text-[10px] text-[#f5f3ef]/65">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 rg-live-dot"></span>
                        <span>4-LAYER QA PIPELINE</span>
                    </span>
                    <span class="text-[#fe5015]">95%+ ACCURACY</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. TRAINPLEX INDIC SCRIPTS & METRICS BAR --}}
<section class="py-6 px-4 sm:px-6 overflow-hidden">
    <div class="max-w-[1280px] mx-auto flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-xs">
        <span class="hidden md:inline font-sans text-[#f5f3ef]/35">বাংলা</span>
        <span class="hidden sm:inline font-sans text-[#f5f3ef]/35">தமிழ்</span>
        <div class="inline-flex flex-wrap items-center justify-center gap-2 sm:gap-3 px-4 py-2 rounded-full border border-white/15 bg-[#13132b]/90 font-mono text-[10px] sm:text-[11px] tracking-[0.08em] text-[#f5f3ef]/85 text-center">
            <span>22+ LANGUAGES</span>
            <span class="text-white/25">·</span>
            <span>VERIFIED AI TRAINERS</span>
            <span class="text-white/25">·</span>
            <span>4-LAYER QA</span>
            <span class="text-white/25">·</span>
            <span class="text-[#f5b90a]">★ 95%+</span>
            <span class="text-[#f5b90a]">★ 0.80+ kappa</span>
        </div>
        <span class="hidden sm:inline font-sans text-[#f5f3ef]/35">मराठी</span>
        <span class="hidden md:inline font-sans text-[#f5f3ef]/35">తెలుగు</span>
    </div>
</section>

{{-- 3. PRIMARY PROJECTS HOME SECTION (LIVE DATABASE PROJECTS) --}}
<section id="projects-home" class="py-12 sm:py-16 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <p class="rg-eyebrow mb-2">[ ACTIVE &amp; UPCOMING PROJECTS ]</p>
                <h2 class="rg-display-m text-[#f5f3ef]">Projects Open Now</h2>
                <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/65">
                    Every project payment via <strong class="text-white">Bank-to-Bank &amp; UPI</strong>. Click <strong class="text-[#fe5015]">Apply This Project</strong> to get the Join Group link.
                </p>
            </div>
            <a href="{{ route('projects.index') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/20 hover:border-[#fe5015] text-white self-start md:self-auto">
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
                        'completed' => 'bg-white/10 border-white/20 text-[#f5f3ef]/70',
                        default => 'bg-emerald-500/15 border-emerald-400/30 text-emerald-300',
                    };
                @endphp
                <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6 hover:border-[#fe5015]/50 transition-colors flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full border font-mono text-[10px] uppercase {{ $statusColor }}">
                                {{ $statusLabel }}
                            </span>
                            <span class="px-3 py-1 rounded-full bg-[#fe5015]/15 border border-[#fe5015]/30 font-mono text-[10px] text-[#fe5015]">
                                Language: {{ $project->language }}
                            </span>
                        </div>
                        <h3 class="font-mono font-bold text-lg sm:text-xl text-white">{{ $project->title }}</h3>
                        <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/70 leading-relaxed">{{ $project->description }}</p>

                        <div class="mt-4 grid grid-cols-2 gap-2.5 text-[11px] font-mono">
                            <div class="rounded-xl bg-[#0f0f24]/80 border border-white/10 p-2.5">
                                <span class="text-[#f5f3ef]/50 block">START DATE</span>
                                <strong class="text-white">{{ optional($project->start_date)->format('d M Y') }}</strong>
                            </div>
                            <div class="rounded-xl bg-[#0f0f24]/80 border border-white/10 p-2.5">
                                <span class="text-[#f5f3ef]/50 block">OVER / END DATE</span>
                                <strong class="text-[#fe5015]">{{ optional($project->end_date)->format('d M Y') }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-white/10 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
                            <div>
                                <span class="text-[#f5f3ef]/60">Rate:</span>
                                <strong class="text-white">₹{{ number_format($project->task_rate ?? 50, 0) }}/task</strong>
                                <span class="mx-2 text-white/20">·</span>
                                <span class="text-emerald-300">Bank / UPI</span>
                            </div>

                            @if($project->status !== 'completed')
                                <button type="button"
                                        onclick="homeApplyProject({{ $project->id }}, this)"
                                        class="rg-pill-btn px-4 py-2 text-xs bg-[#fe5015] text-white hover:bg-[#e5450e]">
                                    Apply This Project →
                                </button>
                            @else
                                <span class="font-mono text-xs text-[#f5f3ef]/45">Project Closed</span>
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
                                    <span class="text-[#f5f3ef]/60 font-mono text-[11px]">Group link will be shared by Admin soon.</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-white/10 bg-[#13132b]/60 p-10 text-center text-sm text-[#f5f3ef]/60">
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
<section id="method" class="bg-white text-[#0f0f24] py-16 sm:py-24 px-4 sm:px-6">
    <div class="max-w-[1280px] mx-auto">
        <div class="text-center max-w-2xl mx-auto">
            <p class="font-mono text-[11px] tracking-[0.14em] uppercase text-[#1a1a5e]/60 mb-3">[ THE FRAMEWORK ]</p>
            <h2 class="rg-display-l text-[#0f0f24]">The 5 method.</h2>
            <p class="mt-5 font-mono text-xs sm:text-sm text-[#0f0f24]/70 leading-relaxed">
                AI moves faster every quarter. A model is only as good as the humans who trained it. We're the human layer that closes that gap — a five-phase method built on India's languages, people, and rigor.
            </p>
            <div class="mt-7 flex flex-wrap items-center justify-center gap-2 sm:gap-3 font-mono text-[11px] tracking-[0.12em] uppercase">
                @foreach(['SCOPE', 'COLLECT', 'ANNOTATE', 'VERIFY', 'DELIVER'] as $idx => $phase)
                    <button type="button" onclick="selectMethodPhase({{ $idx }})" data-phase-btn="{{ $idx }}"
                            class="phase-btn px-3 py-1.5 rounded-full border transition-colors {{ $idx === 0 ? 'bg-[#0f0f24] text-white border-[#0f0f24]' : 'border-[#0f0f24]/15 text-[#0f0f24]/70 hover:border-[#fe5015] hover:text-[#fe5015]' }}">
                        {{ $phase }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- 5 Phase Cards Grid --}}
        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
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
                     class="phase-card cursor-pointer rounded-2xl p-5 border transition-all {{ $idx === 0 ? 'bg-[#0f0f24] text-[#f5f3ef] border-[#0f0f24] shadow-xl' : 'bg-[#f7f7fb] text-[#0f0f24] border-[#0f0f24]/10 hover:border-[#fe5015]/50' }}">
                    <div class="flex items-center justify-between font-mono text-[11px] mb-4">
                        <span class="text-[#fe5015] font-bold">PHASE {{ $p['num'] }}</span>
                        <span class="opacity-60">{{ $p['name'] }}</span>
                    </div>
                    <h3 class="font-mono font-bold text-base mb-2">{{ $p['title'] }}</h3>
                    <p class="text-xs leading-relaxed opacity-75">{{ $p['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Wave Back to Dark --}}
<div class="w-full overflow-hidden leading-none bg-white">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="w-full h-10 sm:h-16 block fill-[#0f0f24]">
        <path d="M0,40 C180,8 360,68 540,36 C720,4 900,66 1080,34 C1260,2 1350,48 1440,32 L1440,80 L0,80 Z"></path>
    </svg>
</div>

{{-- 5. TRAINPLEX PARTNERS & ECOSYSTEM SECTION (#partners) --}}
<section id="partners" class="py-16 sm:py-24 px-4 sm:px-6 overflow-hidden">
    <div class="max-w-[1280px] mx-auto">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div>
                <p class="rg-eyebrow mb-3">[ PARTNERS &amp; ECOSYSTEM ]</p>
                <h2 class="rg-display-m text-[#f5f3ef] max-w-2xl">
                    Trusted by AI teams &amp; <span class="text-[#fe5015]">delivery partners.</span>
                </h2>
                <p class="mt-3 text-xs sm:text-sm text-[#f5f3ef]/70 max-w-xl leading-relaxed">
                    Whether you are an AI lab needing clean Indic &amp; multimodal datasets or a regional vendor team ready to execute live projects with Bank &amp; UPI settlements, our partner network scales with you.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('vendor') }}" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-white">
                    Apply as Vendor Partner →
                </a>
                <a href="{{ route('contact') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/20 hover:border-[#fe5015] text-white">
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
                        <div class="w-[240px] sm:w-[270px] shrink-0 rounded-2xl border border-white/10 bg-[#13132b]/85 px-5 py-4 flex flex-col justify-between">
                            <span class="font-mono text-[10px] tracking-[0.14em] text-[#fe5015] uppercase">{{ $partner['tag'] }}</span>
                            <span class="mt-1.5 font-mono font-semibold text-sm text-white">{{ $partner['name'] }}</span>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>

        {{-- 2-Column Partner Tracks --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="rounded-3xl border border-white/15 bg-[#13132b]/90 p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between font-mono text-[11px] mb-4">
                        <span class="text-[#fe5015] uppercase tracking-[0.12em]">TRACK 01 / VENDOR PARTNERS</span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-[10px]">BANK &amp; UPI</span>
                    </div>
                    <h3 class="font-mono font-bold text-xl text-white">Delivery &amp; Team Partners</h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-[#f5f3ef]/75 leading-relaxed">
                        Onboard your 10–500+ contributor team on Remote Ghar AI. Get priority access to ongoing language, RLHF, and multimodal projects with transparent payouts and direct Admin coordination.
                    </p>
                    <ul class="mt-4 space-y-2 text-xs font-mono text-[#f5f3ef]/80">
                        <li>• Instant WhatsApp group &amp; project onboarding</li>
                        <li>• Verified certificates for top contributors</li>
                        <li>• Live approval status &amp; dedicated support</li>
                    </ul>
                </div>
                <div class="mt-6 pt-4 border-t border-white/10">
                    <a href="{{ route('vendor') }}" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-white">
                        Apply as Vendor →
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-white/15 bg-[#13132b]/90 p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between font-mono text-[11px] mb-4">
                        <span class="text-[#fe5015] uppercase tracking-[0.12em]">TRACK 02 / DATA PARTNERS</span>
                        <span class="px-2.5 py-1 rounded-full bg-[#fe5015]/15 border border-[#fe5015]/30 text-[#fe5015] text-[10px]">0.80+ KAPPA</span>
                    </div>
                    <h3 class="font-mono font-bold text-xl text-white">AI Labs &amp; Enterprise Partners</h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-[#f5f3ef]/75 leading-relaxed">
                        Commission custom datasets across 22+ Indian languages and real-world environments — validated through our 4-layer QA pipeline and delivered in JSONL, COCO, WAV, or Parquet.
                    </p>
                    <ul class="mt-4 space-y-2 text-xs font-mono text-[#f5f3ef]/80">
                        <li>• 5-day pilot turnaround with custom rubrics</li>
                        <li>• Consent-backed &amp; privacy-passed streams</li>
                        <li>• Human-in-the-loop RLHF &amp; red-teaming</li>
                    </ul>
                </div>
                <div class="mt-6 pt-4 border-t border-white/10">
                    <a href="{{ route('contact') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/25 hover:border-[#fe5015] text-white">
                        Partner With Us →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. REAL DATABASE FEEDBACKS (ONLY IF APPROVED IN DB) --}}
@if($feedbacks->isNotEmpty())
<section class="py-12 px-4 sm:px-6 border-t border-white/10 overflow-hidden">
    <div class="max-w-[1280px] mx-auto mb-6">
        <p class="rg-eyebrow">[ COMMUNITY FEEDBACK ]</p>
    </div>
    <div class="rg-marquee-wrap overflow-hidden">
        <div class="rg-marquee-track gap-5 px-4">
            @for($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                @foreach($feedbacks as $fb)
                    <div class="w-[290px] sm:w-[360px] shrink-0 rounded-2xl border border-white/10 bg-[#13132b]/85 p-5 sm:p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="font-mono text-[10px] tracking-[0.12em] uppercase text-[#f5f3ef]/60">{{ $fb->role ?? 'VERIFIED MEMBER' }}</span>
                                <span class="text-[#f5b90a] text-xs">{{ str_repeat('★', (int) ($fb->rating ?? 5)) }}</span>
                            </div>
                            <p class="font-serif italic text-base sm:text-lg text-[#f5f3ef]/90 leading-snug">“{{ $fb->message }}”</p>
                        </div>
                        <div class="mt-5 pt-3 border-t border-white/10">
                            <div class="font-mono text-[10px] text-[#fe5015] uppercase">{{ $fb->name }}</div>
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
    // Dynamic Remote Ghar AI Logo Slideshow
    (function initLogoSlideshow() {
        const titleEl = document.getElementById('rgLogoSlideTitle');
        const descEl = document.getElementById('rgLogoSlideDesc');
        const dotsWrap = document.getElementById('rgLogoDots');
        const imgEl = document.getElementById('rgLogoSlideImg');
        if (!titleEl || !descEl || !dotsWrap) return;

        const slides = [
            {
                title: "Remote Ghar AI — Structured Remote Work",
                desc: "Apply directly to projects & get instant group links."
            },
            {
                title: "Bank-to-Bank & UPI Project Payments",
                desc: "Every project payment via transparent Bank-to-Bank & UPI."
            },
            {
                title: "Get Certified & Chat Live with Team",
                desc: "Admin-approved certificates & real-time team chat support."
            }
        ];

        let idx = 0;
        setInterval(() => {
            idx = (idx + 1) % slides.length;
            if (imgEl) {
                imgEl.style.transform = 'scale(1.1) rotate(-3deg)';
                setTimeout(() => { imgEl.style.transform = 'scale(1) rotate(0deg)'; }, 350);
            }
            titleEl.textContent = slides[idx].title;
            descEl.textContent = slides[idx].desc;
            const dots = dotsWrap.querySelectorAll('span');
            dots.forEach((dot, dIdx) => {
                dot.className = dIdx === idx
                    ? 'w-3 h-1 rounded-full bg-[#fe5015] transition-all'
                    : 'w-1.5 h-1 rounded-full bg-white/30 transition-all';
            });
        }, 2800);
    })();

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

    // Interactive "The 5 method" phase selector
    function selectMethodPhase(idx) {
        const btns = document.querySelectorAll('.phase-btn');
        const cards = document.querySelectorAll('.phase-card');
        btns.forEach((btn, i) => {
            if (i === idx) {
                btn.className = 'phase-btn px-3 py-1.5 rounded-full border transition-colors bg-[#0f0f24] text-white border-[#0f0f24]';
            } else {
                btn.className = 'phase-btn px-3 py-1.5 rounded-full border transition-colors border-[#0f0f24]/15 text-[#0f0f24]/70 hover:border-[#fe5015] hover:text-[#fe5015]';
            }
        });
        cards.forEach((card, i) => {
            if (i === idx) {
                card.className = 'phase-card cursor-pointer rounded-2xl p-5 border transition-all bg-[#0f0f24] text-[#f5f3ef] border-[#0f0f24] shadow-xl';
            } else {
                card.className = 'phase-card cursor-pointer rounded-2xl p-5 border transition-all bg-[#f7f7fb] text-[#0f0f24] border-[#0f0f24]/10 hover:border-[#fe5015]/50';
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
            btn.classList.remove('bg-[#fe5015]', 'hover:bg-[#e5450e]');
            btn.classList.add('bg-emerald-700');
        } catch (e) {
            btn.disabled = false;
            btn.textContent = originalText;
        }
    }
</script>
@endpush
