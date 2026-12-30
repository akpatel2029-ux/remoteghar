@php
    $siteName = $settings['site_name'] ?? 'Remote Ghar AI';
    $logoFile = basename($settings['logo_file'] ?? 'Logo.jfif');
    $logoUrl = is_file(public_path('img/' . $logoFile)) ? asset('img/' . $logoFile) : route('media.show', ['filename' => $logoFile]);
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1f3a">
    <title>@yield('title', 'Workspace — Remote Ghar AI')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
                        sans: ['"Instrument Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --rg-bg: #0b1f3a;
            --rg-fg: #ffffff;
            --rg-accent: #0ea5e9;
        }
        html, body {
            background-color: var(--rg-bg);
            color: var(--rg-fg);
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            overflow-x: clip;
            max-width: 100%;
        }
        .rg-dotfield {
            background-color: #0b1f3a;
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .rg-display-m {
            font-family: 'JetBrains Mono', monospace;
            font-size: clamp(1.45rem, 3vw, 2.2rem);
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
        @keyframes rg-pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }
        .rg-live-dot {
            animation: rg-pulse-dot 1.8s ease-in-out infinite;
        }
    </style>
    @include('partials.theme-head')
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col rg-dotfield text-[#ffffff] antialiased selection:bg-[#0ea5e9]/30 selection:text-white">

    {{-- Minimal Dedicated Panel Top Bar (No Public Website Nav/Links) --}}
    <header class="sticky top-0 z-40 border-b border-white/10 bg-[#0b1f3a]/90 backdrop-blur-xl">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <img src="{{ $logoUrl }}" alt="{{ $siteName }} Logo"
                     class="w-8 h-8 rounded-lg object-cover border border-[#0ea5e9]/50 shrink-0">
                <div class="font-mono font-bold text-sm tracking-tight text-white">
                    Remote Ghar <span class="text-[#0ea5e9]">AI</span>
                </div>
                <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-mono uppercase tracking-wider bg-[#0ea5e9]/15 border border-[#0ea5e9]/40 text-[#7dd3fc]">
                    @yield('panel_badge', 'WORKSPACE')
                </span>
            </div>
            <div class="flex items-center gap-2.5 font-mono text-[11px] text-white/60">
                <button type="button" onclick="toggleRgTheme()" aria-label="Toggle Dark Mode" aria-pressed="false" title="Switch to Dark Mode"
                        class="rg-theme-toggle-btn inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border border-white/20 text-white/80 hover:text-white hover:bg-white/10 transition-colors">
                    <svg data-rg-theme-icon="moon" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                    </svg>
                    <svg data-rg-theme-icon="sun" class="w-3.5 h-3.5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05L5.636 5.636m12.728 0l-1.414 1.414M7.05 16.95l-1.414 1.414M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span class="hidden sm:inline" data-rg-theme-label>Navy Mode</span>
                </button>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 rg-live-dot"></span>
                <span>IST <span id="rgPanelClock">--:--</span></span>
            </div>
        </div>
    </header>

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

    {{-- Minimal Panel Footer (No Public Sitemap / User Links) --}}
    <footer class="border-t border-white/10 bg-[#0b1f3a]/80 py-4 px-4 sm:px-6">
        <div class="max-w-[1320px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] font-mono text-white/45">
            <span>{{ $siteName }} · @yield('panel_footer', 'Private Operations Panel')</span>
            <span>© {{ date('Y') }} Remote Ghar AI · Secure Session</span>
        </div>
    </footer>

    <script>
        (function () {
            const el = document.getElementById('rgPanelClock');
            if (!el) return;
            function tick() {
                el.textContent = new Date().toLocaleTimeString('en-IN', {
                    timeZone: 'Asia/Kolkata',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                });
            }
            tick();
            setInterval(tick, 30000);
        })();
    </script>
    @include('partials.theme-script')
    @stack('scripts')
</body>
</html>
