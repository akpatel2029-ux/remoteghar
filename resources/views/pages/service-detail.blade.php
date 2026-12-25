@extends('layouts.app')

@section('title', $service['title'] . ' — REMOTE GHAR AI LLP')

@section('content')
<section class="pt-32 pb-16 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ {{ $service['code'] }} ]</p>
        <h1 class="rg-display-l text-[#f5f3ef] max-w-4xl">{{ $service['title'] }}</h1>
        <p class="mt-5 text-sm sm:text-base text-[#f5f3ef]/75 max-w-2xl leading-relaxed">{{ $service['tagline'] }}</p>

        <div class="mt-8 flex flex-wrap gap-2.5">
            @foreach($service['metrics'] as $m)
                <span class="px-3.5 py-1.5 rounded-full border border-white/15 bg-white/[0.04] font-mono text-[11px] text-[#f5f3ef]/85">{{ $m }}</span>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 px-4 sm:px-6">
    <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 rounded-2xl border border-white/10 bg-[#13132b]/85 p-6 sm:p-8">
            <h2 class="font-mono font-bold text-lg text-white mb-5">What's Included</h2>
            <ul class="space-y-3.5 text-sm text-[#f5f3ef]/80">
                @foreach($service['highlights'] as $item)
                    <li class="flex items-start gap-3">
                        <span class="w-2 h-2 rounded-full bg-[#fe5015] mt-2 shrink-0"></span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="lg:col-span-5 rounded-2xl border border-[#fe5015]/30 bg-[#13132b] p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <p class="font-mono text-xs text-[#fe5015] uppercase tracking-wider">5-DAY FREE PILOT</p>
                <h3 class="mt-2 font-mono font-bold text-xl text-white">Test 100 Tasks With Full QA Report</h3>
                <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/70 leading-relaxed">
                    Share your guidelines and sample edge cases. We'll run a 100-task pilot in 5 days with full IAA kappa &amp; error analysis.
                </p>
            </div>
            <div class="mt-6 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('contact') }}" class="rg-pill-btn px-6 py-3 text-xs bg-[#fe5015] text-white">Request Pilot →</a>
                <a href="{{ route('services.index') }}" class="rg-pill-btn px-6 py-3 text-xs border border-white/20 text-white">All Services</a>
            </div>
        </div>
    </div>
</section>
@endsection
