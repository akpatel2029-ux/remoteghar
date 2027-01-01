@extends('layouts.app')

@section('title', $project->title . ' — Remote Ghar AI')

@section('content')
<section class="pt-28 sm:pt-36 pb-12 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1040px] mx-auto">
        <a href="{{ route('projects.index') }}" class="font-mono text-xs text-[#38bdf8] hover:underline">← Back to All Projects</a>
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <span class="px-3 py-1 rounded-full bg-[#0ea5e9]/15 border border-[#0ea5e9]/30 font-mono text-[10px] uppercase text-[#38bdf8]">
                {{ $project->category }}
            </span>
            <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15 font-mono text-[10px] uppercase text-white">
                {{ $project->language }}
            </span>
        </div>
        <h1 class="mt-4 rg-display-m text-white">{{ $project->title }}</h1>
    </div>
</section>

<section class="py-12 px-4 sm:px-6 max-w-[1040px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-8 rounded-3xl border border-white/15 bg-[#102a43]/90 p-7 sm:p-9 space-y-6">
        <div>
            <p class="rg-eyebrow mb-2">[ PROJECT BRIEF ]</p>
            <p class="text-sm sm:text-base text-white/85 leading-relaxed whitespace-pre-line">{{ $project->description }}</p>
        </div>

        <div class="rg-flow-line w-full opacity-75"></div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 font-mono text-xs">
            <div class="rounded-2xl bg-[#0b1f3a] border border-white/10 p-4">
                <div class="text-white/50 text-[10px]">START DATE</div>
                <div class="mt-1 font-bold text-white">{{ optional($project->start_date)->format('d M Y') ?? 'Open' }}</div>
            </div>
            <div class="rounded-2xl bg-[#0b1f3a] border border-white/10 p-4">
                <div class="text-white/50 text-[10px]">END DATE</div>
                <div class="mt-1 font-bold text-[#38bdf8]">{{ optional($project->end_date)->format('d M Y') ?? 'Ongoing' }}</div>
            </div>
            <div class="rounded-2xl bg-[#0b1f3a] border border-white/10 p-4">
                <div class="text-white/50 text-[10px]">OPENINGS</div>
                <div class="mt-1 font-bold text-emerald-300">{{ $project->positions_info ?: 'Open' }}</div>
            </div>
        </div>
    </div>

    <aside class="lg:col-span-4 rounded-3xl border border-[#0ea5e9]/40 bg-[#102a43] p-6 space-y-4">
        <div class="font-mono text-xs text-white/60">COMPENSATION RATE</div>
        <div class="font-mono font-bold text-3xl text-white">₹{{ number_format($project->task_rate ?? 50, 0) }}<span class="text-sm font-normal text-white/60">/task</span></div>
        <div class="text-xs text-emerald-300 font-mono">Payment via Bank-to-Bank &amp; UPI</div>

        @if($project->status !== 'completed')
            <form method="POST" action="{{ route('projects.apply', $project) }}">
                @csrf
                <button type="submit" class="w-full rg-pill-btn py-3 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                    Apply This Project →
                </button>
            </form>
            @if(auth()->check() && !auth()->user()->is_admin)
                <a href="{{ route('trainer.dashboard') }}#transcription-tasks"
                   class="w-full rg-pill-btn py-3 text-xs bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold">
                    Open My Task Queue →
                </a>
            @endif
            @if($project->whatsapp_group_link)
                <a href="{{ $project->whatsapp_group_link }}" target="_blank" rel="noopener"
                   class="w-full rg-pill-btn py-3 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                    Join Project Group ↗
                </a>
            @endif
        @else
            <div class="rounded-xl bg-white/5 border border-white/10 p-3 text-center font-mono text-xs text-white/60">
                Project Completed / Closed
            </div>
        @endif
    </aside>
</section>
@endsection
