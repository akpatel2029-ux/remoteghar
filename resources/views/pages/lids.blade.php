@extends('layouts.app')

@section('title', 'Calling Sheet & Leads (/lead) — Remote Ghar AI')

@section('content')
<section class="pt-28 sm:pt-36 pb-10 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <p class="rg-eyebrow mb-2">[ CALLING SHEET &amp; LEAD MANAGEMENT · /lead ]</p>
            <h1 class="rg-display-m text-white">
                Calling Sheet &amp; <span class="text-[#0ea5e9]">Leads.</span>
            </h1>
            <p class="mt-2 text-xs sm:text-sm text-white/75 max-w-2xl">
                Direct calling sheet workspace (no login required). Upload Excel/CSV lead sheets in bulk, tap any number to call, and track call outcomes live.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 font-mono text-xs">
            <span class="px-3.5 py-2 rounded-full bg-[#102a43] border border-white/15 text-white">
                Total: <strong class="text-[#38bdf8]">{{ $leadStats['total'] }}</strong>
            </span>
            <span class="px-3.5 py-2 rounded-full bg-[#102a43] border border-white/15 text-white">
                Interested: <strong class="text-emerald-300">{{ $leadStats['interested'] }}</strong>
            </span>
            <span class="px-3.5 py-2 rounded-full bg-[#102a43] border border-white/15 text-white">
                Calls: <strong class="text-amber-300">{{ $leadStats['total_calls'] }}</strong>
            </span>
            <a href="{{ route('lead.export') }}" class="rg-pill-btn px-4 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                Export Calling Sheet CSV ↓
            </a>
        </div>
    </div>
</section>

<section class="py-8 px-4 sm:px-6 max-w-[1280px] mx-auto space-y-6">
    {{-- Bulk Excel / CSV Import + Single Lead Add --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-2xl border border-[#0ea5e9]/40 bg-[#102a43] p-5">
            <h2 class="font-mono font-bold text-base text-white mb-1">Bulk Upload Leads (Excel .xlsx / CSV)</h2>
            <p class="text-[11px] text-white/65 mb-3">Columns: Name, Phone, Email (optional), City (optional), Caller (optional), Notes (optional)</p>
            <form method="POST" action="{{ route('lead.bulk-import') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="file" name="lead_file" accept=".csv,.txt,.xlsx"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                    <input type="text" name="default_assigned_to" placeholder="Default Caller Name (optional)"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                </div>
                <textarea name="bulk_text" rows="2" placeholder="Or paste multiple rows here (Name, Phone, City)..."
                          class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white"></textarea>
                <button type="submit" class="rg-pill-btn px-5 py-2 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                    Generate Calling Sheet from File / Paste →
                </button>
            </form>
        </div>

        <div class="lg:col-span-5 rounded-2xl border border-white/15 bg-[#102a43] p-5">
            <h2 class="font-mono font-bold text-base text-white mb-3">Quick Add Single Lead</h2>
            <form method="POST" action="{{ route('lead.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                @csrf
                <input type="text" name="name" required placeholder="Name *" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                <input type="text" name="phone" required placeholder="Phone *" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                <input type="text" name="city" placeholder="City" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                <input type="text" name="assigned_to" placeholder="Caller Name" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                <button type="submit" class="sm:col-span-2 rg-pill-btn py-2 text-xs border border-[#0ea5e9] text-[#38bdf8] hover:bg-[#0ea5e9] hover:text-white">
                    + Add Lead
                </button>
            </form>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <form method="GET" action="{{ route('lead.index') }}" class="rounded-2xl border border-white/15 bg-[#102a43]/90 p-4 flex flex-col sm:flex-row gap-3">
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

    {{-- Calling Sheet Table --}}
    <div class="rounded-3xl border border-white/15 bg-[#102a43] p-4 sm:p-6 overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse min-w-[820px]">
            <thead>
                <tr class="border-b border-white/15 font-mono text-[10px] uppercase text-white/60">
                    <th class="py-3 pr-3"># / Lead</th>
                    <th class="py-3 pr-3">Phone &amp; Call</th>
                    <th class="py-3 pr-3">Status</th>
                    <th class="py-3 pr-3">Caller</th>
                    <th class="py-3 pr-3">Notes</th>
                    <th class="py-3">Save</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse($leads as $idx => $lead)
                    <tr>
                        <td class="py-3 pr-3 align-top">
                            <div class="font-bold text-white">{{ $idx + 1 }}. {{ $lead->name }}</div>
                            <div class="text-[11px] text-white/60">{{ $lead->city ?: 'India' }} · Calls: <strong class="text-[#38bdf8]">{{ $lead->call_count }}</strong></div>
                        </td>
                        <td class="py-3 pr-3 align-top">
                            <div class="font-mono font-bold text-[#38bdf8]">{{ $lead->phone }}</div>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $lead->phone) }}"
                               class="inline-flex mt-1 px-3 py-1 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white font-mono text-[10px]">
                                📞 Call
                            </a>
                        </td>
                        <td colspan="4" class="py-3 align-top">
                            <form method="POST" action="{{ route('lead.track', $lead) }}" class="grid grid-cols-12 gap-2 items-center">
                                @csrf
                                <div class="col-span-3">
                                    <select name="status" class="w-full rounded-lg bg-[#0b1f3a] border border-white/20 px-2.5 py-1.5 text-white">
                                        @foreach(['new' => 'New', 'called' => 'Called', 'interested' => 'Interested', 'follow_up' => 'Follow Up', 'converted' => 'Converted', 'not_interested' => 'Not Interested'] as $val => $lbl)
                                            <option value="{{ $val }}" {{ $lead->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-3">
                                    <input type="text" name="assigned_to" value="{{ $lead->assigned_to }}" placeholder="Caller"
                                           class="w-full rounded-lg bg-[#0b1f3a] border border-white/20 px-2.5 py-1.5 text-white">
                                </div>
                                <div class="col-span-4">
                                    <input type="text" name="notes" value="{{ $lead->notes }}" placeholder="Call feedback / notes"
                                           class="w-full rounded-lg bg-[#0b1f3a] border border-white/20 px-2.5 py-1.5 text-white">
                                </div>
                                <div class="col-span-2 flex items-center gap-1.5">
                                    <input type="hidden" name="increment_call" value="1">
                                    <button type="submit" class="w-full rg-pill-btn py-1.5 text-[11px] bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                                        Save ✓
                                    </button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-white/55">
                            No leads yet. Upload an Excel/CSV file above or add a lead to generate your Calling Sheet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
