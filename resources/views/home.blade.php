@extends('layouts.app')

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $logoFile = $settings['logo_file'] ?? 'l.jfif';
    $logoUrl = route('media.show', ['filename' => $logoFile]) . '?v=' . (@filemtime(base_path('Img/' . $logoFile)) ?: time());
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
    $instagramHandle = ltrim($settings['instagram_handle'] ?? 'remotegharai', '@');
    $supportEmailRaw = $settings['support_email'] ?? 'mdsarfraz.remoteghar.com';
    $mailtoAddress = str_contains($supportEmailRaw, '@') ? $supportEmailRaw : 'mdsarfraz@remoteghar.com';
    $testingNotice = $settings['testing_notice'] ?? 'Testing Environment • RemoteGhar AI 2026';

    $slides = [
        [
            'tag' => 'RemoteGhar AI • Built for 100K+ Users',
            'title' => $settings['hero_slide_1_title'] ?? 'RemoteGhar AI — Test Web Portal',
            'desc' => $settings['hero_slide_1_desc'] ?? 'A unified workspace to track live projects, deadlines, upcoming tasks, and dedicated WhatsApp communities across India.',
            'cta_text' => 'Explore Projects',
            'cta_url' => route('projects.index'),
        ],
        [
            'tag' => 'Direct Support & Instant Updates',
            'title' => $settings['hero_slide_3_title'] ?? 'Direct Support on WhatsApp, Instagram & Mail',
            'desc' => $settings['hero_slide_3_desc'] ?? 'Need help with a project or task? Reach our team instantly on WhatsApp, post a query, or subscribe for live alerts.',
            'cta_text' => 'Queries & Feedback',
            'cta_url' => route('support.index'),
        ],
        [
            'tag' => 'Vendor Onboarding 2026',
            'title' => $settings['hero_slide_2_title'] ?? 'Apply as a Verified Vendor Partner',
            'desc' => $settings['hero_slide_2_desc'] ?? 'Have a team? Submit your experience and team size on our Vendor page and track approval in real time.',
            'cta_text' => 'Apply as Vendor',
            'cta_url' => route('vendor.index'),
        ],
    ];
@endphp

{{-- Clean Editorial Business Hero --}}
<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            {{-- Left: Slideshow Content --}}
            <div class="lg:col-span-7 min-w-0">
                <div id="heroSlides">
                    @foreach($slides as $idx => $slide)
                        <div class="hero-slide {{ $idx === 0 ? 'block' : 'hidden' }}">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                <span>{{ $slide['tag'] }}</span>
                            </div>
                            <h1 class="mt-4 text-2xl sm:text-4xl lg:text-[2.65rem] font-bold text-slate-900 tracking-tight leading-[1.18]">
                                {{ $slide['title'] }}
                            </h1>
                            <p class="mt-3.5 text-sm sm:text-base text-slate-600 max-w-2xl leading-relaxed">
                                {{ $slide['desc'] }}
                            </p>
                            <div class="mt-6 flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3">
                                <a href="{{ $slide['cta_url'] }}"
                                   class="inline-flex items-center justify-center px-5 py-3 min-h-[44px] rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition-colors">
                                    {{ $slide['cta_text'] }} →
                                </a>
                                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-3 min-h-[44px] rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-800 font-semibold text-sm transition-colors">
                                    <span class="w-2 h-2 rounded-full bg-[#16A34A]"></span>
                                    <span>WhatsApp Help</span>
                                </a>
                                <a href="#subscribe-section"
                                   class="inline-flex items-center justify-center px-4 py-3 min-h-[44px] rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-semibold text-sm transition-colors">
                                    Subscribe Updates
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Subtle Slide Controls --}}
                <div class="mt-7 pt-5 border-t border-slate-100 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2" id="slideDots">
                        @foreach($slides as $idx => $slide)
                            <button type="button" onclick="goSlide({{ $idx }})" aria-label="Slide {{ $idx + 1 }}"
                                    class="slide-dot h-2 rounded-full transition-all {{ $idx === 0 ? 'w-7 bg-emerald-700' : 'w-2 bg-slate-300 hover:bg-slate-400' }}"></button>
                        @endforeach
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="prevSlide()" class="px-3 py-1.5 min-h-[36px] rounded-md border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">← Prev</button>
                        <button type="button" onclick="nextSlide()" class="px-3 py-1.5 min-h-[36px] rounded-md border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">Next →</button>
                    </div>
                </div>
            </div>

            {{-- Right: Authentic Workspace Snapshot Card --}}
            <div class="lg:col-span-5 min-w-0">
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-5 sm:p-6">
                    <div class="flex items-center gap-3.5 pb-4 border-b border-slate-200">
                        <img src="{{ $logoUrl }}" alt="{{ $siteName }} Logo" class="w-14 h-14 rounded-lg object-cover border border-slate-200 bg-white shrink-0">
                        <div class="min-w-0">
                            <p class="font-display font-bold text-lg text-slate-900 truncate">{{ $siteName }}</p>
                            <p class="text-xs text-slate-500 font-medium truncate">{{ $testingNotice }}</p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2.5 text-sm">
                        <a href="{{ route('projects.index') }}" class="flex items-center justify-between p-3 rounded-lg bg-white border border-slate-200 hover:border-emerald-500 transition-colors">
                            <span class="text-slate-600 font-medium">Available Projects</span>
                            <span class="font-bold text-slate-900 tabular-nums">{{ $stats['available_projects'] }} Open →</span>
                        </a>
                        <a href="{{ route('tasks.index') }}" class="flex items-center justify-between p-3 rounded-lg bg-white border border-slate-200 hover:border-emerald-500 transition-colors">
                            <span class="text-slate-600 font-medium">Upcoming Tasks</span>
                            <span class="font-bold text-slate-900 tabular-nums">{{ $stats['upcoming_tasks'] }} Scheduled →</span>
                        </a>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-white border border-slate-200">
                            <span class="text-slate-600 font-medium">Nearest Project Deadline</span>
                            <span class="font-bold text-amber-700 tabular-nums">{{ $stats['nearest_days_left'] }} Days Left</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                        <span>✓ Direct WhatsApp Groups</span>
                        <span>✓ Admin-Verified Q&amp;A</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Unified 5-Metric Summary Bar --}}
<section class="py-6 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-px bg-slate-200 rounded-xl overflow-hidden border border-slate-200">
            <a href="{{ route('projects.index') }}" class="bg-white hover:bg-slate-50 p-4 sm:p-5 transition-colors">
                <p class="text-xs font-medium text-slate-500">Available Projects</p>
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1.5 tabular-nums">{{ $stats['available_projects'] }}</p>
                <p class="text-xs font-semibold text-emerald-700 mt-1">View projects →</p>
            </a>
            <a href="{{ route('tasks.index') }}" class="bg-white hover:bg-slate-50 p-4 sm:p-5 transition-colors">
                <p class="text-xs font-medium text-slate-500">Upcoming Tasks</p>
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1.5 tabular-nums">{{ $stats['upcoming_tasks'] }}</p>
                <p class="text-xs font-semibold text-emerald-700 mt-1">Task schedule →</p>
            </a>
            <div class="bg-white p-4 sm:p-5">
                <p class="text-xs font-medium text-slate-500">Nearest Deadline</p>
                <p class="text-2xl sm:text-3xl font-bold text-amber-700 mt-1.5 tabular-nums">{{ $stats['nearest_days_left'] }}d</p>
                <p class="text-xs text-slate-500 mt-1">Days remaining</p>
            </div>
            <a href="{{ route('team.index') }}" class="bg-white hover:bg-slate-50 p-4 sm:p-5 transition-colors">
                <p class="text-xs font-medium text-slate-500">Our Team</p>
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1.5 tabular-nums">{{ $stats['team_count'] }}</p>
                <p class="text-xs font-semibold text-emerald-700 mt-1">Team &amp; partners →</p>
            </a>
            <a href="{{ route('support.index') }}" class="bg-white hover:bg-slate-50 p-4 sm:p-5 transition-colors col-span-2 sm:col-span-1">
                <p class="text-xs font-medium text-slate-500">Queries Resolved</p>
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1.5 tabular-nums">{{ $stats['resolved_queries'] }}</p>
                <p class="text-xs font-semibold text-emerald-700 mt-1">Queries &amp; feedback →</p>
            </a>
        </div>
    </div>
</section>

{{-- Workspace Directory (User-First Order, Vendor Last) --}}
<section class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">User Workspace</p>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Explore Platform Sections</h2>
            </div>
            {{-- Persona Switcher --}}
            <div class="inline-flex self-start sm:self-auto rounded-lg bg-slate-100 p-1 border border-slate-200">
                <button type="button" onclick="switchPersona('user')" id="btnPersonaUser" class="px-3.5 py-1.5 min-h-[36px] rounded-md bg-white text-slate-900 font-semibold text-xs shadow-sm transition-colors">For Users</button>
                <button type="button" onclick="switchPersona('vendor')" id="btnPersonaVendor" class="px-3.5 py-1.5 min-h-[36px] rounded-md text-slate-600 font-semibold text-xs transition-colors">For Vendors</button>
            </div>
        </div>

        <div id="personaUserNote" class="mb-6 p-4 rounded-lg bg-white border border-slate-200 border-l-4 border-l-emerald-600 text-xs sm:text-sm text-slate-700">
            <strong class="text-slate-900">For Contributors &amp; Users:</strong> Browse live projects, check deadlines, join WhatsApp communities, track upcoming tasks, and get direct answers from our team.
        </div>
        <div id="personaVendorNote" class="hidden mb-6 p-4 rounded-lg bg-white border border-slate-200 border-l-4 border-l-amber-500 text-xs sm:text-sm text-slate-700">
            <strong class="text-slate-900">For Agencies &amp; Vendors:</strong> Managing a team? Head to the <a href="{{ route('vendor.index') }}" class="text-emerald-700 underline font-semibold">Apply as Vendor</a> page to submit your team size and track approval.
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
            <a href="{{ route('projects.index') }}" class="group p-5 sm:p-6 rounded-xl bg-white border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-emerald-700 uppercase tracking-wider">Projects</span>
                    <h3 class="mt-2 text-lg font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">Available Projects</h3>
                    <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">Browse active projects, start/end dates, deadlines, days left, and join WhatsApp community groups.</p>
                </div>
                <span class="mt-4 inline-block text-xs font-semibold text-emerald-700">Open Projects →</span>
            </a>

            <a href="{{ route('tasks.index') }}" class="group p-5 sm:p-6 rounded-xl bg-white border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Schedule</span>
                    <h3 class="mt-2 text-lg font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">Upcoming Tasks</h3>
                    <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">View scheduled milestones, priority levels, due dates, and get task-specific WhatsApp help.</p>
                </div>
                <span class="mt-4 inline-block text-xs font-semibold text-emerald-700">Open Tasks →</span>
            </a>

            <a href="{{ route('team.index') }}" class="group p-5 sm:p-6 rounded-xl bg-white border border-slate-200 hover:border-emerald-600 transition-colors flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">People</span>
                    <h3 class="mt-2 text-lg font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">Our Team &amp; Trusted Team</h3>
                    <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">Meet our core team and view the verified showcase of trusted partners across India.</p>
                </div>
                <span class="mt-4 inline-block text-xs font-semibold text-emerald-700">Open Team →</span>
            </a>

            <a href="{{ route('support.index') }}" class="group p-5 sm:p-6 rounded-xl bg-white border border-slate-200 hover:border-emerald-600 transition-colors lg:col-span-2 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Support &amp; Reviews</span>
                    <h3 class="mt-2 text-lg font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">Queries Desk &amp; User Feedback</h3>
                    <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">Submit your questions for direct admin answers and resolved status tracking, or share feedback about {{ $siteName }}.</p>
                </div>
                <span class="mt-4 inline-block text-xs font-semibold text-emerald-700">Open Queries &amp; Feedback →</span>
            </a>

            <a href="{{ route('vendor.index') }}" class="group p-5 sm:p-6 rounded-xl bg-white border border-slate-200 hover:border-amber-600 transition-colors flex flex-col justify-between">
                <div>
                    <span class="text-xs font-semibold text-amber-700 uppercase tracking-wider">Partner Program</span>
                    <h3 class="mt-2 text-lg font-bold text-slate-900 group-hover:text-amber-700 transition-colors">Apply as a Vendor</h3>
                    <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">For agencies &amp; team leads: submit your email, WhatsApp, experience &amp; team size, or check status.</p>
                </div>
                <span class="mt-4 inline-block text-xs font-semibold text-amber-700">Open Vendor Page →</span>
            </a>
        </div>
    </div>
</section>

{{-- Subscribe for Upcoming Updates --}}
<section id="subscribe-section" class="py-6 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-xl bg-slate-900 text-white p-6 sm:p-9 border border-slate-800">
            <div class="grid lg:grid-cols-12 gap-6 lg:gap-10 items-center">
                <div class="lg:col-span-6">
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Batch Notifications</span>
                    <h2 class="mt-1.5 text-xl sm:text-2xl font-bold text-white">Subscribe for Upcoming Updates</h2>
                    <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                        Enter your Email and Mobile / WhatsApp number to get notifications whenever new projects, tasks, or community openings go live.
                    </p>
                </div>
                <div class="lg:col-span-6">
                    @if(session('subscribe_success'))
                        <div class="mb-3 p-3 rounded-lg bg-emerald-950 border border-emerald-700 text-emerald-200 text-xs font-medium">
                            {{ session('subscribe_success') }}
                        </div>
                    @endif
                    <form action="{{ route('subscribe.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @csrf
                        <input type="email" name="email" required placeholder="Your Email Address *"
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg bg-slate-800 border border-slate-700 text-white text-base sm:text-sm placeholder-slate-400 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none">
                        <input type="text" name="mobile" required placeholder="Mobile / WhatsApp Number *"
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg bg-slate-800 border border-slate-700 text-white text-base sm:text-sm placeholder-slate-400 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none">
                        <button type="submit" class="sm:col-span-2 py-3 min-h-[44px] rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition-colors">
                            Subscribe for Updates →
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ & Direct Contact Channels --}}
<section class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-8">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-5">Frequently Asked Questions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                    <h3 class="font-semibold text-slate-900 text-sm">How do I join a project?</h3>
                    <p class="mt-1.5 text-xs sm:text-sm text-slate-600 leading-relaxed">Open the Projects page, check the deadline and days left, and click "Join Group / Community" to enter the project's WhatsApp group.</p>
                </div>
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                    <h3 class="font-semibold text-slate-900 text-sm">How can I get fast help?</h3>
                    <p class="mt-1.5 text-xs sm:text-sm text-slate-600 leading-relaxed">Click "Help Me" anywhere to open WhatsApp (+91 {{ $whatsappNum }}) with a pre-filled message, or submit a query on Queries &amp; Feedback.</p>
                </div>
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                    <h3 class="font-semibold text-slate-900 text-sm">How do I apply as a vendor?</h3>
                    <p class="mt-1.5 text-xs sm:text-sm text-slate-600 leading-relaxed">Visit the Apply as Vendor page, submit your team size and experience, and track your status anytime using your email or WhatsApp number.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" rel="noopener"
               class="flex items-center gap-3.5 p-4 sm:p-5 rounded-xl bg-white border border-slate-200 hover:border-emerald-600 transition-colors min-w-0">
                <div class="w-11 h-11 rounded-lg bg-[#16A34A] text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.328-5.141-4.531-.141-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375s.406 0 .578.016c.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.094.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1s.516.234.594.359c.078.125.078.734-.172 1.438z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase text-emerald-700">WhatsApp Support</p>
                    <p class="text-sm sm:text-base font-bold text-slate-900 truncate">+91 {{ $whatsappNum }}</p>
                    <p class="text-xs text-slate-500">Instant support redirect</p>
                </div>
            </a>

            <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener"
               class="flex items-center gap-3.5 p-4 sm:p-5 rounded-xl bg-white border border-slate-200 hover:border-slate-400 transition-colors min-w-0">
                <div class="w-11 h-11 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase text-slate-500">Instagram</p>
                    <p class="text-sm sm:text-base font-bold text-slate-900 truncate">{{ '@' . $instagramHandle }}</p>
                    <p class="text-xs text-slate-500">Follow updates &amp; announcements</p>
                </div>
            </a>

            <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Support - ' . $siteName) }}"
               class="flex items-center gap-3.5 p-4 sm:p-5 rounded-xl bg-white border border-slate-200 hover:border-slate-400 transition-colors min-w-0">
                <div class="w-11 h-11 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase text-slate-500">Support Email</p>
                    <p class="text-sm sm:text-base font-bold text-slate-900 truncate">{{ $supportEmailRaw }}</p>
                    <p class="text-xs text-slate-500">Direct mail support</p>
                </div>
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slide-dot');
    function showSlide(index) {
        currentSlide = (index + slides.length) % slides.length;
        slides.forEach((s, i) => s.classList.toggle('hidden', i !== currentSlide));
        dots.forEach((d, i) => {
            d.classList.toggle('w-7', i === currentSlide);
            d.classList.toggle('bg-emerald-700', i === currentSlide);
            d.classList.toggle('w-2', i !== currentSlide);
            d.classList.toggle('bg-slate-300', i !== currentSlide);
        });
    }
    function nextSlide() { showSlide(currentSlide + 1); }
    function prevSlide() { showSlide(currentSlide - 1); }
    function goSlide(i) { showSlide(i); }
    setInterval(nextSlide, 6000);

    function switchPersona(type) {
        const isUser = type === 'user';
        document.getElementById('personaUserNote').classList.toggle('hidden', !isUser);
        document.getElementById('personaVendorNote').classList.toggle('hidden', isUser);
        document.getElementById('btnPersonaUser').classList.toggle('bg-white', isUser);
        document.getElementById('btnPersonaUser').classList.toggle('text-slate-900', isUser);
        document.getElementById('btnPersonaUser').classList.toggle('shadow-sm', isUser);
        document.getElementById('btnPersonaVendor').classList.toggle('bg-white', !isUser);
        document.getElementById('btnPersonaVendor').classList.toggle('text-slate-900', !isUser);
        document.getElementById('btnPersonaVendor').classList.toggle('shadow-sm', !isUser);
    }
</script>
@endpush
