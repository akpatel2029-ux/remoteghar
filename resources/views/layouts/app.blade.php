@php
    $siteName = $settings['site_name'] ?? 'Remote Ghar AI';
    $logoFile = basename($settings['logo_file'] ?? 'Logo.jfif');
    $logoUrl = is_file(public_path('img/' . $logoFile)) ? asset('img/' . $logoFile) : route('media.show', ['filename' => $logoFile]);
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
    $instagramHandle = ltrim($settings['instagram_handle'] ?? 'remotegharai', '@');
    $supportEmail = $settings['support_email'] ?? 'mdsarfraz@remoteghar.com';
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1f3a">
    <meta name="description" content="@yield('meta_description', 'Remote Ghar AI — AI Data Collection, Data Annotation, RLHF, AI Model Training & Evaluation across 22+ Indian languages.')">
    <title>@yield('title', 'Remote Ghar AI — Global AI Workforce & Data Services Platform')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        rg: {
                            bg: '#0b1f3a',
                            surface: '#12304d',
                            card: '#102a43',
                            ink: '#ffffff',
                            accent: '#0ea5e9',
                            accentSoft: '#7dd3fc',
                            navy: '#1464b4',
                            gold: '#f5b90a',
                        }
                    },
                    fontFamily: {
                        mono: ['"JetBrains Mono"', 'monospace'],
                        sans: ['"Instrument Sans"', '"Noto Sans Devanagari"', 'sans-serif'],
                        serif: ['"Instrument Serif"', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --rg-bg: #0b1f3a;
            --rg-fg: #ffffff;
            --rg-fg-muted: rgba(255, 255, 255, 0.58);
            --rg-accent: #0ea5e9;
            --rg-accent-soft: #7dd3fc;
            --rg-gold: #f5b90a;
            --rg-border: rgba(255, 255, 255, 0.10);
            --rg-border-strong: rgba(255, 255, 255, 0.18);
        }

        html, body {
            background-color: var(--rg-bg);
            color: var(--rg-fg);
            font-family: 'Instrument Sans', 'Noto Sans Devanagari', -apple-system, BlinkMacSystemFont, sans-serif;
            overflow-x: clip;
            max-width: 100%;
        }

        .rg-dotfield {
            background-color: #0b1f3a;
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .rg-display-xl {
            font-family: 'JetBrains Mono', monospace;
            font-size: clamp(2.35rem, 6.2vw, 5.25rem);
            line-height: 1.02;
            letter-spacing: -0.04em;
            font-weight: 800;
        }

        .rg-display-l {
            font-family: 'JetBrains Mono', monospace;
            font-size: clamp(2rem, 5.2vw, 4.4rem);
            line-height: 1.05;
            letter-spacing: -0.035em;
            font-weight: 800;
        }

        .rg-display-m {
            font-family: 'JetBrains Mono', monospace;
            font-size: clamp(1.6rem, 3.3vw, 2.5rem);
            line-height: 1.12;
            letter-spacing: -0.025em;
            font-weight: 700;
        }

        .rg-eyebrow {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
        }

        .rg-pill-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 9999px;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            transition: all 0.22s ease;
        }

        @keyframes rg-marquee-left {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .rg-marquee-track {
            display: flex;
            width: max-content;
            animation: rg-marquee-left 22s linear infinite;
        }
        .rg-marquee-fast {
            animation-duration: 12s !important;
        }
        .rg-marquee-wrap:hover .rg-marquee-track {
            animation-play-state: paused;
        }

        @keyframes rg-pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }
        .rg-live-dot {
            animation: rg-pulse-dot 1.8s ease-in-out infinite;
        }

        @keyframes rg-line-stream {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }
        .rg-flow-line {
            height: 2px;
            background: linear-gradient(90deg, rgba(255,255,255,0.06) 0%, #38bdf8 35%, #ffffff 50%, #0ea5e9 65%, rgba(255,255,255,0.06) 100%);
            background-size: 200% 100%;
            animation: rg-line-stream 3.6s linear infinite;
        }
        .rg-flow-line-light {
            height: 2px;
            background: linear-gradient(90deg, rgba(11,31,58,0.08) 0%, #0ea5e9 35%, #1464b4 50%, #38bdf8 65%, rgba(11,31,58,0.08) 100%);
            background-size: 200% 100%;
            animation: rg-line-stream 3.6s linear infinite;
        }

        .rg-header-pill {
            background: rgba(11, 31, 58, 0.88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.35);
        }

        @media (prefers-reduced-motion: reduce) {
            .rg-marquee-track { animation: none; }
        }
    </style>
    @include('partials.theme-head')
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col rg-dotfield text-[#ffffff] antialiased selection:bg-[#0ea5e9]/30 selection:text-white">

    {{-- Floating Pill Header (NO top advancing progress line) --}}
    <header class="fixed inset-x-0 top-0 z-50 px-2.5 pt-3 sm:px-5 sm:pt-4 pointer-events-none">
        <div class="max-w-[1280px] mx-auto pointer-events-auto">
            <div class="rg-header-pill rounded-full px-3 sm:px-5 h-[62px] sm:h-[68px] flex items-center justify-between gap-2">
                {{-- Brand Logo + Name --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <img src="{{ $logoUrl }}" alt="{{ $siteName }} Logo"
                         class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl object-cover border border-[#0ea5e9]/50 shadow-md shadow-[#0ea5e9]/20 shrink-0">
                    <div class="leading-none">
                        <div class="font-mono font-bold text-sm sm:text-base tracking-tight">
                            <span class="text-[#ffffff]">Remote Ghar</span> <span class="text-[#0ea5e9]">AI</span>
                        </div>
                        <div class="flex items-center gap-1 mt-1" aria-hidden="true">
                            <span class="w-1 h-1 rounded-full bg-[#ffffff]/80"></span>
                            <span class="w-1 h-1 rounded-full bg-[#ffffff]/80"></span>
                            <span class="w-1 h-1 rounded-full bg-[#ffffff]/80"></span>
                            <span class="w-1 h-1 rounded-full bg-[#ffffff]/80"></span>
                            <span class="w-1 h-1 rounded-full bg-[#0ea5e9]"></span>
                        </div>
                    </div>
                </a>

                {{-- Center Desktop Monospace Navigation --}}
                <nav class="hidden lg:flex items-center gap-5 xl:gap-6 font-mono text-[11px] tracking-[0.12em] uppercase" aria-label="Main Navigation">
                    <a href="{{ route('projects.index') }}" class="py-2 text-[#ffffff]/85 hover:text-white transition-colors {{ request()->routeIs('projects.*') ? 'text-[#0ea5e9]' : '' }}">PROJECTS</a>
                    <a href="{{ route('team') }}" class="py-2 text-[#ffffff]/85 hover:text-white transition-colors {{ request()->routeIs('team') ? 'text-[#0ea5e9]' : '' }}">YOUR TEAM</a>
                    <a href="{{ route('certification') }}" class="py-2 text-[#ffffff]/85 hover:text-white transition-colors {{ request()->routeIs('certification') ? 'text-[#0ea5e9]' : '' }}">GET CERTIFICATE</a>
                    <a href="{{ route('vendor') }}" class="py-2 text-[#ffffff]/85 hover:text-white transition-colors {{ request()->routeIs('vendor') ? 'text-[#0ea5e9]' : '' }}">APPLY AS VENDOR</a>
                    <a href="{{ route('live-chat') }}" class="py-2 text-[#0ea5e9] hover:text-white transition-colors {{ request()->routeIs('live-chat') ? 'underline' : '' }}">LIVE CHAT</a>
                    <a href="{{ route('about') }}" class="py-2 text-[#ffffff]/85 hover:text-white transition-colors {{ request()->routeIs('about') ? 'text-[#0ea5e9]' : '' }}">ABOUT US</a>
                    <a href="{{ route('contact') }}" class="py-2 text-[#ffffff]/85 hover:text-white transition-colors {{ request()->routeIs('contact') ? 'text-[#0ea5e9]' : '' }}">CONTACT US</a>
                </nav>

                {{-- Right Actions: Search + Dark Mode + Login/Dashboard/Logout + 3-Line Menubar --}}
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="openRgSearch()" aria-label="Search site"
                            class="hidden sm:inline-flex items-center justify-center w-9 h-9 rounded-full text-[#ffffff]/75 hover:text-white hover:bg-white/10 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    </button>

                    <button type="button" onclick="toggleRgTheme()" aria-label="Toggle Dark Mode" aria-pressed="false" title="Switch to Dark Mode"
                            class="rg-theme-toggle-btn inline-flex items-center justify-center w-9 h-9 rounded-full border border-white/20 text-[#ffffff]/85 hover:text-white hover:bg-white/10 transition-colors">
                        <svg data-rg-theme-icon="moon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        </svg>
                        <svg data-rg-theme-icon="sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05L5.636 5.636m12.728 0l-1.414 1.414M7.05 16.95l-1.414 1.414M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>

                    @auth
                        @php
                            $dashRoute = Auth::user()->is_admin
                                ? route('admin.index')
                                : (Auth::user()->role === 'hr'
                                    ? route('hr.index')
                                    : (Auth::user()->role === 'vendor' ? route('vendor.panel') : route('trainer.dashboard')));
                        @endphp
                        <a href="{{ $dashRoute }}"
                           class="rg-pill-btn px-3.5 sm:px-4 h-9 text-xs border border-[#0ea5e9]/60 bg-[#0ea5e9]/15 text-white hover:bg-[#0ea5e9]">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                            @csrf
                            <button type="submit" class="rg-pill-btn px-3.5 h-9 text-xs border border-white/20 text-[#ffffff]/85 hover:border-[#0ea5e9] hover:text-white">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="rg-pill-btn px-3.5 sm:px-5 h-9 text-xs border border-white/25 text-[#ffffff] hover:border-white/50 hover:bg-white/5">
                            Login
                        </a>
                    @endauth

                    <button id="rgMobileToggle" type="button" aria-label="Toggle Menu" aria-expanded="false"
                            class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-white/20 text-[#ffffff] hover:bg-white/10">
                        <svg id="rgIconOpen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                        <svg id="rgIconClose" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- 3-Line Menubar Drawer (Exact Requested Options) --}}
            <div id="rgMobileDrawer" class="hidden mt-2 ml-auto max-w-sm rounded-3xl bg-[#0e2540]/95 backdrop-blur-xl border border-white/15 p-4 shadow-2xl max-h-[80vh] overflow-y-auto">
                <div class="grid grid-cols-1 gap-1 font-mono text-xs uppercase tracking-wider">
                    <a href="{{ route('projects.index') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#ffffff] flex items-center justify-between">
                        <span>Projects</span>
                        <span class="text-[#0ea5e9]">→</span>
                    </a>
                    <a href="{{ route('services.index') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#ffffff] flex items-center justify-between">
                        <span>Services</span>
                        <span class="text-[#ffffff]/40">→</span>
                    </a>
                    <a href="{{ route('how-it-works') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#ffffff] flex items-center justify-between">
                        <span>How It Works</span>
                        <span class="text-[#ffffff]/40">→</span>
                    </a>
                    <a href="{{ route('careers') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#ffffff] flex items-center justify-between">
                        <span>Careers</span>
                        <span class="text-[#ffffff]/40">→</span>
                    </a>
                    <a href="{{ route('certification') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#ffffff] flex items-center justify-between">
                        <span>Get Certificate</span>
                        <span class="text-[#ffffff]/40">→</span>
                    </a>
                    <a href="{{ route('team') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#ffffff] flex items-center justify-between">
                        <span>Your Team</span>
                        <span class="text-[#ffffff]/40">→</span>
                    </a>
                    <a href="{{ route('vendor') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#ffffff] flex items-center justify-between">
                        <span>Apply as Vendor / Panel</span>
                        <span class="text-[#ffffff]/40">→</span>
                    </a>
                    <a href="{{ route('live-chat') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#0ea5e9] font-semibold flex items-center justify-between">
                        <span>Live Chat with Team</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-400 rg-live-dot"></span>
                    </a>
                    <a href="{{ route('about') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#ffffff] flex items-center justify-between">
                        <span>About Us</span>
                        <span class="text-[#ffffff]/40">→</span>
                    </a>
                    <a href="{{ route('faq') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#ffffff] flex items-center justify-between">
                        <span>FAQ</span>
                        <span class="text-[#ffffff]/40">→</span>
                    </a>
                    <a href="{{ route('contact') }}" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#ffffff] flex items-center justify-between">
                        <span>Contact Us</span>
                        <span class="text-[#ffffff]/40">→</span>
                    </a>
                </div>
                <div class="mt-3 pt-3 border-t border-white/10 flex items-center justify-between gap-2">
                    <span class="font-mono text-[11px] uppercase tracking-wider text-white/60">Appearance</span>
                    <button type="button" onclick="toggleRgTheme()" aria-pressed="false"
                            class="rg-theme-toggle-btn inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-white/20 text-white/85 font-mono text-[11px] hover:bg-white/10 transition-colors">
                        <svg data-rg-theme-icon="moon" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        </svg>
                        <svg data-rg-theme-icon="sun" class="w-3.5 h-3.5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05L5.636 5.636m12.728 0l-1.414 1.414M7.05 16.95l-1.414 1.414M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span data-rg-theme-label>Navy Mode</span>
                    </button>
                </div>
                <div class="mt-3 pt-3 border-t border-white/10 flex flex-wrap gap-2">
                    @auth
                        <a href="{{ $dashRoute ?? route('trainer.dashboard') }}" class="flex-1 text-center py-2.5 rounded-full bg-[#0ea5e9] text-white font-mono text-xs font-semibold">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full py-2.5 rounded-full border border-white/25 text-white font-mono text-xs font-semibold hover:bg-white/10">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-full border border-white/20 text-white font-mono text-xs">Login</a>
                        <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-full bg-[#0ea5e9] text-white font-mono text-xs font-semibold">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Search Overlay --}}
    <div id="rgSearchModal" class="hidden fixed inset-0 z-[70] bg-black/70 backdrop-blur-sm px-4 pt-24">
        <div class="max-w-lg mx-auto rounded-2xl bg-[#102a43] border border-white/15 p-4 shadow-2xl">
            <div class="flex items-center gap-2 border-b border-white/10 pb-3">
                <svg class="w-4 h-4 text-[#0ea5e9] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                <input id="rgSearchInput" type="text" placeholder="Search services, RLHF, trainers, projects..." class="w-full bg-transparent text-sm text-white placeholder-[#ffffff]/45 focus:outline-none">
                <button type="button" onclick="closeRgSearch()" class="font-mono text-xs text-[#ffffff]/60 hover:text-white px-2 py-1">ESC</button>
            </div>
            <div id="rgSearchResults" class="mt-3 space-y-1 max-h-64 overflow-y-auto text-xs"></div>
        </div>
    </div>

    {{-- Flash Toast Banner --}}
    @if(session('success') || session('error') || $errors->any())
        <div class="fixed bottom-4 right-4 z-[60] max-w-sm w-[calc(100%-2rem)]">
            @if(session('success'))
                <div class="rounded-2xl bg-[#102a43] border border-emerald-500/40 px-4 py-3 text-xs text-emerald-200 shadow-2xl">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-2xl bg-[#102a43] border border-[#0ea5e9]/60 px-4 py-3 text-xs text-[#7dd3fc] shadow-2xl">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="rounded-2xl bg-[#102a43] border border-[#0ea5e9]/60 px-4 py-3 text-xs text-[#7dd3fc] shadow-2xl">
                    {{ $errors->first() }}
                </div>
            @endif
        </div>
    @endif

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    {{-- Footer: Build With Us CTA + Sitemap --}}
    <footer class="bg-[#0b1f3a] rg-dotfield border-t border-white/10 pt-20 pb-10 relative overflow-hidden">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 relative z-10">
            {{-- Top CTA Band --}}
            <div class="relative py-10 sm:py-16 border-b border-white/10">
                <canvas id="footerSphereCanvas" class="hidden sm:block absolute right-0 top-1/2 -translate-y-1/2 w-[360px] h-[360px] opacity-65 pointer-events-none"></canvas>
                <div class="max-w-3xl relative z-10">
                    <p class="rg-eyebrow mb-4">[ BUILD WITH US ]</p>
                    <h2 class="rg-display-l text-[#ffffff]">
                        Power your AI with <span class="text-[#0ea5e9]">verified human intelligence.</span>
                    </h2>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('projects.index') }}" class="rg-pill-btn px-6 py-3 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-[#ffffff]">
                            Explore Projects →
                        </a>
                        <a href="{{ route('live-chat') }}" class="rg-pill-btn px-6 py-3 text-xs border border-white/25 text-[#ffffff] hover:bg-white/5">
                            Live Chat with Team
                        </a>
                    </div>
                </div>
            </div>

            {{-- [ FOLLOW ] Social Pills --}}
            <div class="py-8 border-b border-white/10">
                <p class="rg-eyebrow mb-4">[ FOLLOW ]</p>
                <div class="flex flex-wrap gap-2.5 font-mono text-xs">
                    <a href="https://wa.me/{{ $waPrefix }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#0ea5e9]/60 text-[#ffffff]/85 hover:text-white transition-colors">whatsapp</a>
                    <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#0ea5e9]/60 text-[#ffffff]/85 hover:text-white transition-colors">instagram</a>
                    <a href="mailto:{{ $supportEmail }}" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#0ea5e9]/60 text-[#ffffff]/85 hover:text-white transition-colors">email</a>
                </div>
            </div>

            {{-- 3-Column Sitemap (Matched to remoteghar.com EXPLORE / GET STARTED / LEGAL) --}}
            <div class="py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 border-b border-white/10 text-xs">
                <div>
                    <p class="font-mono text-[11px] tracking-[0.12em] uppercase text-[#ffffff]/50 mb-4">EXPLORE</p>
                    <div class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-[#ffffff]/85">
                        <a href="{{ route('home') }}" class="hover:text-[#0ea5e9]">Home</a>
                        <a href="{{ route('projects.index') }}" class="hover:text-[#0ea5e9]">Projects</a>
                        <a href="{{ route('services.index') }}" class="hover:text-[#0ea5e9]">Services</a>
                        <a href="{{ route('how-it-works') }}" class="hover:text-[#0ea5e9]">How it works</a>
                        <a href="{{ route('careers') }}" class="hover:text-[#0ea5e9]">Careers</a>
                        <a href="{{ route('about') }}" class="hover:text-[#0ea5e9]">About</a>
                        <a href="{{ route('faq') }}" class="hover:text-[#0ea5e9]">FAQ</a>
                        <a href="{{ route('team') }}" class="hover:text-[#0ea5e9]">Team</a>
                        <a href="{{ route('contact') }}" class="hover:text-[#0ea5e9]">Contact</a>
                        <a href="{{ route('live-chat') }}" class="text-[#0ea5e9] font-mono">Live Chat →</a>
                    </div>
                </div>
                <div>
                    <p class="font-mono text-[11px] tracking-[0.12em] uppercase text-[#ffffff]/50 mb-4">GET STARTED</p>
                    <div class="grid grid-cols-1 gap-y-2.5 text-[#ffffff]/85">
                        <a href="{{ route('register') }}" class="hover:text-[#0ea5e9]">Create Candidate Account</a>
                        <a href="{{ route('projects.index') }}" class="hover:text-[#0ea5e9]">All Live Projects</a>
                        <a href="mailto:info@remoteghar.com" class="hover:text-[#0ea5e9] font-mono">info@remoteghar.com</a>
                        <div class="pt-2 flex flex-wrap gap-3 text-[11px] font-mono text-white/60">
                            <a href="{{ route('vendor.panel') }}" class="hover:text-[#0ea5e9]">Vendor Panel</a>
                            <span>·</span>
                            <a href="{{ route('hr.index') }}" class="hover:text-[#0ea5e9]">HR Panel</a>
                            <span>·</span>
                            <a href="{{ route('admin.index') }}" class="hover:text-[#0ea5e9]">Admin Portal</a>
                        </div>
                    </div>
                </div>
                <div>
                    <p class="font-mono text-[11px] tracking-[0.12em] uppercase text-[#ffffff]/50 mb-4">LEGAL</p>
                    <div class="grid grid-cols-1 gap-y-2.5 text-[#ffffff]/85">
                        <a href="{{ route('privacy') }}" class="hover:text-[#0ea5e9]">Privacy Policy</a>
                        <a href="{{ route('terms') }}" class="hover:text-[#0ea5e9]">Terms &amp; Conditions</a>
                        <a href="{{ route('certification') }}" class="hover:text-[#0ea5e9]">Get Certificate</a>
                        <a href="{{ route('login') }}" class="hover:text-[#0ea5e9]">Candidate Login</a>
                    </div>
                </div>
            </div>

            {{-- Bottom Utility & Legal Bar --}}
            <div class="pt-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 text-[11px] font-mono text-[#ffffff]/60">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-white/15 bg-white/[0.03]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#0ea5e9] rg-live-dot"></span>
                        <span>INDIA · HQ · <span id="rgLiveClock">--:--</span> IST</span>
                    </span>
                    <button type="button" onclick="toggleRgTheme()" aria-pressed="false"
                            class="rg-theme-toggle-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-white/15 bg-white/[0.03] text-white/80 hover:text-white hover:border-[#0ea5e9]/60 transition-colors">
                        <svg data-rg-theme-icon="moon" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        </svg>
                        <svg data-rg-theme-icon="sun" class="w-3.5 h-3.5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05L5.636 5.636m12.728 0l-1.414 1.414M7.05 16.95l-1.414 1.414M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span data-rg-theme-label>Navy Mode</span>
                    </button>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="uppercase tracking-wider mr-1">LANGUAGES</span>
                    <span class="px-2 py-0.5 rounded border border-white/15 text-white/80">22+ INDIC</span>
                    <span class="px-2 py-0.5 rounded border border-white/15 text-white/80">4-LAYER QA</span>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-white/5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-[11px] font-mono text-[#ffffff]/45">
                <div>{{ $settings['footer_text'] ?? '© ' . date('Y') . ' Remote Ghar AI · INDIA' }}</div>
                <div class="flex flex-wrap gap-5">
                    <a href="{{ route('privacy') }}" class="hover:text-white">PRIVACY POLICY</a>
                    <a href="{{ route('terms') }}" class="hover:text-white">TERMS AND CONDITIONS</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Drawer Toggle
        const mobileBtn = document.getElementById('rgMobileToggle');
        const mobileDrawer = document.getElementById('rgMobileDrawer');
        const iconOpen = document.getElementById('rgIconOpen');
        const iconClose = document.getElementById('rgIconClose');
        if (mobileBtn && mobileDrawer) {
            mobileBtn.addEventListener('click', () => {
                const isHidden = mobileDrawer.classList.toggle('hidden');
                mobileBtn.setAttribute('aria-expanded', String(!isHidden));
                iconOpen.classList.toggle('hidden', !isHidden);
                iconClose.classList.toggle('hidden', isHidden);
            });
        }

        // Live IST Clock
        function updateIstClock() {
            const el = document.getElementById('rgLiveClock');
            if (!el) return;
            const now = new Date();
            el.textContent = now.toLocaleTimeString('en-IN', {
                timeZone: 'Asia/Kolkata',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            });
        }
        updateIstClock();
        setInterval(updateIstClock, 30000);

        // Quick Search Modal
        const searchModal = document.getElementById('rgSearchModal');
        const searchInput = document.getElementById('rgSearchInput');
        const searchResults = document.getElementById('rgSearchResults');

        function openRgSearch() {
            searchModal.classList.remove('hidden');
            searchInput.focus();
            runRgSearch('');
        }
        function closeRgSearch() {
            searchModal.classList.add('hidden');
        }
        async function runRgSearch(q) {
            try {
                const res = await fetch(`{{ route('api.search') }}?q=${encodeURIComponent(q)}`);
                const data = await res.json();
                searchResults.innerHTML = (data.results || []).map(r => `
                    <a href="${r.url}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-white/5 text-white">
                        <span>${r.title}</span>
                        <span class="font-mono text-[10px] text-[#0ea5e9]">${r.tag}</span>
                    </a>
                `).join('') || '<div class="px-3 py-4 text-center text-[#ffffff]/50">No matching pages found.</div>';
            } catch (e) {}
        }
        if (searchInput) {
            searchInput.addEventListener('input', (e) => runRgSearch(e.target.value));
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && searchModal && !searchModal.classList.contains('hidden')) closeRgSearch();
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                openRgSearch();
            }
        });
        if (searchModal) {
            searchModal.addEventListener('click', (e) => {
                if (e.target === searchModal) closeRgSearch();
            });
        }

        // Footer 3D Dot Sphere
        (function initFooterSphere() {
            const canvas = document.getElementById('footerSphereCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            const w = canvas.width = 360;
            const h = canvas.height = 360;
            const pts = [];
            for (let i = 0; i < 240; i++) {
                const phi = Math.acos(1 - 2 * (i + 0.5) / 240);
                const theta = Math.PI * (1 + Math.sqrt(5)) * i;
                pts.push({
                    x: Math.sin(phi) * Math.cos(theta),
                    y: Math.sin(phi) * Math.sin(theta),
                    z: Math.cos(phi),
                    accent: i % 9 === 0
                });
            }
            let angle = 0;
            function draw() {
                ctx.clearRect(0, 0, w, h);
                angle += 0.004;
                const cos = Math.cos(angle), sin = Math.sin(angle);
                for (const p of pts) {
                    const rx = p.x * cos - p.z * sin;
                    const rz = p.x * sin + p.z * cos;
                    const scale = (rz + 1.8) / 2.8;
                    const sx = w / 2 + rx * 130;
                    const sy = h / 2 + p.y * 130;
                    ctx.beginPath();
                    ctx.arc(sx, sy, p.accent ? 2.1 * scale : 1.3 * scale, 0, Math.PI * 2);
                    ctx.fillStyle = p.accent ? `rgba(14, 165, 233, ${0.4 + scale * 0.5})` : `rgba(255, 255, 255, ${0.15 + scale * 0.45})`;
                    ctx.fill();
                }
                requestAnimationFrame(draw);
            }
            draw();
        })();
    </script>
    @include('partials.ai-chatbot')
    @include('partials.theme-script')
    @stack('scripts')
</body>
</html>
