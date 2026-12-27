@extends('layouts.app')

@section('title', 'Calling Team Leads (/lids) — Remote Ghar AI')

@section('content')
<section class="pt-28 sm:pt-36 pb-10 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <p class="rg-eyebrow mb-2">[ DIRECT CALLING TEAM BOARD · NO LOGIN REQUIRED ]</p>
            <h1 class="rg-display-m text-white">
                Calling Leads &amp; <span class="text-[#0ea5e9]">Tracking.</span>
            </h1>
            <p class="mt-2 text-xs sm:text-sm text-white/75 max-w-2xl">
                Direct shareable calling workspace. Tap any number to call, log call outcome, and save follow-up notes in real time.
            </p>
        </div>
        <div class="flex flex-wrap gap-2 font-mono text-xs">
            <span class="px-3.5 py-2 rounded-full bg-[#102a43] border border-white/15 text-white">
                Total Leads: <strong class="text-[#38bdf8]">{{ $leadStats['total'] }}</strong>
            </span>
            <span class="px-3.5 py-2 rounded-full bg-[#102a43] border border-white/15 text-white">
                Interested: <strong class="text-emerald-300">{{ $leadStats['interested'] }}</strong>
            </span>
            <span class="px-3.5 py-2 rounded-full bg-[#102a43] border border-white/15 text-white">
                Total Calls: <strong class="text-amber-300">{{ $leadStats['total_calls'] }}</strong>
            </span>
        </div>
    </div>
</section>

<section class="py-8 px-4 sm:px-6 max-w-[1280px] mx-auto space-y-6">
    {{-- Filter & Search Bar --}}
    <form method="GET" action="{{ route('lids.index') }}" class="rounded-2xl border border-white/15 bg-[#102a43]/90 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search by name, phone, city, caller..."
               class="flex-1 rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-xs sm:text-sm text-white focus:border-[#0ea5e9] focus:outline-none">
        <select name="status" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-xs sm:text-sm text-white">
            <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All Statuses ({{ $leadStats['total'] }})</option>
            <option value="new" {{ $statusFilter === 'new' ? 'selected' : '' }}>New ({{ $leadStats['new'] }})</option>
            <option value="called" {{ $statusFilter === 'called' ? 'selected' : '' }}>Called ({{ $leadStats['called'] }})</option>
            <option value="interested" {{ $statusFilter === 'interested' ? 'selected' : '' }}>Interested ({{ $leadStats['interested'] }})</option>
            <option value="follow_up" {{ $statusFilter === 'follow_up' ? 'selected' : '' }}>Follow Up ({{ $leadStats['follow_up'] }})</option>
            <option value="converted" {{ $statusFilter === 'converted' ? 'selected' : '' }}>Converted ({{ $leadStats['converted'] }})</option>
            <option value="not_interested" {{ $statusFilter === 'not_interested' ? 'selected' : '' }}>Not Interested</option>
        </select>
        <button type="submit" class="rg-pill-btn px-6 py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Filter</button>
    </form>

    <div class="rg-flow-line w-full opacity-70"></div>

    {{-- Leads Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($leads as $lead)
            @php
                $badgeClass = match($lead->status) {
                    'interested', 'converted' => 'bg-emerald-500/15 border-emerald-400/40 text-emerald-300',
                    'follow_up', 'called' => 'bg-sky-500/15 border-sky-400/40 text-sky-300',
                    'not_interested' => 'bg-rose-500/15 border-rose-400/40 text-rose-300',
                    default => 'bg-amber-500/15 border-amber-400/40 text-amber-300',
                };
            @endphp
            <div class="rounded-2xl border border-white/15 bg-[#102a43]/95 p-5 space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <h2 class="font-mono font-bold text-base sm:text-lg text-white">{{ $lead->name }}</h2>
                        <div class="mt-1 flex flex-wrap items-center gap-2 text-xs font-mono text-white/70">
                            @if($lead->city)<span>📍 {{ $lead->city }}</span>@endif
                            @if($lead->source)<span>· Source: {{ $lead->source }}</span>@endif
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full border font-mono text-[10px] uppercase {{ $badgeClass }}">
                        {{ str_replace('_', ' ', $lead->status) }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-[#0b1f3a] border border-white/10 p-3.5">
                    <div>
                        <div class="font-mono text-[10px] text-white/50">PHONE NUMBER</div>
                        <div class="font-mono font-bold text-base text-[#38bdf8]">{{ $lead->phone }}</div>
                        @if($lead->email)
                            <div class="text-[11px] text-white/60">{{ $lead->email }}</div>
                        @endif
                    </div>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $lead->phone) }}"
                       class="rg-pill-btn px-4 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                        📞 Call Now
                    </a>
                </div>

                <div class="flex items-center justify-between text-[11px] font-mono text-white/60">
                    <span>Calls Logged: <strong class="text-white">{{ $lead->call_count }}</strong></span>
                    <span>Last Call: <strong class="text-white">{{ $lead->last_called_at ? $lead->last_called_at->diffForHumans() : 'Not called yet' }}</strong></span>
                </div>

                <form method="POST" action="{{ route('lids.track', $lead) }}" class="space-y-2.5 pt-2 border-t border-white/10 text-xs">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <select name="status" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                            @foreach(['new' => 'New', 'called' => 'Called', 'interested' => 'Interested', 'follow_up' => 'Follow Up', 'converted' => 'Converted', 'not_interested' => 'Not Interested'] as $val => $lbl)
                                <option value="{{ $val }}" {{ $lead->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="assigned_to" value="{{ $lead->assigned_to }}" placeholder="Caller Name"
                               class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                    </div>
                    <textarea name="notes" rows="2" placeholder="Call tracking notes / feedback..."
                              class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">{{ $lead->notes }}</textarea>
                    <div class="flex items-center justify-between gap-2">
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-white/70">
                            <input type="checkbox" name="increment_call" value="1" checked class="rounded bg-[#0b1f3a] border-white/25">
                            <span>+1 Call Count</span>
                        </label>
                        <button type="submit" class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                            Save Call Track ✓
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-white/10 bg-[#102a43]/70 p-10 text-center text-sm text-white/60">
                No leads found yet. Admin or HR can add leads from their panel to share here.
            </div>
        @endforelse
    </div>
</section>
@endsection
