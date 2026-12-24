@extends('layouts.app')

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
    $instagramHandle = ltrim($settings['instagram_handle'] ?? 'remotegharai', '@');
    $supportEmailRaw = $settings['support_email'] ?? 'mdsarfraz.remoteghar.com';
    $mailtoAddress = str_contains($supportEmailRaw, '@') ? $supportEmailRaw : 'mdsarfraz@remoteghar.com';

    $slides = [
        [
            'label' => 'Overview',
            'title' => $settings['hero_slide_1_title'] ?? 'RemoteGhar AI — Test Web Portal',
            'desc' => $settings['hero_slide_1_desc'] ?? 'A unified workspace to track live projects, deadlines, upcoming tasks, and dedicated WhatsApp communities across India.',
            'cta_text' => 'Explore Projects',
            'cta_url' => route('projects.index'),
        ],
        [
            'label' => 'Support',
            'title' => $settings['hero_slide_3_title'] ?? 'Direct Support on WhatsApp, Instagram & Mail',
            'desc' => $settings['hero_slide_3_desc'] ?? 'Need help with a project or task? Reach our team instantly on WhatsApp, post a query, or subscribe for live alerts.',
            'cta_text' => 'Queries & Feedback',
            'cta_url' => route('support.index'),
        ],
        [
            'label' => 'Vendors',
            'title' => $settings['hero_slide_2_title'] ?? 'Apply as a Verified Vendor Partner',
            'desc' => $settings['hero_slide_2_desc'] ?? 'Have a team? Submit your experience and team size on our Vendor page and track approval in real time.',
            'cta_text' => 'Apply as Vendor',
            'cta_url' => route('vendor.index'),
        ],
    ];
@endphp

{{-- Hero Section --}}
<section class="bg-white border-b border-zinc-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 min-w-0">
                <div class="inline-flex rounded-md bg-zinc-100 p-1 border border-zinc-200 mb-5" role="tablist" aria-label="Portal highlights">
                    @foreach($slides as $idx => $slide)
                        <button type="button" onclick="goSlide({{ $idx }})" data-slide-tab="{{ $idx }}" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                class="slide-tab px-3 py-1.5 rounded text-xs font-medium transition-colors {{ $idx === 0 ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900' }}">
                            {{ $slide['label'] }}
                        </button>
                    @endforeach
                </div>

                <div id="heroSlides">
                    @foreach($slides as $idx => $slide)
                        <div class="hero-slide {{ $idx === 0 ? 'block' : 'hidden' }}">
                            <h1 class="text-2xl sm:text-4xl font-bold text-zinc-900 tracking-tight leading-snug">
                                {{ $slide['title'] }}
                            </h1>
                            <p class="mt-3 text-sm sm:text-base text-zinc-600 max-w-xl leading-relaxed">
                                {{ $slide['desc'] }}
                            </p>
                            <div class="mt-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                                <a href="{{ $slide['cta_url'] }}"
                                   class="inline-flex items-center justify-center px-5 py-2.5 min-h-[44px] rounded-md bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-sm transition-colors">
                                    {{ $slide['cta_text'] }}
                                </a>
                                <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center justify-center px-5 py-2.5 min-h-[44px] rounded-md bg-white hover:bg-zinc-50 border border-zinc-300 text-zinc-800 font-medium text-sm transition-colors">
                                    WhatsApp Help (+91 {{ $whatsappNum }})
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Live Platform Overview Table --}}
            <div class="lg:col-span-5 min-w-0">
                <div class="rounded-lg border border-zinc-200 bg-zinc-50/70 divide-y divide-zinc-200 text-sm">
                    <div class="px-4 py-3 flex items-center justify-between bg-white rounded-t-lg">
                        <span class="font-semibold text-zinc-900 text-xs uppercase tracking-wider">Platform Overview</span>
                        <a href="#subscribe-section" class="text-xs font-medium text-emerald-700 hover:underline">Get Alerts</a>
                    </div>
                    <a href="{{ route('projects.index') }}" class="px-4 py-3 flex items-center justify-between hover:bg-white transition-colors">
                        <span class="text-zinc-600">Available Projects</span>
                        <span class="font-semibold text-zinc-900 tabular-nums">{{ $stats['available_projects'] }}</span>
                    </a>
                    <a href="{{ route('tasks.index') }}" class="px-4 py-3 flex items-center justify-between hover:bg-white transition-colors">
                        <span class="text-zinc-600">Upcoming Tasks</span>
                        <span class="font-semibold text-zinc-900 tabular-nums">{{ $stats['upcoming_tasks'] }}</span>
                    </a>
                    <div class="px-4 py-3 flex items-center justify-between">
                        <span class="text-zinc-600">Nearest Project Deadline</span>
                        <span class="font-semibold text-amber-700 tabular-nums">{{ $stats['nearest_days_left'] }} days left</span>
                    </div>
                    <a href="{{ route('team.index') }}" class="px-4 py-3 flex items-center justify-between hover:bg-white transition-colors">
                        <span class="text-zinc-600">Team Members</span>
                        <span class="font-semibold text-zinc-900 tabular-nums">{{ $stats['team_count'] }}</span>
                    </a>
                    <a href="{{ route('support.index') }}" class="px-4 py-3 flex items-center justify-between hover:bg-white rounded-b-lg transition-colors">
                        <span class="text-zinc-600">Queries Resolved</span>
                        <span class="font-semibold text-zinc-900 tabular-nums">{{ $stats['resolved_queries'] }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Practical 3-Step Workflow --}}
<section class="py-6 sm:py-8 border-b border-zinc-200 bg-[#FAFAFA]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            <div class="flex items-start gap-3">
                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded px-2 py-1 shrink-0">01</span>
                <div>
                    <h2 class="text-sm font-semibold text-zinc-900">Browse Active Projects</h2>
                    <p class="mt-0.5 text-xs sm:text-sm text-zinc-600">Check project timelines, deadlines, and open roles before joining.</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded px-2 py-1 shrink-0">02</span>
                <div>
                    <h2 class="text-sm font-semibold text-zinc-900">Join the WhatsApp Group</h2>
                    <p class="mt-0.5 text-xs sm:text-sm text-zinc-600">Enter the dedicated project community directly from the project card.</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded px-2 py-1 shrink-0">03</span>
                <div>
                    <h2 class="text-sm font-semibold text-zinc-900">Track Tasks &amp; Support</h2>
                    <p class="mt-0.5 text-xs sm:text-sm text-zinc-600">Follow upcoming milestones and get direct admin answers on the Queries Desk.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Featured Projects Preview --}}
@if(isset($featuredProjects) && $featuredProjects->isNotEmpty())
<section class="py-8 border-b border-zinc-200 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <h2 class="text-lg sm:text-xl font-bold text-zinc-900">Active &amp; Featured Projects</h2>
            <a href="{{ route('projects.index') }}" class="text-xs sm:text-sm font-medium text-emerald-700 hover:underline">View all projects</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($featuredProjects as $fp)
                <div class="bg-[#FAFAFA] rounded-lg border border-zinc-200 p-4 sm:p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs mb-2">
                            <span class="font-medium text-emerald-700">{{ $fp->category }}</span>
                            <span class="text-zinc-500 tabular-nums">Due {{ $fp->deadline->format('d M') }}</span>
                        </div>
                        <h3 class="font-semibold text-zinc-900 text-base">{{ $fp->title }}</h3>
                        <p class="mt-1.5 text-xs sm:text-sm text-zinc-600 line-clamp-2">{{ $fp->description }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-zinc-200/70 flex items-center justify-between text-xs">
                        <span class="text-zinc-500">{{ $fp->days_left > 0 ? $fp->days_left . ' days left' : 'Closed' }}</span>
                        <div class="flex items-center gap-3">
                            @if($fp->whatsapp_group_link)
                                <a href="{{ $fp->whatsapp_group_link }}" target="_blank" rel="noopener" class="font-semibold text-emerald-700 hover:underline">Join Group</a>
                            @endif
                            <a href="{{ route('projects.index') }}" class="font-semibold text-zinc-900 hover:text-emerald-700">Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Upcoming Tasks Preview --}}
@if(isset($upcomingTasks) && $upcomingTasks->isNotEmpty())
<section class="py-8 border-b border-zinc-200 bg-[#FAFAFA]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <h2 class="text-lg sm:text-xl font-bold text-zinc-900">Upcoming Tasks</h2>
            <a href="{{ route('tasks.index') }}" class="text-xs sm:text-sm font-medium text-emerald-700 hover:underline">All tasks</a>
        </div>
        <div class="bg-white rounded-lg border border-zinc-200 divide-y divide-zinc-200">
            @foreach($upcomingTasks as $ut)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="min-w-0">
                        <h3 class="font-semibold text-zinc-900 text-sm sm:text-base truncate">{{ $ut->title }}</h3>
                        <p class="text-xs text-zinc-500 mt-0.5">
                            {{ $ut->project->title ?? 'General' }} • Due {{ $ut->due_date ? $ut->due_date->format('d M Y') : 'Flexible' }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0 text-xs">
                        <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 font-medium capitalize">{{ str_replace('_', ' ', $ut->status) }}</span>
                        <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help with upcoming task: ' . $ut->title) }}" target="_blank" rel="noopener" class="font-medium text-emerald-700 hover:underline">Help</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Workspace Directory --}}
<section class="py-8 sm:py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <h2 class="text-lg sm:text-xl font-bold text-zinc-900">Platform Sections</h2>
            <div class="inline-flex self-start sm:self-auto rounded-md bg-zinc-100 p-1 border border-zinc-200">
                <button type="button" onclick="switchPersona('user')" id="btnPersonaUser" class="px-3 py-1.5 rounded text-xs font-medium bg-white text-zinc-900 shadow-sm">For Users</button>
                <button type="button" onclick="switchPersona('vendor')" id="btnPersonaVendor" class="px-3 py-1.5 rounded text-xs font-medium text-zinc-600">For Vendors</button>
            </div>
        </div>

        <div id="personaUserNote" class="mb-5 p-3.5 rounded-md bg-white border border-zinc-200 text-xs sm:text-sm text-zinc-600">
            <strong class="text-zinc-900">For Contributors:</strong> Browse live projects, check deadlines, join WhatsApp groups, and track upcoming tasks.
        </div>
        <div id="personaVendorNote" class="hidden mb-5 p-3.5 rounded-md bg-amber-50/60 border border-amber-200 text-xs sm:text-sm text-zinc-700">
            <strong class="text-zinc-900">For Agencies &amp; Vendors:</strong> Managing a team? Visit <a href="{{ route('vendor.index') }}" class="text-emerald-700 underline font-medium">Apply as Vendor</a> to submit your team size and track approval.
        </div>

        <div class="bg-white rounded-lg border border-zinc-200 divide-y divide-zinc-200">
            <a href="{{ route('projects.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 sm:p-5 hover:bg-zinc-50 transition-colors">
                <div>
                    <h3 class="font-semibold text-zinc-900 text-sm sm:text-base">Available Projects</h3>
                    <p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Active projects, start/end dates, deadlines, and WhatsApp community group links.</p>
                </div>
                <span class="text-xs font-semibold text-emerald-700 shrink-0">Open Projects →</span>
            </a>

            <a href="{{ route('tasks.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 sm:p-5 hover:bg-zinc-50 transition-colors">
                <div>
                    <h3 class="font-semibold text-zinc-900 text-sm sm:text-base">Upcoming Tasks</h3>
                    <p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Scheduled milestones, priority levels, due dates, and task-specific help.</p>
                </div>
                <span class="text-xs font-semibold text-zinc-700 shrink-0">View Schedule →</span>
            </a>

            <a href="{{ route('team.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 sm:p-5 hover:bg-zinc-50 transition-colors">
                <div>
                    <h3 class="font-semibold text-zinc-900 text-sm sm:text-base">Our Team &amp; Trusted Partners</h3>
                    <p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Core team members and verified partners working across India.</p>
                </div>
                <span class="text-xs font-semibold text-zinc-700 shrink-0">Meet Team →</span>
            </a>

            <a href="{{ route('support.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 sm:p-5 hover:bg-zinc-50 transition-colors">
                <div>
                    <h3 class="font-semibold text-zinc-900 text-sm sm:text-base">Queries Desk &amp; User Feedback</h3>
                    <p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Ask questions for direct admin responses or share feedback about {{ $siteName }}.</p>
                </div>
                <span class="text-xs font-semibold text-zinc-700 shrink-0">Open Support →</span>
            </a>

            <a href="{{ route('vendor.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 sm:p-5 hover:bg-zinc-50 transition-colors">
                <div>
                    <h3 class="font-semibold text-zinc-900 text-sm sm:text-base">Apply as a Vendor (Optional)</h3>
                    <p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Submit your agency experience and team size, or check your application status.</p>
                </div>
                <span class="text-xs font-semibold text-amber-700 shrink-0">Vendor Portal →</span>
            </a>
        </div>
    </div>
</section>

{{-- Trusted Partners (When Available) --}}
@if(isset($trustedTeam) && $trustedTeam->isNotEmpty())
<section class="pb-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between gap-2 mb-3">
            <h2 class="text-base sm:text-lg font-bold text-zinc-900">Trusted Partners</h2>
            <a href="{{ route('team.index') }}" class="text-xs font-medium text-emerald-700 hover:underline">See full team</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($trustedTeam->take(4) as $partner)
                <div class="p-3.5 rounded-lg bg-white border border-zinc-200 flex items-center gap-3 min-w-0">
                    @if($partner->image_url)
                        <img src="{{ $partner->image_url }}" alt="{{ $partner->name }}" class="w-10 h-10 rounded-md object-cover border border-zinc-200 shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-md bg-emerald-800 text-white font-bold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($partner->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h3 class="font-semibold text-zinc-900 text-sm truncate">{{ $partner->name }}</h3>
                        <p class="text-xs text-zinc-500 truncate">{{ $partner->role }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Subscribe Section --}}
<section id="subscribe-section" class="py-4">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="rounded-lg bg-white border border-zinc-200 p-5 sm:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-5">
                    <h2 class="text-lg sm:text-xl font-bold text-zinc-900">Subscribe for Upcoming Updates</h2>
                    <p class="mt-1.5 text-xs sm:text-sm text-zinc-600 leading-relaxed">
                        Enter your Email and Mobile / WhatsApp number to receive alerts when new projects or tasks go live.
                    </p>
                </div>
                <div class="lg:col-span-7">
                    @if(session('subscribe_success'))
                        <div class="mb-3 p-3 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium">
                            {{ session('subscribe_success') }}
                        </div>
                    @endif
                    <form action="{{ route('subscribe.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @csrf
                        <input type="email" name="email" required placeholder="Email Address *"
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-md border border-zinc-300 bg-white text-base sm:text-sm text-zinc-900 placeholder-zinc-400 focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        <input type="text" name="mobile" required placeholder="WhatsApp Number *"
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-md border border-zinc-300 bg-white text-base sm:text-sm text-zinc-900 placeholder-zinc-400 focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        <button type="submit" class="w-full py-2.5 px-4 min-h-[44px] rounded-md bg-zinc-900 hover:bg-zinc-800 text-white font-semibold text-sm transition-colors">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ & Direct Contact --}}
<section class="py-6 sm:py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-6">
        <div class="bg-white rounded-lg border border-zinc-200 p-5 sm:p-6">
            <h2 class="text-lg font-bold text-zinc-900 mb-3">Frequently Asked Questions</h2>
            <div class="divide-y divide-zinc-200 text-sm">
                <details class="py-3 group" open>
                    <summary class="font-medium text-zinc-900 cursor-pointer flex items-center justify-between list-none">
                        <span>How do I join a project?</span>
                        <span class="text-zinc-400 text-xs group-open:rotate-180 transition-transform">▼</span>
                    </summary>
                    <p class="mt-2 text-xs sm:text-sm text-zinc-600 leading-relaxed">Open the Projects page, check the deadline and days left, and click "Join Group / Community" to enter the project's WhatsApp group.</p>
                </details>
                <details class="py-3 group">
                    <summary class="font-medium text-zinc-900 cursor-pointer flex items-center justify-between list-none">
                        <span>How can I get fast help?</span>
                        <span class="text-zinc-400 text-xs group-open:rotate-180 transition-transform">▼</span>
                    </summary>
                    <p class="mt-2 text-xs sm:text-sm text-zinc-600 leading-relaxed">Click "Help Me" anywhere to open WhatsApp (+91 {{ $whatsappNum }}) with a pre-filled message, or submit a query on Queries &amp; Feedback.</p>
                </details>
                <details class="py-3 group">
                    <summary class="font-medium text-zinc-900 cursor-pointer flex items-center justify-between list-none">
                        <span>How do I apply as a vendor?</span>
                        <span class="text-zinc-400 text-xs group-open:rotate-180 transition-transform">▼</span>
                    </summary>
                    <p class="mt-2 text-xs sm:text-sm text-zinc-600 leading-relaxed">Visit the Apply as Vendor page, submit your team size and experience, and track your status anytime using your email or WhatsApp number.</p>
                </details>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs sm:text-sm">
            <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help from ' . $siteName) }}" target="_blank" rel="noopener"
               class="p-4 rounded-lg bg-white border border-zinc-200 hover:border-emerald-600 transition-colors min-w-0">
                <span class="text-xs font-semibold text-emerald-700 block">WhatsApp Support</span>
                <span class="font-semibold text-zinc-900 mt-0.5 block truncate">+91 {{ $whatsappNum }}</span>
            </a>
            <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener"
               class="p-4 rounded-lg bg-white border border-zinc-200 hover:border-zinc-400 transition-colors min-w-0">
                <span class="text-xs font-semibold text-zinc-500 block">Instagram</span>
                <span class="font-semibold text-zinc-900 mt-0.5 block truncate">{{ '@' . $instagramHandle }}</span>
            </a>
            <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Support - ' . $siteName) }}"
               class="p-4 rounded-lg bg-white border border-zinc-200 hover:border-zinc-400 transition-colors min-w-0">
                <span class="text-xs font-semibold text-zinc-500 block">Support Email</span>
                <span class="font-semibold text-zinc-900 mt-0.5 block truncate">{{ $supportEmailRaw }}</span>
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function goSlide(index) {
        const slides = document.querySelectorAll('.hero-slide');
        const tabs = document.querySelectorAll('.slide-tab');
        slides.forEach((s, i) => s.classList.toggle('hidden', i !== index));
        tabs.forEach((t, i) => {
            const active = i === index;
            t.setAttribute('aria-selected', String(active));
            t.classList.toggle('bg-white', active);
            t.classList.toggle('text-zinc-900', active);
            t.classList.toggle('shadow-sm', active);
            t.classList.toggle('text-zinc-600', !active);
        });
    }

    function switchPersona(type) {
        const isUser = type === 'user';
        document.getElementById('personaUserNote').classList.toggle('hidden', !isUser);
        document.getElementById('personaVendorNote').classList.toggle('hidden', isUser);
        document.getElementById('btnPersonaUser').classList.toggle('bg-white', isUser);
        document.getElementById('btnPersonaUser').classList.toggle('text-zinc-900', isUser);
        document.getElementById('btnPersonaUser').classList.toggle('shadow-sm', isUser);
        document.getElementById('btnPersonaVendor').classList.toggle('bg-white', !isUser);
        document.getElementById('btnPersonaVendor').classList.toggle('text-zinc-900', !isUser);
        document.getElementById('btnPersonaVendor').classList.toggle('shadow-sm', !isUser);
    }
</script>
@endpush
