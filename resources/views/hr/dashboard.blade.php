@extends('layouts.app')

@section('title', 'HR Department — Remote Ghar AI')

@section('content')
<section class="pt-28 pb-16 px-4 sm:px-6 max-w-[1280px] mx-auto space-y-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-white/10 pb-6">
        <div>
            <p class="rg-eyebrow mb-2">[ HR DEPARTMENT CONSOLE ]</p>
            <h1 class="rg-display-m text-white">HR Operations &amp; <span class="text-[#0ea5e9]">Hiring.</span></h1>
            <p class="mt-1 text-xs text-white/70">Signed in as <strong class="text-white">{{ $user->name }}</strong> ({{ $user->email }})</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('lead.index') }}" target="_blank" class="rg-pill-btn px-4 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                Open Calling Sheet /lead ↗
            </a>
            <a href="{{ route('payment-details.form') }}" target="_blank" class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                Payment Details Link ↗
            </a>
            <form method="POST" action="{{ route('hr.logout') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs border border-white/20 hover:border-[#0ea5e9] text-white">
                    Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Live KPI Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 font-mono">
        <div class="rounded-2xl border border-[#0ea5e9]/40 bg-[#102a43] p-4">
            <div class="text-[10px] text-white/60">LIVE PROJECTS</div>
            <div class="mt-1 text-2xl font-bold text-[#38bdf8]">{{ $stats['live_projects'] }}</div>
            <div class="text-[10px] text-white/50">Total: {{ $stats['total_projects'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/15 bg-[#102a43] p-4">
            <div class="text-[10px] text-white/60">TOTAL USERS</div>
            <div class="mt-1 text-2xl font-bold text-white">{{ $stats['total_users'] }}</div>
            <div class="text-[10px] text-emerald-300">Verified: {{ $stats['verified_users'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/15 bg-[#102a43] p-4">
            <div class="text-[10px] text-white/60">UPI CONNECTED</div>
            <div class="mt-1 text-2xl font-bold text-emerald-300">{{ $stats['upi_users'] }}</div>
            <div class="text-[10px] text-white/50">Ready for Payout</div>
        </div>
        <div class="rounded-2xl border border-white/15 bg-[#102a43] p-4">
            <div class="text-[10px] text-white/60">PENDING PAYOUTS</div>
            <div class="mt-1 text-2xl font-bold text-amber-300">{{ $stats['pending_payouts'] }}</div>
            <div class="text-[10px] text-white/50">Paid: ₹{{ number_format($stats['total_paid_out'], 0) }}</div>
        </div>
        <div class="rounded-2xl border border-white/15 bg-[#102a43] p-4">
            <div class="text-[10px] text-white/60">LIVE MAIL COUNT</div>
            <div class="mt-1 text-2xl font-bold text-[#38bdf8]">{{ $mailStats['passed'] }}</div>
            <div class="text-[10px] text-white/50">Today: {{ $mailStats['today'] }} · Hiring: {{ $mailStats['hiring_sent'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/15 bg-[#102a43] p-4">
            <div class="text-[10px] text-white/60">CALLING LEADS</div>
            <div class="mt-1 text-2xl font-bold text-white">{{ $stats['leads_total'] }}</div>
            <div class="text-[10px] text-emerald-300">Interested: {{ $stats['leads_interested'] }}</div>
        </div>
    </div>

    {{-- Left Sidebar + Content Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-[240px_1fr] gap-6 items-start">
        <aside class="lg:sticky lg:top-24 rounded-2xl border border-white/15 bg-[#102a43] p-3 space-y-1.5 font-mono text-xs">
            <div class="px-3 py-2 text-[10px] uppercase tracking-widest text-[#38bdf8] border-b border-white/10 mb-2">HR Navigation</div>
            @foreach([
                'hiring' => 'Bulk Hiring Mail',
                'users' => 'Users & UPI Directory',
                'payment_details' => 'Collect Payment Details',
                'projects' => 'Live Projects',
                'payouts' => 'Payouts & Alerts',
                'leads' => 'HR Leads',
                'account' => 'Manage Profile & Account',
            ] as $tabKey => $tabLabel)
                <button type="button" onclick="showHrTab('{{ $tabKey }}')" id="hr-tab-btn-{{ $tabKey }}"
                        class="hr-tab-btn w-full text-left px-3.5 py-2.5 rounded-xl border transition-colors {{ $tabKey === 'hiring' ? 'bg-[#0ea5e9] border-[#0ea5e9] text-white' : 'border-transparent bg-[#0b1f3a]/60 text-white/75 hover:border-[#0ea5e9]/60 hover:text-white' }}">
                    {{ $tabLabel }}
                </button>
            @endforeach
        </aside>

        <div class="min-w-0 space-y-6">

    {{-- 1. HIRING MAIL COMPOSER --}}
    <div id="hr-tab-hiring" class="hr-tab-panel grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 rounded-3xl border border-[#0ea5e9]/40 bg-[#102a43] p-6 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <p class="rg-eyebrow">[ DIRECT MAIL SENDER ]</p>
                    <h2 class="font-mono font-bold text-xl text-white mt-1">Send Hiring / Onboarding Message</h2>
                </div>
                <div class="flex flex-wrap gap-1.5 font-mono text-[10px]">
                    <button type="button" onclick="fillHiringTemplate('interview')" class="px-3 py-1 rounded-full bg-[#0b1f3a] border border-white/20 text-[#38bdf8] hover:border-[#0ea5e9]">Interview Template</button>
                    <button type="button" onclick="fillHiringTemplate('offer')" class="px-3 py-1 rounded-full bg-[#0b1f3a] border border-white/20 text-emerald-300 hover:border-emerald-400">Offer Template</button>
                </div>
            </div>

            <form method="POST" action="{{ route('hr.hiring-mail') }}" enctype="multipart/form-data" class="space-y-4 text-xs sm:text-sm">
                @csrf
                {{-- Multi-Select Users with Select All --}}
                <div class="rounded-2xl bg-[#0b1f3a] border border-white/15 p-4 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-[11px] uppercase text-[#38bdf8]">Select Registered Users ({{ $trainers->count() }})</span>
                        <button type="button" onclick="toggleSelectAllHrUsers(this)" class="px-3 py-1 rounded-full bg-[#102a43] border border-[#0ea5e9]/40 text-[10px] font-mono text-[#38bdf8] hover:bg-[#0ea5e9] hover:text-white">
                            Select All
                        </button>
                    </div>
                    <div class="max-h-32 overflow-y-auto grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs">
                        @foreach($trainers as $tu)
                            <label class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg bg-[#102a43]/80 border border-white/10 cursor-pointer">
                                <input type="checkbox" name="selected_emails[]" value="{{ $tu->email }}" class="hr-user-checkbox rounded bg-[#0b1f3a] border-white/25">
                                <span class="truncate text-white">{{ $tu->name }} <span class="text-white/50">({{ $tu->email }})</span></span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Paste Multiple Emails (comma / newline)</label>
                        <textarea name="pasted_emails" id="hrCandEmail" rows="2" placeholder="user1@gmail.com, user2@gmail.com"
                                  class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white"></textarea>
                    </div>
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Or Upload CSV / Excel (.csv, .xlsx)</label>
                        <input type="file" name="emails_file" accept=".csv,.txt,.xlsx"
                               class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white">
                        <input type="hidden" name="candidate_name" id="hrCandName" value="">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Role / Project Position</label>
                        <input type="text" name="position_title" id="hrPosition" placeholder="e.g. Hindi RLHF AI Trainer"
                               class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white">
                    </div>
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Email Subject *</label>
                        <input type="text" name="subject" id="hrSubject" required placeholder="Subject line"
                               class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white">
                    </div>
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Hiring Message *</label>
                    <textarea name="message_body" id="hrBody" rows="5" required placeholder="Write your hiring, interview, or onboarding message..."
                              class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white"></textarea>
                </div>
                <button type="submit" class="rg-pill-btn px-6 py-3 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                    Send Bulk Hiring Mail →
                </button>
            </form>
        </div>

        <div class="lg:col-span-5 rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-4">
            <h3 class="font-mono font-bold text-base text-white">Recent Hiring Mails Sent</h3>
            <div class="space-y-2.5 max-h-[380px] overflow-y-auto text-xs">
                @forelse($recentHiringMails as $log)
                    <div class="rounded-xl bg-[#0b1f3a] border border-white/10 p-3">
                        <div class="flex items-center justify-between gap-2">
                            <strong class="text-white truncate">{{ $log->to_email }}</strong>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono {{ $log->status === 'passed' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300' }}">
                                {{ strtoupper($log->status) }}
                            </span>
                        </div>
                        <div class="text-white/75 mt-1 truncate">{{ $log->subject }}</div>
                        <div class="text-[10px] text-white/45 mt-1 font-mono">{{ $log->created_at->format('d M Y H:i') }} · {{ $log->driver }}</div>
                    </div>
                @empty
                    <p class="text-white/50 text-xs">No hiring emails sent yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- 2. USERS & UPI DIRECTORY --}}
    <div id="hr-tab-users" class="hr-tab-panel hidden rounded-3xl border border-white/15 bg-[#102a43] p-6 overflow-x-auto">
        <h2 class="font-mono font-bold text-lg text-white mb-4">Registered Users &amp; UPI Details ({{ $trainers->count() }})</h2>
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-white/15 font-mono text-[10px] uppercase text-white/60">
                    <th class="py-3 pr-3">Name &amp; Email</th>
                    <th class="py-3 pr-3">Phone &amp; City</th>
                    <th class="py-3 pr-3">UPI ID</th>
                    <th class="py-3 pr-3">Languages / Skills</th>
                    <th class="py-3 pr-3">Status</th>
                    <th class="py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse($trainers as $t)
                    <tr>
                        <td class="py-3 pr-3">
                            <div class="font-bold text-white">{{ $t->name }}</div>
                            <div class="text-white/65">{{ $t->email }}</div>
                        </td>
                        <td class="py-3 pr-3">
                            <div class="text-white">{{ $t->phone ?: '—' }}</div>
                            <div class="text-white/60">{{ $t->city ?: '—' }}</div>
                        </td>
                        <td class="py-3 pr-3 font-mono text-emerald-300">{{ $t->upi_id ?: 'Not Added' }}</td>
                        <td class="py-3 pr-3 text-white/75">{{ $t->languages ?: '—' }} {{ $t->skills ? '· ' . $t->skills : '' }}</td>
                        <td class="py-3 pr-3">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-mono {{ $t->is_verified ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                {{ $t->is_verified ? 'Verified' : 'Pending' }}
                            </span>
                        </td>
                        <td class="py-3 flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('hr.users.verify', $t) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1 rounded-full bg-[#0b1f3a] border border-white/20 text-white hover:border-[#0ea5e9]">
                                    {{ $t->is_verified ? 'Unverify' : 'Verify' }}
                                </button>
                            </form>
                            <button type="button" onclick="quickHireUser('{{ addslashes($t->name) }}', '{{ $t->email }}')"
                                    class="px-3 py-1 rounded-full bg-[#0ea5e9] text-white">
                                Mail
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-white/50">No registered trainers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 2B. COLLECT PAYMENT DETAILS (SHARED WITH ADMIN) --}}
    <div id="hr-tab-payment_details" class="hr-tab-panel hidden rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-mono font-bold text-lg text-white">Payment Department · Collected Payment Details ({{ ($paymentDetails ?? collect())->count() }})</h2>
                <p class="text-xs text-white/65">Share <code class="text-[#38bdf8]">{{ route('payment-details.form') }}</code> with users to collect their UPI &amp; WhatsApp details.</p>
            </div>
            <a href="{{ route('payment-details.form') }}" target="_blank" class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] text-white">Open Form ↗</a>
        </div>
        <div class="space-y-3">
            @forelse($paymentDetails ?? [] as $pd)
                <form method="POST" action="{{ route('payment-details.status', $pd) }}" class="rounded-2xl bg-[#0b1f3a] border border-white/10 p-4 text-xs space-y-2">
                    @csrf @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <strong class="text-white text-sm">{{ $pd->name }}</strong> · <span class="text-[#38bdf8]">{{ $pd->email }}</span> · <span class="text-emerald-300">WA: {{ $pd->whatsapp }}</span>
                            @if($pd->project_name)
                                <div class="text-[11px] text-amber-300 font-mono mt-0.5">Project: {{ $pd->project_name }}</div>
                            @endif
                        </div>
                        <span class="font-mono text-emerald-300 font-bold">UPI: {{ $pd->upi_id }}</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <select name="status" class="rounded-lg bg-[#102a43] border border-white/20 px-3 py-1.5 text-white">
                            @foreach(['pending', 'verified', 'paid'] as $st)
                                <option value="{{ $st }}" {{ $pd->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="admin_note" value="{{ $pd->admin_note }}" placeholder="Payment note / UTR"
                               class="rounded-lg bg-[#102a43] border border-white/20 px-3 py-1.5 text-white">
                        <button type="submit" class="rg-pill-btn py-1.5 bg-[#0ea5e9] text-white">Update Status</button>
                    </div>
                </form>
            @empty
                <p class="text-white/55 text-xs">No payment details submitted yet.</p>
            @endforelse
        </div>
    </div>

    {{-- 3. LIVE PROJECTS --}}
    <div id="hr-tab-projects" class="hr-tab-panel hidden grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($projects as $p)
            <div class="rounded-2xl border border-white/15 bg-[#102a43] p-5">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="px-2.5 py-1 rounded-full bg-[#0ea5e9]/15 border border-[#0ea5e9]/30 font-mono text-[10px] text-[#38bdf8] uppercase">{{ $p->status }}</span>
                    <span class="font-mono text-xs text-emerald-300">₹{{ number_format($p->task_rate ?? 50, 0) }}/task</span>
                </div>
                <h3 class="font-mono font-bold text-base text-white">{{ $p->title }}</h3>
                <p class="mt-1 text-xs text-white/70">{{ $p->language }} · {{ $p->positions_info ?: 'Open Positions' }}</p>
            </div>
        @endforeach
    </div>

    {{-- 4. PAYOUTS & ALERTS --}}
    <div id="hr-tab-payouts" class="hr-tab-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-4">
            <h2 class="font-mono font-bold text-lg text-white">Trainer UPI Payouts</h2>
            <div class="space-y-3">
                @forelse($payouts as $pay)
                    <form method="POST" action="{{ route('hr.payouts.update', $pay) }}" class="rounded-2xl bg-[#0b1f3a] border border-white/10 p-4 space-y-2 text-xs">
                        @csrf @method('PUT')
                        <div class="flex items-center justify-between">
                            <strong class="text-white">{{ $pay->user->name ?? 'User' }} — ₹{{ number_format($pay->amount, 2) }}</strong>
                            <span class="font-mono text-[#38bdf8]">{{ $pay->method }} · UPI: {{ $pay->user->upi_id ?? 'N/A' }}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <select name="status" class="rounded-lg bg-[#102a43] border border-white/20 px-3 py-1.5 text-white">
                                @foreach(['pending', 'processing', 'completed', 'rejected'] as $st)
                                    <option value="{{ $st }}" {{ $pay->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="reference_no" value="{{ $pay->reference_no }}" placeholder="UPI Ref / UTR"
                                   class="rounded-lg bg-[#102a43] border border-white/20 px-3 py-1.5 text-white">
                            <button type="submit" class="rg-pill-btn py-1.5 bg-[#0ea5e9] text-white">Update Payout</button>
                        </div>
                    </form>
                @empty
                    <p class="text-white/50 text-xs">No payout requests yet.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 rounded-3xl border border-white/15 bg-[#102a43] p-6">
            <h2 class="font-mono font-bold text-lg text-white mb-4">Send HR Notification</h2>
            <form method="POST" action="{{ route('hr.notifications.store') }}" class="space-y-3 text-xs">
                @csrf
                <select name="user_id" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <option value="">All Users (Broadcast)</option>
                    @foreach($trainers as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->email }})</option>
                    @endforeach
                </select>
                <input type="hidden" name="type" value="info">
                <input type="text" name="title" required placeholder="Notification Title" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                <textarea name="message" rows="3" required placeholder="Announcement message..." class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white"></textarea>
                <button type="submit" class="w-full rg-pill-btn py-2.5 bg-[#0ea5e9] text-white">Send Notification →</button>
            </form>
        </div>
    </div>

    {{-- 5. HR LEADS --}}
    <div id="hr-tab-leads" class="hr-tab-panel hidden grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 rounded-3xl border border-white/15 bg-[#102a43] p-6">
            <h2 class="font-mono font-bold text-lg text-white mb-3">Add Lead for Calling Team (/lids)</h2>
            <form method="POST" action="{{ route('hr.leads.store') }}" class="space-y-3 text-xs">
                @csrf
                <input type="text" name="name" required placeholder="Lead Name *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                <input type="text" name="phone" required placeholder="Phone Number *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                <input type="email" name="email" placeholder="Email (optional)" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                <input type="text" name="city" placeholder="City" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                <input type="text" name="assigned_to" placeholder="Assign Caller Name" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                <textarea name="notes" rows="2" placeholder="Notes" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white"></textarea>
                <button type="submit" class="w-full rg-pill-btn py-2.5 bg-[#0ea5e9] text-white">Add Lead →</button>
            </form>
        </div>
        <div class="lg:col-span-7 rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="font-mono font-bold text-lg text-white">Recent Leads ({{ $leads->count() }})</h2>
                <a href="{{ route('lead.index') }}" target="_blank" class="font-mono text-xs text-[#38bdf8] hover:underline">Share Calling Sheet /lead ↗</a>
            </div>
            @foreach($leads->take(12) as $lead)
                <div class="rounded-xl bg-[#0b1f3a] border border-white/10 p-3 flex items-center justify-between text-xs">
                    <div>
                        <strong class="text-white">{{ $lead->name }}</strong> · <span class="text-[#38bdf8]">{{ $lead->phone }}</span>
                        <div class="text-white/55 text-[11px]">Calls: {{ $lead->call_count }} · {{ $lead->assigned_to ?: 'Unassigned' }}</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-white/10 font-mono text-[10px] uppercase text-white">{{ $lead->status }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- 6. MANAGE PROFILE & MANAGE ACCOUNT --}}
    <div id="hr-tab-account" class="hr-tab-panel hidden grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6">
            <p class="rg-eyebrow mb-1">[ MANAGE PROFILE ]</p>
            <h2 class="font-mono font-bold text-lg text-white mb-4">HR Profile Details</h2>
            <form method="POST" action="{{ route('hr.profile.update') }}" class="space-y-3 text-xs sm:text-sm">
                @csrf
                <div>
                    <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" required class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white">
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ $user->phone }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white">
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">City</label>
                    <input type="text" name="city" value="{{ $user->city }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white">
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Bio</label>
                    <textarea name="bio" rows="2" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white">{{ $user->bio }}</textarea>
                </div>
                <button type="submit" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#0ea5e9] text-white">Save Profile</button>
            </form>
        </div>

        <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6">
            <p class="rg-eyebrow mb-1">[ MANAGE ACCOUNT ]</p>
            <h2 class="font-mono font-bold text-lg text-white mb-4">Change HR Password</h2>
            <form method="POST" action="{{ route('hr.password.update') }}" class="space-y-3 text-xs sm:text-sm">
                @csrf
                <div>
                    <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Current Password *</label>
                    <input type="password" name="current_password" required class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white">
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">New Password *</label>
                    <input type="password" name="new_password" required class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white">
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase text-white/60 mb-1">Confirm New Password *</label>
                    <input type="password" name="new_password_confirmation" required class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white">
                </div>
                <button type="submit" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#0ea5e9] text-white">Update Password →</button>
            </form>
        </div>
    </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function showHrTab(key) {
        document.querySelectorAll('.hr-tab-panel').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.hr-tab-btn').forEach(btn => {
            btn.classList.remove('bg-[#0ea5e9]', 'border-[#0ea5e9]', 'text-white');
            btn.classList.add('bg-[#0b1f3a]/60', 'border-transparent', 'text-white/75');
        });
        const panel = document.getElementById('hr-tab-' + key);
        const btn = document.getElementById('hr-tab-btn-' + key);
        if (panel) panel.classList.remove('hidden');
        if (btn) {
            btn.classList.remove('bg-[#0b1f3a]/60', 'border-transparent', 'text-white/75');
            btn.classList.add('bg-[#0ea5e9]', 'border-[#0ea5e9]', 'text-white');
        }
    }

    function toggleSelectAllHrUsers(btn) {
        const boxes = document.querySelectorAll('.hr-user-checkbox');
        const allChecked = Array.from(boxes).every(b => b.checked);
        boxes.forEach(b => { b.checked = !allChecked; });
        btn.textContent = allChecked ? 'Select All' : 'Unselect All';
    }

    function quickHireUser(name, email) {
        showHrTab('hiring');
        document.getElementById('hrCandName').value = name;
        document.getElementById('hrCandEmail').value = email;
        document.getElementById('hrSubject').focus();
    }

    function fillHiringTemplate(type) {
        if (type === 'interview') {
            document.getElementById('hrPosition').value = 'AI Trainer & RLHF Specialist';
            document.getElementById('hrSubject').value = 'Interview Invitation — Remote Ghar AI';
            document.getElementById('hrBody').value = "We reviewed your profile at Remote Ghar AI and would love to invite you for a quick onboarding & interview discussion.\n\nPlease reply with your preferred time slot today or tomorrow.\n\nEvery project payment is processed via Bank-to-Bank & UPI.";
        } else {
            document.getElementById('hrPosition').value = 'Verified Remote AI Contributor';
            document.getElementById('hrSubject').value = 'Congratulations! Onboarding & Offer Details — Remote Ghar AI';
            document.getElementById('hrBody').value = "Congratulations! You have been selected to join our live Remote Ghar AI project team.\n\nPlease log in to your portal, update your UPI ID for payouts, and join the assigned project group to begin.";
        }
    }
</script>
@endpush
