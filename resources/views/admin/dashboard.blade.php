@extends('layouts.app')

@section('title', 'Admin Dashboard — Remote Ghar AI')

@section('content')
<section class="pt-28 sm:pt-32 pb-20 px-4 sm:px-6 max-w-[1320px] mx-auto space-y-6">
    {{-- Top Control Bar --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-white/10">
        <div>
            <p class="rg-eyebrow mb-1">[ ADMIN CONTROL CENTER ]</p>
            <h1 class="font-mono font-bold text-2xl sm:text-3xl text-white">Remote Ghar AI Control Center</h1>
            <p class="text-xs text-white/60 mt-1">Signed in as <strong class="text-white">{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('hr.index') }}" class="rg-pill-btn px-3.5 py-2 text-xs border border-white/20 text-white hover:border-[#0ea5e9]">HR Panel ↗</a>
            <a href="{{ route('vendor.panel') }}" class="rg-pill-btn px-3.5 py-2 text-xs border border-white/20 text-white hover:border-[#0ea5e9]">Vendor Panel ↗</a>
            <a href="{{ $sheetUrl ?? 'https://docs.google.com/spreadsheets/d/1jUkiKyINuN46-TPYocTNsvK6bgl_UeSwJmNBLFxKTCQ/edit' }}"
               target="_blank" rel="noopener"
               class="rg-pill-btn px-3.5 py-2 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                Open Google Sheet ↗
            </a>
            <form method="POST" action="{{ route('admin.sheets.sync') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-3.5 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">Sync Sheet</button>
            </form>
            <form method="POST" action="{{ route('admin.sheets.restore') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-3.5 py-2 text-xs border border-emerald-400/50 text-emerald-300 hover:bg-emerald-600/20">Restore Sheet</button>
            </form>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs border border-white/20 text-white hover:border-rose-400">Logout</button>
            </form>
        </div>
    </div>

    {{-- Main Workspace: Left Sidebar + Focused Tab View --}}
    <div class="grid grid-cols-1 lg:grid-cols-[250px_1fr] gap-6 items-start">
        <aside class="lg:sticky lg:top-24 rounded-2xl border border-white/15 bg-[#102a43] p-3 space-y-1.5 font-mono text-xs">
            <div class="px-3 py-2 text-[10px] uppercase tracking-widest text-[#38bdf8] border-b border-white/10 mb-2">
                Admin Navigation
            </div>
            @php
                $adminNav = [
                    'overview' => ['label' => 'Overview & KPIs', 'badge' => null],
                    'users' => ['label' => 'Registered Users', 'badge' => ($allUsers ?? collect())->count()],
                    'payments' => ['label' => 'Payments & Sheet', 'badge' => ($paymentDetails ?? collect())->count()],
                    'projects' => ['label' => 'Projects, QA & Team', 'badge' => $stats['projects']],
                    'vendors' => ['label' => 'Vendor Applications', 'badge' => $stats['vendors_pending']],
                    'leads' => ['label' => 'Calling Leads (/lead)', 'badge' => $stats['leads_total']],
                    'mail' => ['label' => 'Bulk Mail & Logs', 'badge' => $mailStats['passed'] ?? 0],
                    'certs' => ['label' => 'Certificates', 'badge' => $certifications->count()],
                    'tickets' => ['label' => 'Support Tickets', 'badge' => $stats['queries_pending']],
                    'account' => ['label' => 'Settings, HR & Profile', 'badge' => null],
                ];
            @endphp
            @foreach($adminNav as $secKey => $secMeta)
                <button type="button" onclick="showAdminTab('{{ $secKey }}')" id="admin-nav-{{ $secKey }}"
                        class="admin-nav-btn w-full flex items-center justify-between gap-2 text-left px-3.5 py-2.5 rounded-xl border transition-colors {{ $secKey === 'overview' ? 'bg-[#0ea5e9] border-[#0ea5e9] text-white' : 'border-transparent bg-[#0b1f3a]/60 text-white/75 hover:border-[#0ea5e9]/60 hover:text-white' }}">
                    <span class="truncate">{{ $secMeta['label'] }}</span>
                    @if($secMeta['badge'] !== null)
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-black/25 text-white/90 shrink-0">{{ $secMeta['badge'] }}</span>
                    @endif
                </button>
            @endforeach
        </aside>

        <div class="min-w-0 space-y-6">
            {{-- 1. OVERVIEW TAB --}}
            <div id="admin-tab-overview" class="admin-tab-panel space-y-6">
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3">
                    <button type="button" onclick="showAdminTab('projects')" class="text-left rounded-2xl border border-white/10 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="font-mono text-[10px] uppercase text-white/55">Projects</div>
                        <div class="mt-1 font-mono text-2xl font-bold text-white">{{ $stats['projects'] }}</div>
                        <div class="text-[10px] text-[#38bdf8] mt-0.5">Live: {{ $stats['live_projects'] }} →</div>
                    </button>
                    <button type="button" onclick="showAdminTab('users')" class="text-left rounded-2xl border border-white/10 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="font-mono text-[10px] uppercase text-white/55">Total Users</div>
                        <div class="mt-1 font-mono text-2xl font-bold text-white">{{ $stats['all_users'] }}</div>
                        <div class="text-[10px] text-emerald-300 mt-0.5">Trainers: {{ $stats['trainers'] }} →</div>
                    </button>
                    <button type="button" onclick="showAdminTab('payments')" class="text-left rounded-2xl border border-white/10 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="font-mono text-[10px] uppercase text-white/55">Payment Forms</div>
                        <div class="mt-1 font-mono text-2xl font-bold text-emerald-300">{{ ($paymentDetails ?? collect())->count() }}</div>
                        <div class="text-[10px] text-amber-300 mt-0.5">Payouts Pending: {{ $stats['pending_payouts'] }} →</div>
                    </button>
                    <button type="button" onclick="showAdminTab('vendors')" class="text-left rounded-2xl border border-white/10 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="font-mono text-[10px] uppercase text-white/55">Pending Vendors</div>
                        <div class="mt-1 font-mono text-2xl font-bold text-[#0ea5e9]">{{ $stats['vendors_pending'] }}</div>
                        <div class="text-[10px] text-white/50 mt-0.5">Total: {{ $vendors->count() }} →</div>
                    </button>
                    <button type="button" onclick="showAdminTab('tickets')" class="text-left rounded-2xl border border-white/10 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="font-mono text-[10px] uppercase text-white/55">Pending Tickets</div>
                        <div class="mt-1 font-mono text-2xl font-bold text-amber-300">{{ $stats['queries_pending'] }}</div>
                        <div class="text-[10px] text-white/50 mt-0.5">Total: {{ $queries->count() }} →</div>
                    </button>
                    <button type="button" onclick="showAdminTab('mail')" class="text-left rounded-2xl border border-white/10 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="font-mono text-[10px] uppercase text-white/55">Mail Pass / Fail</div>
                        <div class="mt-1 font-mono text-2xl font-bold">
                            <span class="text-emerald-400">{{ $mailStats['passed'] ?? 0 }}</span>
                            <span class="text-white/35 text-lg">/</span>
                            <span class="text-rose-400">{{ $mailStats['failed'] ?? 0 }}</span>
                        </div>
                        <div class="text-[10px] text-white/50 mt-0.5">Total: {{ $mailStats['total'] ?? 0 }} →</div>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-3">
                        <h2 class="font-mono font-bold text-base text-white">Quick Actions</h2>
                        <div class="grid grid-cols-2 gap-2.5 font-mono text-xs">
                            <button type="button" onclick="showAdminTab('projects')" class="p-3 rounded-xl bg-[#0b1f3a] border border-white/10 hover:border-[#0ea5e9] text-left text-white">+ Add New Project</button>
                            <button type="button" onclick="showAdminTab('payments')" class="p-3 rounded-xl bg-[#0b1f3a] border border-white/10 hover:border-[#0ea5e9] text-left text-emerald-300">↓ Payment Sheet (CSV)</button>
                            <button type="button" onclick="showAdminTab('mail')" class="p-3 rounded-xl bg-[#0b1f3a] border border-white/10 hover:border-[#0ea5e9] text-left text-[#38bdf8]">✉ Send Bulk Mail</button>
                            <a href="{{ route('lead.index') }}" target="_blank" class="p-3 rounded-xl bg-[#0b1f3a] border border-white/10 hover:border-[#0ea5e9] text-left text-white">↗ Open /lead Sheet</a>
                        </div>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-3">
                        <h2 class="font-mono font-bold text-base text-white">Recent Support Tickets</h2>
                        <div class="space-y-2 text-xs">
                            @forelse($queries->take(3) as $rq)
                                <div class="p-3 rounded-xl bg-[#0b1f3a] border border-white/10 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-bold text-white truncate">{{ $rq->name }} · {{ $rq->ticket_id ?? ('#'.$rq->id) }}</div>
                                        <div class="text-white/60 truncate">{{ $rq->question }}</div>
                                    </div>
                                    <button type="button" onclick="showAdminTab('tickets')" class="px-2.5 py-1 rounded-lg bg-[#0ea5e9] text-white font-mono text-[10px] shrink-0">View</button>
                                </div>
                            @empty
                                <p class="text-white/50">No tickets yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. REGISTERED USERS TAB --}}
            <div id="admin-tab-users" class="admin-tab-panel hidden rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-mono font-bold text-lg text-white">Registered Users ({{ ($allUsers ?? collect())->count() }})</h2>
                        <p class="text-xs text-white/60">Manage trainers, vendors, HR accounts, and verification status.</p>
                    </div>
                    <input type="text" oninput="filterAdminUsers(this.value)" placeholder="Search name, email, role, UPI..."
                           class="w-full sm:w-64 rounded-xl bg-[#0b1f3a] border border-white/20 px-3.5 py-2 text-xs text-white focus:border-[#0ea5e9] focus:outline-none">
                </div>
                <div class="space-y-2.5 max-h-[600px] overflow-y-auto text-xs">
                    @forelse($allUsers ?? [] as $regUser)
                        <div data-user-search="{{ strtolower($regUser->name . ' ' . $regUser->email . ' ' . ($regUser->role ?? '') . ' ' . ($regUser->upi_id ?? '')) }}"
                             class="admin-user-row rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-3.5 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <strong class="text-white">{{ $regUser->name }}</strong>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-mono uppercase bg-[#0ea5e9]/15 text-[#38bdf8]">
                                        {{ $regUser->is_admin ? 'admin' : ($regUser->role ?? 'trainer') }}
                                    </span>
                                </div>
                                <div class="text-white/70 mt-0.5">{{ $regUser->email }} @if($regUser->phone) · {{ $regUser->phone }} @endif @if($regUser->city) · {{ $regUser->city }} @endif</div>
                                <div class="text-[10px] font-mono text-white/50 mt-0.5">
                                    Registered: {{ optional($regUser->created_at)->format('d M Y, h:i A') }}
                                    @if($regUser->upi_id) · UPI: <span class="text-emerald-300">{{ $regUser->upi_id }}</span> @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-full font-mono text-[10px] {{ $regUser->is_verified ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                    {{ $regUser->is_verified ? 'Verified' : 'Pending' }}
                                </span>
                                @if(!$regUser->is_admin)
                                    <form method="POST" action="{{ route('admin.trainers.verify', $regUser) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-white/20 text-white hover:border-[#0ea5e9] font-mono text-[10px]">
                                            {{ $regUser->is_verified ? 'Unverify' : 'Verify' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-white/50">No registered users yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- 3. PAYMENTS & SHEET TAB --}}
            <div id="admin-tab-payments" class="admin-tab-panel hidden space-y-6">
                @include('partials.payment-details-panel', ['panelScope' => 'admin', 'paymentDetails' => $paymentDetails ?? collect()])

                {{-- Trainer Payout Requests --}}
                <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                    <h2 class="font-mono font-bold text-lg text-white">Trainer Portal Payout Requests ({{ $payouts->count() }})</h2>
                    <div class="space-y-3 max-h-96 overflow-y-auto text-xs">
                        @forelse($payouts as $pay)
                            <form method="POST" action="{{ route('admin.payouts.update', $pay) }}" class="rounded-xl bg-[#0b1f3a]/85 border border-white/10 p-3.5 space-y-2">
                                @csrf @method('PUT')
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <strong class="text-white">{{ $pay->user->name ?? 'User' }} — ₹{{ number_format($pay->amount, 2) }}</strong>
                                    <span class="font-mono text-[#38bdf8]">{{ $pay->method }} · UPI: {{ $pay->user->upi_id ?? 'N/A' }}</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    <select name="status" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                                        @foreach(['pending', 'processing', 'completed', 'rejected'] as $st)
                                            <option value="{{ $st }}" {{ $pay->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="reference_no" value="{{ $pay->reference_no }}" placeholder="UTR / Ref No" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                                    <button type="submit" class="rg-pill-btn py-1.5 bg-[#0ea5e9] text-white">Update Payout</button>
                                </div>
                            </form>
                        @empty
                            <p class="text-white/50">No trainer payout requests yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- 4. PROJECTS, QA & TEAM TAB --}}
            <div id="admin-tab-projects" class="admin-tab-panel hidden space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    {{-- Add Project --}}
                    <div class="lg:col-span-5 rounded-2xl border border-white/15 bg-[#102a43] p-6">
                        <h2 class="font-mono font-bold text-base text-white mb-3">Add New Project</h2>
                        <form method="POST" action="{{ route('admin.projects.store') }}" class="space-y-3 text-xs">
                            @csrf
                            <input type="text" name="title" required placeholder="Project Name *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            <div class="grid grid-cols-2 gap-2.5">
                                <select name="status" required class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                                    <option value="available">Ongoing (Available)</option>
                                    <option value="upcoming">Upcoming</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="completed">Completed / Over</option>
                                </select>
                                <input type="text" name="language" required placeholder="Language (e.g. Hindi)" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            </div>
                            <div class="grid grid-cols-2 gap-2.5">
                                <input type="text" name="category" value="AI Operations" required placeholder="Category" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                                <input type="number" name="task_rate" value="50" min="1" required placeholder="Rate ₹" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            </div>
                            <input type="hidden" name="service_type" value="AI Data & Training">
                            <input type="url" name="whatsapp_group_link" placeholder="Group Link (https://chat.whatsapp.com/...)" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            <textarea name="description" rows="2" required placeholder="Project details & instructions..." class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white"></textarea>
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <label class="block text-[10px] text-white/50 mb-1">Start Date</label>
                                    <input type="date" name="start_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg bg-[#0b1f3a] border border-white/20 px-2 py-2 text-white">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-white/50 mb-1">End Date</label>
                                    <input type="date" name="end_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required class="w-full rounded-lg bg-[#0b1f3a] border border-white/20 px-2 py-2 text-white">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-white/50 mb-1">Deadline</label>
                                    <input type="date" name="deadline" value="{{ date('Y-m-d', strtotime('+25 days')) }}" required class="w-full rounded-lg bg-[#0b1f3a] border border-white/20 px-2 py-2 text-white">
                                </div>
                            </div>
                            <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs bg-[#0ea5e9] text-white hover:bg-[#0284c7]">Publish Project</button>
                        </form>
                    </div>

                    {{-- Published Projects --}}
                    <div class="lg:col-span-7 rounded-2xl border border-white/15 bg-[#102a43] p-6">
                        <h2 class="font-mono font-bold text-lg text-white mb-4">Published Projects ({{ $projects->count() }})</h2>
                        <div class="space-y-3 max-h-[520px] overflow-y-auto">
                            @forelse($projects as $pr)
                                <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-4 text-xs">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <strong class="text-white text-sm">{{ $pr->title }}</strong>
                                        <span class="font-mono text-[10px] uppercase text-[#0ea5e9]">{{ $pr->status }} · {{ $pr->language }}</span>
                                    </div>
                                    <div class="text-white/60 mt-1">Ends: {{ optional($pr->end_date)->format('d M Y') }} · Group: {{ $pr->whatsapp_group_link ?: 'Not set' }}</div>
                                    <div class="mt-3 flex flex-wrap gap-2 items-center">
                                        <form method="POST" action="{{ route('admin.projects.update', $pr) }}" class="flex-1 flex flex-wrap gap-2">
                                            @csrf @method('PUT')
                                            <select name="status" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                                                <option value="available" @selected($pr->status==='available')>Ongoing (Available)</option>
                                                <option value="in_progress" @selected($pr->status==='in_progress')>In Progress</option>
                                                <option value="upcoming" @selected($pr->status==='upcoming')>Upcoming</option>
                                                <option value="completed" @selected($pr->status==='completed')>Completed / Over</option>
                                            </select>
                                            <input type="text" name="whatsapp_group_link" value="{{ $pr->whatsapp_group_link }}" placeholder="Group Link (https://...)" class="flex-1 min-w-[160px] rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-mono">Update</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.projects.delete', $pr) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600/80 hover:bg-rose-600 text-white font-mono">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-white/50">No projects published yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    {{-- Task Submissions & QA --}}
                    <div class="lg:col-span-7 rounded-2xl border border-white/15 bg-[#102a43] p-6">
                        <h2 class="font-mono font-bold text-lg text-white mb-4">Task Submissions &amp; QA Review ({{ $assignments->count() }})</h2>
                        <div class="space-y-3 max-h-96 overflow-y-auto">
                            @forelse($assignments as $a)
                                <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-4 text-xs">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <strong class="text-white">{{ $a->title }}</strong>
                                        <span class="font-mono text-[10px] uppercase text-[#0ea5e9]">{{ $a->status }}</span>
                                    </div>
                                    <div class="text-white/60 mt-1">Trainer: {{ $a->user->name ?? 'N/A' }} · ₹{{ number_format($a->payout_amount, 2) }}</div>
                                    @if($a->submission_text)
                                        <p class="mt-2 p-2.5 rounded-lg bg-white/5 text-white/85">{{ $a->submission_text }}</p>
                                    @endif
                                    @if($a->status === 'submitted')
                                        <form method="POST" action="{{ route('admin.assignments.review', $a) }}" class="mt-3 flex flex-wrap gap-2">
                                            @csrf @method('PUT')
                                            <input type="number" name="qa_score" min="0" max="100" value="95" required class="w-20 rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                                            <input type="text" name="reviewer_notes" placeholder="QA notes..." class="flex-1 rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                                            <button type="submit" name="status" value="approved" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-mono">Approve</button>
                                            <button type="submit" name="status" value="rejected" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white font-mono">Reject</button>
                                        </form>
                                    @endif
                                </div>
                            @empty
                                <p class="text-xs text-white/50">No task submissions yet.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Team Management --}}
                    <div class="lg:col-span-5 rounded-2xl border border-white/15 bg-[#102a43] p-6">
                        <h2 class="font-mono font-bold text-base text-white mb-3">Your Team (Add Photo &amp; Bio)</h2>
                        <form method="POST" action="{{ route('admin.team.store') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
                            @csrf
                            <input type="text" name="name" required placeholder="Member Name *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            <input type="text" name="role" required placeholder="Role / Title *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-white/75 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#0ea5e9] file:text-white">
                            <textarea name="bio" rows="2" placeholder="Write about this team member..." class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white"></textarea>
                            <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs bg-[#0ea5e9] text-white hover:bg-[#0284c7]">Add to Your Team</button>
                        </form>
                        <div class="mt-4 space-y-2 max-h-48 overflow-y-auto text-xs">
                            @foreach($teamMembers as $tm)
                                <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl border border-white/10 bg-[#0b1f3a]/80">
                                    <div class="min-w-0">
                                        <div class="font-bold text-white truncate">{{ $tm->name }}</div>
                                        <div class="text-white/55 truncate">{{ $tm->role }}</div>
                                    </div>
                                    <form method="POST" action="{{ route('admin.team.delete', $tm) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-600/80 text-white font-mono text-[10px]">Delete</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- 5. VENDORS TAB --}}
            <div id="admin-tab-vendors" class="admin-tab-panel hidden rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-mono font-bold text-lg text-white">Vendor Applications ({{ $vendors->count() }})</h2>
                        <p class="text-xs text-white/60">Approve vendors, assign projects, and set their `/vendor` panel password.</p>
                    </div>
                    <a href="{{ route('vendor.panel') }}" target="_blank" class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] text-white">Open /vendor Panel ↗</a>
                </div>
                <div class="space-y-3">
                    @forelse($vendors as $v)
                        @php
                            $vWa = preg_replace('/\D+/', '', $v->whatsapp);
                            $vWaUrl = 'https://wa.me/' . (strlen($vWa) === 10 ? '91' . $vWa : $vWa);
                        @endphp
                        <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-4 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <strong class="text-white text-sm">{{ $v->name }}</strong>
                                <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded-full {{ $v->status === 'approved' ? 'bg-emerald-500/20 text-emerald-300' : ($v->status === 'rejected' ? 'bg-rose-500/20 text-rose-300' : 'bg-amber-500/20 text-amber-300') }}">
                                    {{ $v->status }}
                                </span>
                            </div>
                            <div class="text-white/70 mt-1">
                                Email: {{ $v->email }} · WhatsApp: <strong class="text-white">{{ $v->whatsapp }}</strong> · Team Size: <strong class="text-white">{{ $v->team_size }}</strong>
                            </div>
                            @if($v->message)<p class="mt-1.5 text-white/65">{{ $v->message }}</p>@endif
                            <form method="POST" action="{{ route('admin.vendors.update', $v) }}" class="mt-3 space-y-2">
                                @csrf @method('PUT')
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <select name="assigned_project_id" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                                        <option value="">Assign Project (Optional)</option>
                                        @foreach($projects as $proj)
                                            <option value="{{ $proj->id }}" {{ $v->assigned_project_id == $proj->id ? 'selected' : '' }}>{{ $proj->title }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="vendor_password" placeholder="Set Vendor Panel Password (optional)" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                                </div>
                                <div class="flex flex-wrap gap-2 items-center">
                                    <input type="text" name="admin_note" value="{{ $v->admin_note }}" placeholder="Admin note..." class="flex-1 min-w-[140px] rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                                    <button type="submit" name="status" value="approved" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-mono">Approve</button>
                                    <button type="submit" name="status" value="rejected" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-mono">Reject</button>
                                    @if($v->status === 'approved')
                                        <a href="{{ $vWaUrl }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-[#0ea5e9] text-white font-mono">WhatsApp →</a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-white/50">No vendor applications yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- 6. CALLING LEADS TAB --}}
            <div id="admin-tab-leads" class="admin-tab-panel hidden rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-mono font-bold text-lg text-white">Calling Team Leads ({{ ($leads ?? collect())->count() }})</h2>
                        <p class="text-[11px] text-white/60">Share <code class="text-[#38bdf8]">/lead</code> directly with your calling team (no login required).</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('lead.export') }}" class="rg-pill-btn px-3.5 py-1.5 text-xs border border-white/25 text-white">Export CSV ↓</a>
                        <a href="{{ route('lead.index') }}" target="_blank" class="rg-pill-btn px-3.5 py-1.5 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">Open /lead ↗</a>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <form method="POST" action="{{ route('lead.bulk-import') }}" enctype="multipart/form-data" class="rounded-xl bg-[#0b1f3a] border border-white/10 p-4 space-y-2.5 text-xs">
                        @csrf
                        <div class="font-mono text-[11px] text-[#38bdf8] uppercase">Bulk Import Excel / CSV</div>
                        <input type="file" name="lead_file" accept=".csv,.txt,.xlsx" class="w-full rounded-xl bg-[#102a43] border border-white/20 px-3 py-2 text-white">
                        <input type="text" name="default_assigned_to" placeholder="Default Caller Name (optional)" class="w-full rounded-xl bg-[#102a43] border border-white/20 px-3 py-2 text-white">
                        <button type="submit" class="w-full rg-pill-btn py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">Upload Leads to /lead →</button>
                    </form>

                    <form method="POST" action="{{ route('admin.leads.store') }}" class="rounded-xl bg-[#0b1f3a] border border-white/10 p-4 grid grid-cols-2 gap-2 text-xs">
                        @csrf
                        <div class="col-span-2 font-mono text-[11px] text-[#38bdf8] uppercase">Add Single Lead</div>
                        <input type="text" name="name" required placeholder="Lead Name *" class="rounded-xl bg-[#102a43] border border-white/20 px-3 py-2 text-white">
                        <input type="text" name="phone" required placeholder="Phone Number *" class="rounded-xl bg-[#102a43] border border-white/20 px-3 py-2 text-white">
                        <input type="text" name="city" placeholder="City" class="rounded-xl bg-[#102a43] border border-white/20 px-3 py-2 text-white">
                        <input type="text" name="assigned_to" placeholder="Caller Name" class="rounded-xl bg-[#102a43] border border-white/20 px-3 py-2 text-white">
                        <input type="text" name="notes" placeholder="Notes / Calling Brief" class="col-span-2 rounded-xl bg-[#102a43] border border-white/20 px-3 py-2 text-white">
                        <button type="submit" class="col-span-2 rg-pill-btn py-2 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Add Lead →</button>
                    </form>
                </div>

                <div class="space-y-2 max-h-80 overflow-y-auto text-xs">
                    @forelse($leads ?? [] as $lead)
                        <div class="rounded-xl bg-[#0b1f3a]/85 border border-white/10 p-3 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <strong class="text-white">{{ $lead->name }}</strong> · <span class="text-[#38bdf8]">{{ $lead->phone }}</span>
                                <div class="text-[10px] text-white/60 font-mono">
                                    Status: {{ strtoupper($lead->status) }} · Calls: {{ $lead->call_count }} @if($lead->assigned_to) · Caller: {{ $lead->assigned_to }} @endif
                                </div>
                            </div>
                            <form method="POST" action="{{ route('admin.leads.delete', $lead) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-600/80 hover:bg-rose-600 text-white font-mono text-[10px]">Delete</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-white/50">No calling leads added yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- 7. BULK MAIL & LOGS TAB --}}
            <div id="admin-tab-mail" class="admin-tab-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-6 rounded-2xl border border-[#0ea5e9]/40 bg-[#102a43] p-6">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <h2 class="font-mono font-bold text-base text-white">Bulk Mail Sender</h2>
                        <button type="button" onclick="const b=document.querySelectorAll('.admin-mail-cb');const all=Array.from(b).every(x=>x.checked);b.forEach(x=>x.checked=!all);this.textContent=all?'Select All':'Unselect All'"
                                class="px-2.5 py-1 rounded-full bg-[#0b1f3a] border border-[#0ea5e9]/40 font-mono text-[10px] text-[#38bdf8]">
                            Select All
                        </button>
                    </div>
                    <form method="POST" action="{{ route('admin.bulk-mail') }}" enctype="multipart/form-data" class="space-y-2.5 text-xs">
                        @csrf
                        <div class="max-h-32 overflow-y-auto space-y-1 rounded-xl bg-[#0b1f3a] border border-white/10 p-2">
                            @foreach($trainers ?? [] as $mu)
                                <label class="flex items-center gap-2 text-[11px] text-white cursor-pointer">
                                    <input type="checkbox" name="selected_emails[]" value="{{ $mu->email }}" class="admin-mail-cb rounded bg-[#102a43] border-white/25">
                                    <span class="truncate">{{ $mu->name }} ({{ $mu->email }})</span>
                                </label>
                            @endforeach
                        </div>
                        <textarea name="pasted_emails" rows="2" placeholder="Paste multiple emails (comma / newline)..." class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white"></textarea>
                        <input type="file" name="emails_file" accept=".csv,.txt,.xlsx" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                        <input type="text" name="subject" required placeholder="Subject *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                        <textarea name="message_body" rows="4" required placeholder="Message body *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white"></textarea>
                        <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Send Bulk Mail →</button>
                    </form>
                </div>

                <div class="lg:col-span-6 rounded-2xl border border-white/15 bg-[#102a43] p-6">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <h2 class="font-mono font-bold text-base text-white">Live Mail Count · Mail Delivery Logs</h2>
                        <div class="font-mono text-[11px]">
                            <span class="text-[#38bdf8]">Today: {{ $mailStats['today'] ?? 0 }}</span> ·
                            <span class="text-emerald-400">Pass: {{ $mailStats['passed'] ?? 0 }}</span> ·
                            <span class="text-rose-400">Fail: {{ $mailStats['failed'] ?? 0 }}</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 mb-3 text-[11px] font-mono">
                        <div class="p-2 rounded-lg bg-[#0b1f3a]/80 border border-white/10 text-white/75">Total: <strong class="text-white">{{ $mailStats['total'] ?? 0 }}</strong></div>
                        <div class="p-2 rounded-lg bg-[#0b1f3a]/80 border border-white/10 text-white/75">SMTP: <strong class="text-emerald-300">{{ $mailStats['smtp_passed'] ?? 0 }}</strong></div>
                        <div class="p-2 rounded-lg bg-[#0b1f3a]/80 border border-white/10 text-white/75">Script: <strong class="text-[#38bdf8]">{{ $mailStats['script_passed'] ?? 0 }}</strong></div>
                    </div>
                    <div class="space-y-1.5 text-xs max-h-80 overflow-y-auto">
                        @forelse($recentMailLogs ?? [] as $ml)
                            <div class="p-2.5 rounded-lg bg-[#0b1f3a]/80 border border-white/10">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-white truncate">{{ $ml->to_email }}</span>
                                    <span class="font-mono text-[10px] uppercase px-1.5 py-0.5 rounded {{ $ml->status === 'passed' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300' }}">
                                        {{ $ml->status }} ({{ $ml->driver }})
                                    </span>
                                </div>
                                <div class="text-[11px] text-white/60 truncate">{{ $ml->subject }}</div>
                            </div>
                        @empty
                            <p class="text-white/50">No emails sent yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- 8. CERTIFICATES TAB --}}
            <div id="admin-tab-certs" class="admin-tab-panel hidden rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-3">
                <h2 class="font-mono font-bold text-lg text-white">Certificate Applications ({{ $certifications->count() }})</h2>
                @forelse($certifications as $cert)
                    <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <strong class="text-white text-sm">{{ $cert->applicant_name ?? ($cert->user->name ?? 'Candidate') }}</strong>
                            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded-full {{ $cert->status === 'passed' ? 'bg-emerald-500/20 text-emerald-300' : ($cert->status === 'failed' ? 'bg-rose-500/20 text-rose-300' : 'bg-amber-500/20 text-amber-300') }}">
                                {{ $cert->status === 'passed' ? 'Approved' : ucfirst($cert->status) }}
                            </span>
                        </div>
                        <div class="text-white/70 mt-1">
                            Email: {{ $cert->applicant_email ?? ($cert->user->email ?? 'N/A') }} · Track: <strong class="text-white">{{ $cert->language }}</strong>
                            @if($cert->certificate_code) · Code: <strong class="text-[#0ea5e9]">{{ $cert->certificate_code }}</strong>@endif
                        </div>
                        @if($cert->status !== 'passed')
                            <div class="mt-3 flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('admin.certifications.approve', $cert) }}">
                                    @csrf @method('PUT')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-mono">Approve &amp; Email Certificate</button>
                                </form>
                                <form method="POST" action="{{ route('admin.certifications.reject', $cert) }}">
                                    @csrf @method('PUT')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-mono">Reject</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-white/50">No certificate applications yet.</p>
                @endforelse
            </div>

            {{-- 9. SUPPORT TICKETS TAB --}}
            <div id="admin-tab-tickets" class="admin-tab-panel hidden rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-3">
                <h2 class="font-mono font-bold text-lg text-white">Support Tickets &amp; Live Chat ({{ $queries->count() }})</h2>
                @forelse($queries as $q)
                    <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-[#0ea5e9]/20 border border-[#0ea5e9]/40 text-[#0ea5e9] font-bold">
                                    {{ $q->ticket_id ?? ('RG-TKT-' . str_pad((string) $q->id, 5, '0', STR_PAD_LEFT)) }}
                                </span>
                                <strong class="text-white">{{ $q->name }} ({{ $q->persona_type }})</strong>
                            </div>
                            <span class="font-mono text-[10px] uppercase px-2 py-0.5 rounded-full {{ in_array($q->status, ['answered', 'resolved']) ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                {{ $q->status === 'resolved' ? 'Solved' : ucfirst($q->status) }}
                            </span>
                        </div>
                        <div class="text-white/55 mt-1">{{ $q->contact }} @if($q->company)· {{ $q->company }}@endif @if($q->service_interest)· {{ $q->service_interest }}@endif</div>
                        <p class="mt-2 text-white/90">{{ $q->question }}</p>
                        @if($q->admin_answer)
                            <div class="mt-2 p-2.5 rounded-lg bg-emerald-500/10 border border-emerald-500/25 text-emerald-200">
                                <strong class="font-mono text-[10px] uppercase">Solution:</strong> {{ $q->admin_answer }}
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.queries.answer', $q) }}" class="mt-3 flex flex-wrap gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="admin_answer" value="{{ $q->admin_answer }}" required placeholder="Write solution / reply to user..." class="flex-1 min-w-[180px] rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                            <input type="hidden" name="status" value="resolved">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-mono">Solve &amp; Email Ticket</button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-white/50">No inquiries or live chat messages yet.</p>
                @endforelse
            </div>

            {{-- 10. SETTINGS, HR & PROFILE TAB --}}
            <div id="admin-tab-account" class="admin-tab-panel hidden grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-5">
                    <div>
                        <h2 class="font-mono font-bold text-base text-white mb-2">Manage Profile</h2>
                        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-2.5 text-xs">
                            @csrf
                            <input type="text" name="name" value="{{ Auth::user()->name }}" required placeholder="Admin Name" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                            <input type="email" name="email" value="{{ Auth::user()->email }}" required placeholder="Admin Email" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="phone" value="{{ Auth::user()->phone }}" placeholder="Phone" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                                <input type="text" name="city" value="{{ Auth::user()->city }}" placeholder="City" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                            </div>
                            <button type="submit" class="w-full rg-pill-btn py-2 text-xs border border-white/25 text-white hover:border-[#0ea5e9]">Save Profile</button>
                        </form>
                    </div>

                    <div class="pt-4 border-t border-white/10">
                        <h2 class="font-mono font-bold text-base text-white mb-2">Change Admin Password</h2>
                        <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-2.5 text-xs">
                            @csrf
                            <input type="password" name="current_password" required placeholder="Current Password *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                            <input type="password" name="new_password" required placeholder="New Password *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                            <input type="password" name="new_password_confirmation" required placeholder="Confirm New Password *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                            <button type="submit" class="w-full rg-pill-btn py-2 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Change Password →</button>
                        </form>
                    </div>

                    <div class="pt-4 border-t border-white/10">
                        <h2 class="font-mono font-bold text-base text-white mb-2">HR Department Credentials</h2>
                        <form method="POST" action="{{ route('admin.hr-credentials.update') }}" class="space-y-2.5 text-xs">
                            @csrf
                            @php $hrAcc = ($hrUsers ?? collect())->first(); @endphp
                            @if($hrAcc)
                                <input type="hidden" name="hr_user_id" value="{{ $hrAcc->id }}">
                                <input type="email" name="email" value="{{ $hrAcc->email }}" required placeholder="HR Login Email" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                                <input type="password" name="new_password" placeholder="New HR Password (leave blank to keep)" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                                <button type="submit" class="w-full rg-pill-btn py-2 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Update HR Credentials →</button>
                            @else
                                <p class="text-white/50">No HR account found.</p>
                            @endif
                        </form>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
                        <h2 class="font-mono font-bold text-base text-white mb-1">Mail Connection (SMTP / App Password)</h2>
                        <p class="text-[11px] text-white/60 mb-3">Connected directly to MailerService for all outgoing emails.</p>
                        <form method="POST" action="{{ route('admin.mail-settings.update') }}" class="space-y-2.5 text-xs">
                            @csrf
                            <input type="email" name="mail_username" value="{{ $settings['mail_username'] ?? config('mail.mailers.smtp.username') }}" required placeholder="Mail ID (e.g. yourmail@gmail.com)" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                            <input type="password" name="mail_password" placeholder="App Password (leave blank to keep current)" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                            <div class="grid grid-cols-2 gap-2">
                                <input type="email" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? config('mail.from.address') }}" placeholder="From Address" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                                <input type="text" name="mail_from_name" value="{{ $settings['mail_from_name'] ?? 'Remote Ghar AI' }}" placeholder="From Name" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                            </div>
                            <button type="submit" class="w-full rg-pill-btn py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">Connect &amp; Save Mail Credentials →</button>
                        </form>
                    </div>

                    <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <h2 class="font-mono font-bold text-base text-white">Google Sheet Webhook</h2>
                            <a href="{{ $sheetUrl ?? 'https://docs.google.com/spreadsheets/d/1jUkiKyINuN46-TPYocTNsvK6bgl_UeSwJmNBLFxKTCQ/edit' }}" target="_blank" rel="noopener" class="font-mono text-[11px] text-[#0ea5e9] hover:underline">View Sheet ↗</a>
                        </div>
                        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-2.5 text-xs">
                            @csrf
                            <input type="url" name="google_sheet_webhook_url" value="{{ $settings['google_sheet_webhook_url'] ?? '' }}" required placeholder="https://script.google.com/macros/s/.../exec" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            <button type="submit" class="w-full rg-pill-btn py-2 text-xs border border-[#0ea5e9] text-[#0ea5e9] hover:bg-[#0ea5e9] hover:text-white">Save Sheet URL</button>
                        </form>
                    </div>

                    <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="font-mono font-bold text-base text-white">Subscribers ({{ $subscribers->count() }})</h2>
                            <a href="{{ route('admin.subscribers.export') }}" class="font-mono text-[11px] text-[#0ea5e9] hover:underline">Export CSV →</a>
                        </div>
                        <div class="space-y-1.5 text-xs max-h-36 overflow-y-auto">
                            @forelse($subscribers as $sub)
                                <div class="p-2 rounded-lg bg-[#0b1f3a]/80 border border-white/10 text-white/80">
                                    {{ $sub->email }} @if($sub->mobile && $sub->mobile !== 'N/A') · {{ $sub->mobile }} @endif
                                </div>
                            @empty
                                <p class="text-white/50">No subscribers yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function showAdminTab(key) {
        const panel = document.getElementById('admin-tab-' + key);
        if (!panel) key = 'overview';

        document.querySelectorAll('.admin-tab-panel').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.admin-nav-btn').forEach(btn => {
            btn.classList.remove('bg-[#0ea5e9]', 'border-[#0ea5e9]', 'text-white');
            btn.classList.add('bg-[#0b1f3a]/60', 'border-transparent', 'text-white/75');
        });

        const targetPanel = document.getElementById('admin-tab-' + key);
        const activeBtn = document.getElementById('admin-nav-' + key);
        if (targetPanel) targetPanel.classList.remove('hidden');
        if (activeBtn) {
            activeBtn.classList.remove('bg-[#0b1f3a]/60', 'border-transparent', 'text-white/75');
            activeBtn.classList.add('bg-[#0ea5e9]', 'border-[#0ea5e9]', 'text-white');
        }
        try {
            localStorage.setItem('rg_admin_tab', key);
            history.replaceState(null, '', '#' + key);
        } catch (e) {}
    }

    function filterAdminUsers(q) {
        const term = (q || '').trim().toLowerCase();
        document.querySelectorAll('.admin-user-row').forEach(row => {
            const hay = row.getAttribute('data-user-search') || '';
            row.classList.toggle('hidden', !!term && !hay.includes(term));
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const hashKey = (window.location.hash || '').replace('#', '');
        const savedKey = (() => { try { return localStorage.getItem('rg_admin_tab'); } catch (e) { return null; } })();
        showAdminTab(hashKey || savedKey || 'overview');
    });
</script>
@endpush
