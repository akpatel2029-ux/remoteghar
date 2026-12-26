@extends('layouts.app')

@section('title', ($settings['site_name'] ?? 'Remote Ghar AI') . ' — Projects & Operations')

@push('styles')
<style>
    @keyframes rg-logo-float {
        0%, 100% { transform: translateY(0px) scale(1) rotate(0deg); }
        50% { transform: translateY(-6px) scale(1.04) rotate(1.5deg); }
    }
    @keyframes rg-brand-shimmer {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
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
</style>
@endpush

@section('content')
@php
    $logoFile = basename($settings['logo_file'] ?? 'Logo.jfif');
    $logoUrl = is_file(public_path('img/' . $logoFile)) ? asset('img/' . $logoFile) : route('media.show', ['filename' => $logoFile]);
@endphp

{{-- 1. HERO + ANIMATED REMOTE GHAR AI LOGO SLIDESHOW + INDIA GLOBE --}}
<section class="pt-28 sm:pt-32 pb-10 px-4 sm:px-6 overflow-hidden">
    <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 min-w-0 order-2 lg:order-1">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/15 bg-white/[0.03] font-mono text-[10px] sm:text-[11px] tracking-[0.12em] uppercase text-[#f5f3ef]/80 mb-5">
                <span class="w-2 h-2 rounded-full bg-[#fe5015] rg-live-dot shrink-0"></span>
                <span>BASED IN INDIA · REMOTE GHAR AI</span>
            </div>

            <h1 class="rg-display-xl break-words">
                <span class="rg-brand-unique">Remote Ghar AI</span><br>
                <span class="text-[#f5f3ef] text-3xl sm:text-5xl">Live Projects.</span>
            </h1>

            <p class="mt-4 font-mono text-xs sm:text-sm text-[#f5f3ef]/80 max-w-xl leading-relaxed">
                Every project payment via <strong class="text-[#fe5015]">Bank-to-Bank &amp; UPI</strong>.
                <span id="rgTypewriter" class="text-white font-semibold block mt-1"></span>
            </p>

            {{-- Dynamic Sliding Remote Ghar AI Logo Showcase --}}
            <div class="mt-6 rounded-2xl border border-[#fe5015]/35 bg-[#13132b]/95 p-4 max-w-xl shadow-xl shadow-[#fe5015]/10">
                <div class="flex items-center gap-4">
                    <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-2xl overflow-hidden border-2 border-[#fe5015] shrink-0 bg-[#0f0f24] rg-logo-animate">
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
                        <h2 id="rgLogoSlideTitle" class="mt-1 font-mono font-bold text-sm sm:text-base text-white truncate transition-opacity duration-500">
                            Remote Ghar AI — Structured Remote Work
                        </h2>
                        <p id="rgLogoSlideDesc" class="mt-0.5 text-xs text-[#f5f3ef]/70 truncate transition-opacity duration-500">
                            Apply directly to projects &amp; get instant group links.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="#projects-home" class="rg-pill-btn px-6 py-3 text-xs sm:text-sm bg-[#fe5015] hover:bg-[#e5450e] text-white shadow-lg shadow-[#fe5015]/25">
                    Browse Projects ↓
                </a>
                <a href="{{ route('live-chat') }}" class="rg-pill-btn px-6 py-3 text-xs sm:text-sm border border-white/25 hover:border-[#fe5015] text-[#f5f3ef]">
                    💬 Live Chat with Team
                </a>
            </div>
        </div>

        {{-- Right 3D Dot-Matrix Globe Column (INDIA) --}}
        <div class="lg:col-span-5 flex flex-col items-center justify-center order-1 lg:order-2">
            <div class="relative w-full max-w-[300px] sm:max-w-[380px] aspect-square flex items-center justify-center">
                <canvas id="heroGlobeCanvas" class="w-full h-full"></canvas>
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#13132b]/90 border border-white/15 font-mono text-[10px] tracking-[0.12em] uppercase text-[#f5f3ef]/80 whitespace-nowrap">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 rg-live-dot"></span>
                    <span>ONLINE · INDIA</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. PRIMARY PROJECTS HOME SECTION (ALWAYS SHOWN FIRST) --}}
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

{{-- 3. REAL DATABASE FEEDBACKS (ONLY IF APPROVED IN DB) --}}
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
                    ? `rgba(254, 80, 21, ${0.35 + depth * 0.65})`
                    : `rgba(245, 243, 239, ${0.12 + depth * 0.55})`;
                ctx.fill();
            }
            requestAnimationFrame(render);
        }
        render();
    })();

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
