@extends('layouts.app')

@section('title', 'Your Team — Remote Ghar AI')

@section('content')
<section class="pt-32 pb-12 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ YOUR TEAM ]</p>
        <h1 class="rg-display-l text-[#f5f3ef]">Meet <span class="text-[#fe5015]">Your Team.</span></h1>
        <p class="mt-4 text-sm text-[#f5f3ef]/75 max-w-2xl">
            Team members, photos, and details published by the Remote Ghar AI Admin appear here for everyone.
        </p>
    </div>
</section>

<section class="py-12 px-4 sm:px-6 max-w-[1280px] mx-auto">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($teamMembers as $member)
            <div class="rounded-2xl border border-white/15 bg-[#13132b]/85 p-6 flex flex-col items-center text-center">
                @if($member->image_url)
                    <img src="{{ $member->image_url }}" alt="{{ $member->name }}"
                         class="w-24 h-24 rounded-2xl object-cover border border-[#fe5015]/40 shadow-lg mb-4">
                @else
                    <div class="w-24 h-24 rounded-2xl bg-[#fe5015]/20 border border-[#fe5015]/40 text-white font-mono text-2xl font-bold flex items-center justify-center mb-4">
                        {{ strtoupper(substr($member->name, 0, 2)) }}
                    </div>
                @endif
                <h2 class="font-mono font-bold text-lg text-white">{{ $member->name }}</h2>
                <p class="font-mono text-xs text-[#fe5015] mt-1">{{ $member->role }}</p>
                @if($member->bio)
                    <p class="mt-3 text-xs sm:text-sm text-[#f5f3ef]/75 leading-relaxed">{{ $member->bio }}</p>
                @endif
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-white/10 bg-[#13132b]/70 p-10 text-center text-sm text-[#f5f3ef]/60">
                No team members added yet. Admin can add team photos and descriptions from the Admin Console.
            </div>
        @endforelse
    </div>
</section>
@endsection
