@extends('layouts.app')

@section('title', 'Our Team — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-9">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">People &amp; Partners</p>
        <h1 class="mt-1.5 text-2xl sm:text-3xl font-bold text-slate-900">Our Team &amp; Trusted Team</h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">
            Meet the core leadership and our verified trusted team partners.
        </p>
    </div>
</section>

<section class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-5">Our Team</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            @forelse($ourTeam as $member)
                <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 text-center">
                    @if($member->image_url)
                        <img src="{{ $member->image_url }}" alt="{{ $member->name }}" class="w-20 h-20 rounded-full object-cover mx-auto border border-slate-200">
                    @else
                        <div class="w-20 h-20 rounded-full bg-slate-800 text-white text-xl font-bold flex items-center justify-center mx-auto">
                            {{ strtoupper(substr($member->name, 0, 2)) }}
                        </div>
                    @endif
                    <h3 class="mt-4 text-base sm:text-lg font-bold text-slate-900">{{ $member->name }}</h3>
                    <p class="text-xs font-semibold text-emerald-700 uppercase tracking-wide mt-0.5">{{ $member->role }}</p>
                    @if($member->bio)
                        <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $member->bio }}</p>
                    @endif
                </div>
            @empty
                <div class="col-span-full p-8 sm:p-10 text-center bg-white rounded-xl border border-slate-200">
                    <h3 class="text-lg font-bold text-slate-900">Team Members Coming Soon</h3>
                    <p class="mt-1.5 text-sm text-slate-600">Team member profiles and photos from the <code>Img/</code> folder will appear here once added.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Verified Network</span>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mt-0.5">Our Trusted Team Slideshow</h2>
                </div>
                <span class="text-xs text-slate-500 hidden sm:inline">Hover to pause slideshow</span>
            </div>

            @if($trustedTeam->isNotEmpty())
                <div class="trusted-wrap overflow-hidden rounded-xl bg-white border border-slate-200 py-5 px-2">
                    <div class="trusted-track gap-4">
                        @foreach([$trustedTeam, $trustedTeam] as $loopList)
                            @foreach($loopList as $partner)
                                <div class="w-64 sm:w-72 shrink-0 mx-2 p-4 rounded-lg bg-slate-50 border border-slate-200 flex items-center gap-3.5">
                                    @if($partner->image_url)
                                        <img src="{{ $partner->image_url }}" alt="{{ $partner->name }}" class="w-11 h-11 rounded-lg object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-11 h-11 rounded-lg bg-emerald-800 text-white font-bold text-sm flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($partner->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-slate-900 text-sm truncate">{{ $partner->name }}</h4>
                                        <p class="text-xs font-medium text-emerald-700 truncate">{{ $partner->role }}</p>
                                        @if($partner->bio)
                                            <p class="text-[11px] text-slate-500 truncate">{{ $partner->bio }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @else
                <div class="p-8 text-center bg-white rounded-xl border border-slate-200 text-sm text-slate-500">
                    No trusted team partners added yet.
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
