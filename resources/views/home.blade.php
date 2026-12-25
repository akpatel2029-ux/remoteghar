@extends('layouts.app')

@section('title', ($settings['site_name'] ?? 'Remote Ghar AI') . ' — The Human Layer Behind AI')

@section('content')
@php
    $logoUrl = route('media.show', ['filename' => basename($settings['logo_file'] ?? 'Logo.jfif')]);
@endphp
{{-- 1. HERO SECTION --}}
<section class="pt-28 sm:pt-36 pb-14 sm:pb-20 px-4 sm:px-6 overflow-hidden">
    <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
        {{-- Left Copy Column --}}
        <div class="lg:col-span-7 min-w-0 order-2 lg:order-1">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/15 bg-white/[0.03] font-mono text-[10px] sm:text-[11px] tracking-[0.12em] uppercase text-[#f5f3ef]/80 mb-6">
                <span class="w-2 h-2 rounded-full bg-[#fe5015] rg-live-dot shrink-0"></span>
                <span>BASED IN INDIA · REMOTE GHAR AI</span>
            </div>

            <h1 class="rg-display-xl text-[#f5f3ef] break-words">
                The human<br>
                layer.<br>
                <span class="text-[#fe5015]">Behind AI.</span>
            </h1>

            <p class="mt-6 font-mono text-sm sm:text-[15px] text-[#f5f3ef]/75 max-w-xl leading-relaxed min-h-[3.5rem]">
                RLHF, data collection, annotation &amp; evaluation in 22+ Indian languages.
                <span id="rgTypewriter" class="text-white font-semibold"></span><span class="text-[#fe5015] animate-pulse">|</span>
            </p>

            {{-- Remote Ghar AI Real Logo Slideshow --}}
            <div class="mt-6 rounded-2xl border border-white/15 bg-[#13132b]/90 p-3.5 sm:p-4 max-w-xl">
                <div class="flex items-center gap-4">
                    <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden border border-[#fe5015]/50 shrink-0 shadow-lg shadow-[#fe5015]/20 bg-[#0f0f24]">
                        <img src="{{ $logoUrl }}" alt="Remote Ghar AI Logo" class="rg-logo-slide w-full h-full object-cover transition-all duration-700">
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#fe5015]">REMOTE GHAR AI · OFFICIAL</span>
                            <div class="flex items-center gap-1" id="rgLogoDots">
                                <span class="w-2 h-1 rounded-full bg-[#fe5015] transition-all"></span>
                                <span class="w-1.5 h-1 rounded-full bg-white/30 transition-all"></span>
                                <span class="w-1.5 h-1 rounded-full bg-white/30 transition-all"></span>
                            </div>
                        </div>
                        <h2 id="rgLogoSlideTitle" class="mt-1 font-mono font-bold text-sm sm:text-base text-white truncate">Remote Ghar AI — India's Human Layer</h2>
                        <p id="rgLogoSlideDesc" class="mt-0.5 text-xs text-[#f5f3ef]/70 truncate">Verified projects, native languages &amp; direct team support.</p>
                    </div>
                </div>
            </div>

            <div class="mt-7 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <a href="{{ route('projects.index') }}" class="rg-pill-btn px-6 py-3.5 text-xs sm:text-sm bg-[#fe5015] hover:bg-[#e5450e] text-[#f5f3ef] shadow-lg shadow-[#fe5015]/25">
                    Explore Projects →
                </a>
                <a href="{{ route('live-chat') }}" class="rg-pill-btn px-6 py-3.5 text-xs sm:text-sm border border-white/25 hover:border-white/50 hover:bg-white/5 text-[#f5f3ef]">
                    Live Chat with Team
                </a>
            </div>
        </div>

        {{-- Right 3D Dot-Matrix Globe Column (INDIA) --}}
        <div class="lg:col-span-5 flex flex-col items-center justify-center order-1 lg:order-2">
            <div class="relative w-full max-w-[340px] sm:max-w-[420px] aspect-square flex items-center justify-center">
                <canvas id="heroGlobeCanvas" class="w-full h-full"></canvas>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#13132b]/90 border border-white/15 font-mono text-[10px] tracking-[0.12em] uppercase text-[#f5f3ef]/80 whitespace-nowrap">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 rg-live-dot"></span>
                    <span>ONLINE · INDIA</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. SCRIPT & METRICS BAR + DUAL MARQUEE + TORN-EDGE TRANSITION --}}
<section class="pt-6 pb-0 overflow-hidden">
    {{-- Metrics Bar Flanked by Indic Scripts --}}
    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 mb-10">
        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-5 text-xs">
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
    </div>

    {{-- Real Database Feedbacks Marquee (only shows if Admin/users have approved feedbacks) --}}
    @if($feedbacks->isNotEmpty())
        <div class="rg-marquee-wrap overflow-hidden pb-16">
            <div class="rg-marquee-track gap-5 px-4">
                @for($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                    @foreach($feedbacks as $fb)
                        <div class="w-[290px] sm:w-[360px] shrink-0 rounded-2xl border border-white/10 bg-[#13132b]/85 p-5 sm:p-6 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="font-mono text-[10px] tracking-[0.12em] uppercase text-[#f5f3ef]/60">{{ $fb->role ?? 'VERIFIED MEMBER' }}</span>
                                    <span class="text-[#f5b90a] text-xs">{{ str_repeat('★', (int) ($fb->rating ?? 5)) }}</span>
                                </div>
                                <p class="font-serif italic text-base sm:text-lg text-[#f5f3ef]/90 leading-snug">
                                    “{{ $fb->message }}”
                                </p>
                            </div>
                            <div class="mt-5 pt-3 border-t border-white/10">
                                <div class="font-mono text-[10px] text-[#fe5015] uppercase">{{ $fb->name }}</div>
                            </div>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>
    @else
        <div class="pb-12"></div>
    @endif

    {{-- Organic Torn-Edge SVG Transition to White #method Section --}}
    <div class="w-full overflow-hidden leading-none">
        <svg viewBox="0 0 1440 90" preserveAspectRatio="none" class="w-full h-12 sm:h-20 block fill-white">
            <path d="M0,38 C120,76 240,12 360,44 C480,76 600,18 720,42 C840,66 960,14 1080,46 C1200,78 1320,22 1440,40 L1440,90 L0,90 Z"></path>
        </svg>
    </div>
</section>

{{-- 3. THE 5 METHOD (CRISP WHITE CONTRAST SECTION) --}}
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

        {{-- 5 Phase Cards Grid (Interactive Focus + Full Responsive Stack) --}}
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

{{-- 4. PIPELINE DIAGRAM ([ How we train AI ]) --}}
<section class="py-16 sm:py-24 px-4 sm:px-6">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ How we train AI ]</p>
        <h2 class="rg-display-m text-[#f5f3ef] max-w-3xl">
            From a voice in a village to a model that understands it.
        </h2>

        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach([
                ['step' => '01', 'label' => 'COLLECT', 'sub' => 'Speech, video & regional prompts across India'],
                ['step' => '02', 'label' => 'ANNOTATE', 'sub' => 'Bounding boxes, NER, transcripts & RLHF'],
                ['step' => '03', 'label' => 'VERIFY', 'sub' => '4-layer QA & 0.80+ inter-annotator kappa'],
                ['step' => '04', 'label' => 'TRAIN', 'sub' => 'SFT & preference alignment datasets'],
                ['step' => '05', 'label' => 'MODEL', 'sub' => 'Evaluated, red-teamed & production ready'],
            ] as $node)
                <div class="relative rounded-2xl border border-white/10 bg-[#13132b]/90 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-6">
                        <span class="font-mono text-xs text-[#fe5015] font-bold">{{ $node['step'] }}</span>
                        <span class="w-2 h-2 rounded-full bg-[#fe5015]/70"></span>
                    </div>
                    <div>
                        <h3 class="font-mono font-bold text-base text-white tracking-wide">{{ $node['label'] }}</h3>
                        <p class="mt-1.5 text-xs text-[#f5f3ef]/65 leading-relaxed">{{ $node['sub'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('contact') }}" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#fe5015] text-white hover:bg-[#e5450e]">See how a pilot works →</a>
            <a href="{{ route('services.index') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/20 text-[#f5f3ef] hover:bg-white/5">All services</a>
        </div>
    </div>
</section>

{{-- 5. LIVE COLLECTION PROGRAMMES --}}
<section class="py-16 sm:py-20 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <p class="rg-eyebrow mb-3">[ Live collection programmes ]</p>
                <h2 class="rg-display-m text-[#f5f3ef]">What we're collecting right now.</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/20 hover:border-[#fe5015] text-white self-start md:self-auto">
                Run a collection with us →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @forelse($liveProjects as $proj)
                <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6 hover:border-[#fe5015]/50 transition-colors flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span class="font-mono text-[10px] uppercase tracking-wider px-2.5 py-1 rounded-full bg-[#fe5015]/15 text-[#fe5015] border border-[#fe5015]/30">
                                {{ $proj->status === 'upcoming' ? 'Upcoming' : ($proj->status === 'completed' ? 'Completed' : 'Ongoing') }}
                            </span>
                            <span class="font-mono text-[11px] text-[#f5f3ef]/75">Language: <strong class="text-white">{{ $proj->language }}</strong></span>
                        </div>
                        <h3 class="font-mono font-bold text-lg text-white">{{ $proj->title }}</h3>
                        <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/65 leading-relaxed">{{ $proj->description }}</p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
                        <span class="text-[#f5f3ef]/75">Ends: <strong class="text-white">{{ optional($proj->end_date)->format('d M Y') }}</strong></span>
                        <a href="{{ route('projects.index') }}" class="text-[#fe5015] hover:underline">Apply This Project →</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-white/10 bg-[#13132b]/60 p-8 text-center text-sm text-[#f5f3ef]/60">
                    No projects published yet. Projects added by Admin will appear here automatically.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 6. 4-LAYER QUALITY ASSURANCE ([ Quality ]) --}}
<section class="py-16 sm:py-24 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ Quality ]</p>
        <h2 class="rg-display-m text-[#f5f3ef] mb-10">Four layers. One quality bar.</h2>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Left Sticky Task Simulator --}}
            <div class="lg:col-span-5 lg:sticky lg:top-28 rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <div class="flex items-center justify-between font-mono text-[11px] text-[#f5f3ef]/60 pb-4 border-b border-white/10">
                    <span>TASK · hi-rlhf · #4821</span>
                    <span class="text-[#fe5015]">HINDI · QA LIVE</span>
                </div>
                <p class="mt-4 text-xs text-[#f5f3ef]/80 leading-relaxed font-mono">
                    "Evaluate two Hindi assistant responses for natural idiom, factual accuracy, and zero translationese."
                </p>
                <div class="mt-5 space-y-2.5 font-mono text-xs" id="qaSimSteps">
                    <div class="flex items-center justify-between px-3 py-2 rounded-lg bg-white/5 border border-white/10">
                        <span>01 System Auto-Check</span>
                        <span class="text-emerald-400">PASS</span>
                    </div>
                    <div class="flex items-center justify-between px-3 py-2 rounded-lg bg-white/5 border border-white/10">
                        <span>02 AI Cross-Check</span>
                        <span class="text-emerald-400">0.91 CONF</span>
                    </div>
                    <div class="flex items-center justify-between px-3 py-2 rounded-lg bg-white/5 border border-white/10">
                        <span>03 Native Peer Review</span>
                        <span class="text-emerald-400">AGREED</span>
                    </div>
                    <div class="flex items-center justify-between px-3 py-2 rounded-lg bg-[#fe5015]/15 border border-[#fe5015]/40">
                        <span>04 Expert Linguist</span>
                        <span class="text-[#fe5015]">VERIFIED</span>
                    </div>
                </div>
            </div>

            {{-- Right 4 Stacked QA Layer Cards --}}
            <div class="lg:col-span-7 space-y-4">
                @foreach([
                    ['num' => '01', 'title' => 'Auto QA', 'desc' => 'Deterministic checks for schema validity, audio SNR thresholds, duration bounds, and PII redaction before human review.'],
                    ['num' => '02', 'title' => 'AI Cross-Check', 'desc' => 'Automated consensus scoring flags low-confidence labels, missing timestamps, or rubric drift for immediate re-routing.'],
                    ['num' => '03', 'title' => 'Peer Review', 'desc' => 'Independent native-speaker annotators cross-verify samples to enforce inter-annotator agreement (kappa >= 0.80).'],
                    ['num' => '04', 'title' => 'Expert Human Sign-Off', 'desc' => 'Senior domain linguists and QA leads audit edge cases and sign off every delivery batch.'],
                ] as $layer)
                    <div class="rounded-2xl border border-white/10 bg-[#13132b]/80 p-6">
                        <div class="font-mono text-xs text-[#fe5015] mb-2">LAYER {{ $layer['num'] }}</div>
                        <h3 class="font-mono font-bold text-lg text-white">{{ $layer['title'] }}</h3>
                        <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/65 leading-relaxed">{{ $layer['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 7. ANIMATED KPI COMPARISON BAR --}}
<section class="py-14 sm:py-20 px-4 sm:px-6 border-t border-white/10 bg-[#111129]/60">
    <div class="max-w-[1280px] mx-auto">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
            <div class="p-5 rounded-2xl border border-white/10 bg-[#0f0f24]/80">
                <div class="font-mono text-2xl sm:text-4xl font-extrabold text-[#fe5015]">95%+</div>
                <div class="mt-1 font-mono text-[11px] uppercase tracking-wider text-[#f5f3ef]/70">Accuracy</div>
            </div>
            <div class="p-5 rounded-2xl border border-white/10 bg-[#0f0f24]/80">
                <div class="font-mono text-2xl sm:text-4xl font-extrabold text-white">0.80+</div>
                <div class="mt-1 font-mono text-[11px] uppercase tracking-wider text-[#f5f3ef]/70">IAA Kappa</div>
            </div>
            <div class="p-5 rounded-2xl border border-white/10 bg-[#0f0f24]/80">
                <div class="font-mono text-2xl sm:text-4xl font-extrabold text-white">98%</div>
                <div class="mt-1 font-mono text-[11px] uppercase tracking-wider text-[#f5f3ef]/70">On-Time Delivery</div>
            </div>
            <div class="p-5 rounded-2xl border border-white/10 bg-[#0f0f24]/80">
                <div class="font-mono text-2xl sm:text-4xl font-extrabold text-white">&lt;5%</div>
                <div class="mt-1 font-mono text-[11px] uppercase tracking-wider text-[#f5f3ef]/70">Rework Rate</div>
            </div>
        </div>
        <p class="mt-10 text-center font-serif italic text-2xl sm:text-3xl text-[#f5f3ef]/90">
            “ AI assists. Humans decide. ”
        </p>
    </div>
</section>

{{-- 8. INTERACTIVE GAP AUDIT ([ THE AUDIT ]) --}}
<section class="py-16 sm:py-24 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-3xl mx-auto text-center">
        <p class="rg-eyebrow mb-3">[ THE AUDIT ]</p>
        <h2 class="rg-display-m text-[#f5f3ef]">What's holding your model back?</h2>

        <div class="mt-5 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/15 bg-white/[0.03] font-mono text-[11px] text-[#f5f3ef]/80">
            <span class="w-2 h-2 rounded-full bg-[#fe5015] rg-live-dot"></span>
            <span>LIVE · <strong id="gapAuditCount">{{ $stats['gap_audits'] }}</strong> · gaps diagnosed</span>
        </div>

        <form id="gapAuditForm" class="mt-8 flex flex-col sm:flex-row gap-2.5">
            <input id="gapAuditInput" type="text" required minlength="5"
                   placeholder="e.g. my ASR fails on Indian accents..."
                   class="flex-1 px-5 py-3.5 rounded-full bg-[#13132b] border border-white/20 text-sm text-white placeholder-[#f5f3ef]/45 focus:outline-none focus:border-[#fe5015]">
            <button type="submit" class="rg-pill-btn px-7 py-3.5 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-white shrink-0">
                Diagnose →
            </button>
        </form>

        <div class="mt-5 flex flex-wrap items-center justify-center gap-2 text-[11px] font-mono">
            <button type="button" onclick="fillGapPrompt('my ASR fails on Indian accents')" class="px-3.5 py-1.5 rounded-full border border-white/15 hover:border-[#fe5015] text-[#f5f3ef]/75 hover:text-white transition-colors">
                my ASR fails on Indian accents ↗
            </button>
            <button type="button" onclick="fillGapPrompt('my Hindi model sounds like a translation')" class="px-3.5 py-1.5 rounded-full border border-white/15 hover:border-[#fe5015] text-[#f5f3ef]/75 hover:text-white transition-colors">
                my Hindi model sounds like a translation ↗
            </button>
            <button type="button" onclick="fillGapPrompt('my vision model misses Indian traffic edge cases')" class="px-3.5 py-1.5 rounded-full border border-white/15 hover:border-[#fe5015] text-[#f5f3ef]/75 hover:text-white transition-colors">
                my vision model misses Indian traffic ↗
            </button>
        </div>

        <div id="gapAuditResult" class="hidden mt-6 text-left rounded-2xl border border-[#fe5015]/40 bg-[#13132b] p-5">
            <div class="font-mono text-[11px] uppercase tracking-wider text-[#fe5015]" id="gapAuditService"></div>
            <p class="mt-2 text-sm text-[#f5f3ef]/85 leading-relaxed" id="gapAuditDiagnosis"></p>
            <a href="{{ route('contact') }}" class="mt-3 inline-flex font-mono text-xs text-white underline hover:text-[#fe5015]">Request a 5-day pilot for this →</a>
        </div>
    </div>
</section>

{{-- 9. CURVED TICKER & TALK TO US --}}
<section class="py-12 border-t border-white/10 overflow-hidden">
    <div class="rg-marquee-wrap overflow-hidden py-4 border-y border-white/10 bg-white/[0.02]">
        <div class="rg-marquee-track gap-8 font-mono text-xs tracking-[0.18em] uppercase text-[#f5f3ef]/50">
            @for($i = 0; $i < 6; $i++)
                <span>YOUR DATASET DOESN'T HAVE TO BE THE BIGGEST · IT HAS TO BE THE CLEANEST · REMOTE GHAR AI LLP ·</span>
            @endfor
        </div>
    </div>

    <div class="max-w-[1280px] mx-auto px-4 sm:px-6 pt-14 grid grid-cols-1 md:grid-cols-2 gap-5">
        <a href="{{ route('contact') }}" class="rounded-2xl border border-white/15 bg-[#13132b]/90 hover:border-[#fe5015] p-7 transition-colors">
            <p class="font-mono text-[11px] uppercase tracking-wider text-[#fe5015]">FOR AI TEAMS</p>
            <h3 class="mt-2 font-mono font-bold text-xl text-white">Start a 5-Day Free Pilot →</h3>
            <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/65">Test 100 real tasks with full 4-layer QA reporting before scaling.</p>
        </a>
        <a href="{{ route('register') }}" class="rounded-2xl border border-white/15 bg-[#13132b]/90 hover:border-[#fe5015] p-7 transition-colors">
            <p class="font-mono text-[11px] uppercase tracking-wider text-[#fe5015]">FOR CONTRIBUTORS</p>
            <h3 class="mt-2 font-mono font-bold text-xl text-white">Register as an AI Trainer →</h3>
            <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/65">Get certified in your native language and earn verified payouts via UPI, IMPS, or NEFT.</p>
        </a>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Remote Ghar AI Logo Slideshow
    (function initLogoSlideshow() {
        const titleEl = document.getElementById('rgLogoSlideTitle');
        const descEl = document.getElementById('rgLogoSlideDesc');
        const dotsWrap = document.getElementById('rgLogoDots');
        const imgEl = document.querySelector('.rg-logo-slide');
        if (!titleEl || !descEl || !dotsWrap) return;

        const slides = [
            {
                title: "Remote Ghar AI — India's Human Layer",
                desc: "Verified projects, native languages & direct team support."
            },
            {
                title: "Live Projects & Group Onboarding",
                desc: "Apply to active or upcoming projects and join the group link."
            },
            {
                title: "Certified Trainers & Verified Vendors",
                desc: "Get certified, collaborate with Your Team & grow with us."
            }
        ];

        let idx = 0;
        setInterval(() => {
            idx = (idx + 1) % slides.length;
            if (imgEl) {
                imgEl.style.transform = 'scale(1.06)';
                setTimeout(() => { imgEl.style.transform = 'scale(1)'; }, 300);
            }
            titleEl.textContent = slides[idx].title;
            descEl.textContent = slides[idx].desc;
            const dots = dotsWrap.querySelectorAll('span');
            dots.forEach((dot, dIdx) => {
                dot.className = dIdx === idx
                    ? 'w-3 h-1 rounded-full bg-[#fe5015] transition-all'
                    : 'w-1.5 h-1 rounded-full bg-white/30 transition-all';
            });
        }, 3200);
    })();

    // Typewriter Subtitle
    (function initTypewriter() {
        const el = document.getElementById('rgTypewriter');
        if (!el) return;
        const phrases = [
            'Built for Hindi, Tamil, Bengali & Hinglish.',
            '4-layer human verification with 0.80+ kappa.',
            'Verified Indian AI trainers working remotely.'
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

    // Hero 3D Dot-Matrix Globe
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
                    ? `rgba(254, 80, 21, ${0.35 + depth * 0.65})`
                    : `rgba(245, 243, 239, ${0.12 + depth * 0.55})`;
                ctx.fill();
            }
            requestAnimationFrame(render);
        }
        render();
    })();

    // Method Phase Switcher
    function selectMethodPhase(idx) {
        document.querySelectorAll('.phase-btn').forEach((btn, i) => {
            if (i === idx) {
                btn.classList.add('bg-[#0f0f24]', 'text-white', 'border-[#0f0f24]');
                btn.classList.remove('border-[#0f0f24]/15', 'text-[#0f0f24]/70');
            } else {
                btn.classList.remove('bg-[#0f0f24]', 'text-white', 'border-[#0f0f24]');
                btn.classList.add('border-[#0f0f24]/15', 'text-[#0f0f24]/70');
            }
        });
        document.querySelectorAll('.phase-card').forEach((card, i) => {
            if (i === idx) {
                card.classList.add('bg-[#0f0f24]', 'text-[#f5f3ef]', 'border-[#0f0f24]', 'shadow-xl');
                card.classList.remove('bg-[#f7f7fb]', 'text-[#0f0f24]', 'border-[#0f0f24]/10');
            } else {
                card.classList.remove('bg-[#0f0f24]', 'text-[#f5f3ef]', 'border-[#0f0f24]', 'shadow-xl');
                card.classList.add('bg-[#f7f7fb]', 'text-[#0f0f24]', 'border-[#0f0f24]/10');
            }
        });
    }

    // Gap Audit Live Submission
    function fillGapPrompt(text) {
        document.getElementById('gapAuditInput').value = text;
        document.getElementById('gapAuditForm').dispatchEvent(new Event('submit'));
    }

    document.getElementById('gapAuditForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const input = document.getElementById('gapAuditInput');
        const prompt = input.value.trim();
        if (prompt.length < 5) return;

        try {
            const res = await fetch(`{{ route('gap-audit.store') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ prompt })
            });
            const data = await res.json();
            if (data.ok) {
                document.getElementById('gapAuditCount').textContent = data.total_audits;
                document.getElementById('gapAuditService').textContent = 'RECOMMENDED · ' + data.audit.recommended_service;
                document.getElementById('gapAuditDiagnosis').textContent = data.audit.diagnosis;
                document.getElementById('gapAuditResult').classList.remove('hidden');
            }
        } catch (err) {}
    });
</script>
@endpush
