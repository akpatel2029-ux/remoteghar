@extends('layouts.panel')

@section('title', 'Admin Dashboard — Remote Ghar AI')
@section('panel_badge', 'ADMIN CONTROL CENTER')
@section('panel_footer', 'Admin Control Center')

@section('content')
<section class="pt-8 pb-20 px-4 sm:px-6 max-w-[1320px] mx-auto space-y-6">
    {{-- Top Control Bar --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-white/10">
        <div>
            <p class="rg-eyebrow mb-1">[ ADMIN CONTROL CENTER ]</p>
            <h1 class="font-mono font-bold text-2xl sm:text-3xl text-white">Remote Ghar AI Control Center</h1>
            <p class="text-xs text-white/60 mt-1">Signed in as <strong class="text-white">{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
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
                    'tickets' => ['label' => 'Live Query Chat', 'badge' => $stats['queries_pending']],
                    'transcription' => ['label' => 'transcription[annote]', 'badge' => 'UPCOMING'],
                    'export' => ['label' => 'Download Data (Excel)', 'badge' => 'XLSX'],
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
            <div class="pt-3 mt-2 border-t border-white/10 space-y-1.5">
                <div class="px-3 py-1 text-[10px] uppercase tracking-widest text-amber-300">Website Tech Support</div>
                <a href="mailto:arpitkpatel2025@gmail.com?subject=Remote%20Ghar%20AI%20Website%20Support"
                   class="block w-full text-left px-3.5 py-2 rounded-xl bg-[#0b1f3a]/80 border border-white/15 text-white/85 hover:border-[#0ea5e9] hover:text-white transition-colors">
                    ✉ Mail Tech Support
                </a>
                <a href="https://wa.me/919879146009?text=Hello%2C%20I%20need%20support%20regarding%20the%20Remote%20Ghar%20AI%20website."
                   target="_blank" rel="noopener"
                   class="block w-full text-left px-3.5 py-2 rounded-xl bg-emerald-600/20 border border-emerald-400/35 text-emerald-300 hover:bg-emerald-600 hover:text-white transition-colors">
                    💬 WhatsApp Support ↗
                </a>
            </div>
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
                            <button type="button" onclick="showAdminTab('export')" class="p-3 rounded-xl bg-[#0b1f3a] border border-white/10 hover:border-[#0ea5e9] text-left text-emerald-300">↓ Download Excel Data</button>
                            <button type="button" onclick="showAdminTab('tickets')" class="p-3 rounded-xl bg-[#0b1f3a] border border-white/10 hover:border-[#0ea5e9] text-left text-[#38bdf8]">💬 Live Query Chat</button>
                            <button type="button" onclick="showAdminTab('mail')" class="p-3 rounded-xl bg-[#0b1f3a] border border-white/10 hover:border-[#0ea5e9] text-left text-white">✉ Send Bulk Mail</button>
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
            <div id="admin-tab-vendors" class="admin-tab-panel hidden rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-mono font-bold text-lg text-white">Vendor Applications, Work &amp; QR Payouts ({{ $vendors->count() }})</h2>
                        <p class="text-xs text-white/60">Approve vendors, view their UPI &amp; bank details, track total work done, and generate UPI QR codes.</p>
                    </div>
                </div>
                <div class="space-y-3">
                    @forelse($vendors as $v)
                        @php
                            $vWa = preg_replace('/\D+/', '', $v->whatsapp);
                            $vWaUrl = 'https://wa.me/' . (strlen($vWa) === 10 ? '91' . $vWa : $vWa);
                            $vUser = ($vendorUsersByEmail ?? collect())->get(strtolower(trim((string) $v->email)));
                            $vWorkRows = $vUser ? ($vendorWorkEntries ?? collect())->where('vendor_user_id', $vUser->id) : collect();
                            $vTeamCount = $vUser ? ($vendorTeamMembers ?? collect())->where('vendor_user_id', $vUser->id)->count() : 0;
                            $vTotalAmt = (float) $vWorkRows->sum('amount');
                            $vDoneAmt = (float) $vWorkRows->where('payment_status', 'done')->sum('amount');
                            $vDueAmt = (float) $vWorkRows->where('payment_status', 'due')->sum('amount');
                            $vUpi = $vUser->upi_id ?? $v->upi_id;
                            $vBank = $vUser->bank_account ?? $v->bank_account;
                            $vIfsc = $vUser->ifsc_code ?? $v->ifsc_code;
                            $vBankName = $vUser->bank_name ?? $v->bank_name;
                            $vHolder = $vUser->account_holder_name ?? $v->account_holder_name;
                        @endphp
                        <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-4 text-xs space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <strong class="text-white text-sm">{{ $v->name }}</strong>
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($vUser)
                                        <span class="font-mono text-[10px] px-2.5 py-0.5 rounded-full bg-[#0ea5e9]/15 text-[#38bdf8]">
                                            Team: {{ $vTeamCount }} · Work Entries: {{ $vWorkRows->count() }}
                                        </span>
                                    @endif
                                    <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded-full {{ $v->status === 'approved' ? 'bg-emerald-500/20 text-emerald-300' : ($v->status === 'rejected' ? 'bg-rose-500/20 text-rose-300' : 'bg-amber-500/20 text-amber-300') }}">
                                        {{ $v->status }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-white/70">
                                Email: {{ $v->email }} · WhatsApp: <strong class="text-white">{{ $v->whatsapp }}</strong> · Team Size: <strong class="text-white">{{ $v->team_size }}</strong>
                            </div>
                            <div class="rounded-lg bg-[#102a43]/70 border border-white/10 p-2.5 flex flex-wrap items-center justify-between gap-2">
                                <div class="text-white/80">
                                    UPI: <strong class="text-emerald-300">{{ $vUpi ?: 'Not set' }}</strong>
                                    @if($vBank) · Bank: <strong class="text-white">{{ $vBankName ? $vBankName . ' · ' : '' }}{{ $vBank }}</strong> ({{ $vIfsc ?: 'No IFSC' }})@endif
                                    @if($vHolder) · Holder: {{ $vHolder }}@endif
                                </div>
                                @if($vUpi)
                                    <div class="flex items-center gap-1.5">
                                        <input type="number" step="0.01" min="1" id="admin-v-qr-amt-{{ $v->id }}" value="{{ $vDueAmt > 0 ? number_format($vDueAmt, 2, '.', '') : '' }}"
                                               placeholder="Amount ₹" class="w-24 rounded-lg bg-[#0b1f3a] border border-white/20 px-2 py-1 text-white font-mono text-[11px]">
                                        <button type="button"
                                                onclick="openAdminVendorQr(@js($vUpi), @js($v->name), document.getElementById('admin-v-qr-amt-{{ $v->id }}').value, 'Vendor Payout')"
                                                class="px-3 py-1 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-mono text-[11px]">
                                            Generate QR
                                        </button>
                                    </div>
                                @endif
                            </div>
                            @if($vUser && $vWorkRows->count() > 0)
                                <div class="grid grid-cols-3 gap-2 font-mono text-[11px]">
                                    <div class="rounded-lg bg-[#102a43] px-3 py-1.5 border border-white/10">Total Work: <strong class="text-white">₹{{ number_format($vTotalAmt, 0) }}</strong></div>
                                    <div class="rounded-lg bg-[#102a43] px-3 py-1.5 border border-emerald-400/20">Done: <strong class="text-emerald-300">₹{{ number_format($vDoneAmt, 0) }}</strong></div>
                                    <div class="rounded-lg bg-[#102a43] px-3 py-1.5 border border-amber-400/20">Due: <strong class="text-amber-300">₹{{ number_format($vDueAmt, 0) }}</strong></div>
                                </div>
                            @endif
                            @if($v->message)<p class="text-white/65">{{ $v->message }}</p>@endif
                            <form method="POST" action="{{ route('admin.vendors.update', $v) }}" class="mt-2 space-y-2">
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

                {{-- All Vendor Work Entries (Admin View + QR Generator) --}}
                <div class="pt-5 border-t border-white/10 space-y-3">
                    <div>
                        <h3 class="font-mono font-bold text-base text-white">Vendor Work Logs &amp; QR Generator ({{ ($vendorWorkEntries ?? collect())->count() }})</h3>
                        <p class="text-xs text-white/60">Every work entry logged by approved vendors, with direct UPI QR generation for Admin.</p>
                    </div>
                    <div class="space-y-2.5 text-xs">
                        @forelse($vendorWorkEntries ?? [] as $vwe)
                            @php
                                $vweBadge = match($vwe->payment_status) {
                                    'done' => 'bg-emerald-500/20 text-emerald-300',
                                    'failed' => 'bg-rose-500/20 text-rose-300',
                                    default => 'bg-amber-500/20 text-amber-300',
                                };
                                $qrUpi = $vwe->worker_upi ?: ($vwe->vendor?->upi_id ?? '');
                            @endphp
                            <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-3.5 flex flex-wrap items-center justify-between gap-3">
                                <div class="space-y-0.5">
                                    <div class="font-mono font-bold text-white">
                                        {{ $vwe->work_title }}
                                        <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] uppercase {{ $vweBadge }}">{{ strtoupper($vwe->payment_status) }}</span>
                                    </div>
                                    <div class="text-white/70">
                                        Vendor: <strong class="text-[#38bdf8]">{{ $vwe->vendor?->name ?? 'Vendor' }}</strong>
                                        · Worker: <strong class="text-white">{{ $vwe->worker_name }}</strong>
                                        · UPI: <strong class="text-emerald-300">{{ $qrUpi ?: 'N/A' }}</strong>
                                        @if($vwe->work_date) · {{ $vwe->work_date->format('d M Y') }}@endif
                                    </div>
                                    @if($vwe->work_data)
                                        <div class="text-white/55">{{ $vwe->work_data }}</div>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-2 font-mono">
                                    <span class="text-sm font-bold text-white mr-1">₹{{ number_format((float) $vwe->amount, 2) }}</span>
                                    @if($qrUpi && (float) $vwe->amount > 0)
                                        <button type="button"
                                                onclick="openAdminVendorQr(@js($qrUpi), @js($vwe->worker_name), '{{ number_format((float) $vwe->amount, 2, '.', '') }}', @js($vwe->work_title))"
                                                class="px-3 py-1.5 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white text-[11px]">
                                            QR (₹{{ number_format((float) $vwe->amount, 0) }})
                                        </button>
                                    @endif
                                    <form method="POST" action="{{ route('admin.vendor-work.update', $vwe) }}" class="flex items-center gap-1.5">
                                        @csrf @method('PUT')
                                        <select name="payment_status" class="rounded-lg bg-[#102a43] border border-white/20 px-2 py-1 text-white text-[11px]">
                                            <option value="due" {{ $vwe->payment_status === 'due' ? 'selected' : '' }}>DUE</option>
                                            <option value="done" {{ $vwe->payment_status === 'done' ? 'selected' : '' }}>DONE</option>
                                            <option value="failed" {{ $vwe->payment_status === 'failed' ? 'selected' : '' }}>FAILED</option>
                                        </select>
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[11px]">Save</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-white/50">No vendor work entries logged yet.</p>
                        @endforelse
                    </div>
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

            {{-- 9. LIVE QUERY CHATTING VIEW TAB --}}
            <div id="admin-tab-tickets" class="admin-tab-panel hidden rounded-2xl border border-white/15 bg-[#102a43] overflow-hidden shadow-2xl">
                <div class="px-5 py-3.5 bg-[#0e2540] border-b border-white/10 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 rg-live-dot"></span>
                        <div>
                            <h2 class="font-mono font-bold text-base text-white">Live Query &amp; Support Chat Desk</h2>
                            <p class="text-[11px] text-white/55">Real-time 2-pane messenger view for all live chat &amp; support tickets</p>
                        </div>
                    </div>
                    <button type="button" onclick="refreshAdminChatFeed(true)" class="rg-pill-btn px-3.5 py-1.5 text-[11px] border border-[#0ea5e9]/50 text-[#38bdf8] hover:bg-[#0ea5e9] hover:text-white">
                        ↻ Refresh Chat
                    </button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr] min-h-[540px]">
                    {{-- Left Pane: Conversation Threads --}}
                    <div class="border-b lg:border-b-0 lg:border-r border-white/10 bg-[#0b1f3a]/70 flex flex-col max-h-[560px]">
                        <div class="p-3 space-y-2 border-b border-white/10">
                            <input type="text" id="adminChatSearch" oninput="renderAdminChatList()" placeholder="Search name, ticket ID, query..."
                                   class="w-full rounded-xl bg-[#102a43] border border-white/15 px-3 py-2 text-xs text-white placeholder-white/40 focus:border-[#0ea5e9] focus:outline-none">
                            <div class="flex flex-wrap gap-1.5 font-mono text-[10px]">
                                <button type="button" onclick="setAdminChatFilter('all')" data-chat-filter="all" class="admin-chat-filter px-2.5 py-1 rounded-full bg-[#0ea5e9] text-white">All</button>
                                <button type="button" onclick="setAdminChatFilter('pending')" data-chat-filter="pending" class="admin-chat-filter px-2.5 py-1 rounded-full bg-[#102a43] text-white/70 border border-white/10">Pending</button>
                                <button type="button" onclick="setAdminChatFilter('live_chat')" data-chat-filter="live_chat" class="admin-chat-filter px-2.5 py-1 rounded-full bg-[#102a43] text-white/70 border border-white/10">Live Chat</button>
                                <button type="button" onclick="setAdminChatFilter('resolved')" data-chat-filter="resolved" class="admin-chat-filter px-2.5 py-1 rounded-full bg-[#102a43] text-white/70 border border-white/10">Solved</button>
                            </div>
                        </div>
                        <div id="adminChatThreadList" class="flex-1 overflow-y-auto divide-y divide-white/5"></div>
                    </div>

                    {{-- Right Pane: Active Chat Window --}}
                    <div class="flex flex-col bg-[#0b1f3a]/40 max-h-[560px]">
                        <div id="adminChatEmpty" class="flex-1 flex flex-col items-center justify-center p-8 text-center text-white/50 text-xs">
                            <div class="text-3xl mb-2">💬</div>
                            <div>Select a conversation on the left to view &amp; reply live.</div>
                        </div>

                        <div id="adminChatActive" class="hidden flex-1 flex flex-col min-h-0">
                            {{-- Active Thread Header --}}
                            <div class="px-5 py-3 bg-[#0e2540]/90 border-b border-white/10 flex flex-wrap items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span id="activeChatName" class="font-mono font-bold text-sm text-white truncate"></span>
                                        <span id="activeChatTicket" class="font-mono text-[10px] px-2 py-0.5 rounded bg-[#0ea5e9]/20 border border-[#0ea5e9]/40 text-[#38bdf8]"></span>
                                        <span id="activeChatStatus" class="font-mono text-[10px] px-2 py-0.5 rounded-full"></span>
                                    </div>
                                    <div id="activeChatMeta" class="text-[11px] text-white/60 truncate mt-0.5"></div>
                                </div>
                                <button type="button" onclick="deleteActiveAdminChat()" class="px-3 py-1 rounded-lg border border-rose-400/40 text-rose-300 hover:bg-rose-500/20 font-mono text-[11px]">
                                    Delete
                                </button>
                            </div>

                            {{-- Chat Bubbles --}}
                            <div id="adminChatMessages" class="flex-1 overflow-y-auto p-5 space-y-4"></div>

                            {{-- Quick Reply + Composer --}}
                            <form id="adminChatReplyForm" onsubmit="submitAdminChatReply(event)" class="p-3.5 bg-[#0e2540] border-t border-white/10 space-y-2.5">
                                <div class="flex flex-wrap gap-1.5 text-[10px] font-mono">
                                    <button type="button" onclick="fillAdminQuickReply('We have received your query and our team is reviewing it now.')" class="px-2.5 py-1 rounded-full bg-[#102a43] border border-white/15 text-white/75 hover:border-[#0ea5e9] hover:text-white">Reviewing</button>
                                    <button type="button" onclick="fillAdminQuickReply('Please share your registered email and UPI ID so we can verify immediately.')" class="px-2.5 py-1 rounded-full bg-[#102a43] border border-white/15 text-white/75 hover:border-[#0ea5e9] hover:text-white">Ask Email/UPI</button>
                                    <button type="button" onclick="fillAdminQuickReply('Your issue has been resolved! Please check your dashboard or email for confirmation.')" class="px-2.5 py-1 rounded-full bg-[#102a43] border border-white/15 text-emerald-300 hover:border-emerald-400">Resolved ✓</button>
                                </div>
                                <div class="flex gap-2">
                                    <input type="text" id="adminChatReplyInput" required placeholder="Type your live reply to user..."
                                           class="flex-1 rounded-full bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-xs sm:text-sm text-white focus:border-[#0ea5e9] focus:outline-none">
                                    <button type="submit" id="adminChatSendBtn" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white shrink-0">
                                        Send &amp; Solve ➤
                                    </button>
                                </div>
                                <div id="adminChatNotice" class="hidden text-[11px] font-mono text-emerald-300"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 10. DOWNLOAD DATA (EXCEL) TAB --}}
            <div id="admin-tab-export" class="admin-tab-panel hidden rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
                    <div>
                        <p class="rg-eyebrow mb-1">[ EXCEL DATA EXPORT ]</p>
                        <h2 class="font-mono font-bold text-lg text-white">Download Platform Data in Excel (.xlsx)</h2>
                        <p class="text-xs text-white/60 mt-0.5">Select any dataset below or export the entire database into a multi-sheet Excel workbook.</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.export-data') }}" class="rounded-2xl bg-[#0b1f3a] border border-[#0ea5e9]/35 p-5 flex flex-col sm:flex-row items-stretch sm:items-end gap-4">
                    <div class="flex-1 space-y-1.5">
                        <label for="adminExportDataset" class="block font-mono text-[11px] uppercase tracking-wider text-[#38bdf8]">Select Dataset to Download *</label>
                        <select id="adminExportDataset" name="dataset" class="w-full rounded-xl bg-[#102a43] border border-white/20 px-4 py-3 text-xs sm:text-sm text-white focus:border-[#0ea5e9] focus:outline-none">
                            <option value="all">All Tables (Full Multi-Sheet Excel Workbook)</option>
                            <option value="users">Registered Users &amp; Trainers ({{ $allUsers->count() }})</option>
                            <option value="projects">Projects ({{ $projects->count() }})</option>
                            <option value="vendors">Vendor Applications ({{ $vendors->count() }})</option>
                            <option value="queries">Support Tickets &amp; Live Queries ({{ $queries->count() }})</option>
                            <option value="certifications">Certifications ({{ $certifications->count() }})</option>
                            <option value="leads">Calling Leads ({{ $leads->count() }})</option>
                            <option value="payment_details">Payment Details ({{ ($paymentDetails ?? collect())->count() }})</option>
                            <option value="payouts">Payout Requests ({{ $payouts->count() }})</option>
                            <option value="assignments">Task Assignments ({{ $assignments->count() }})</option>
                            <option value="subscribers">Subscribers ({{ $subscribers->count() }})</option>
                            <option value="mail_logs">Mail Logs ({{ ($recentMailLogs ?? collect())->count() }})</option>
                            <option value="team_members">Team Members ({{ $teamMembers->count() }})</option>
                        </select>
                    </div>
                    <button type="submit" class="rg-pill-btn px-6 py-3 text-xs bg-emerald-600 hover:bg-emerald-500 text-white shrink-0">
                        ↓ Download Excel (.xlsx)
                    </button>
                </form>

                @php
                    $exportCards = [
                        ['key' => 'users', 'title' => 'Registered Users', 'count' => $allUsers->count()],
                        ['key' => 'projects', 'title' => 'Projects', 'count' => $projects->count()],
                        ['key' => 'vendors', 'title' => 'Vendors', 'count' => $vendors->count()],
                        ['key' => 'queries', 'title' => 'Live Queries', 'count' => $queries->count()],
                        ['key' => 'certifications', 'title' => 'Certificates', 'count' => $certifications->count()],
                        ['key' => 'leads', 'title' => 'Calling Leads', 'count' => $leads->count()],
                        ['key' => 'payment_details', 'title' => 'Payment Details', 'count' => ($paymentDetails ?? collect())->count()],
                        ['key' => 'payouts', 'title' => 'Payouts', 'count' => $payouts->count()],
                    ];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 font-mono text-xs">
                    @foreach($exportCards as $ec)
                        <a href="{{ route('admin.export-data', ['dataset' => $ec['key']]) }}"
                           class="rounded-xl bg-[#0b1f3a]/85 border border-white/10 hover:border-emerald-400/60 p-4 flex items-center justify-between gap-2 transition-colors">
                            <div>
                                <div class="text-white font-semibold">{{ $ec['title'] }}</div>
                                <div class="text-[10px] text-white/50 mt-0.5">{{ $ec['count'] }} rows</div>
                            </div>
                            <span class="text-emerald-300 text-sm">↓</span>
                        </a>
                    @endforeach
                </div>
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

            {{-- 12. TRANSCRIPTION [ANNOTE] TAB --}}
            <div id="admin-tab-transcription" class="admin-tab-panel hidden space-y-6">
                {{-- Top Upcoming / Under Upgrade Banner --}}
                <div class="rounded-2xl border border-amber-400/40 bg-gradient-to-r from-amber-500/15 via-[#102a43] to-[#0ea5e9]/15 p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full font-mono text-[11px] font-bold uppercase tracking-widest bg-amber-400/20 text-amber-300 border border-amber-400/40">
                                UPCOMING · UNDER UPGRADE
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] bg-[#0ea5e9]/20 text-[#38bdf8] border border-[#0ea5e9]/30">
                                &lt;transcription[annote]&gt;
                            </span>
                        </div>
                        <h2 class="font-mono font-bold text-lg text-white">Annote-Grade Audio Transcription &amp; Annotation</h2>
                        <p class="text-xs text-white/75 leading-relaxed max-w-3xl">
                            Upload audio of any duration in <strong>English (en-IN)</strong>, <strong>Hindi (hi-IN)</strong>, or <strong>Gujarati (gu-IN)</strong>.
                            Processing runs in the backend even if you leave or close the website. Segments follow Annote ASR rules:
                            <code>0.5s &lt; segment &le; 15.0s</code>, backchannels (<code>hmm</code>, <code>ha ha</code>) in single segments, punctuation/reactions (<code>? . ! ,</code>), speaker IDs &amp; tags.
                        </p>
                    </div>
                    <div class="shrink-0 flex flex-col items-start md:items-end gap-1.5 font-mono text-[11px]">
                        @php
                            $isFreeEngine = ($transcriptionProviders['is_free_tier'] ?? true);
                            $engineLabel = $isFreeEngine ? 'FREE BUILT-IN (No API Key)' : strtoupper($transcriptionProviders['active_provider'] ?? 'CLOUD');
                        @endphp
                        <span id="transcriptionProviderBadge" class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/35">
                            Engine: {{ $engineLabel }} · {{ $transcriptionProviders['fallback_models_count'] ?? 15 }}-Model Auto-Fallback
                        </span>
                        <span id="transcriptionLiveClock" class="px-2.5 py-0.5 rounded-full text-[10px] bg-[#0ea5e9]/20 text-[#38bdf8] border border-[#0ea5e9]/35">
                            Live Time: {{ now('Asia/Kolkata')->format('d M Y, h:i:s A') }} IST
                        </span>
                        <span id="transcriptionLimitBadge" class="px-2.5 py-0.5 rounded-full text-[10px] bg-white/10 text-white/85 border border-white/15">
                            @if($isFreeEngine)
                                Free Limit: {{ $transcriptionProviders['daily_remaining'] ?? 100 }}/{{ $transcriptionProviders['daily_limit'] ?? 100 }} jobs left today · Max {{ $transcriptionProviders['max_minutes'] ?? 60 }} min/file
                            @else
                                Cloud Mode: Unlimited Daily Jobs
                            @endif
                        </span>
                        <button type="button" onclick="document.getElementById('transcriptionApiConfig').classList.toggle('hidden')"
                                class="text-white/55 hover:text-[#38bdf8] hover:underline text-[10px]">
                            ⚙ Optional: Cloud API Keys (Gemini / Groq / HF)
                        </button>
                    </div>
                </div>

                {{-- Collapsible Optional API Key Config (Never Required) --}}
                <div id="transcriptionApiConfig" class="hidden rounded-2xl border border-white/15 bg-[#102a43] p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="font-mono font-bold text-sm text-white">Backend ASR Engine Configuration (98–100% Accuracy)</h3>
                        <span class="font-mono text-[10px] text-white/50">Stored securely in Site Settings</span>
                    </div>
                    <form method="POST" action="{{ route('admin.transcriptions.settings') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 text-xs">
                        @csrf
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Gemini API Key (Recommended)</label>
                            <input type="password" name="transcription_gemini_api_key" placeholder="{{ ($transcriptionProviders['gemini_configured'] ?? false) ? '•••••••• (Configured)' : 'AIza...' }}"
                                   class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white focus:border-[#0ea5e9] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Gemini Model</label>
                            <input type="text" name="transcription_gemini_model" value="{{ $settings['transcription_gemini_model'] ?? 'gemini-2.5-flash' }}"
                                   class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white focus:border-[#0ea5e9] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Groq API Key (Fallback)</label>
                            <input type="password" name="transcription_groq_api_key" placeholder="{{ ($transcriptionProviders['groq_configured'] ?? false) ? '•••••••• (Configured)' : 'gsk_...' }}"
                                   class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white focus:border-[#0ea5e9] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">HuggingFace Token (Optional)</label>
                            <input type="password" name="transcription_hf_api_key" placeholder="{{ ($transcriptionProviders['hf_configured'] ?? false) ? '•••••••• (Configured)' : 'hf_...' }}"
                                   class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white focus:border-[#0ea5e9] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">OpenAI API Key (Fallback)</label>
                            <input type="password" name="transcription_openai_api_key" placeholder="{{ ($transcriptionProviders['openai_configured'] ?? false) ? '•••••••• (Configured)' : 'sk-...' }}"
                                   class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white focus:border-[#0ea5e9] focus:outline-none">
                        </div>
                        <div class="md:col-span-5 flex justify-end">
                            <button type="submit" class="rg-pill-btn px-5 py-2 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Save ASR API Keys</button>
                        </div>
                    </form>
                </div>

                {{-- Audio Upload Card --}}
                <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="font-mono font-bold text-base text-white">Upload Audio for Background Transcription</h3>
                        <span class="font-mono text-[11px] text-emerald-300">Supports ANY Extension (MP3, M4A, WAV, OGG, AAC, AMR, 3GP, FLAC, WEBM, MP4)</span>
                    </div>
                    <form id="transcriptionUploadForm" onsubmit="submitTranscriptionUpload(event)" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end text-xs">
                        @csrf
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Language *</label>
                            <select name="language_code" required class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3.5 py-2.5 text-white focus:border-[#0ea5e9] focus:outline-none">
                                <option value="en-IN">English (en-IN)</option>
                                <option value="hi-IN">Hindi (hi-IN)</option>
                                <option value="gu-IN">Gujarati (gu-IN)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Audio ID (Optional)</label>
                            <input type="text" name="audio_id" placeholder="Auto e.g. ENG_001"
                                   class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3.5 py-2.5 text-white focus:border-[#0ea5e9] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Audio File *</label>
                            <input type="file" name="audio_file" accept="audio/*,video/*,.mp3,.wav,.m4a,.ogg,.opus,.flac,.webm,.aac,.amr,.3gp,.wma,.caf,.mp4,.mov,.mkv" required
                                   class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white file:mr-3 file:rounded-lg file:border-0 file:bg-[#0ea5e9] file:px-3 file:py-1 file:text-xs file:text-white">
                        </div>
                        <div>
                            <button type="submit" id="transcriptionUploadBtn" class="rg-pill-btn w-full py-2.5 text-xs bg-emerald-600 hover:bg-emerald-500 text-white font-bold">
                                Upload &amp; Start Background Job
                            </button>
                        </div>
                    </form>
                    <div id="transcriptionUploadNotice" class="hidden rounded-xl px-4 py-2.5 text-xs font-mono"></div>
                </div>

                {{-- Jobs Queue & Results --}}
                <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-mono font-bold text-base text-white">Transcription Jobs &amp; Ready JSON Outputs</h3>
                            <p class="text-[11px] text-white/60">Auto-refreshes every 5 seconds. Select completed jobs below to email both Audio Link &amp; JSON to client.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" onclick="toggleSelectAllCompletedJobs()" class="rg-pill-btn px-3 py-1.5 text-xs border border-emerald-400/35 text-emerald-300 hover:bg-emerald-500/15">
                                ☑ Select All Completed
                            </button>
                            <button type="button" onclick="processPendingJobsNow()" class="rg-pill-btn px-3 py-1.5 text-xs border border-amber-400/35 text-amber-300 hover:bg-amber-500/15">
                                ▶ Process Pending Now
                            </button>
                            <button type="button" onclick="refreshTranscriptionsFeed(true)" class="rg-pill-btn px-3.5 py-1.5 text-xs border border-white/20 text-white hover:border-[#0ea5e9]">
                                ↻ Refresh Status
                            </button>
                        </div>
                    </div>

                    <div id="transcriptionJobsList" class="space-y-3 text-xs">
                        @forelse($transcriptionJobs ?? [] as $tJob)
                            @php
                                $segCount = is_array($tJob->segments_json) ? count($tJob->segments_json) : 0;
                                $badgeClass = match($tJob->status) {
                                    'completed' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/35',
                                    'processing' => 'bg-[#0ea5e9]/20 text-[#38bdf8] border-[#0ea5e9]/35',
                                    'failed' => 'bg-rose-500/20 text-rose-300 border-rose-400/35',
                                    default => 'bg-amber-500/20 text-amber-300 border-amber-400/35',
                                };
                            @endphp
                            <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-4 flex flex-col md:flex-row md:items-center justify-between gap-3">
                                <div class="flex items-start gap-3 min-w-0">
                                    @if($tJob->status === 'completed')
                                        <input type="checkbox" value="{{ $tJob->id }}" onchange="updateSelectedClientJobsCount()"
                                               class="tjob-client-checkbox mt-1 h-4 w-4 rounded border-white/30 bg-[#071426] text-emerald-500 focus:ring-emerald-500">
                                    @endif
                                    <div class="space-y-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-mono font-bold text-white">{{ $tJob->audio_id }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono border {{ $badgeClass }}">{{ strtoupper($tJob->status) }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-white/10 text-white/80">{{ $tJob->language }} ({{ $tJob->language_code }})</span>
                                            @if($tJob->provider)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-[#0ea5e9]/15 text-[#38bdf8]">{{ $tJob->provider }}</span>
                                            @endif
                                            @if($tJob->duration)
                                                <span class="font-mono text-[10px] text-[#38bdf8]">{{ number_format($tJob->duration, 2) }}s</span>
                                            @endif
                                            @if($segCount > 0)
                                                <span class="font-mono text-[10px] text-emerald-300">{{ $segCount }} segments</span>
                                            @endif
                                            @php
                                                $procSec = ($tJob->started_at && $tJob->completed_at) ? round($tJob->started_at->diffInMilliseconds($tJob->completed_at) / 1000, 2) : null;
                                                $estSec = max(4, (int) ceil(($tJob->file_size / (1024 * 1024)) * 4 + 4));
                                            @endphp
                                            @if($tJob->status === 'completed' && $procSec !== null)
                                                <span class="font-mono text-[10px] text-emerald-300">Processed in {{ $procSec }}s</span>
                                            @elseif(in_array($tJob->status, ['pending', 'processing']))
                                                <span class="transcription-countdown font-mono text-[10px] text-amber-300" data-job-id="{{ $tJob->id }}" data-remaining="{{ $estSec }}">Est. {{ $estSec }}s</span>
                                            @endif
                                        </div>
                                        <div class="text-white/70 truncate">{{ $tJob->original_filename }} · {{ optional($tJob->created_at)?->timezone('Asia/Kolkata')->format('d M Y, h:i:s A') }} IST</div>
                                        @if($tJob->error_message)
                                            <div class="text-rose-300 font-mono text-[11px]">Error: {{ $tJob->error_message }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    @if($tJob->status === 'completed')
                                        <button type="button" onclick="openTranscriptionModal({{ $tJob->id }})" class="px-3 py-1.5 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-mono text-[11px]">View JSON &amp; Segments</button>
                                        <a href="{{ route('admin.transcriptions.download', $tJob) }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-mono text-[11px]">Download .json</a>
                                        <button type="button" onclick="document.getElementById('allot-bar-{{ $tJob->id }}')?.classList.toggle('hidden')" class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-mono font-bold text-[11px]">Send to User (Fix)</button>
                                    @endif
                                    @if(in_array($tJob->status, ['failed', 'pending']))
                                        <button type="button" onclick="retryTranscriptionJob({{ $tJob->id }})" class="px-3 py-1.5 rounded-lg border border-amber-400/40 text-amber-300 hover:bg-amber-500/20 font-mono text-[11px]">Retry</button>
                                        <label class="cursor-pointer px-3 py-1.5 rounded-lg border border-[#0ea5e9]/40 text-[#38bdf8] hover:bg-[#0ea5e9]/20 font-mono text-[11px]">
                                            Re-upload Audio
                                            <input type="file" accept="audio/*,video/*,.mp3,.wav,.m4a,.ogg,.opus,.flac,.webm,.aac,.amr,.3gp" class="hidden" onchange="reuploadTranscriptionAudio({{ $tJob->id }}, this)">
                                        </label>
                                    @endif
                                    <button type="button" onclick="deleteTranscriptionJob({{ $tJob->id }})" class="px-3 py-1.5 rounded-lg border border-rose-400/35 text-rose-300 hover:bg-rose-500/20 font-mono text-[11px]">Delete</button>
                                </div>
                            </div>
                            @if($tJob->status === 'completed')
                                @php
                                    $jobDur = round((float) ($tJob->duration ?? 0), 2);
                                    $estAt300 = round(($jobDur / 3600) * 300, 2);
                                @endphp
                                <form id="allot-bar-{{ $tJob->id }}" method="POST" action="{{ route('admin.transcriptions.allot', $tJob) }}" class="rounded-xl border border-amber-400/25 bg-[#071426]/80 px-4 py-2.5 flex flex-wrap items-center gap-2 text-[11px]">
                                    @csrf
                                    <span class="font-mono text-amber-300 font-bold">Send to User / Live Project:</span>
                                    <input type="number" name="hourly_rate" value="300" min="1" step="1" required placeholder="₹/Hr"
                                           oninput="const d={{ $jobDur }}; const r=parseFloat(this.value||0); this.parentElement.querySelector('.est-rate-preview').textContent='Est: ₹'+((d/3600)*r).toFixed(2)+' ('+d.toFixed(1)+'s)';"
                                           class="w-24 rounded-lg bg-[#0b1f3a] border border-white/20 px-2.5 py-1 text-white font-mono">
                                    <span class="text-white/60 font-mono">₹/hr</span>
                                    <span class="est-rate-preview px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 font-mono">Est: ₹{{ number_format($estAt300, 2) }} ({{ number_format($jobDur, 1) }}s)</span>
                                    <select name="assigned_user_id" class="rounded-lg bg-[#0b1f3a] border border-white/20 px-2.5 py-1 text-white">
                                        <option value="">Open in Live Project (Any User)</option>
                                        @foreach($trainers as $tr)
                                            <option value="{{ $tr->id }}">{{ $tr->name }} ({{ $tr->email }})</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-mono font-bold">
                                        Allot All Segments →
                                    </button>
                                </form>
                            @endif
                        @empty
                            <p class="text-white/50">No audio uploaded yet. Upload an English, Hindi, or Gujarati audio file above to begin.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Send Selected Audio Links & JSON Files to Client via Email --}}
                <div class="rounded-2xl border border-[#0ea5e9]/35 bg-[#102a43] p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-mono font-bold text-base text-white">Send Selected Audio Link(s) &amp; JSON to Client</h3>
                            <p class="text-[11px] text-white/60">Tick completed jobs above, write client details &amp; message below, and send directly from our configured email (<code>{{ config('mail.from.address') }}</code>) with both Audio Link &amp; .json attached.</p>
                        </div>
                        <span id="selectedClientJobsBadge" class="px-3 py-1 rounded-full font-mono text-[11px] bg-[#0ea5e9]/20 text-[#38bdf8] border border-[#0ea5e9]/35">
                            0 job(s) selected
                        </span>
                    </div>
                    <form id="clientMailDeliveryForm" onsubmit="submitClientMailDelivery(event)" class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                        @csrf
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Client Email *</label>
                            <input type="email" name="client_email" required placeholder="client@company.com"
                                   class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3.5 py-2.5 text-white focus:border-[#0ea5e9] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Client Name (Optional)</label>
                            <input type="text" name="client_name" placeholder="Client / Project Lead Name"
                                   class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3.5 py-2.5 text-white focus:border-[#0ea5e9] focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Email Subject (Optional)</label>
                            <input type="text" name="subject" placeholder="Auto-generated if left blank"
                                   class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3.5 py-2.5 text-white focus:border-[#0ea5e9] focus:outline-none">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Message to Client (Optional)</label>
                            <textarea name="message" rows="2" placeholder="Write notes or instructions to include with the audio file link(s) and JSON attachment(s)..."
                                      class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3.5 py-2 text-white focus:border-[#0ea5e9] focus:outline-none"></textarea>
                        </div>
                        <div class="md:col-span-3 flex flex-wrap items-center justify-between gap-3">
                            <div id="clientMailNotice" class="hidden rounded-xl px-4 py-2 text-xs font-mono"></div>
                            <button type="submit" id="clientMailSubmitBtn" class="ml-auto rg-pill-btn px-5 py-2.5 text-xs bg-emerald-600 hover:bg-emerald-500 text-white font-bold">
                                ✉ Send Selected Audio Link &amp; JSON to Client
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Client Delivery & Mail History --}}
                <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-mono font-bold text-base text-white">Client Delivery History (Audio + JSON Sent Logs)</h3>
                            <p class="text-[11px] text-white/60">Complete real-time IST history of when, to whom, and which audio links &amp; JSON files were sent.</p>
                        </div>
                        <span class="font-mono text-[11px] text-[#38bdf8]">Total Sent: <strong id="clientMailHistoryCount">{{ ($transcriptionClientMails ?? collect())->count() }}</strong></span>
                    </div>
                    <div id="clientMailHistoryList" class="space-y-2.5 text-xs max-h-[380px] overflow-y-auto">
                        @forelse($transcriptionClientMails ?? [] as $cm)
                            <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-3.5 space-y-1.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-white">{{ $cm->client_email }}</span>
                                        @if($cm->client_name)
                                            <span class="text-white/60">({{ $cm->client_name }})</span>
                                        @endif
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-mono {{ $cm->status === 'passed' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/35' : 'bg-rose-500/20 text-rose-300 border border-rose-400/35' }}">
                                            {{ strtoupper($cm->status) }} ({{ $cm->driver ?? 'smtp' }})
                                        </span>
                                    </div>
                                    <span class="font-mono text-[11px] text-[#38bdf8]">{{ optional($cm->sent_at ?? $cm->created_at)?->timezone('Asia/Kolkata')->format('d M Y, h:i:s A') }} IST</span>
                                </div>
                                <div class="text-white/80"><strong>Subject:</strong> {{ $cm->subject }}</div>
                                <div class="text-white/70 font-mono text-[11px]">
                                    Audio IDs: <span class="text-emerald-300">{{ $cm->audio_ids_text }}</span> · JSON: <span class="text-amber-300">{{ $cm->json_filenames }}</span>
                                </div>
                                @if(!empty($cm->audio_links_json))
                                    <div class="flex flex-wrap gap-2 pt-0.5">
                                        @foreach($cm->audio_links_json as $lnk)
                                            <a href="{{ $lnk['url'] ?? '#' }}" target="_blank" class="text-[11px] font-mono text-[#38bdf8] hover:underline">🔗 {{ $lnk['audio_id'] ?? 'Audio' }} Link</a>
                                        @endforeach
                                    </div>
                                @endif
                                @if($cm->error_message)
                                    <div class="text-rose-300 font-mono text-[11px]">Error: {{ $cm->error_message }}</div>
                                @endif
                            </div>
                        @empty
                            <p class="text-white/50">No client deliveries sent yet. Select completed jobs above to send.</p>
                        @endforelse
                    </div>
                </div>

                {{-- User Work Progress Report (Kisane Kitana Work Kiya) --}}
                <div class="rounded-2xl border border-emerald-400/30 bg-[#102a43] p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-mono font-bold text-base text-white">User Work Summary — Kisane Kitana Work Kiya ({{ ($transcriptionUserStats ?? collect())->count() }})</h3>
                            <p class="text-[11px] text-white/60">Live per-user breakdown of segments worked, audio duration completed, pending review, approved earnings, and last submission.</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left font-mono text-xs border-collapse">
                            <thead>
                                <tr class="border-b border-white/15 text-[10px] uppercase text-white/60">
                                    <th class="py-2 pr-3">User</th>
                                    <th class="py-2 px-2">Active</th>
                                    <th class="py-2 px-2">Submitted</th>
                                    <th class="py-2 px-2">Approved</th>
                                    <th class="py-2 px-2">Rejected</th>
                                    <th class="py-2 px-2">Audio Worked</th>
                                    <th class="py-2 px-2">Pending ₹</th>
                                    <th class="py-2 px-2">Approved ₹</th>
                                    <th class="py-2 pl-2">Last Work</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                @forelse($transcriptionUserStats ?? [] as $uStat)
                                    <tr class="text-white/85">
                                        <td class="py-2.5 pr-3">
                                            <div class="font-bold text-white">{{ $uStat['name'] }}</div>
                                            <div class="text-[10px] text-white/50">{{ $uStat['email'] }}</div>
                                        </td>
                                        <td class="py-2.5 px-2 text-[#38bdf8]">{{ $uStat['assigned_count'] }}</td>
                                        <td class="py-2.5 px-2 text-amber-300">{{ $uStat['submitted_count'] }}</td>
                                        <td class="py-2.5 px-2 text-emerald-300 font-bold">{{ $uStat['approved_count'] }}</td>
                                        <td class="py-2.5 px-2 text-rose-300">{{ $uStat['rejected_count'] }}</td>
                                        <td class="py-2.5 px-2">{{ number_format($uStat['worked_seconds'], 1) }}s</td>
                                        <td class="py-2.5 px-2 text-amber-300">₹{{ number_format($uStat['pending_earnings'], 2) }}</td>
                                        <td class="py-2.5 px-2 text-emerald-300 font-bold">₹{{ number_format($uStat['approved_earnings'], 2) }}</td>
                                        <td class="py-2.5 pl-2 text-[10px] text-white/60">
                                            {{ $uStat['last_submitted_at'] ? \Illuminate\Support\Carbon::parse($uStat['last_submitted_at'])->timezone('Asia/Kolkata')->format('d M, h:i A') : '—' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="py-4 text-center text-white/50">No user has worked on allotted transcription segments yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Allotted Segment Tasks & User Fixes --}}
                <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-mono font-bold text-base text-white">Allotted Segment Tasks &amp; User Fixes ({{ ($transcriptionTasks ?? collect())->count() }})</h3>
                            <p class="text-[11px] text-white/60">Users fix wrong segments (e.g. 10s or 3s) and earn proportionally from your ₹/hour rate. Approved fixes auto-update the JSON.</p>
                        </div>
                    </div>
                    <div class="space-y-3 text-xs max-h-[500px] overflow-y-auto">
                        @forelse($transcriptionTasks ?? [] as $tTask)
                            <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-4 space-y-2">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-2 font-mono text-[11px]">
                                        <span class="font-bold text-white">{{ $tTask->job->audio_id ?? ('Job #' . $tTask->transcription_job_id) }} · Seg #{{ $tTask->segment_id }}</span>
                                        <span class="px-2 py-0.5 rounded-full bg-[#0ea5e9]/20 text-[#38bdf8]">{{ number_format($tTask->start, 2) }}s–{{ number_format($tTask->end, 2) }}s ({{ number_format($tTask->duration_seconds, 2) }}s)</span>
                                        <span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300">₹{{ number_format($tTask->hourly_rate, 0) }}/hr → Earn ₹{{ number_format($tTask->earned_amount, 2) }}</span>
                                        <span class="px-2 py-0.5 rounded-full bg-white/10 text-white/80">{{ strtoupper($tTask->status) }}</span>
                                        <span class="text-white/60">{{ $tTask->assignedUser ? $tTask->assignedUser->name : 'Open (Shared)' }}</span>
                                    </div>
                                    @if($tTask->share_token)
                                        <button type="button" onclick="navigator.clipboard?.writeText('{{ route('transcription-tasks.share', $tTask->share_token) }}'); alert('Share link copied!');"
                                                class="px-2.5 py-1 rounded-lg border border-white/20 text-white/85 hover:border-[#0ea5e9] font-mono text-[10px]">
                                            Copy Share Link
                                        </button>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <audio controls preload="none" class="h-8 max-w-full">
                                        <source src="{{ route('transcription-tasks.audio', $tTask) }}">
                                    </audio>
                                </div>
                                <div class="text-white/70"><strong>Original:</strong> {{ $tTask->original_text }}</div>
                                @if($tTask->corrected_text)
                                    <div class="text-emerald-300"><strong>User Fix:</strong> {{ $tTask->corrected_text }}</div>
                                @endif
                                @if($tTask->admin_notes)
                                    <div class="text-amber-300 font-mono text-[11px]"><strong>Admin Note:</strong> {{ $tTask->admin_notes }}</div>
                                @endif
                                @if($tTask->status === 'submitted')
                                    <div class="flex flex-wrap items-center gap-2 pt-1">
                                        <form method="POST" action="{{ route('admin.transcription-tasks.review', $tTask) }}" class="flex flex-wrap items-center gap-2">
                                            @csrf @method('PUT')
                                            <input type="text" name="admin_notes" placeholder="Optional note / reject reason..."
                                                   class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1 text-[11px] text-white w-56">
                                            <button type="submit" name="action" value="approve" class="px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-mono text-[11px]">✓ Approve &amp; Credit ₹{{ number_format($tTask->earned_amount, 2) }}</button>
                                            <button type="submit" name="action" value="reject" class="px-3 py-1 rounded-lg bg-rose-600/80 hover:bg-rose-500 text-white font-mono text-[11px]">✕ Reject</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-white/50">No segment fix tasks allotted yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<div id="admin-qr-modal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this) closeAdminQrModal()">
    <div class="w-full max-w-sm rounded-3xl border border-[#0ea5e9]/40 bg-[#102a43] p-6 text-center space-y-4 shadow-2xl">
        <div class="flex items-center justify-between">
            <span class="font-mono text-[10px] uppercase tracking-widest text-[#38bdf8]">Admin UPI Payment QR</span>
            <button type="button" onclick="closeAdminQrModal()" class="text-white/60 hover:text-white text-lg leading-none">&times;</button>
        </div>
        <h3 id="admin-qr-title" class="font-mono font-bold text-base text-white"></h3>
        <div id="admin-qr-canvas" class="mx-auto w-56 h-56 rounded-2xl bg-white p-3 flex items-center justify-center"></div>
        <div id="admin-qr-details" class="text-xs font-mono text-white/80 space-y-1"></div>
        <a id="admin-qr-upi-link" href="#" class="rg-pill-btn w-full py-2.5 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
            Open UPI App to Pay ↗
        </a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
    function openAdminVendorQr(upi, name, amount, note) {
        const amt = parseFloat(amount || '0');
        if (!upi) { alert('UPI ID not set.'); return; }
        const params = new URLSearchParams({
            pa: upi,
            pn: name || 'Remote Ghar AI Vendor',
            cu: 'INR',
            tn: (note || 'Vendor Payout').slice(0, 50)
        });
        if (amt > 0) params.set('am', amt.toFixed(2));
        const upiUrl = 'upi://pay?' + params.toString();

        document.getElementById('admin-qr-title').textContent = (name || 'Vendor') + (amt > 0 ? ' · ₹' + amt.toFixed(2) : '');
        const box = document.getElementById('admin-qr-canvas');
        box.innerHTML = '';
        if (window.QRCode && typeof window.QRCode.toCanvas === 'function') {
            const canvas = document.createElement('canvas');
            window.QRCode.toCanvas(canvas, upiUrl, { width: 200, margin: 1 }, function (err) {
                if (err) {
                    const img = document.createElement('img');
                    img.src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(upiUrl);
                    box.appendChild(img);
                } else {
                    box.appendChild(canvas);
                }
            });
        } else {
            const img = document.createElement('img');
            img.src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(upiUrl);
            box.appendChild(img);
        }
        document.getElementById('admin-qr-details').innerHTML = '<div>UPI: <span class="text-emerald-300">' + upi + '</span></div>';
        document.getElementById('admin-qr-upi-link').href = upiUrl;
        document.getElementById('admin-qr-modal').classList.remove('hidden');
    }
    function closeAdminQrModal() {
        document.getElementById('admin-qr-modal').classList.add('hidden');
    }
</script>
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

    @php
        $adminChatPayload = $queries->map(fn ($q) => [
            'id' => $q->id,
            'ticket_id' => $q->ticket_id ?? ('RG-TKT-' . str_pad((string) $q->id, 5, '0', STR_PAD_LEFT)),
            'name' => $q->name,
            'persona_type' => $q->persona_type,
            'contact' => $q->contact,
            'company' => $q->company,
            'service_interest' => $q->service_interest,
            'project_name' => $q->project_name,
            'question' => $q->question,
            'admin_answer' => $q->admin_answer,
            'status' => $q->status,
            'created_at' => optional($q->created_at)->format('d M, H:i'),
            'resolved_at' => optional($q->resolved_at)->format('d M, H:i'),
        ])->values();
    @endphp
    let adminChatQueries = @json($adminChatPayload);
    let adminChatFilter = 'all';
    let activeChatId = adminChatQueries.length ? adminChatQueries[0].id : null;

    function escHtml(str) {
        return String(str || '').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
    }

    function setAdminChatFilter(filter) {
        adminChatFilter = filter;
        document.querySelectorAll('.admin-chat-filter').forEach(btn => {
            const active = btn.getAttribute('data-chat-filter') === filter;
            btn.className = active
                ? 'admin-chat-filter px-2.5 py-1 rounded-full bg-[#0ea5e9] text-white'
                : 'admin-chat-filter px-2.5 py-1 rounded-full bg-[#102a43] text-white/70 border border-white/10';
        });
        renderAdminChatList();
    }

    function renderAdminChatList() {
        const listEl = document.getElementById('adminChatThreadList');
        if (!listEl) return;
        const term = (document.getElementById('adminChatSearch')?.value || '').trim().toLowerCase();

        const filtered = adminChatQueries.filter(q => {
            if (adminChatFilter === 'pending' && q.status !== 'pending') return false;
            if (adminChatFilter === 'live_chat' && q.persona_type !== 'live_chat') return false;
            if (adminChatFilter === 'resolved' && !['resolved', 'answered'].includes(q.status)) return false;
            if (term) {
                const hay = `${q.name} ${q.ticket_id} ${q.contact} ${q.question}`.toLowerCase();
                if (!hay.includes(term)) return false;
            }
            return true;
        });

        if (!filtered.length) {
            listEl.innerHTML = '<div class="p-6 text-center text-xs text-white/45">No matching conversations.</div>';
            return;
        }

        listEl.innerHTML = filtered.map(q => {
            const isActive = q.id === activeChatId;
            const isPending = q.status === 'pending';
            const initials = (q.name || 'U').trim().slice(0, 2).toUpperCase();
            return `
                <button type="button" onclick="selectAdminChat(${q.id})"
                        class="w-full text-left p-3.5 flex items-start gap-3 transition-colors ${isActive ? 'bg-[#0ea5e9]/20 border-l-2 border-[#0ea5e9]' : 'hover:bg-white/5'}">
                    <div class="w-9 h-9 rounded-full bg-[#1464b4] text-white font-mono text-xs font-bold flex items-center justify-center shrink-0">
                        ${escHtml(initials)}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-1">
                            <span class="font-mono font-bold text-xs text-white truncate">${escHtml(q.name)}</span>
                            <span class="w-2 h-2 rounded-full shrink-0 ${isPending ? 'bg-amber-400 rg-live-dot' : 'bg-emerald-400'}"></span>
                        </div>
                        <div class="flex items-center gap-1.5 text-[10px] font-mono text-[#38bdf8] mt-0.5">
                            <span>${escHtml(q.ticket_id)}</span>
                            <span class="text-white/35">·</span>
                            <span class="text-white/55 uppercase">${escHtml(q.persona_type)}</span>
                        </div>
                        <div class="text-[11px] text-white/65 truncate mt-1">${escHtml(q.question)}</div>
                    </div>
                </button>
            `;
        }).join('');
    }

    function selectAdminChat(id) {
        activeChatId = id;
        renderAdminChatList();
        const q = adminChatQueries.find(item => item.id === id);
        const emptyEl = document.getElementById('adminChatEmpty');
        const activeEl = document.getElementById('adminChatActive');
        if (!q || !emptyEl || !activeEl) return;

        emptyEl.classList.add('hidden');
        activeEl.classList.remove('hidden');

        document.getElementById('activeChatName').textContent = q.name;
        document.getElementById('activeChatTicket').textContent = q.ticket_id;

        const statusEl = document.getElementById('activeChatStatus');
        const isSolved = ['resolved', 'answered'].includes(q.status);
        statusEl.textContent = isSolved ? 'Solved' : 'Pending';
        statusEl.className = isSolved
            ? 'font-mono text-[10px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300'
            : 'font-mono text-[10px] px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300';

        const metaParts = [q.contact, q.persona_type, q.company, q.service_interest, q.project_name].filter(Boolean);
        document.getElementById('activeChatMeta').textContent = metaParts.join(' · ');

        const msgBox = document.getElementById('adminChatMessages');
        msgBox.innerHTML = `
            <div class="flex justify-start">
                <div class="max-w-[82%] rounded-2xl rounded-bl-sm bg-[#102a43] border border-white/15 text-white px-4 py-3 text-xs sm:text-sm shadow">
                    <div class="font-mono text-[10px] text-[#38bdf8] mb-1">${escHtml(q.name)} · ${escHtml(q.created_at || '')}</div>
                    <div class="whitespace-pre-wrap">${escHtml(q.question)}</div>
                </div>
            </div>
            ${q.admin_answer ? `
                <div class="flex justify-end">
                    <div class="max-w-[82%] rounded-2xl rounded-br-sm bg-[#0ea5e9] text-white px-4 py-3 text-xs sm:text-sm shadow">
                        <div class="font-mono text-[10px] opacity-90 mb-1">Remote Ghar AI Admin ${q.resolved_at ? '· ' + escHtml(q.resolved_at) : ''}</div>
                        <div class="whitespace-pre-wrap">${escHtml(q.admin_answer)}</div>
                    </div>
                </div>
            ` : ''}
        `;
        msgBox.scrollTop = msgBox.scrollHeight;
        document.getElementById('adminChatReplyInput').value = q.admin_answer || '';
    }

    function fillAdminQuickReply(text) {
        const input = document.getElementById('adminChatReplyInput');
        if (input) {
            input.value = text;
            input.focus();
        }
    }

    async function submitAdminChatReply(e) {
        e.preventDefault();
        if (!activeChatId) return;
        const input = document.getElementById('adminChatReplyInput');
        const answer = (input?.value || '').trim();
        if (!answer) return;

        const btn = document.getElementById('adminChatSendBtn');
        const notice = document.getElementById('adminChatNotice');
        btn.disabled = true;

        try {
            const res = await fetch(`/admin/queries/${activeChatId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ admin_answer: answer, status: 'resolved' })
            });
            const data = await res.json();
            if (data.ok && data.query) {
                const idx = adminChatQueries.findIndex(x => x.id === activeChatId);
                if (idx >= 0) {
                    adminChatQueries[idx].admin_answer = data.query.admin_answer;
                    adminChatQueries[idx].status = data.query.status;
                    adminChatQueries[idx].resolved_at = data.query.resolved_at;
                }
                selectAdminChat(activeChatId);
                if (notice) {
                    notice.textContent = data.notice || 'Reply sent!';
                    notice.classList.remove('hidden');
                    setTimeout(() => notice.classList.add('hidden'), 4000);
                }
            }
        } catch (err) {
        } finally {
            btn.disabled = false;
        }
    }

    async function deleteActiveAdminChat() {
        if (!activeChatId || !confirm('Delete this conversation?')) return;
        try {
            const res = await fetch(`/admin/queries/${activeChatId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await res.json();
            if (data.ok) {
                adminChatQueries = adminChatQueries.filter(x => x.id !== activeChatId);
                activeChatId = adminChatQueries.length ? adminChatQueries[0].id : null;
                renderAdminChatList();
                if (activeChatId) {
                    selectAdminChat(activeChatId);
                } else {
                    document.getElementById('adminChatActive')?.classList.add('hidden');
                    document.getElementById('adminChatEmpty')?.classList.remove('hidden');
                }
            }
        } catch (err) {}
    }

    async function refreshAdminChatFeed(force = false) {
        const ticketsPanel = document.getElementById('admin-tab-tickets');
        if (!force && (!ticketsPanel || ticketsPanel.classList.contains('hidden'))) return;
        try {
            const res = await fetch(`{{ route('admin.queries.feed') }}`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (Array.isArray(data.queries)) {
                adminChatQueries = data.queries;
                if (!activeChatId && adminChatQueries.length) activeChatId = adminChatQueries[0].id;
                renderAdminChatList();
                if (activeChatId) {
                    const current = adminChatQueries.find(x => x.id === activeChatId);
                    if (current) selectAdminChat(activeChatId);
                }
            }
        } catch (err) {}
    }

    document.addEventListener('DOMContentLoaded', () => {
        const hashKey = (window.location.hash || '').replace('#', '');
        const savedKey = (() => { try { return localStorage.getItem('rg_admin_tab'); } catch (e) { return null; } })();
        showAdminTab(hashKey || savedKey || 'overview');
        renderAdminChatList();
        if (activeChatId) selectAdminChat(activeChatId);
        setInterval(() => refreshAdminChatFeed(false), 8000);
        setInterval(() => refreshTranscriptionsFeed(false), 2000);
        setInterval(() => tickTranscriptionCountdowns(), 1000);
    });

    @php
        $transcriptionJobsPayload = ($transcriptionJobs ?? collect())->map(fn ($j) => [
            'id' => $j->id,
            'audio_id' => $j->audio_id,
            'original_filename' => $j->original_filename,
            'language' => $j->language,
            'language_code' => $j->language_code,
            'duration' => $j->duration,
            'status' => $j->status,
            'provider' => $j->provider,
            'segment_count' => is_array($j->segments_json) ? count($j->segments_json) : 0,
            'processing_seconds' => ($j->started_at && $j->completed_at) ? round($j->started_at->diffInMilliseconds($j->completed_at) / 1000, 2) : null,
            'estimated_seconds' => max(4, (int) ceil(($j->file_size / (1024 * 1024)) * 4 + 4)),
            'error_message' => $j->error_message,
            'result_json' => $j->status === 'completed' ? $j->getFormattedOutput() : null,
            'download_url' => route('admin.transcriptions.download', $j),
            'created_at' => optional($j->created_at)?->timezone('Asia/Kolkata')->format('d M Y, h:i:s A') . ' IST',
        ])->values();
    @endphp
    let transcriptionJobsData = @json($transcriptionJobsPayload);
    let activeTranscriptionJson = '';
    const transcriptionCountdowns = {};

    function tickTranscriptionCountdowns() {
        const clockEl = document.getElementById('transcriptionLiveClock');
        if (clockEl) {
            try {
                const nowStr = new Intl.DateTimeFormat('en-IN', {
                    timeZone: 'Asia/Kolkata',
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                }).format(new Date());
                clockEl.textContent = 'Live Time: ' + nowStr + ' IST';
            } catch (e) {}
        }
        document.querySelectorAll('.transcription-countdown').forEach(el => {
            const id = el.getAttribute('data-job-id');
            if (!id) return;
            if (transcriptionCountdowns[id] === undefined) {
                transcriptionCountdowns[id] = parseInt(el.getAttribute('data-remaining') || '8', 10);
            }
            if (transcriptionCountdowns[id] > 1) {
                transcriptionCountdowns[id] -= 1;
                el.textContent = `Processing: ${transcriptionCountdowns[id]}s`;
            } else {
                el.textContent = 'Finalizing...';
            }
        });
    }

    async function submitTranscriptionUpload(e) {
        e.preventDefault();
        const form = e.target;
        const btn = document.getElementById('transcriptionUploadBtn');
        const notice = document.getElementById('transcriptionUploadNotice');
        const formData = new FormData(form);

        btn.disabled = true;
        btn.textContent = 'Uploading...';
        if (notice) {
            notice.classList.add('hidden');
        }

        try {
            const res = await fetch(`{{ route('admin.transcriptions.upload') }}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });
            const data = await res.json();
            if (res.ok && data.ok) {
                form.reset();
                if (notice) {
                    notice.className = 'rounded-xl px-4 py-2.5 text-xs font-mono bg-emerald-500/20 text-emerald-300 border border-emerald-400/35';
                    notice.textContent = data.notice || 'Uploaded! Processing in background.';
                }
                await refreshTranscriptionsFeed(true);
            } else {
                const errMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Upload failed.');
                if (notice) {
                    notice.className = 'rounded-xl px-4 py-2.5 text-xs font-mono bg-rose-500/20 text-rose-300 border border-rose-400/35';
                    notice.textContent = errMsg;
                }
            }
        } catch (err) {
            if (notice) {
                notice.className = 'rounded-xl px-4 py-2.5 text-xs font-mono bg-rose-500/20 text-rose-300 border border-rose-400/35';
                notice.textContent = 'Network error while uploading audio.';
            }
        } finally {
            btn.disabled = false;
            btn.textContent = 'Upload & Start Background Job';
        }
    }

    async function refreshTranscriptionsFeed(force = false) {
        const panel = document.getElementById('admin-tab-transcription');
        if (!force && (!panel || panel.classList.contains('hidden'))) return;
        try {
            const res = await fetch(`{{ route('admin.transcriptions.feed') }}`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (Array.isArray(data.jobs)) {
                transcriptionJobsData = data.jobs;
                renderTranscriptionJobs();
            }
            if (Array.isArray(data.client_mails)) {
                renderClientMailHistory(data.client_mails);
            }
            if (data.server_time_ist) {
                const clockEl = document.getElementById('transcriptionLiveClock');
                if (clockEl) clockEl.textContent = 'Live Time: ' + data.server_time_ist;
            }
            if (data.providers) {
                const limitEl = document.getElementById('transcriptionLimitBadge');
                if (limitEl && data.providers.is_free_tier) {
                    limitEl.textContent = `Free Limit: ${data.providers.daily_remaining}/${data.providers.daily_limit} jobs left today · Max ${data.providers.max_minutes} min/file`;
                }
            }
        } catch (err) {}
    }

    function getSelectedClientJobIds() {
        return Array.from(document.querySelectorAll('.tjob-client-checkbox:checked')).map(cb => parseInt(cb.value, 10)).filter(Boolean);
    }

    function updateSelectedClientJobsCount() {
        const count = getSelectedClientJobIds().length;
        const badge = document.getElementById('selectedClientJobsBadge');
        if (badge) badge.textContent = `${count} job(s) selected`;
    }

    function toggleSelectAllCompletedJobs() {
        const boxes = Array.from(document.querySelectorAll('.tjob-client-checkbox'));
        if (!boxes.length) return;
        const allChecked = boxes.every(b => b.checked);
        boxes.forEach(b => { b.checked = !allChecked; });
        updateSelectedClientJobsCount();
    }

    async function submitClientMailDelivery(e) {
        e.preventDefault();
        const selectedIds = getSelectedClientJobIds();
        const notice = document.getElementById('clientMailNotice');
        if (!selectedIds.length) {
            if (notice) {
                notice.className = 'rounded-xl px-4 py-2 text-xs font-mono bg-rose-500/20 text-rose-300 border border-rose-400/35';
                notice.textContent = 'Please tick at least one COMPLETED transcription job first.';
            }
            return;
        }
        const form = e.target;
        const btn = document.getElementById('clientMailSubmitBtn');
        const payload = {
            client_email: form.client_email.value,
            client_name: form.client_name.value,
            subject: form.subject.value,
            message: form.message.value,
            job_ids: selectedIds
        };

        btn.disabled = true;
        btn.textContent = 'Sending Email...';
        if (notice) notice.classList.add('hidden');

        try {
            const res = await fetch(`{{ route('admin.transcriptions.send-client-mail') }}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (notice) {
                notice.className = data.ok
                    ? 'rounded-xl px-4 py-2 text-xs font-mono bg-emerald-500/20 text-emerald-300 border border-emerald-400/35'
                    : 'rounded-xl px-4 py-2 text-xs font-mono bg-rose-500/20 text-rose-300 border border-rose-400/35';
                notice.textContent = data.notice || data.message || 'Done.';
            }
            if (res.ok && data.ok) {
                form.reset();
                document.querySelectorAll('.tjob-client-checkbox').forEach(b => { b.checked = false; });
                updateSelectedClientJobsCount();
                await refreshTranscriptionsFeed(true);
            }
        } catch (err) {
            if (notice) {
                notice.className = 'rounded-xl px-4 py-2 text-xs font-mono bg-rose-500/20 text-rose-300 border border-rose-400/35';
                notice.textContent = 'Network error while sending email.';
            }
        } finally {
            btn.disabled = false;
            btn.textContent = '✉ Send Selected Audio Link & JSON to Client';
        }
    }

    function renderClientMailHistory(mails) {
        const listEl = document.getElementById('clientMailHistoryList');
        const countEl = document.getElementById('clientMailHistoryCount');
        if (countEl) countEl.textContent = String(mails.length);
        if (!listEl) return;
        if (!mails.length) {
            listEl.innerHTML = '<p class="text-white/50">No client deliveries sent yet. Select completed jobs above to send.</p>';
            return;
        }
        listEl.innerHTML = mails.map(cm => {
            const statusClass = cm.status === 'passed'
                ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/35'
                : 'bg-rose-500/20 text-rose-300 border border-rose-400/35';
            const linksHtml = Array.isArray(cm.audio_links_json) && cm.audio_links_json.length
                ? `<div class="flex flex-wrap gap-2 pt-0.5">${cm.audio_links_json.map(l => `<a href="${escHtml(l.url || '#')}" target="_blank" class="text-[11px] font-mono text-[#38bdf8] hover:underline">🔗 ${escHtml(l.audio_id || 'Audio')} Link</a>`).join('')}</div>`
                : '';
            const errHtml = cm.error_message ? `<div class="text-rose-300 font-mono text-[11px]">Error: ${escHtml(cm.error_message)}</div>` : '';
            return `
                <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-3.5 space-y-1.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-bold text-white">${escHtml(cm.client_email)}</span>
                            ${cm.client_name ? `<span class="text-white/60">(${escHtml(cm.client_name)})</span>` : ''}
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono ${statusClass}">${escHtml((cm.status || '').toUpperCase())} (${escHtml(cm.driver || 'smtp')})</span>
                        </div>
                        <span class="font-mono text-[11px] text-[#38bdf8]">${escHtml(cm.sent_at || '')}</span>
                    </div>
                    <div class="text-white/80"><strong>Subject:</strong> ${escHtml(cm.subject || '')}</div>
                    <div class="text-white/70 font-mono text-[11px]">Audio IDs: <span class="text-emerald-300">${escHtml(cm.audio_ids_text || '')}</span> · JSON: <span class="text-amber-300">${escHtml(cm.json_filenames || '')}</span></div>
                    ${linksHtml}
                    ${errHtml}
                </div>
            `;
        }).join('');
    }

    async function processPendingJobsNow() {
        try {
            await fetch(`{{ route('admin.transcriptions.process-pending') }}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            await refreshTranscriptionsFeed(true);
        } catch (err) {}
    }

    async function reuploadTranscriptionAudio(jobId, inputEl) {
        if (!inputEl.files || !inputEl.files.length) return;
        const formData = new FormData();
        formData.append('audio_file', inputEl.files[0]);
        try {
            const res = await fetch(`/admin/transcriptions/${jobId}/reupload`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });
            await res.json();
            await refreshTranscriptionsFeed(true);
        } catch (err) {}
    }

    const transcriptionTrainersList = @json(($trainers ?? collect())->map(fn($tr) => ['id' => $tr->id, 'name' => $tr->name, 'email' => $tr->email])->values());

    function renderTranscriptionJobs() {
        const listEl = document.getElementById('transcriptionJobsList');
        if (!listEl) return;
        const previouslyChecked = new Set(getSelectedClientJobIds());
        if (!transcriptionJobsData.length) {
            listEl.innerHTML = '<p class="text-white/50">No audio uploaded yet. Upload an English, Hindi, or Gujarati audio file above to begin.</p>';
            return;
        }
        const badgeMap = {
            completed: 'bg-emerald-500/20 text-emerald-300 border-emerald-400/35',
            processing: 'bg-[#0ea5e9]/20 text-[#38bdf8] border-[#0ea5e9]/35',
            failed: 'bg-rose-500/20 text-rose-300 border-rose-400/35',
            pending: 'bg-amber-500/20 text-amber-300 border-amber-400/35'
        };
        listEl.innerHTML = transcriptionJobsData.map(job => {
            const badge = badgeMap[job.status] || badgeMap.pending;
            const checkboxHtml = job.status === 'completed'
                ? `<input type="checkbox" value="${job.id}" ${previouslyChecked.has(job.id) ? 'checked' : ''} onchange="updateSelectedClientJobsCount()" class="tjob-client-checkbox mt-1 h-4 w-4 rounded border-white/30 bg-[#071426] text-emerald-500 focus:ring-emerald-500">`
                : '';
            const providerHtml = job.provider ? `<span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-[#0ea5e9]/15 text-[#38bdf8]">${escHtml(job.provider)}</span>` : '';
            const durHtml = job.duration ? `<span class="font-mono text-[10px] text-[#38bdf8]">${Number(job.duration).toFixed(2)}s</span>` : '';
            const segHtml = job.segment_count > 0 ? `<span class="font-mono text-[10px] text-emerald-300">${job.segment_count} segments</span>` : '';
            const timeHtml = (job.status === 'completed' && job.processing_seconds !== null)
                ? `<span class="font-mono text-[10px] text-emerald-300">Processed in ${Number(job.processing_seconds).toFixed(2)}s</span>`
                : ((job.status === 'pending' || job.status === 'processing') && job.estimated_seconds
                    ? (() => {
                        const rem = transcriptionCountdowns[job.id] !== undefined ? transcriptionCountdowns[job.id] : job.estimated_seconds;
                        return `<span class="transcription-countdown font-mono text-[10px] text-amber-300" data-job-id="${job.id}" data-remaining="${rem}">${rem > 1 ? `Processing: ${rem}s` : 'Finalizing...'}</span>`;
                    })()
                    : '');
            const errHtml = job.error_message ? `<div class="text-rose-300 font-mono text-[11px]">Error: ${escHtml(job.error_message)}</div>` : '';
            const actions = [];
            if (job.status === 'completed') {
                actions.push(`<button type="button" onclick="openTranscriptionModal(${job.id})" class="px-3 py-1.5 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-mono text-[11px]">View JSON &amp; Segments</button>`);
                actions.push(`<a href="${escHtml(job.download_url)}" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-mono text-[11px]">Download .json</a>`);
                actions.push(`<button type="button" onclick="document.getElementById('allot-bar-${job.id}')?.classList.toggle('hidden')" class="px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-mono font-bold text-[11px]">Send to User (Fix)</button>`);
            }
            if (job.status === 'failed' || job.status === 'pending') {
                actions.push(`<button type="button" onclick="retryTranscriptionJob(${job.id})" class="px-3 py-1.5 rounded-lg border border-amber-400/40 text-amber-300 hover:bg-amber-500/20 font-mono text-[11px]">Retry</button>`);
                actions.push(`<label class="cursor-pointer px-3 py-1.5 rounded-lg border border-[#0ea5e9]/40 text-[#38bdf8] hover:bg-[#0ea5e9]/20 font-mono text-[11px]">Re-upload Audio<input type="file" accept="audio/*,video/*,.mp3,.wav,.m4a,.ogg,.opus,.flac,.webm,.aac,.amr,.3gp" class="hidden" onchange="reuploadTranscriptionAudio(${job.id}, this)"></label>`);
            }
            actions.push(`<button type="button" onclick="deleteTranscriptionJob(${job.id})" class="px-3 py-1.5 rounded-lg border border-rose-400/35 text-rose-300 hover:bg-rose-500/20 font-mono text-[11px]">Delete</button>`);

            const jobDur = Number(job.duration || 0);
            const estAt300 = ((jobDur / 3600) * 300).toFixed(2);
            const trainerOpts = transcriptionTrainersList.map(tr => `<option value="${tr.id}">${escHtml(tr.name)} (${escHtml(tr.email)})</option>`).join('');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const allotBarHtml = job.status === 'completed' ? `
                <form id="allot-bar-${job.id}" method="POST" action="/admin/transcriptions/${job.id}/allot" class="rounded-xl border border-amber-400/25 bg-[#071426]/80 px-4 py-2.5 flex flex-wrap items-center gap-2 text-[11px]">
                    <input type="hidden" name="_token" value="${escHtml(csrfToken)}">
                    <span class="font-mono text-amber-300 font-bold">Send to User / Live Project:</span>
                    <input type="number" name="hourly_rate" value="300" min="1" step="1" required placeholder="₹/Hr"
                           oninput="const d=${jobDur}; const r=parseFloat(this.value||0); this.parentElement.querySelector('.est-rate-preview').textContent='Est: ₹'+((d/3600)*r).toFixed(2)+' ('+d.toFixed(1)+'s)';"
                           class="w-24 rounded-lg bg-[#0b1f3a] border border-white/20 px-2.5 py-1 text-white font-mono">
                    <span class="text-white/60 font-mono">₹/hr</span>
                    <span class="est-rate-preview px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 font-mono">Est: ₹${estAt300} (${jobDur.toFixed(1)}s)</span>
                    <select name="assigned_user_id" class="rounded-lg bg-[#0b1f3a] border border-white/20 px-2.5 py-1 text-white">
                        <option value="">Open in Live Project (Any User)</option>
                        ${trainerOpts}
                    </select>
                    <button type="submit" class="px-3 py-1 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-mono font-bold">
                        Allot All Segments →
                    </button>
                </form>
            ` : '';

            return `
                <div class="rounded-xl border border-white/10 bg-[#0b1f3a]/85 p-4 space-y-2.5">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            ${checkboxHtml}
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono font-bold text-white">${escHtml(job.audio_id)}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-mono border ${badge}">${escHtml(job.status.toUpperCase())}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-white/10 text-white/80">${escHtml(job.language)} (${escHtml(job.language_code)})</span>
                                    ${providerHtml}
                                    ${durHtml}
                                    ${segHtml}
                                    ${timeHtml}
                                </div>
                                <div class="text-white/70 truncate">${escHtml(job.original_filename)} · ${escHtml(job.created_at || '')}</div>
                                ${errHtml}
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">${actions.join('')}</div>
                    </div>
                    ${allotBarHtml}
                </div>
            `;
        }).join('');
        updateSelectedClientJobsCount();
    }

    function openTranscriptionModal(jobId) {
        const job = transcriptionJobsData.find(j => j.id === jobId);
        if (!job || !job.result_json) return;
        activeTranscriptionJson = JSON.stringify(job.result_json, null, 2);

        let modal = document.getElementById('transcriptionJsonModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'transcriptionJsonModal';
            modal.className = 'fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4';
            modal.onclick = (e) => { if (e.target === modal) modal.classList.add('hidden'); };
            modal.innerHTML = `
                <div class="w-full max-w-4xl max-h-[88vh] rounded-3xl border border-[#0ea5e9]/40 bg-[#102a43] p-6 flex flex-col gap-4 shadow-2xl">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <span class="font-mono text-[10px] uppercase tracking-widest text-[#38bdf8]">transcription[annote] Output</span>
                            <h3 id="tModalTitle" class="font-mono font-bold text-base text-white"></h3>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="copyTranscriptionJson()" class="px-3 py-1.5 rounded-lg bg-[#0ea5e9] text-white font-mono text-xs">Copy JSON</button>
                            <button type="button" onclick="document.getElementById('transcriptionJsonModal').classList.add('hidden')" class="px-3 py-1.5 rounded-lg border border-white/20 text-white text-xs">Close</button>
                        </div>
                    </div>
                    <div id="tModalSegments" class="overflow-y-auto max-h-[34vh] space-y-2 pr-1 text-xs"></div>
                    <pre id="tModalJson" class="overflow-auto max-h-[36vh] rounded-xl bg-[#071426] border border-white/10 p-4 font-mono text-[11px] text-emerald-300"></pre>
                </div>
            `;
            document.body.appendChild(modal);
        }

        document.getElementById('tModalTitle').textContent = `${job.audio_id} · ${job.language} (${job.language_code}) · ${Number(job.duration || 0).toFixed(2)}s`;
        const segs = (job.result_json[0] && job.result_json[0].segments) ? job.result_json[0].segments : [];
        document.getElementById('tModalSegments').innerHTML = segs.map(s => `
            <div class="rounded-xl bg-[#0b1f3a] border border-white/10 p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2 font-mono text-[10px]">
                        <span class="text-[#38bdf8] font-bold">#${s.segment_id}</span>
                        <span class="text-white/70">${Number(s.start).toFixed(2)}s → ${Number(s.end).toFixed(2)}s (${(Number(s.end) - Number(s.start)).toFixed(2)}s)</span>
                        <span class="px-2 py-0.5 rounded-full bg-white/10 text-amber-300">${escHtml(s.speaker_id)}</span>
                        ${(s.tags || []).map(t => `<span class="px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300">${escHtml(t)}</span>`).join('')}
                    </div>
                    <div class="text-white text-xs">${escHtml(s.text)}</div>
                </div>
                <button type="button" onclick="allotSingleSegment(${job.id}, ${s.segment_id})" class="px-2.5 py-1 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-mono text-[10px] font-bold shrink-0">
                    Share / Allot Seg #${s.segment_id}
                </button>
            </div>
        `).join('');
        document.getElementById('tModalJson').textContent = activeTranscriptionJson;
        modal.classList.remove('hidden');
    }

    async function copyTranscriptionJson() {
        if (!activeTranscriptionJson) return;
        try {
            await navigator.clipboard.writeText(activeTranscriptionJson);
            alert('Transcription JSON copied to clipboard!');
        } catch (e) {}
    }

    async function allotSingleSegment(jobId, segmentId) {
        const rateInput = prompt('Enter Hourly Rate (₹/hour) for fixing this segment:', '300');
        if (!rateInput) return;
        const rate = parseFloat(rateInput);
        if (isNaN(rate) || rate <= 0) {
            alert('Invalid hourly rate.');
            return;
        }
        try {
            const res = await fetch(`/admin/transcriptions/${jobId}/allot`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ hourly_rate: rate, segment_id: segmentId })
            });
            const data = await res.json();
            if (res.ok && data.ok) {
                alert(data.notice || 'Segment allotted & shared!');
                window.location.reload();
            } else {
                alert(data.message || 'Could not allot segment.');
            }
        } catch (e) {
            alert('Network error.');
        }
    }

    async function retryTranscriptionJob(jobId) {
        try {
            await fetch(`/admin/transcriptions/${jobId}/retry`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            await refreshTranscriptionsFeed(true);
        } catch (err) {}
    }

    async function deleteTranscriptionJob(jobId) {
        if (!confirm('Delete this transcription job and audio file?')) return;
        try {
            await fetch(`/admin/transcriptions/${jobId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            await refreshTranscriptionsFeed(true);
        } catch (err) {}
    }
</script>
@endpush
