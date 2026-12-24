@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $brandSubtitle = $settings['brand_subtitle'] ?? 'RemoteGhar AI • Testing Edition';
    $logoFile = $settings['logo_file'] ?? 'l.jfif';
    $logoUrl = route('media.show', ['filename' => $logoFile]) . '?v=' . (@filemtime(base_path('Img/' . $logoFile)) ?: time());
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
    $instagramHandle = ltrim($settings['instagram_handle'] ?? 'remotegharai', '@');
    $supportEmailRaw = $settings['support_email'] ?? 'mdsarfraz.remoteghar.com';
    $mailtoAddress = str_contains($supportEmailRaw, '@') ? $supportEmailRaw : 'mdsarfraz@remoteghar.com';
    $tickerText = $settings['ticker_text'] ?? 'Welcome to Test Web (RemoteGhar AI Testing Edition) • 2026 India';
    $footerText = $settings['footer_text'] ?? 'Testing Website 2026 • India';
    $testingNotice = $settings['testing_notice'] ?? 'Testing Environment • RemoteGhar AI 2026';

    $navItems = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'projects.index', 'label' => 'Projects'],
        ['route' => 'tasks.index', 'label' => 'Upcoming Tasks'],
        ['route' => 'team.index', 'label' => 'Our Team'],
        ['route' => 'support.index', 'label' => 'Queries & Feedback'],
        ['route' => 'vendor.index', 'label' => 'Apply as Vendor'],
    ];
    $notifCount = isset($notifications)
        ? ($notifications['projects']->count() + $notifications['tasks']->count() + $notifications['queries']->count())
        : 0;
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $siteName . ' — ' . $brandSubtitle)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter"', 'system-ui', '-apple-system', 'sans-serif'],
                        display: ['"Plus Jakarta Sans"', '"Inter"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html, body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
            max-width: 100%;
        }
        h1, h2, h3, h4, .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
        }
        @keyframes marquee-scroll {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marquee-scroll 38s linear infinite;
        }
        .marquee-wrap:hover .marquee-track {
            animation-play-state: paused;
        }
        @keyframes trusted-scroll {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .trusted-track {
            display: flex;
            width: max-content;
            animation: trusted-scroll 32s linear infinite;
        }
        .trusted-wrap:hover .trusted-track {
            animation-play-state: paused;
        }
        @media (prefers-reduced-motion: reduce) {
            .marquee-track, .trusted-track {
                animation: none;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAFC] text-slate-800 antialiased selection:bg-emerald-100 selection:text-emerald-900">

    {{-- Clean Editorial Announcement Strip --}}
    <div class="bg-slate-900 text-slate-200 text-xs py-2 border-b border-slate-800 overflow-hidden">
        <div class="marquee-wrap flex items-center">
            <div class="marquee-track whitespace-nowrap font-medium tracking-normal items-center">
                <span class="mx-4 inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-400 uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Live
                </span>
                <span class="mx-3 text-slate-200">{{ $tickerText }}</span>
                <span class="mx-3 text-slate-600">|</span>
                <span class="mx-3 text-amber-300 font-medium">{{ $testingNotice }}</span>
                <span class="mx-3 text-slate-600">|</span>
                <span class="mx-3 text-slate-200">{{ $tickerText }}</span>
                <span class="mx-3 text-slate-600">|</span>
                <span class="mx-3 text-amber-300 font-medium">{{ $testingNotice }}</span>
            </div>
        </div>
    </div>

    {{-- Sticky Navbar (Clean, Mobile-First, Zero Overflow) --}}
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200/90">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2 sm:gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0 shrink">
                <img src="{{ $logoUrl }}" alt="{{ $siteName }} Logo" class="h-9 w-9 sm:h-10 sm:w-10 rounded-lg object-cover border border-slate-200 shrink-0">
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <span class="font-display text-base sm:text-lg font-bold text-slate-900 tracking-tight truncate">{{ $siteName }}</span>
                        <span class="hidden sm:inline-flex px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider bg-emerald-50 text-emerald-800 rounded border border-emerald-200 shrink-0">Testing</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-500 font-medium leading-none mt-0.5 truncate">{{ $brandSubtitle }}</p>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-1 text-sm font-medium" aria-label="Primary Navigation">
                @foreach($navItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="px-3 py-2 rounded-lg transition-colors whitespace-nowrap {{ $active ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                {{-- Quick Search Trigger --}}
                <button type="button" onclick="openQuickSearch()" title="Quick Search (Ctrl+K)"
                        class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-2 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 text-xs font-medium transition-colors min-h-[38px]">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    <span class="hidden xl:inline">Search</span>
                    <kbd class="hidden xl:inline px-1.5 py-0.5 text-[10px] font-mono bg-white border border-slate-200 rounded text-slate-500">Ctrl K</kbd>
                </button>

                {{-- Live Notifications Bell --}}
                <div class="relative">
                    <button type="button" id="notifToggleBtn" onclick="toggleNotifMenu(event)" title="Latest Updates" aria-label="Latest Updates"
                            class="relative inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($notifCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">{{ $notifCount }}</span>
                        @endif
                    </button>
                    <div id="notifMenu" class="hidden fixed inset-x-3 top-[4.5rem] sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-80 bg-white rounded-xl shadow-lg border border-slate-200 p-4 z-50">
                        <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                            <span class="text-xs font-bold text-slate-900">Platform Updates</span>
                            <a href="#subscribe-box" onclick="document.getElementById('notifMenu').classList.add('hidden')" class="text-xs font-semibold text-emerald-700 hover:underline">Subscribe →</a>
                        </div>
                        <div class="mt-2.5 space-y-2 max-h-64 overflow-y-auto text-xs">
                            @if($notifCount === 0)
                                <p class="text-slate-500 py-4 text-center">No new announcements yet. Subscribe below for alerts.</p>
                            @else
                                @foreach($notifications['projects'] as $np)
                                    <a href="{{ route('projects.index') }}" class="block p-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 border border-slate-100 transition-colors">
                                        <span class="font-semibold text-slate-900 block">Project: {{ $np->title }}</span>
                                        <span class="text-[11px] text-slate-500">Deadline: {{ $np->deadline->format('d M Y') }}</span>
                                    </a>
                                @endforeach
                                @foreach($notifications['tasks'] as $nt)
                                    <a href="{{ route('tasks.index') }}" class="block p-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-100 transition-colors">
                                        <span class="font-semibold text-slate-900 block">Task: {{ $nt->title }}</span>
                                        <span class="text-[11px] text-slate-500">Status: {{ ucfirst(str_replace('_', ' ', $nt->status)) }}</span>
                                    </a>
                                @endforeach
                                @foreach($notifications['queries'] as $nq)
                                    <a href="{{ route('support.index') }}" class="block p-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-100 transition-colors">
                                        <span class="font-semibold text-slate-900 block">Query Answered</span>
                                        <span class="text-[11px] text-slate-500 truncate block">{{ $nq->question }}</span>
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                {{-- WhatsApp Help Button --}}
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName . ' (RemoteGhar AI Testing)') }}"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3.5 py-2 min-h-[40px] rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white text-xs sm:text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.328-5.141-4.531-.141-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375s.406 0 .578.016c.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.094.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
                    <span class="hidden sm:inline">Help Me</span>
                    <span class="sm:hidden">Help</span>
                </a>

                {{-- Instagram Icon (Desktop) --}}
                <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener" title="Instagram" aria-label="Instagram"
                   class="hidden md:inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition-colors">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>

                {{-- Mail Icon (Desktop) --}}
                <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Support - ' . $siteName) }}" title="Email Support" aria-label="Email Support"
                   class="hidden md:inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition-colors">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                </a>

                {{-- Mobile Hamburger --}}
                <button id="mobileMenuBtn" type="button" aria-label="Toggle Menu" aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition-colors">
                    <svg id="menuIconOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="menuIconClose" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1">
            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center justify-between px-3.5 py-2.5 min-h-[44px] rounded-lg text-sm font-medium transition-colors {{ $active ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span>{{ $item['label'] }}</span>
                    @if($active)
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    @endif
                </a>
            @endforeach
            <div class="pt-2 mt-2 border-t border-slate-100 flex flex-wrap items-center gap-2">
                <button type="button" onclick="openQuickSearch(); document.getElementById('mobileMenu').classList.add('hidden');"
                        class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg border border-slate-200 bg-slate-50 text-slate-700 text-xs font-semibold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    Quick Search
                </button>
                <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener"
                   class="min-h-[44px] inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold">
                    Instagram
                </a>
                <a href="mailto:{{ $mailtoAddress }}"
                   class="min-h-[44px] inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold">
                    Email
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Grounded 4-Column Business Footer (No Admin Link) --}}
    <footer id="subscribe-box" class="bg-slate-900 text-slate-300 border-t border-slate-800 mt-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
                {{-- Col 1: Brand & System Status --}}
                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $logoUrl }}" alt="Logo" class="w-11 h-11 rounded-lg object-cover border border-slate-700 shrink-0">
                        <div class="min-w-0">
                            <h4 class="text-white font-bold text-base truncate">{{ $siteName }}</h4>
                            <p class="text-xs text-slate-400 font-medium truncate">{{ $brandSubtitle }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                        Built for remote contributors, teams, and partners across India. Track live projects, upcoming milestones, and get verified community support.
                    </p>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-slate-800/80 border border-slate-700 text-xs font-medium text-emerald-400">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>All Systems Operational • India</span>
                    </div>
                </div>

                {{-- Col 2: Platform Sitemap --}}
                <div class="lg:col-span-2">
                    <h5 class="text-white font-semibold text-sm mb-3.5">Platform</h5>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Home Overview</a></li>
                        <li><a href="{{ route('projects.index') }}" class="hover:text-white transition-colors">Available Projects</a></li>
                        <li><a href="{{ route('tasks.index') }}" class="hover:text-white transition-colors">Upcoming Tasks</a></li>
                        <li><a href="{{ route('team.index') }}" class="hover:text-white transition-colors">Our Team &amp; Partners</a></li>
                        <li><a href="{{ route('support.index') }}" class="hover:text-white transition-colors">Queries &amp; Feedback</a></li>
                        <li><a href="{{ route('vendor.index') }}" class="hover:text-amber-300 transition-colors">Apply as Vendor</a></li>
                    </ul>
                </div>

                {{-- Col 3: Official Support Channels --}}
                <div class="lg:col-span-3">
                    <h5 class="text-white font-semibold text-sm mb-3.5">Official Support</h5>
                    <div class="space-y-2.5 text-xs sm:text-sm">
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" rel="noopener"
                           class="flex items-center gap-3 p-2.5 rounded-lg bg-slate-800/60 hover:bg-slate-800 border border-slate-800 transition-colors min-w-0">
                            <span class="w-8 h-8 rounded-md bg-[#16A34A] text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2z"/></svg>
                            </span>
                            <div class="min-w-0">
                                <span class="text-white font-semibold block text-xs">WhatsApp Help</span>
                                <span class="text-slate-400 text-xs truncate block">+91 {{ $whatsappNum }}</span>
                            </div>
                        </a>
                        <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener"
                           class="flex items-center gap-3 p-2.5 rounded-lg bg-slate-800/60 hover:bg-slate-800 border border-slate-800 transition-colors min-w-0">
                            <span class="w-8 h-8 rounded-md bg-slate-700 text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z"/></svg>
                            </span>
                            <div class="min-w-0">
                                <span class="text-white font-semibold block text-xs">Instagram</span>
                                <span class="text-slate-400 text-xs truncate block">{{ '@' . $instagramHandle }}</span>
                            </div>
                        </a>
                        <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Support - ' . $siteName) }}"
                           class="flex items-center gap-3 p-2.5 rounded-lg bg-slate-800/60 hover:bg-slate-800 border border-slate-800 transition-colors min-w-0">
                            <span class="w-8 h-8 rounded-md bg-slate-700 text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                            </span>
                            <div class="min-w-0">
                                <span class="text-white font-semibold block text-xs">Support Mail</span>
                                <span class="text-slate-400 text-xs truncate block">{{ $supportEmailRaw }}</span>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- Col 4: Subscribe for Upcoming Updates --}}
                <div class="lg:col-span-3">
                    <h5 class="text-white font-semibold text-sm mb-2">Subscribe for Updates</h5>
                    <p class="text-xs text-slate-400 mb-3 leading-relaxed">Get alerts for new projects and upcoming tasks via Email &amp; Mobile.</p>
                    @if(session('subscribe_success'))
                        <div class="mb-3 p-2.5 rounded-lg bg-emerald-950 border border-emerald-700 text-emerald-200 text-xs font-medium">
                            {{ session('subscribe_success') }}
                        </div>
                    @endif
                    <form action="{{ route('subscribe.store') }}" method="POST" class="space-y-2.5">
                        @csrf
                        <input type="email" name="email" required placeholder="Your Email Address *"
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg bg-slate-800 border border-slate-700 text-white text-base sm:text-xs placeholder-slate-400 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none">
                        <input type="text" name="mobile" required placeholder="Mobile / WhatsApp Number *"
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg bg-slate-800 border border-slate-700 text-white text-base sm:text-xs placeholder-slate-400 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none">
                        <button type="submit" class="w-full py-2.5 min-h-[44px] rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm sm:text-xs transition-colors">
                            Subscribe for Updates
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-slate-400">
                <p class="font-medium text-slate-300">{{ $footerText }}</p>
                <div class="flex flex-wrap items-center gap-3">
                    <span>{{ $siteName }} • RemoteGhar AI</span>
                    <span class="px-2.5 py-1 rounded bg-slate-800 border border-slate-700 text-slate-300 font-medium">India (EN / HI / GU)</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Global Quick Search Modal (Ctrl+K) --}}
    <div id="quickSearchModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 flex items-start justify-center pt-16 sm:pt-20 p-3 sm:p-4">
        <div class="bg-white rounded-xl max-w-lg w-full shadow-xl border border-slate-200 overflow-hidden">
            <div class="p-3.5 sm:p-4 border-b border-slate-100 flex items-center gap-3">
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                <input id="quickSearchInput" type="text" placeholder="Jump to Projects, Tasks, Team, Support, Vendor..." class="flex-1 min-w-0 text-base sm:text-sm text-slate-900 focus:outline-none">
                <button type="button" onclick="closeQuickSearch()" class="px-2 py-1 rounded text-xs font-semibold text-slate-500 hover:bg-slate-100">ESC</button>
            </div>
            <div class="p-2.5 space-y-1 text-sm max-h-[65vh] overflow-y-auto" id="quickSearchList">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="qs-item flex items-center justify-between px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-slate-50 font-medium text-slate-700" data-label="{{ strtolower($item['label']) }}">
                        <span>{{ $item['label'] }}</span>
                        <span class="text-xs text-emerald-700 font-semibold">Open →</span>
                    </a>
                @endforeach
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" class="qs-item flex items-center justify-between px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-emerald-50 font-medium text-emerald-800" data-label="whatsapp help support">
                    <span class="truncate pr-2">WhatsApp Support (+91 {{ $whatsappNum }})</span>
                    <span class="text-xs font-semibold shrink-0">Chat →</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Floating WhatsApp Quick-Help Widget --}}
    <div class="fixed bottom-4 right-4 z-40">
        <div id="waWidgetMenu" class="hidden mb-2.5 w-64 max-w-[calc(100vw-2rem)] bg-white rounded-xl shadow-lg border border-slate-200 p-3.5">
            <p class="text-xs font-bold text-slate-900 mb-2">Quick WhatsApp Help</p>
            <div class="space-y-1.5 text-xs">
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help regarding a Project on ' . $siteName) }}" target="_blank" rel="noopener" class="block px-3 py-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 font-medium text-slate-800 border border-slate-100">1. Project Help</a>
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need general support from ' . $siteName) }}" target="_blank" rel="noopener" class="block px-3 py-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 font-medium text-slate-800 border border-slate-100">2. General Support</a>
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help with Vendor Application on ' . $siteName) }}" target="_blank" rel="noopener" class="block px-3 py-2.5 rounded-lg bg-slate-50 hover:bg-emerald-50 font-medium text-slate-800 border border-slate-100">3. Vendor Inquiry</a>
            </div>
        </div>
        <button type="button" id="waWidgetBtn" onclick="toggleWaWidget(event)"
                class="inline-flex items-center gap-2 px-4 py-2.5 min-h-[44px] rounded-full bg-[#16A34A] hover:bg-[#15803D] text-white shadow-md font-semibold text-xs transition-colors">
            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2z"/></svg>
            <span>Need Help?</span>
        </button>
    </div>

    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuIconOpen = document.getElementById('menuIconOpen');
        const menuIconClose = document.getElementById('menuIconClose');

        mobileMenuBtn?.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
            menuIconOpen?.classList.toggle('hidden', !isHidden);
            menuIconClose?.classList.toggle('hidden', isHidden);
        });

        function toggleNotifMenu(e) {
            e.stopPropagation();
            document.getElementById('notifMenu').classList.toggle('hidden');
            document.getElementById('waWidgetMenu').classList.add('hidden');
        }

        function toggleWaWidget(e) {
            e.stopPropagation();
            document.getElementById('waWidgetMenu').classList.toggle('hidden');
            document.getElementById('notifMenu').classList.add('hidden');
        }

        document.addEventListener('click', (e) => {
            const notif = document.getElementById('notifMenu');
            const notifBtn = document.getElementById('notifToggleBtn');
            if (notif && !notif.contains(e.target) && !notifBtn?.contains(e.target)) {
                notif.classList.add('hidden');
            }
            const wa = document.getElementById('waWidgetMenu');
            const waBtn = document.getElementById('waWidgetBtn');
            if (wa && !wa.contains(e.target) && !waBtn?.contains(e.target)) {
                wa.classList.add('hidden');
            }
        });

        function openQuickSearch() {
            document.getElementById('quickSearchModal').classList.remove('hidden');
            setTimeout(() => document.getElementById('quickSearchInput').focus(), 50);
        }
        function closeQuickSearch() {
            document.getElementById('quickSearchModal').classList.add('hidden');
        }
        document.getElementById('quickSearchModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'quickSearchModal') closeQuickSearch();
        });
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); openQuickSearch(); }
            if (e.key === 'Escape') { closeQuickSearch(); }
        });
        document.getElementById('quickSearchInput')?.addEventListener('input', function() {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('.qs-item').forEach(el => {
                el.classList.toggle('hidden', q !== '' && !el.dataset.label.includes(q));
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
