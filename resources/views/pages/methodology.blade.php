@extends('layouts.app')

@section('title', 'How it works — RemoteGhar AI')

@section('content')
<section class="pt-32 pb-16 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ HOW IT WORKS ]</p>
        <h1 class="rg-display-l text-[#ffffff]">
            Five steps to your <span class="text-[#0ea5e9]">first payout.</span>
        </h1>
        <p class="mt-5 text-sm sm:text-base text-[#ffffff]/75 max-w-2xl leading-relaxed">
            Simple, transparent and fully remote. Every engagement follows our structured contributor workflow paired with 4-layer quality assurance.
        </p>
        <div class="mt-7 flex flex-wrap gap-3">
            <a href="{{ route('register') }}" class="rg-pill-btn px-6 py-3 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Start Step One →</a>
            <a href="{{ route('projects.index') }}" class="rg-pill-btn px-6 py-3 text-xs border border-white/25 hover:border-[#0ea5e9] text-white">Browse Live Projects</a>
        </div>
    </div>
</section>

<section class="py-16 px-4 sm:px-6 max-w-[1280px] mx-auto space-y-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach([
            ['01', 'Create your account', 'Sign up free as a candidate with your name, languages and device.'],
            ['02', 'Browse live projects', 'See pay, language, target minutes and deadline for every brief.'],
            ['03', 'Apply & get approved', 'Unlock the full brief, pass a short qualification and get onboarded.'],
            ['04', 'Complete your tasks', 'Record, transcribe or annotate from home on your own schedule.'],
            ['05', 'Pass QA & get paid', 'Our reviewers check quality, then your payout is released.'],
        ] as $m)
            <div class="rounded-2xl border border-white/10 bg-[#102a43]/85 p-5 hover:border-[#0ea5e9]/50 transition-colors">
                <div class="font-mono text-xs text-[#0ea5e9] font-bold">STEP {{ $m[0] }}</div>
                <h2 class="mt-2 font-mono font-bold text-lg text-white">{{ $m[1] }}</h2>
                <p class="mt-2 text-xs text-[#ffffff]/75 leading-relaxed">{{ $m[2] }}</p>
            </div>
        @endforeach
    </div>

    {{-- How Payments Work (From remoteghar.com + Platform Payouts) --}}
    <div class="rounded-3xl border border-[#0ea5e9]/40 bg-[#102a43] p-6 sm:p-10 space-y-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <p class="rg-eyebrow mb-2">[ TRANSPARENT PAYMENTS &amp; PAYOUTS ]</p>
                <h2 class="rg-display-m text-white">How <span class="text-[#0ea5e9]">Payments Work.</span></h2>
                <p class="mt-2 text-xs sm:text-sm text-white/75 max-w-2xl">
                    Pay, deadlines, and project requirements are visible upfront before you apply. Once your submissions pass quality review, your payout is released directly.
                </p>
            </div>
            <a href="{{ route('payment-details.form') }}" class="rg-pill-btn px-5 py-2.5 text-xs bg-emerald-600 hover:bg-emerald-500 text-white shrink-0">
                Submit Payment Details →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="rounded-2xl border border-white/10 bg-[#0b1f3a]/90 p-5">
                <div class="font-mono text-xs text-[#0ea5e9] mb-2">01 / UPFRONT RATES</div>
                <h3 class="font-mono font-bold text-base text-white">Visible Before You Apply</h3>
                <p class="mt-2 text-xs text-white/75 leading-relaxed">
                    Every project brief displays its pay rate, target minutes/tasks, language, and deadline upfront (or marks TBA when announced at project opening).
                </p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#0b1f3a]/90 p-5">
                <div class="font-mono text-xs text-[#0ea5e9] mb-2">02 / QA APPROVAL</div>
                <h3 class="font-mono font-bold text-base text-white">Quality Review &amp; Feedback</h3>
                <p class="mt-2 text-xs text-white/75 leading-relaxed">
                    Every submission goes through multi-layer quality review. Clear feedback helps you improve and qualify for higher-paying projects.
                </p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#0b1f3a]/90 p-5">
                <div class="font-mono text-xs text-[#0ea5e9] mb-2">03 / DIRECT SETTLEMENT</div>
                <h3 class="font-mono font-bold text-base text-white">Bank-to-Bank &amp; UPI Payouts</h3>
                <p class="mt-2 text-xs text-white/75 leading-relaxed">
                    Approved earnings are settled directly via UPI or Bank-to-Bank (IMPS/NEFT). Keep your UPI/bank details updated in your portal or Payment Department form.
                </p>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h3 class="font-mono font-bold text-xl text-white">Ready to start your first project?</h3>
            <p class="mt-1 text-xs sm:text-sm text-[#ffffff]/65">Create your free candidate account or explore active AI projects open right now.</p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="{{ route('register') }}" class="rg-pill-btn px-6 py-3 text-xs bg-[#0ea5e9] text-white">Create Candidate Account →</a>
            <a href="{{ route('contact') }}" class="rg-pill-btn px-6 py-3 text-xs border border-white/25 text-white hover:border-[#0ea5e9]">Contact Team</a>
        </div>
    </div>
</section>
@endsection
