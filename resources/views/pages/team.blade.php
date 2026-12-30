@extends('layouts.app')

@section('title', 'Your Team — Remote Ghar AI')

@section('content')
<section class="pt-32 pb-12 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ THE FLOOR · YOUR TEAM ]</p>
        <h1 class="rg-display-l text-[#ffffff]">Our Smart <span class="text-[#0ea5e9]">Team.</span></h1>
        <p class="mt-4 text-sm sm:text-base text-[#ffffff]/75 max-w-2xl">
            A floor of 500+ annotators and QC specialists across 26 languages, image and video. Meet the people behind Remote Ghar AI's multilingual data work.
        </p>
    </div>
</section>

<section class="py-12 px-4 sm:px-6 max-w-[1280px] mx-auto">
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-5">
        @forelse($teamMembers as $member)
            <figure class="group rounded-2xl border border-white/15 bg-[#102a43]/85 overflow-hidden shadow-lg hover:border-[#0ea5e9]/60 transition-all">
                @if($member->image_url)
                    <div class="aspect-square w-full overflow-hidden bg-[#0b1f3a]">
                        <img src="{{ $member->image_url }}" alt="{{ $member->name }}" loading="lazy"
                             class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
                    </div>
                @else
                    <div class="aspect-square w-full bg-[#0ea5e9]/20 text-white font-mono text-3xl font-bold flex items-center justify-center">
                        {{ strtoupper(substr($member->name, 0, 2)) }}
                    </div>
                @endif
                <figcaption class="p-4">
                    <h2 class="font-mono font-bold text-xs sm:text-sm uppercase tracking-wider text-white truncate" title="{{ $member->name }}">{{ $member->name }}</h2>
                    @if($member->role)
                        <p class="font-mono text-[10px] text-[#38bdf8] mt-1 truncate">{{ $member->role }}</p>
                    @endif
                </figcaption>
            </figure>
        @empty
            <div class="col-span-full rounded-2xl border border-white/10 bg-[#102a43]/70 p-10 text-center text-sm text-[#ffffff]/60">
                No team members added yet. Admin can add team photos and descriptions from the Admin Console.
            </div>
        @endforelse
    </div>
</section>
@endsection
