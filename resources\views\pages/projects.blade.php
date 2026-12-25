@extends('layouts.app')

@section('title', 'Projects — REMOTE GHAR AI LLP')

@section('content')
<section class="pt-32 pb-12 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="rg-eyebrow mb-3">[ ACTIVE PROGRAMMES ]</p>
            <h1 class="rg-display-l text-[#f5f3ef]">Live <span class="text-[#fe5015]">Projects.</span></h1>
            <p class="mt-4 text-sm text-[#f5f3ef]/75 max-w-2xl">
                Browse active AI data collection, annotation, and RLHF programmes managed by Remote Ghar AI LLP.
            </p>
        </div>
        <a href="{{ route('register') }}" class="rg-pill-btn px-6 py-3 text-xs bg-[#fe5015] text-white self-start md:self-auto">
            Register to Claim Tasks →
        </a>
    </div>
</section>

<section class="py-12 px-4 sm:px-6 max-w-[1280px] mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($projects as $project)
            <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full bg-[#fe5015]/15 border border-[#fe5015]/30 font-mono text-[10px] uppercase text-[#fe5015]">
                            {{ str_replace('_', ' ', $project->status) }}
                        </span>
                        <span class="font-mono text-xs text-[#f5f3ef]/65">{{ $project->language }}</span>
                    </div>
                    <h2 class="font-mono font-bold text-lg sm:text-xl text-white">{{ $project->title }}</h2>
                    <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/70 leading-relaxed">{{ $project->description }}</p>
                </div>

                <div class="mt-6 pt-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
                    <div>
                        <span class="text-[#f5f3ef]/60">Rate:</span>
                        <strong class="text-white">₹{{ number_format($project->task_rate ?? 50, 2) }}/task</strong>
                        <span class="mx-2 text-white/20">·</span>
                        <span class="text-[#f5f3ef]/60">Deadline: {{ $project->deadline->format('d M Y') }}</span>
                    </div>

                    @auth
                        @if(!Auth::user()->is_admin)
                            <form method="POST" action="{{ route('trainer.projects.claim', $project) }}">
                                @csrf
                                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs bg-[#fe5015] text-white hover:bg-[#e5450e]">
                                    Claim Task →
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-[#fe5015] hover:underline">Login to claim →</a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-white/10 bg-[#13132b]/70 p-10 text-center text-sm text-[#f5f3ef]/60">
                No projects published yet. Admins can add projects from the Admin Console.
            </div>
        @endforelse
    </div>
</section>
@endsection
