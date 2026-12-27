@extends('layouts.app')

@section('title', 'Careers — RemoteGhar AI')

@section('content')
<section class="pt-32 pb-16 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ CAREERS ]</p>
        <h1 class="rg-display-l text-[#ffffff]">
            Build the future of AI <span class="text-[#0ea5e9]">from home.</span>
        </h1>
        <p class="mt-5 text-sm sm:text-base text-[#ffffff]/75 max-w-2xl leading-relaxed">
            Flexible remote opportunities for students, homemakers, professionals and language experts around the world.
        </p>

        <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-3 font-mono text-xs">
            @foreach(['100% Remote', '22+ Languages', 'Learn AI Skills', 'Supportive Community'] as $idx => $hl)
                <div class="rounded-2xl border border-white/15 bg-[#102a43]/90 p-4 flex items-center gap-2.5">
                    <span class="text-[#0ea5e9] font-bold">0{{ $idx + 1 }}</span>
                    <span class="text-white">{{ $hl }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 px-4 sm:px-6 max-w-[1280px] mx-auto space-y-8">
    <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6 sm:p-10">
        <p class="rg-eyebrow mb-2">[ OPEN ROLES ]</p>
        <h2 class="rg-display-m text-white">Find your fit</h2>
        <div class="mt-6 rounded-2xl border border-white/10 bg-[#0b1f3a]/85 p-6 sm:p-8">
            <h3 class="font-mono font-bold text-lg text-white">Contributor &amp; AI Trainer Projects</h3>
            <p class="mt-2 text-xs sm:text-sm text-white/75 max-w-2xl leading-relaxed">
                Contributor projects (voice recording, egocentric video, transcription, annotation, and RLHF evaluation) are posted in the live projects directory where you can review current work, pay rates, and apply directly.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="rg-pill-btn px-6 py-3 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Join as Candidate →</a>
                <a href="{{ route('projects.index') }}" class="rg-pill-btn px-6 py-3 text-xs border border-white/25 hover:border-[#0ea5e9] text-white">Browse Live Projects</a>
                <a href="{{ route('vendor') }}" class="rg-pill-btn px-6 py-3 text-xs border border-emerald-400/40 text-emerald-300 hover:bg-emerald-600/20">Apply as Vendor Team</a>
            </div>
        </div>
    </div>
</section>
@endsection
