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
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="@yield('meta_description', $siteName . ' — ' . $brandSubtitle . '. Track live remote projects, upcoming tasks, deadlines, and community support across India.')">
    <meta name="theme-color" content="#047857">
    <meta property="og:title" content="@yield('title', $siteName . ' — ' . $brandSubtitle)">
    <meta property="og:description" content="@yield('meta_description', 'Track live projects, upcoming tasks, deadlines, and direct WhatsApp community support.')">
    <meta property="og:type" content="website">
    <link rel="icon" href="{{ $logoUrl }}">
    <title>@yield('title', $siteName . ' — ' . $brandSubtitle)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow-x: clip;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @keyframes trusted-scroll {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .trusted-track {
            display: flex;
            width: max-content;
            will-change: transform;
            animation: trusted-scroll 34s linear infinite;
        }
        .trusted-wrap:hover .trusted-track {
            animation-play-state: paused;
        }
        @media (max-width: 640px) {
            .trusted-track {
                animation: none;
                width: auto;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .trusted-track { animation: none; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#FAFAFA] text-zinc-900 antialiased selection:bg-emerald-100 selection:text-emerald-900">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:px-3 focus:py-2 focus:bg-zinc-900 focus:text-white focus:rounded-md focus:text-xs focus:font-semibold">Skip to main content</a>

    {{-- Clean Top Notice Bar (Static, No Marquee Glitch) --}}
    <div class="bg-zinc-900 text-zinc-200 text-xs py-2 px-3 sm:px-6 text-center border-b border-zinc-800">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-x-3 gap-y-1">
            <span class="truncate max-w-full">{{ $tickerText }}</span>
            <span class="hidden sm:inline text-zinc-600">•</span>
            <span class="hidden sm:inline text-emerald-400 font-medium">{{ $testingNotice }}</span>
        </div>
    </div>

    {{-- Sticky Header (Works cleanly with overflow-x: clip) --}}
    <header class="sticky top-0 z-40 bg-white border-b border-zinc-200">
        <div class="max-w-6xl mx-auto px-3 sm:px-6 h-14 sm:h-16 flex items-center justify-between gap-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0 shrink">
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="h-8 w-8 sm:h-9 sm:w-9 rounded-md object-cover border border-zinc-200 shrink-0">
                <div class="min-w-0">
                    <span class="text-sm sm:text-base font-bold text-zinc-900 tracking-tight block truncate">{{ $siteName }}</span>
                    <span class="hidden sm:block text-[11px] text-zinc-500 leading-none mt-0.5 truncate">{{ $brandSubtitle }}</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-1 text-[13px] font-medium" aria-label="Primary Navigation">
                @foreach($navItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="px-3 py-1.5 rounded-md transition-colors whitespace-nowrap {{ $active ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-1.5 shrink-0">
                {{-- Quick Search --}}
                <button type="button" onclick="openQuickSearch()" title="Search (Ctrl+K)" aria-label="Search"
                        class="hidden sm:inline-flex items-center justify-center w-9 h-9 rounded-md border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                </button>

                {{-- Notifications Bell --}}
                <div class="relative">
                    <button type="button" id="notifToggleBtn" onclick="toggleNotifMenu(event)" title="Updates" aria-label="Updates"
                            class="relative inline-flex items-center justify-center w-9 h-9 rounded-md border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($notifCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[16px] h-4 px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">{{ $notifCount }}</span>
                        @endif
                    </button>
                    <div id="notifMenu" class="hidden fixed inset-x-3 top-16 sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-80 bg-white rounded-lg shadow-lg border border-zinc-200 p-3.5 z-50">
                        <div class="flex items-center justify-between pb-2 border-b border-zinc-100">
                            <span class="text-xs font-semibold text-zinc-900">Recent Updates</span>
                            <a href="#subscribe-box" onclick="document.getElementById('notifMenu').classList.add('hidden')" class="text-xs font-medium text-emerald-700 hover:underline">Subscribe</a>
                        </div>
                        <div class="mt-2 space-y-1.5 max-h-60 overflow-y-auto text-xs">
                            @if($notifCount === 0)
                                <p class="text-zinc-500 py-3 text-center">No new updates yet.</p>
                            @else
                                @foreach($notifications['projects'] as $np)
                                    <a href="{{ route('projects.index') }}" class="block p-2 rounded-md hover:bg-zinc-50 border border-zinc-100">
                                        <span class="font-medium text-zinc-900 block">Project: {{ $np->title }}</span>
                                        <span class="text-[11px] text-zinc-500">Deadline: {{ $np->deadline->format('d M Y') }}</span>
                                    </a>
                                @endforeach
                                @foreach($notifications['tasks'] as $nt)
                                    <a href="{{ route('tasks.index') }}" class="block p-2 rounded-md hover:bg-zinc-50 border border-zinc-100">
                                        <span class="font-medium text-zinc-900 block">Task: {{ $nt->title }}</span>
                                        <span class="text-[11px] text-zinc-500">Status: {{ ucfirst(str_replace('_', ' ', $nt->status)) }}</span>
                                    </a>
                                @endforeach
                                @foreach($notifications['queries'] as $nq)
                                    <a href="{{ route('support.index') }}" class="block p-2 rounded-md hover:bg-zinc-50 border border-zinc-100">
                                        <span class="font-medium text-zinc-900 block">Query Answered</span>
                                        <span class="text-[11px] text-zinc-500 truncate block">{{ $nq->question }}</span>
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                {{-- WhatsApp Help Button --}}
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName . ' (RemoteGhar AI Testing)') }}"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3 h-9 rounded-md bg-[#16A34A] hover:bg-[#15803D] text-white text-xs font-semibold transition-colors">
                    <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.328-5.141-4.531-.141-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375s.406 0 .578.016c.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.094.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
                    <span class="hidden sm:inline">Help Me</span>
                    <span class="sm:hidden">Help</span>
                </a>

                {{-- Mobile Menu Toggle --}}
                <button id="mobileMenuBtn" type="button" aria-label="Menu" aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-md border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700">
                    <svg id="menuIconOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="menuIconClose" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Clean Mobile Drawer --}}
        <div id="mobileMenu" class="hidden lg:hidden border-t border-zinc-200 bg-white px-3 py-3 space-y-1 max-h-[80vh] overflow-y-auto">
            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center justify-between px-3 py-2.5 min-h-[44px] rounded-md text-sm font-medium {{ $active ? 'bg-zinc-900 text-white' : 'text-zinc-700 hover:bg-zinc-100' }}">
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
            <div class="pt-2.5 mt-2 border-t border-zinc-100 grid grid-cols-3 gap-2">
                <button type="button" onclick="openQuickSearch(); toggleMobileMenu(false);"
                        class="min-h-[42px] inline-flex items-center justify-center px-2 py-2 rounded-md border border-zinc-200 bg-zinc-50 text-zinc-700 text-xs font-medium">
                    Search
                </button>
                <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener"
                   class="min-h-[42px] inline-flex items-center justify-center px-2 py-2 rounded-md border border-zinc-200 text-zinc-700 text-xs font-medium">
                    Instagram
                </a>
                <a href="mailto:{{ $mailtoAddress }}"
                   class="min-h-[42px] inline-flex items-center justify-center px-2 py-2 rounded-md border border-zinc-200 text-zinc-700 text-xs font-medium">
                    Email
                </a>
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    {{-- Clean Business Footer --}}
    <footer id="subscribe-box" class="bg-zinc-900 text-zinc-300 border-t border-zinc-800 mt-12 pb-16 sm:pb-0">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-4 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ $logoUrl }}" alt="Logo" class="w-10 h-10 rounded-md object-cover border border-zinc-700 shrink-0">
                        <div class="min-w-0">
                            <h4 class="text-white font-bold text-base truncate">{{ $siteName }}</h4>
                            <p class="text-xs text-zinc-400 truncate">{{ $brandSubtitle }}</p>
                        </div>
                    </div>
                    <p class="text-xs sm:text-sm text-zinc-400 leading-relaxed max-w-sm">
                        Built for remote contributors, teams, and partners across India. Track projects, upcoming tasks, and reach our support team directly.
                    </p>
                </div>

                <div class="lg:col-span-2">
                    <h5 class="text-white font-semibold text-sm mb-3">Pages</h5>
                    <ul class="space-y-2 text-xs sm:text-sm text-zinc-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                        <li><a href="{{ route('projects.index') }}" class="hover:text-white">Available Projects</a></li>
                        <li><a href="{{ route('tasks.index') }}" class="hover:text-white">Upcoming Tasks</a></li>
                        <li><a href="{{ route('team.index') }}" class="hover:text-white">Our Team</a></li>
                        <li><a href="{{ route('support.index') }}" class="hover:text-white">Queries &amp; Feedback</a></li>
                        <li><a href="{{ route('vendor.index') }}" class="hover:text-amber-300">Apply as Vendor</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-3">
                    <h5 class="text-white font-semibold text-sm mb-3">Contact</h5>
                    <ul class="space-y-2.5 text-xs sm:text-sm text-zinc-400">
                        <li>
                            <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" rel="noopener" class="hover:text-white flex items-center gap-2">
                                <span class="text-emerald-400 font-medium">WhatsApp:</span>
                                <span>+91 {{ $whatsappNum }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener" class="hover:text-white flex items-center gap-2">
                                <span class="text-zinc-300 font-medium">Instagram:</span>
                                <span class="truncate">{{ '@' . $instagramHandle }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Support - ' . $siteName) }}" class="hover:text-white flex items-center gap-2 min-w-0">
                                <span class="text-zinc-300 font-medium shrink-0">Email:</span>
                                <span class="truncate">{{ $supportEmailRaw }}</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-3">
                    <h5 class="text-white font-semibold text-sm mb-2">Subscribe for Updates</h5>
                    <p class="text-xs text-zinc-400 mb-3">Get project &amp; task alerts via Email and WhatsApp.</p>
                    @if(session('subscribe_success'))
                        <div class="mb-3 p-2.5 rounded-md bg-emerald-950 border border-emerald-700 text-emerald-200 text-xs">
                            {{ session('subscribe_success') }}
                        </div>
                    @endif
                    <form action="{{ route('subscribe.store') }}" method="POST" class="space-y-2">
                        @csrf
                        <input type="email" name="email" required placeholder="Your Email Address *"
                               class="w-full px-3 py-2.5 min-h-[44px] rounded-md bg-zinc-800 border border-zinc-700 text-white text-base sm:text-xs placeholder-zinc-400 focus:ring-1 focus:ring-emerald-500 focus:outline-none">
                        <input type="text" name="mobile" required placeholder="Mobile / WhatsApp Number *"
                               class="w-full px-3 py-2.5 min-h-[44px] rounded-md bg-zinc-800 border border-zinc-700 text-white text-base sm:text-xs placeholder-zinc-400 focus:ring-1 focus:ring-emerald-500 focus:outline-none">
                        <button type="submit" class="w-full py-2.5 min-h-[44px] rounded-md bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm sm:text-xs transition-colors">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-zinc-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-xs text-zinc-400">
                <p>{{ $footerText }}</p>
                <span>{{ $siteName }} • India</span>
            </div>
        </div>
    </footer>

    {{-- Quick Search Modal --}}
    <div id="quickSearchModal" role="dialog" aria-modal="true" aria-label="Quick navigation search" class="fixed inset-0 z-50 hidden bg-zinc-900/50 flex items-start justify-center pt-16 p-3">
        <div class="bg-white rounded-lg max-w-md w-full shadow-xl border border-zinc-200 overflow-hidden">
            <div class="p-3 border-b border-zinc-100 flex items-center gap-2.5">
                <svg class="w-4 h-4 text-zinc-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                <input id="quickSearchInput" type="text" placeholder="Jump to page..." class="flex-1 min-w-0 text-base sm:text-sm text-zinc-900 focus:outline-none">
                <button type="button" onclick="closeQuickSearch()" class="px-2 py-1 text-xs font-medium text-zinc-500 hover:text-zinc-800">Close</button>
            </div>
            <div class="p-2 space-y-0.5 text-sm max-h-[60vh] overflow-y-auto" id="quickSearchList">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="qs-item flex items-center justify-between px-3 py-2.5 min-h-[44px] rounded-md hover:bg-zinc-100 text-zinc-800" data-label="{{ strtolower($item['label']) }}">
                        <span>{{ $item['label'] }}</span>
                        <span class="text-xs text-zinc-400">Open</span>
                    </a>
                @endforeach
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" class="qs-item flex items-center justify-between px-3 py-2.5 min-h-[44px] rounded-md hover:bg-emerald-50 text-emerald-800" data-label="whatsapp help support">
                    <span class="truncate pr-2">WhatsApp (+91 {{ $whatsappNum }})</span>
                    <span class="text-xs shrink-0">Chat</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Compact Floating WhatsApp Button (Icon-only on narrow mobile so it never blocks forms) --}}
    <div class="fixed bottom-4 right-4 z-40">
        <div id="waWidgetMenu" class="hidden mb-2 w-60 max-w-[calc(100vw-2rem)] bg-white rounded-lg shadow-lg border border-zinc-200 p-3">
            <p class="text-xs font-semibold text-zinc-900 mb-2">WhatsApp Help</p>
            <div class="space-y-1.5 text-xs">
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help regarding a Project on ' . $siteName) }}" target="_blank" rel="noopener" class="block px-3 py-2 rounded-md bg-zinc-50 hover:bg-emerald-50 text-zinc-800 border border-zinc-100">Project Help</a>
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need general support from ' . $siteName) }}" target="_blank" rel="noopener" class="block px-3 py-2 rounded-md bg-zinc-50 hover:bg-emerald-50 text-zinc-800 border border-zinc-100">General Support</a>
                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help with Vendor Application on ' . $siteName) }}" target="_blank" rel="noopener" class="block px-3 py-2 rounded-md bg-zinc-50 hover:bg-emerald-50 text-zinc-800 border border-zinc-100">Vendor Inquiry</a>
            </div>
        </div>
        <button type="button" id="waWidgetBtn" onclick="toggleWaWidget(event)" aria-label="WhatsApp Help"
                class="inline-flex items-center justify-center gap-2 w-12 h-12 sm:w-auto sm:h-10 sm:px-4 rounded-full bg-[#16A34A] hover:bg-[#15803D] text-white shadow-md font-semibold text-xs transition-colors">
            <svg class="w-5 h-5 sm:w-4 sm:h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2z"/></svg>
            <span class="hidden sm:inline">Need Help?</span>
        </button>
    </div>

    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuIconOpen = document.getElementById('menuIconOpen');
        const menuIconClose = document.getElementById('menuIconClose');

        function toggleMobileMenu(forceState) {
            const shouldOpen = typeof forceState === 'boolean' ? forceState : mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', !shouldOpen);
            mobileMenuBtn?.setAttribute('aria-expanded', String(shouldOpen));
            menuIconOpen?.classList.toggle('hidden', shouldOpen);
            menuIconClose?.classList.toggle('hidden', !shouldOpen);
        }

        mobileMenuBtn?.addEventListener('click', () => toggleMobileMenu());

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
