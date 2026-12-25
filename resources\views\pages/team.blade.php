@extends('layouts.app')

@section('title', 'Our Team — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
<section class="bg-white border-b border-zinc-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <h1 class="text-xl sm:text-2xl font-bold text-zinc-900">Our Team &amp; Trusted Team</h1>
        <p class="mt-1 text-xs sm:text-sm text-zinc-600 max-w-2xl">
            Meet the core leadership and our verified trusted team partners.
        </p>
    </div>
</section>

<section class="py-5 sm:py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <h2 class="text-lg font-bold text-zinc-900 mb-4">Our Team</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse($ourTeam as $member)
                <div class="bg-white rounded-lg border border-zinc-200 p-4 sm:p-5 flex sm:flex-col items-center sm:text-center gap-3.5 sm:gap-0">
                    @if($member->image_url)
                        <img src="{{ $member->image_url }}" alt="{{ $member->name }}" class="w-14 h-14 sm:w-20 sm:h-20 rounded-full object-cover border border-zinc-200 shrink-0">
                    @else
                        <div class="w-14 h-14 sm:w-20 sm:h-20 rounded-full bg-zinc-800 text-white text-base sm:text-lg font-bold flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($member->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0 sm:mt-3">
                        <h3 class="text-sm sm:text-base font-bold text-zinc-900 truncate">{{ $member->name }}</h3>
                        <p class="text-xs font-medium text-emerald-700 mt-0.5">{{ $member->role }}</p>
                        @if($member->bio)
                            <p class="mt-1.5 text-xs text-zinc-600 leading-relaxed">{{ $member->bio }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full p-8 text-center bg-white rounded-lg border border-zinc-200">
                    <h3 class="text-base font-bold text-zinc-900">Team Members Coming Soon</h3>
                    <p class="mt-1 text-xs sm:text-sm text-zinc-600">Team member profiles and photos from the <code>Img/</code> folder will appear here once added.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h2 class="text-lg font-bold text-zinc-900">Our Trusted Team</h2>
                <span class="text-xs text-zinc-500 sm:hidden">Swipe →</span>
            </div>

            @if($trustedTeam->isNotEmpty())
                <div class="trusted-wrap overflow-x-auto sm:overflow-hidden no-scrollbar rounded-lg bg-white border border-zinc-200 py-4 px-3 sm:px-2">
                    <div class="trusted-track flex gap-3 sm:gap-4">
                        @foreach([$trustedTeam, $trustedTeam] as $loopIdx => $loopList)
                            @foreach($loopList as $partner)
                                <div class="{{ $loopIdx === 1 ? 'hidden sm:flex' : 'flex' }} w-64 shrink-0 p-3.5 rounded-md bg-zinc-50 border border-zinc-200 items-center gap-3">
                                    @if($partner->image_url)
                                        <img src="{{ $partner->image_url }}" alt="{{ $partner->name }}" class="w-10 h-10 rounded-md object-cover border border-zinc-200 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-md bg-emerald-800 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($partner->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <h4 class="font-semibold text-zinc-900 text-sm truncate">{{ $partner->name }}</h4>
                                        <p class="text-xs text-emerald-700 truncate">{{ $partner->role }}</p>
                                        @if($partner->bio)
                                            <p class="text-[11px] text-zinc-500 truncate">{{ $partner->bio }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @else
                <div class="p-6 text-center bg-white rounded-lg border border-zinc-200 text-sm text-zinc-500">
                    No trusted team partners added yet.
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
