@extends('layouts.app')

@section('title', 'Our Methodology — REMOTE GHAR AI LLP')

@section('content')
<section class="pt-32 pb-16 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ OUR METHODOLOGY ]</p>
        <h1 class="rg-display-l text-[#ffffff]">
            The 5-Phase <span class="text-[#0ea5e9]">Method.</span>
        </h1>
        <p class="mt-5 text-sm sm:text-base text-[#ffffff]/75 max-w-2xl leading-relaxed">
            Every engagement follows our disciplined 5-phase lifecycle paired with 4-layer quality assurance so datasets ship model-ready.
        </p>
    </div>
</section>

<section class="py-16 px-4 sm:px-6 max-w-[1280px] mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        @foreach([
            ['01', 'SCOPE', 'Taxonomy, edge cases, and target kappa alignment.'],
            ['02', 'COLLECT', 'Consent-verified regional audio, video, image, and text.'],
            ['03', 'ANNOTATE', 'Certified trainers executing structured rubrics.'],
            ['04', 'VERIFY', 'Auto QA → AI cross-check → Peer review → Expert sign-off.'],
            ['05', 'DELIVER', 'Clean JSONL/COCO/WAV export with full quality report.'],
        ] as $m)
            <div class="rounded-2xl border border-white/10 bg-[#102a43]/85 p-5">
                <div class="font-mono text-xs text-[#0ea5e9] font-bold">PHASE {{ $m[0] }}</div>
                <h2 class="mt-2 font-mono font-bold text-lg text-white">{{ $m[1] }}</h2>
                <p class="mt-2 text-xs text-[#ffffff]/70 leading-relaxed">{{ $m[2] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-12 rounded-2xl border border-white/15 bg-[#102a43] p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h3 class="font-mono font-bold text-xl text-white">Want to see our methodology on 100 of your tasks?</h3>
            <p class="mt-1 text-xs sm:text-sm text-[#ffffff]/65">Start a 5-day free pilot and receive a full IAA kappa &amp; quality audit.</p>
        </div>
        <a href="{{ route('contact') }}" class="rg-pill-btn px-6 py-3 text-xs bg-[#0ea5e9] text-white shrink-0">Start Free Pilot →</a>
    </div>
</section>
@endsection
