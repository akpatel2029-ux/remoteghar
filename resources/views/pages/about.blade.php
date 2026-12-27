@extends('layouts.app')

@section('title', 'About — RemoteGhar AI')

@section('content')
<section class="pt-32 pb-14 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ ABOUT US ]</p>
        <h1 class="rg-display-l text-[#ffffff] max-w-4xl">
            Ghar se kaam, <span class="text-[#0ea5e9]">duniya ke liye.</span>
        </h1>
        <p class="mt-5 font-mono text-sm sm:text-base text-[#0ea5e9]">
            Remote work needs structure, trust and clear delivery.
        </p>
        <p class="mt-3 text-sm sm:text-base text-[#ffffff]/80 max-w-3xl leading-relaxed">
            RemoteGhar AI is an AI workforce platform connecting contributors around the world with AI companies that need real human data. Candidates can discover opportunities, and project teams can manage applications, recordings, quality review, and payouts from one place.
        </p>
    </div>
</section>

<section class="py-14 px-4 sm:px-6 max-w-[1280px] mx-auto space-y-12">
    <div>
        <p class="rg-eyebrow mb-2">[ OUR VALUES ]</p>
        <h2 class="rg-display-m text-white mb-6">What we stand for</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-2xl border border-white/10 bg-[#102a43]/85 p-6">
                <div class="font-mono text-xs text-[#0ea5e9] mb-2">01 / TRANSPARENCY</div>
                <h3 class="font-mono font-bold text-lg text-white">Transparency</h3>
                <p class="mt-2 text-xs sm:text-sm text-[#ffffff]/75 leading-relaxed">
                    Pay, deadlines and requirements are visible before anyone signs up.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#102a43]/85 p-6">
                <div class="font-mono text-xs text-[#0ea5e9] mb-2">02 / INCLUSION</div>
                <h3 class="font-mono font-bold text-lg text-white">Inclusion</h3>
                <p class="mt-2 text-xs sm:text-sm text-[#ffffff]/75 leading-relaxed">
                    Projects for every language, region and background — even kids' voice data with parental consent.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#102a43]/85 p-6">
                <div class="font-mono text-xs text-[#0ea5e9] mb-2">03 / QUALITY</div>
                <h3 class="font-mono font-bold text-lg text-white">Quality</h3>
                <p class="mt-2 text-xs sm:text-sm text-[#ffffff]/75 leading-relaxed">
                    Multi-layer QA so our clients' models learn from the best human data.
                </p>
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6 sm:p-10">
        <p class="rg-eyebrow mb-2">[ HOW IT WORKS ]</p>
        <h2 class="rg-display-m text-white">How it works</h2>
        <p class="mt-2 font-mono text-xs sm:text-sm text-[#0ea5e9]">Simple for candidates. Controlled for teams.</p>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-2xl border border-white/10 bg-[#0b1f3a]/90 p-5">
                <div class="font-mono text-2xl font-extrabold text-[#0ea5e9] mb-3">1</div>
                <p class="text-xs sm:text-sm text-[#ffffff]/85 leading-relaxed">
                    Candidates create a RemoteGhar account and apply to public projects.
                </p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#0b1f3a]/90 p-5">
                <div class="font-mono text-2xl font-extrabold text-[#0ea5e9] mb-3">2</div>
                <p class="text-xs sm:text-sm text-[#ffffff]/85 leading-relaxed">
                    HR reviews applications and assigns approved candidates to tasks.
                </p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#0b1f3a]/90 p-5">
                <div class="font-mono text-2xl font-extrabold text-[#0ea5e9] mb-3">3</div>
                <p class="text-xs sm:text-sm text-[#ffffff]/85 leading-relaxed">
                    Candidates complete recordings, annotations, or evaluations from home.
                </p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#0b1f3a]/90 p-5">
                <div class="font-mono text-2xl font-extrabold text-[#0ea5e9] mb-3">4</div>
                <p class="text-xs sm:text-sm text-[#ffffff]/85 leading-relaxed">
                    QA reviews submissions, approves deliverables, and releases payouts.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
