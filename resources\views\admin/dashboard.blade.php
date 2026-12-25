@extends('layouts.app')

@section('title', 'Admin Dashboard — REMOTE GHAR AI LLP')

@section('content')
<section class="pt-28 sm:pt-32 pb-20 px-4 sm:px-6 max-w-[1280px] mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/10">
        <div>
            <p class="rg-eyebrow mb-1">[ ADMIN OPERATIONS &amp; ANALYTICS ]</p>
            <h1 class="font-mono font-bold text-2xl sm:text-3xl text-white">Remote Ghar Control Center</h1>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="rg-pill-btn px-5 py-2 text-xs border border-white/20 text-white hover:border-[#fe5015]">Logout</button>
        </form>
    </div>

    {{-- Analytics KPI Grid --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mt-6">
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Trainers</div>
            <div class="mt-1 font-mono text-2xl font-bold text-white">{{ $stats['trainers'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Pending QA</div>
            <div class="mt-1 font-mono text-2xl font-bold text-[#fe5015]">{{ $stats['pending_reviews'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Pending Payouts</div>
            <div class="mt-1 font-mono text-2xl font-bold text-amber-300">{{ $stats['pending_payouts'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Paid Out</div>
            <div class="mt-1 font-mono text-2xl font-bold text-emerald-400">₹{{ number_format($stats['total_paid_out'], 0) }}</div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-4">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Inquiries / Audits</div>
            <div class="mt-1 font-mono text-2xl font-bold text-white">{{ $stats['queries_pending'] }} / {{ $stats['gap_audits'] }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-8">
        {{-- Left Column: Submission Verification, Payouts & Inquiries --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Task Submission Verification --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Task Submissions &amp; QA Review</h2>
                @forelse($assignments as $a)
                    <div class="mb-4 last:mb-0 rounded-xl border border-white/10 bg-[#0f0f24]/85 p-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <strong class="text-white">{{ $a->title }}</strong>
                            <span class="font-mono text-[10px] uppercase text-[#fe5015]">{{ $a->status }}</span>
                        </div>
                        <div class="text-[#f5f3ef]/60 mt-1">Trainer: {{ $a->user->name ?? 'N/A' }} · ₹{{ number_format($a->payout_amount, 2) }}</div>
                        @if($a->submission_text)
                            <p class="mt-2 p-2.5 rounded-lg bg-white/5 text-[#f5f3ef]/85">{{ $a->submission_text }}</p>
                        @endif
                        @if($a->status === 'submitted')
                            <form method="POST" action="{{ route('admin.assignments.review', $a) }}" class="mt-3 flex flex-wrap gap-2">
                                @csrf @method('PUT')
                                <input type="number" name="qa_score" min="0" max="100" value="95" required class="w-20 rounded-lg bg-[#13132b] border border-white/20 px-2.5 py-1.5 text-white">
                                <input type="text" name="reviewer_notes" placeholder="QA notes..." class="flex-1 rounded-lg bg-[#13132b] border border-white/20 px-2.5 py-1.5 text-white">
                                <button type="submit" name="status" value="approved" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-mono">Approve</button>
                                <button type="submit" name="status" value="rejected" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white font-mono">Reject</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-[#f5f3ef]/50">No task submissions yet.</p>
                @endforelse
            </div>

            {{-- Payout Management --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Payout Requests</h2>
                @forelse($payouts as $p)
                    <div class="mb-3 last:mb-0 rounded-xl border border-white/10 bg-[#0f0f24]/85 p-4 text-xs">
                        <div class="flex items-center justify-between">
                            <strong class="text-white">{{ $p->user->name ?? 'Trainer' }} — ₹{{ number_format($p->amount, 2) }} ({{ $p->method }})</strong>
                            <span class="font-mono text-[10px] uppercase text-[#fe5015]">{{ $p->status }}</span>
                        </div>
                        <div class="text-[#f5f3ef]/55 mt-0.5">UPI: {{ $p->user->upi_id ?? 'Not set' }}</div>
                        <form method="POST" action="{{ route('admin.payouts.update', $p) }}" class="mt-2.5 flex flex-wrap gap-2">
                            @csrf @method('PUT')
                            <select name="status" class="rounded-lg bg-[#13132b] border border-white/20 px-2.5 py-1.5 text-white">
                                <option value="pending" @selected($p->status==='pending')>Pending</option>
                                <option value="processing" @selected($p->status==='processing')>Processing</option>
                                <option value="completed" @selected($p->status==='completed')>Completed</option>
                                <option value="rejected" @selected($p->status==='rejected')>Rejected</option>
                            </select>
                            <input type="text" name="reference_no" value="{{ $p->reference_no }}" placeholder="UTR / Ref No." class="flex-1 rounded-lg bg-[#13132b] border border-white/20 px-2.5 py-1.5 text-white">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#fe5015] text-white font-mono">Update</button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-[#f5f3ef]/50">No payout requests yet.</p>
                @endforelse
            </div>

            {{-- Contact Inquiries --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Contact Inquiries</h2>
                @forelse($queries as $q)
                    <div class="mb-3 last:mb-0 rounded-xl border border-white/10 bg-[#0f0f24]/85 p-4 text-xs">
                        <div class="flex items-center justify-between">
                            <strong class="text-white">{{ $q->name }} ({{ $q->persona_type }})</strong>
                            <span class="font-mono text-[10px] uppercase text-[#fe5015]">{{ $q->status }}</span>
                        </div>
                        <div class="text-[#f5f3ef]/55">{{ $q->contact }} · {{ $q->service_interest }}</div>
                        <p class="mt-2 text-[#f5f3ef]/85">{{ $q->question }}</p>
                    </div>
                @empty
                    <p class="text-xs text-[#f5f3ef]/50">No inquiries yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Right Column: Create Project, Assign Task, Trainers, Broadcast Notification --}}
        <div class="lg:col-span-5 space-y-6">
            {{-- Create Project --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Create New Project</h2>
                <form method="POST" action="{{ route('admin.projects.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="text" name="title" required placeholder="Project Title" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" name="category" value="RLHF & Alignment" required placeholder="Category" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                        <input type="text" name="language" value="Hindi / Multilingual" required placeholder="Language" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" name="service_type" value="AI Model Training" required placeholder="Service Type" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                        <input type="number" name="task_rate" value="75" min="1" required placeholder="Rate ₹" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    </div>
                    <textarea name="description" rows="2" required placeholder="Project instructions..." class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white"></textarea>
                    <input type="hidden" name="status" value="available">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="date" name="start_date" value="{{ date('Y-m-d') }}" required class="rounded-lg bg-[#0f0f24] border border-white/20 px-2 py-2 text-white">
                        <input type="date" name="end_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required class="rounded-lg bg-[#0f0f24] border border-white/20 px-2 py-2 text-white">
                        <input type="date" name="deadline" value="{{ date('Y-m-d', strtotime('+25 days')) }}" required class="rounded-lg bg-[#0f0f24] border border-white/20 px-2 py-2 text-white">
                    </div>
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs bg-[#fe5015] text-white">Publish Project</button>
                </form>
            </div>

            {{-- Assign Task to Trainer --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Assign Task to Trainer</h2>
                <form method="POST" action="{{ route('admin.assignments.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <select name="user_id" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                        @foreach($trainers as $t)
                            <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->city }})</option>
                        @endforeach
                    </select>
                    <select name="project_id" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                        @foreach($projects as $pr)
                            <option value="{{ $pr->id }}">{{ $pr->title }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="title" required placeholder="Task Batch Title" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <input type="number" name="payout_amount" value="100" min="1" required placeholder="Payout ₹" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs border border-[#fe5015] text-[#fe5015] hover:bg-[#fe5015] hover:text-white">Assign Task</button>
                </form>
            </div>

            {{-- Registered Trainers --}}
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Registered Trainers</h2>
                <div class="space-y-2.5 text-xs max-h-60 overflow-y-auto">
                    @foreach($trainers as $t)
                        <div class="flex items-center justify-between p-2.5 rounded-xl border border-white/10 bg-[#0f0f24]/80">
                            <div>
                                <div class="font-bold text-white">{{ $t->name }}</div>
                                <div class="text-[#f5f3ef]/55">{{ $t->languages }} · {{ $t->tier }}</div>
                            </div>
                            <form method="POST" action="{{ route('admin.trainers.verify', $t) }}">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded-full font-mono text-[10px] {{ $t->is_verified ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                    {{ $t->is_verified ? 'Verified' : 'Verify' }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
