@extends('layouts.app')

@section('title', 'About RemoteGhar — Remote Ghar AI')

@section('content')
<section class="pt-32 pb-14 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ HAMARE BAREME · ABOUT US ]</p>
        <h1 class="rg-display-l text-[#f5f3ef] max-w-4xl">
            About <span class="text-[#fe5015]">RemoteGhar</span>
        </h1>
        <p class="mt-5 font-mono text-sm sm:text-base text-[#fe5015]">
            Remote work needs structure, trust and clear delivery.
        </p>
        <p class="mt-3 text-sm sm:text-base text-[#f5f3ef]/80 max-w-3xl leading-relaxed">
            RemoteGhar brings the public website and audio operations system into one platform. Candidates can discover opportunities. Project teams can manage applications, recordings and review from one place.
        </p>
    </div>
</section>

<section class="py-14 px-4 sm:px-6 max-w-[1280px] mx-auto space-y-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6">
            <div class="font-mono text-xs text-[#fe5015] mb-2">01 / OUR MISSION</div>
            <h2 class="font-mono font-bold text-lg text-white">Our mission</h2>
            <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/75 leading-relaxed">
                Make remote AI data work easier to access while giving teams the tools they need to manage quality responsibly.
            </p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6">
            <div class="font-mono text-xs text-[#fe5015] mb-2">02 / OUR FOCUS</div>
            <h2 class="font-mono font-bold text-lg text-white">Our focus</h2>
            <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/75 leading-relaxed">
                AI audio collection, candidate coordination, task assignment, consent based recording, quality review and delivery exports.
            </p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6">
            <div class="font-mono text-xs text-[#fe5015] mb-2">03 / OUR STANDARD</div>
            <h2 class="font-mono font-bold text-lg text-white">Our standard</h2>
            <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/75 leading-relaxed">
                Clear instructions, fair communication, organised workflows and a cleaner candidate experience from signup to submission.
            </p>
        </div>
    </div>

    <div class="rounded-3xl border border-white/15 bg-[#13132b] p-6 sm:p-10">
        <p class="rg-eyebrow mb-2">[ HOW IT WORKS ]</p>
        <h2 class="rg-display-m text-white">How it works</h2>
        <p class="mt-2 font-mono text-xs sm:text-sm text-[#fe5015]">Simple for candidates. Controlled for teams.</p>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-2xl border border-white/10 bg-[#0f0f24]/90 p-5">
                <div class="font-mono text-2xl font-extrabold text-[#fe5015] mb-3">1</div>
                <p class="text-xs sm:text-sm text-[#f5f3ef]/85 leading-relaxed">
                    Candidates create a RemoteGhar account and apply to public projects.
                </p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#0f0f24]/90 p-5">
                <div class="font-mono text-2xl font-extrabold text-[#fe5015] mb-3">2</div>
                <p class="text-xs sm:text-sm text-[#f5f3ef]/85 leading-relaxed">
                    HR reviews applications and assigns approved candidates to tasks.
                </p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#0f0f24]/90 p-5">
                <div class="font-mono text-2xl font-extrabold text-[#fe5015] mb-3">3</div>
                <p class="text-xs sm:text-sm text-[#f5f3ef]/85 leading-relaxed">
                    Candidates complete recordings using the built in audio tools.
                </p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#0f0f24]/90 p-5">
                <div class="font-mono text-2xl font-extrabold text-[#fe5015] mb-3">4</div>
                <p class="text-xs sm:text-sm text-[#f5f3ef]/85 leading-relaxed">
                    HR reviews submissions and exports approved files for delivery.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
