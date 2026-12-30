@extends('layouts.panel')

@section('title', 'Vendor Panel — Remote Ghar AI')
@section('panel_badge', 'VENDOR PANEL')
@section('panel_footer', 'Vendor Partner Workspace')

@section('content')
@php
    $vPayTotal = (float) ($paymentDetails ?? collect())->sum(fn ($p) => (float) ($p->total_amount ?? 0));
    $vPayPaid = (float) ($paymentDetails ?? collect())->sum(fn ($p) => (float) ($p->paid_amount ?? 0));
    $vPayRemaining = max(0, $vPayTotal - $vPayPaid);
    $ws = $workStats ?? [
        'total_entries' => 0, 'total_amount' => 0, 'done_amount' => 0,
        'due_amount' => 0, 'failed_amount' => 0, 'due_count' => 0, 'done_count' => 0, 'failed_count' => 0,
    ];
@endphp
<section class="pt-8 pb-16 px-4 sm:px-6 max-w-[1380px] mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-white/10 pb-5">
        <div>
            <p class="rg-eyebrow mb-1">[ VENDOR OPERATIONS PANEL ]</p>
            <h1 class="rg-display-m text-white">Vendor Panel · <span class="text-[#0ea5e9]">{{ $user->name }}</span></h1>
            <p class="mt-1 text-xs text-white/70">
                Status: <strong class="text-emerald-300 uppercase">{{ $application->status ?? 'approved' }}</strong>
                @if($application && $application->team_size) · Team Size: <strong class="text-white">{{ $application->team_size }}</strong>@endif
                · Email: <span class="text-white/85">{{ $user->email }}</span>
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="showVendorTab('work', 'due')"
                    class="rg-pill-btn px-4 py-2 text-xs bg-amber-500 hover:bg-amber-400 text-[#0b1f3a] font-bold">
                Due Payments (₹{{ number_format($ws['due_amount'], 0) }}) →
            </button>
            <a href="{{ route('payment-details.form') }}" target="_blank" class="rg-pill-btn px-4 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                Company Payment Form ↗
            </a>
            <form method="POST" action="{{ route('vendor.logout') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs border border-white/20 text-white hover:border-rose-400">Logout</button>
            </form>
        </div>
    </div>

    {{-- Sidebar + Content --}}
    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6 items-start">
        <aside class="lg:sticky lg:top-24 rounded-2xl border border-white/15 bg-[#102a43] p-3 space-y-1.5 font-mono text-xs">
            <div class="px-3 py-2 text-[10px] uppercase tracking-widest text-[#38bdf8] border-b border-white/10 mb-2">Vendor Navigation</div>
            @foreach([
                'overview' => ['label' => 'Dashboard Overview', 'badge' => null],
                'team' => ['label' => 'My Team & UPI', 'badge' => ($teamMembers ?? collect())->count()],
                'work' => ['label' => 'Work Data & QR Pay', 'badge' => $ws['total_entries']],
                'projects' => ['label' => 'Assigned & Live Projects', 'badge' => $projects->count()],
                'payments' => ['label' => 'Company Payouts', 'badge' => ($paymentDetails ?? collect())->count()],
                'profile' => ['label' => 'Profile, UPI & Bank', 'badge' => null],
                'account' => ['label' => 'Account & Password', 'badge' => null],
            ] as $vk => $vm)
                <button type="button" onclick="showVendorTab('{{ $vk }}')" id="vendor-tab-btn-{{ $vk }}"
                        class="vendor-tab-btn w-full flex items-center justify-between gap-2 text-left px-3.5 py-2.5 rounded-xl border transition-colors {{ $vk === 'overview' ? 'bg-[#0ea5e9] border-[#0ea5e9] text-white' : 'border-transparent bg-[#0b1f3a]/60 text-white/75 hover:border-[#0ea5e9]/60 hover:text-white' }}">
                    <span class="truncate">{{ $vm['label'] }}</span>
                    @if($vm['badge'] !== null)
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-black/25 text-white/90 shrink-0">{{ $vm['badge'] }}</span>
                    @endif
                </button>
            @endforeach
            <div class="pt-2 border-t border-white/10 space-y-1.5">
                <button type="button" onclick="showVendorTab('work', 'due')"
                        class="w-full flex items-center justify-between text-left px-3.5 py-2.5 rounded-xl bg-amber-500/15 border border-amber-400/35 text-amber-300 hover:bg-amber-500 hover:text-[#0b1f3a] transition-colors">
                    <span>Due Payments</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-black/25">{{ $ws['due_count'] }}</span>
                </button>
                <a href="{{ route('payment-details.form') }}" target="_blank"
                   class="block w-full text-left px-3.5 py-2.5 rounded-xl bg-emerald-600/20 border border-emerald-400/30 text-emerald-300 hover:bg-emerald-600 hover:text-white">
                    Payment Form ↗
                </a>
            </div>
        </aside>

        <div class="min-w-0 space-y-6">
            {{-- 1. OVERVIEW TAB --}}
            <div id="vendor-tab-overview" class="vendor-tab-panel space-y-6">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 font-mono">
                    <button type="button" onclick="showVendorTab('team')" class="text-left rounded-2xl border border-[#0ea5e9]/40 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="text-[10px] text-white/60 uppercase">My Team Members</div>
                        <div class="mt-1 text-2xl font-bold text-[#38bdf8]">{{ ($teamMembers ?? collect())->count() }}</div>
                        <div class="text-[10px] text-white/50 mt-0.5">Manage UPI &amp; bank →</div>
                    </button>
                    <button type="button" onclick="showVendorTab('work', 'all')" class="text-left rounded-2xl border border-white/15 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="text-[10px] text-white/60 uppercase">Total Work Amount</div>
                        <div class="mt-1 text-2xl font-bold text-white">₹{{ number_format($ws['total_amount'], 0) }}</div>
                        <div class="text-[10px] text-white/50 mt-0.5">{{ $ws['total_entries'] }} work entries →</div>
                    </button>
                    <button type="button" onclick="showVendorTab('work', 'due')" class="text-left rounded-2xl border border-amber-400/40 bg-[#102a43] hover:border-amber-400 p-4 transition-colors">
                        <div class="text-[10px] text-amber-300 uppercase">Due Payment</div>
                        <div class="mt-1 text-2xl font-bold text-amber-300">₹{{ number_format($ws['due_amount'], 0) }}</div>
                        <div class="text-[10px] text-amber-200/75 mt-0.5">{{ $ws['due_count'] }} due · Redirect to work →</div>
                    </button>
                    <button type="button" onclick="showVendorTab('work', 'done')" class="text-left rounded-2xl border border-emerald-400/35 bg-[#102a43] hover:border-emerald-400 p-4 transition-colors">
                        <div class="text-[10px] text-emerald-300 uppercase">Paid (Done)</div>
                        <div class="mt-1 text-2xl font-bold text-emerald-300">₹{{ number_format($ws['done_amount'], 0) }}</div>
                        <div class="text-[10px] text-white/50 mt-0.5">{{ $ws['done_count'] }} completed · Failed: {{ $ws['failed_count'] }} →</div>
                    </button>
                </div>

                @if($application && $application->assignedProject)
                    <div class="rounded-3xl border-2 border-[#0ea5e9] bg-[#102a43] p-6 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-mono text-[10px] uppercase">Assigned Project</span>
                            <span class="font-mono text-xs text-[#38bdf8]">₹{{ number_format($application->assignedProject->task_rate ?? 50, 0) }}/task</span>
                        </div>
                        <h2 class="font-mono font-bold text-xl text-white">{{ $application->assignedProject->title }}</h2>
                        <p class="text-xs sm:text-sm text-white/80">{{ $application->assignedProject->description }}</p>
                        @if($application->assignedProject->whatsapp_group_link)
                            <a href="{{ $application->assignedProject->whatsapp_group_link }}" target="_blank" rel="noopener"
                               class="inline-flex rg-pill-btn px-5 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                                Join Project Group ↗
                            </a>
                        @endif
                    </div>
                @endif

                @if($application && $application->admin_note)
                    <div class="rounded-2xl border border-amber-400/40 bg-[#102a43] p-5 text-xs sm:text-sm">
                        <div class="font-mono text-[10px] uppercase text-amber-300 mb-1">Admin Note</div>
                        <p class="text-white/90">{{ $application->admin_note }}</p>
                    </div>
                @endif

                {{-- Vendor UPI & Bank Quick Status --}}
                <div class="rounded-2xl border border-white/15 bg-[#102a43] p-5 flex flex-wrap items-center justify-between gap-4 text-xs">
                    <div>
                        <div class="font-mono text-[10px] uppercase text-[#38bdf8]">Your Vendor Payout Details</div>
                        <div class="mt-1 text-white/85">
                            UPI: <strong class="text-emerald-300">{{ $user->upi_id ?: ($application->upi_id ?: 'Not set') }}</strong>
                            · Bank A/C: <strong class="text-white">{{ $user->bank_account ?: ($application->bank_account ?: 'Not set') }}</strong>
                            @if($user->ifsc_code || ($application->ifsc_code ?? null))
                                · IFSC: <strong class="text-white">{{ $user->ifsc_code ?: $application->ifsc_code }}</strong>
                            @endif
                        </div>
                    </div>
                    <button type="button" onclick="showVendorTab('profile')" class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] text-white">
                        Update UPI &amp; Bank →
                    </button>
                </div>
            </div>

            {{-- 2. MY TEAM MEMBERS TAB --}}
            <div id="vendor-tab-team" class="vendor-tab-panel hidden space-y-6">
                <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                    <div>
                        <h2 class="font-mono font-bold text-lg text-white">Add Team Member &amp; Payment (UPI / Bank) Details</h2>
                        <p class="text-xs text-white/65">Add your team members with their UPI ID so you can log their work and generate instant payment QR codes.</p>
                    </div>
                    <form method="POST" action="{{ route('vendor.team.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                        @csrf
                        <input type="text" name="name" required placeholder="Member Name *" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        <input type="text" name="phone" placeholder="WhatsApp / Phone" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        <input type="email" name="email" placeholder="Email (optional)" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        <input type="text" name="role" placeholder="Role (e.g. Annotator, QC)" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        <input type="text" name="upi_id" placeholder="Member UPI ID (e.g. name@okaxis)" class="rounded-xl bg-[#0b1f3a] border border-emerald-400/40 px-3 py-2.5 text-white">
                        <input type="text" name="bank_account" placeholder="Bank Account No." class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        <input type="text" name="ifsc_code" placeholder="IFSC Code" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        <input type="text" name="skills" placeholder="Languages / Skills" class="rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        <div class="sm:col-span-2 lg:col-span-4">
                            <button type="submit" class="rg-pill-btn px-6 py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">+ Add Team Member</button>
                        </div>
                    </form>
                </div>

                <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                    <h2 class="font-mono font-bold text-lg text-white">My Team Members ({{ ($teamMembers ?? collect())->count() }})</h2>
                    <div class="space-y-3 text-xs">
                        @forelse($teamMembers ?? [] as $tm)
                            @php
                                $tmWorkTotal = (float) ($workEntries ?? collect())->where('vendor_team_member_id', $tm->id)->sum('amount');
                                $tmWorkDue = (float) ($workEntries ?? collect())->where('vendor_team_member_id', $tm->id)->where('payment_status', 'due')->sum('amount');
                            @endphp
                            <div class="rounded-2xl bg-[#0b1f3a] border border-white/10 p-4 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <div class="font-mono font-bold text-sm text-white">{{ $tm->name }}
                                            @if($tm->role)<span class="text-[11px] font-normal text-[#38bdf8]">· {{ $tm->role }}</span>@endif
                                        </div>
                                        <div class="text-white/65 mt-0.5">
                                            @if($tm->phone)WA: {{ $tm->phone }} · @endif
                                            @if($tm->email){{ $tm->email }} · @endif
                                            UPI: <strong class="text-emerald-300">{{ $tm->upi_id ?: 'Not added' }}</strong>
                                            @if($tm->bank_account) · A/C: {{ $tm->bank_account }} ({{ $tm->ifsc_code }})@endif
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 font-mono">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] bg-white/10 text-white/85">Work: ₹{{ number_format($tmWorkTotal, 0) }}</span>
                                        @if($tmWorkDue > 0)
                                            <span class="px-2.5 py-1 rounded-full text-[10px] bg-amber-500/20 text-amber-300">Due: ₹{{ number_format($tmWorkDue, 0) }}</span>
                                        @endif
                                        <button type="button" onclick="prefillWorkForMember({{ $tm->id }}, @js($tm->name), @js($tm->upi_id ?? ''))"
                                                class="px-3 py-1.5 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white text-[11px]">
                                            + Log Work &amp; QR
                                        </button>
                                        <button type="button" onclick="document.getElementById('edit-tm-{{ $tm->id }}').classList.toggle('hidden')"
                                                class="px-3 py-1.5 rounded-lg border border-white/20 text-white/80 hover:border-white/50 text-[11px]">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('vendor.team.delete', $tm) }}" onsubmit="return confirm('Remove this team member?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/20 text-rose-300 hover:bg-rose-500 hover:text-white text-[11px]">Delete</button>
                                        </form>
                                    </div>
                                </div>

                                <form id="edit-tm-{{ $tm->id }}" method="POST" action="{{ route('vendor.team.update', $tm) }}" class="hidden pt-3 border-t border-white/10 grid grid-cols-1 sm:grid-cols-4 gap-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="name" value="{{ $tm->name }}" required placeholder="Name *" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-2 text-white">
                                    <input type="text" name="phone" value="{{ $tm->phone }}" placeholder="Phone" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-2 text-white">
                                    <input type="text" name="role" value="{{ $tm->role }}" placeholder="Role" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-2 text-white">
                                    <input type="text" name="upi_id" value="{{ $tm->upi_id }}" placeholder="UPI ID" class="rounded-lg bg-[#102a43] border border-emerald-400/40 px-2.5 py-2 text-white">
                                    <input type="text" name="bank_account" value="{{ $tm->bank_account }}" placeholder="Bank A/C" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-2 text-white">
                                    <input type="text" name="ifsc_code" value="{{ $tm->ifsc_code }}" placeholder="IFSC" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-2 text-white">
                                    <input type="text" name="skills" value="{{ $tm->skills }}" placeholder="Skills" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-2 text-white">
                                    <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-mono px-3 py-2">Save Changes</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-white/55">No team members added yet. Add your first team member above.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- 3. WORK DATA, PAYMENT AMOUNT & QR CODE TAB --}}
            <div id="vendor-tab-work" class="vendor-tab-panel hidden space-y-6">
                <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-[1fr_290px] gap-6 items-start">
                        <div class="space-y-4">
                            <div>
                                <h2 class="font-mono font-bold text-lg text-white">Log User Work Data &amp; Payment Amount</h2>
                                <p class="text-xs text-white/65">Enter work details, amount, and member's UPI ID. A live UPI QR code with the exact amount generates automatically.</p>
                            </div>
                            <form method="POST" action="{{ route('vendor.work.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs" id="vendor-work-form">
                                @csrf
                                <div>
                                    <label class="block font-mono text-[10px] text-white/60 mb-1">Select Team Member</label>
                                    <select name="vendor_team_member_id" id="work-member-select" onchange="onWorkMemberChange(this)"
                                            class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                                        <option value="">-- Custom / Other Worker --</option>
                                        @foreach($teamMembers ?? [] as $tm)
                                            <option value="{{ $tm->id }}" data-name="{{ $tm->name }}" data-upi="{{ $tm->upi_id }}">{{ $tm->name }} {{ $tm->upi_id ? '(' . $tm->upi_id . ')' : '' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-mono text-[10px] text-white/60 mb-1">Project (Optional)</label>
                                    <select name="project_id" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                                        <option value="">-- General / No Project --</option>
                                        @foreach($projects as $proj)
                                            <option value="{{ $proj->id }}">{{ $proj->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-mono text-[10px] text-white/60 mb-1">Worker Name *</label>
                                    <input type="text" name="worker_name" id="work-worker-name" required placeholder="Worker full name"
                                           oninput="updateLiveWorkQr()" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                                </div>
                                <div>
                                    <label class="block font-mono text-[10px] text-white/60 mb-1">Worker UPI ID (for QR)</label>
                                    <input type="text" name="worker_upi" id="work-worker-upi" placeholder="e.g. worker@okaxis"
                                           oninput="updateLiveWorkQr()" class="w-full rounded-xl bg-[#0b1f3a] border border-emerald-400/40 px-3 py-2.5 text-white">
                                </div>
                                <div>
                                    <label class="block font-mono text-[10px] text-white/60 mb-1">Work Title *</label>
                                    <input type="text" name="work_title" id="work-title-input" required placeholder="e.g. 120 Hindi Audio Clips"
                                           oninput="updateLiveWorkQr()" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block font-mono text-[10px] text-white/60 mb-1">Amount (₹) *</label>
                                        <input type="number" step="0.01" min="0" name="amount" id="work-amount-input" required placeholder="500"
                                               oninput="updateLiveWorkQr()" class="w-full rounded-xl bg-[#0b1f3a] border border-[#0ea5e9]/50 px-3 py-2.5 text-white font-mono">
                                    </div>
                                    <div>
                                        <label class="block font-mono text-[10px] text-white/60 mb-1">Payment Status *</label>
                                        <select name="payment_status" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white font-mono">
                                            <option value="due">DUE</option>
                                            <option value="done">DONE</option>
                                            <option value="failed">FAILED</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-mono text-[10px] text-white/60 mb-1">Work Data / Deliverable Details</label>
                                    <textarea name="work_data" rows="2" placeholder="Tasks completed, hours, sheet/drive link, QA notes..."
                                              class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2 text-white"></textarea>
                                </div>
                                <div>
                                    <label class="block font-mono text-[10px] text-white/60 mb-1">Work Date</label>
                                    <input type="date" name="work_date" value="{{ date('Y-m-d') }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                                </div>
                                <div>
                                    <label class="block font-mono text-[10px] text-white/60 mb-1">UTR / Transaction Ref (optional)</label>
                                    <input type="text" name="utr_ref" placeholder="UTR / Ref ID" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                                </div>
                                <div class="sm:col-span-2">
                                    <button type="submit" class="rg-pill-btn px-6 py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Save Work &amp; Payment Entry</button>
                                </div>
                            </form>
                        </div>

                        {{-- Live QR Preview Box --}}
                        <div class="rounded-2xl border border-[#0ea5e9]/40 bg-[#0b1f3a] p-5 text-center space-y-3">
                            <div class="font-mono text-[10px] uppercase tracking-widest text-[#38bdf8]">Live Amount UPI QR</div>
                            <div id="live-work-qr-box" class="mx-auto w-48 h-48 rounded-xl bg-white p-2 flex items-center justify-center text-[#0b1f3a] text-xs font-mono">
                                Enter UPI &amp; Amount
                            </div>
                            <div id="live-work-qr-meta" class="text-[11px] font-mono text-white/75 break-all">
                                Waiting for UPI ID &amp; ₹ amount
                            </div>
                            <a id="live-work-upi-link" href="#" class="hidden rg-pill-btn w-full py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                                Pay via UPI App ↗
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Work Entries List + Status Filters --}}
                <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-mono font-bold text-lg text-white">Work History &amp; Payment Status</h2>
                            <p class="text-xs text-white/60">Filter by status, generate QR code for any amount, or update status (Done / Due / Failed).</p>
                        </div>
                        <div class="flex flex-wrap gap-1.5 font-mono text-[11px]">
                            @foreach([
                                'all' => 'All (' . $ws['total_entries'] . ')',
                                'due' => 'Due (' . $ws['due_count'] . ')',
                                'done' => 'Done (' . $ws['done_count'] . ')',
                                'failed' => 'Failed (' . $ws['failed_count'] . ')',
                            ] as $fKey => $fLabel)
                                <button type="button" onclick="filterVendorWork('{{ $fKey }}')" id="work-filter-btn-{{ $fKey }}"
                                        class="work-filter-btn px-3 py-1.5 rounded-full border transition-colors {{ $fKey === 'all' ? 'bg-[#0ea5e9] border-[#0ea5e9] text-white' : 'border-white/20 text-white/75 hover:border-[#0ea5e9]' }}">
                                    {{ $fLabel }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-3 text-xs" id="vendor-work-list">
                        @forelse($workEntries ?? [] as $we)
                            @php
                                $statusBadge = match($we->payment_status) {
                                    'done' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30',
                                    'failed' => 'bg-rose-500/20 text-rose-300 border-rose-400/30',
                                    default => 'bg-amber-500/20 text-amber-300 border-amber-400/30',
                                };
                            @endphp
                            <div class="vendor-work-row rounded-2xl bg-[#0b1f3a] border border-white/10 p-4 space-y-3" data-status="{{ $we->payment_status }}">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-mono font-bold text-sm text-white">{{ $we->work_title }}</span>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono uppercase border {{ $statusBadge }}">
                                                {{ strtoupper($we->payment_status) }}
                                            </span>
                                        </div>
                                        <div class="text-white/75">
                                            Worker: <strong class="text-white">{{ $we->worker_name }}</strong>
                                            · UPI: <strong class="text-emerald-300">{{ $we->worker_upi ?: 'Not set' }}</strong>
                                            @if($we->project) · Project: <span class="text-[#38bdf8]">{{ $we->project->title }}</span>@endif
                                            @if($we->work_date) · Date: {{ $we->work_date->format('d M Y') }}@endif
                                        </div>
                                        @if($we->work_data)
                                            <div class="text-white/65 bg-[#102a43]/70 rounded-lg px-3 py-2 border border-white/5">{{ $we->work_data }}</div>
                                        @endif
                                    </div>
                                    <div class="text-right font-mono space-y-1.5">
                                        <div class="text-xl font-bold text-white">₹{{ number_format((float) $we->amount, 2) }}</div>
                                        @if($we->worker_upi && (float) $we->amount > 0)
                                            <button type="button"
                                                    onclick="openQrModal(@js($we->worker_upi), @js($we->worker_name), '{{ number_format((float) $we->amount, 2, '.', '') }}', @js($we->work_title))"
                                                    class="px-3 py-1.5 rounded-lg bg-[#0ea5e9] hover:bg-[#0284c7] text-white text-[11px]">
                                                Generate QR (₹{{ number_format((float) $we->amount, 0) }})
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-white/10">
                                    <form method="POST" action="{{ route('vendor.work.update', $we) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf @method('PUT')
                                        <select name="payment_status" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white font-mono text-[11px]">
                                            <option value="due" {{ $we->payment_status === 'due' ? 'selected' : '' }}>DUE</option>
                                            <option value="done" {{ $we->payment_status === 'done' ? 'selected' : '' }}>DONE</option>
                                            <option value="failed" {{ $we->payment_status === 'failed' ? 'selected' : '' }}>FAILED</option>
                                        </select>
                                        <input type="text" name="worker_upi" value="{{ $we->worker_upi }}" placeholder="UPI ID" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white w-36">
                                        <input type="text" name="utr_ref" value="{{ $we->utr_ref }}" placeholder="UTR / Ref" class="rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white w-36">
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-mono text-[11px]">Update Status</button>
                                    </form>
                                    <form method="POST" action="{{ route('vendor.work.delete', $we) }}" onsubmit="return confirm('Delete this work entry?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/20 text-rose-300 hover:bg-rose-500 hover:text-white font-mono text-[11px]">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-white/55">No work entries logged yet. Use the form above to add user work data and generate payment QR.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- 4. PROJECTS TAB --}}
            <div id="vendor-tab-projects" class="vendor-tab-panel hidden space-y-6">
                @if($application && $application->assignedProject)
                    <div class="rounded-3xl border-2 border-[#0ea5e9] bg-[#102a43] p-6 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-mono text-[10px] uppercase">Assigned by Admin</span>
                            <span class="font-mono text-xs text-[#38bdf8]">₹{{ number_format($application->assignedProject->task_rate ?? 50, 0) }}/task</span>
                        </div>
                        <h2 class="font-mono font-bold text-xl text-white">{{ $application->assignedProject->title }}</h2>
                        <p class="text-xs sm:text-sm text-white/80">{{ $application->assignedProject->description }}</p>
                        @if($application->assignedProject->whatsapp_group_link)
                            <a href="{{ $application->assignedProject->whatsapp_group_link }}" target="_blank" rel="noopener"
                               class="inline-flex rg-pill-btn px-5 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                                Join Project Group ↗
                            </a>
                        @endif
                    </div>
                @endif

                <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                    <h2 class="font-mono font-bold text-lg text-white">Live Projects Available for Vendor Teams ({{ $projects->count() }})</h2>
                    <div class="space-y-3">
                        @forelse($projects as $proj)
                            <div class="rounded-2xl bg-[#0b1f3a] border border-white/10 p-4 space-y-2">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="font-mono font-bold text-sm text-white">{{ $proj->title }}</div>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono bg-[#0ea5e9]/15 text-[#38bdf8] border border-[#0ea5e9]/30">
                                        ₹{{ number_format($proj->task_rate ?? 50, 0) }}/task · {{ strtoupper($proj->status) }}
                                    </span>
                                </div>
                                <div class="text-xs text-white/65">{{ $proj->language }} @if($proj->category)· {{ $proj->category }}@endif</div>
                                @if($proj->description)
                                    <p class="text-xs text-white/75 leading-relaxed">{{ $proj->description }}</p>
                                @endif
                                @if($proj->whatsapp_group_link)
                                    <a href="{{ $proj->whatsapp_group_link }}" target="_blank" rel="noopener"
                                       class="inline-flex rg-pill-btn px-3.5 py-1.5 text-[11px] bg-emerald-600 hover:bg-emerald-500 text-white">
                                        Join Project Group ↗
                                    </a>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-white/50">No live projects available right now.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- 5. COMPANY PAYOUTS TAB --}}
            <div id="vendor-tab-payments" class="vendor-tab-panel hidden rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-mono font-bold text-lg text-white">Company Payouts to Vendor</h2>
                        <p class="text-xs text-white/65">Paid: ₹{{ number_format($vPayPaid, 0) }} · Remaining: ₹{{ number_format($vPayRemaining, 0) }} · Total: ₹{{ number_format($vPayTotal, 0) }}</p>
                    </div>
                    <a href="{{ route('payment-details.form') }}" target="_blank" class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] text-white">
                        Submit / Update Payment Details ↗
                    </a>
                </div>

                <div class="space-y-3 text-xs">
                    @forelse($paymentDetails ?? [] as $pd)
                        @php
                            $tAmt = (float) ($pd->total_amount ?? 0);
                            $pAmt = (float) ($pd->paid_amount ?? 0);
                            $rAmt = max(0, $tAmt - $pAmt);
                        @endphp
                        <div class="rounded-2xl bg-[#0b1f3a] border border-white/10 p-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="font-mono font-bold text-sm text-white">{{ $pd->project_name ?: 'General Payout' }}</div>
                                <div class="text-white/70 mt-0.5">UPI: <span class="text-emerald-300">{{ $pd->upi_id }}</span> @if($pd->admin_note)· Ref: {{ $pd->admin_note }}@endif</div>
                            </div>
                            <div class="text-right font-mono">
                                <span class="px-2.5 py-1 rounded-full text-[10px] uppercase {{ $pd->status === 'paid' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                    {{ strtoupper($pd->status) }}
                                </span>
                                <div class="mt-1 text-[11px] text-white/70">
                                    Paid: ₹{{ number_format($pAmt, 0) }} / Total: ₹{{ number_format($tAmt, 0) }} · Baki: ₹{{ number_format($rAmt, 0) }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-white/55">No company payout records found for {{ $user->email }} yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- 6. PROFILE, UPI & BANK DETAILS TAB --}}
            <div id="vendor-tab-profile" class="vendor-tab-panel hidden rounded-3xl border border-white/15 bg-[#102a43] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Vendor Profile, UPI &amp; Bank Details</h2>
                <form method="POST" action="{{ route('vendor.profile.update') }}" class="space-y-4 text-xs max-w-2xl">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-mono text-[10px] text-white/60 mb-1">Vendor / Agency Name *</label>
                            <input type="text" name="name" value="{{ $user->name }}" required class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] text-white/60 mb-1">WhatsApp Number</label>
                            <input type="text" name="phone" value="{{ $user->phone }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] text-white/60 mb-1">City</label>
                            <input type="text" name="city" value="{{ $user->city }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] text-white/60 mb-1">Team Size</label>
                            <input type="text" name="team_size" value="{{ $application->team_size ?? '' }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-white/10 space-y-3">
                        <div class="font-mono text-[10px] uppercase tracking-widest text-[#38bdf8]">Vendor Payment Details (Visible to Admin for Payouts &amp; QR)</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-mono text-[10px] text-white/60 mb-1">Vendor UPI ID</label>
                                <input type="text" name="upi_id" value="{{ $user->upi_id ?? ($application->upi_id ?? '') }}" placeholder="vendor@okaxis"
                                       class="w-full rounded-xl bg-[#0b1f3a] border border-emerald-400/40 px-3 py-2.5 text-white">
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] text-white/60 mb-1">Account Holder Name</label>
                                <input type="text" name="account_holder_name" value="{{ $user->account_holder_name ?? ($application->account_holder_name ?? '') }}" placeholder="As per bank passbook"
                                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] text-white/60 mb-1">Bank Name</label>
                                <input type="text" name="bank_name" value="{{ $user->bank_name ?? ($application->bank_name ?? '') }}" placeholder="e.g. HDFC / SBI"
                                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] text-white/60 mb-1">Bank Account Number</label>
                                <input type="text" name="bank_account" value="{{ $user->bank_account ?? ($application->bank_account ?? '') }}" placeholder="Account Number"
                                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] text-white/60 mb-1">IFSC Code</label>
                                <input type="text" name="ifsc_code" value="{{ $user->ifsc_code ?? ($application->ifsc_code ?? '') }}" placeholder="e.g. HDFC0001234"
                                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white uppercase">
                            </div>
                            <div>
                                <label class="block font-mono text-[10px] text-white/60 mb-1">Languages / Skills</label>
                                <input type="text" name="skills" value="{{ $user->skills }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="rg-pill-btn px-6 py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Save Profile, UPI &amp; Bank Details</button>
                </form>
            </div>

            {{-- 7. ACCOUNT TAB --}}
            <div id="vendor-tab-account" class="vendor-tab-panel hidden rounded-3xl border border-white/15 bg-[#102a43] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Manage Account · Change Password</h2>
                <form method="POST" action="{{ route('vendor.password.update') }}" class="space-y-3 text-xs max-w-md">
                    @csrf
                    <input type="password" name="current_password" required placeholder="Current Password *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="password" name="new_password" required placeholder="New Password *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="password" name="new_password_confirmation" required placeholder="Confirm New Password *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <button type="submit" class="rg-pill-btn px-6 py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Update Password →</button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- QR Code Modal --}}
<div id="vendor-qr-modal" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this) closeQrModal()">
    <div class="w-full max-w-sm rounded-3xl border border-[#0ea5e9]/40 bg-[#102a43] p-6 text-center space-y-4 shadow-2xl">
        <div class="flex items-center justify-between">
            <span class="font-mono text-[10px] uppercase tracking-widest text-[#38bdf8]">UPI Payment QR</span>
            <button type="button" onclick="closeQrModal()" class="text-white/60 hover:text-white text-lg leading-none">&times;</button>
        </div>
        <h3 id="qr-modal-title" class="font-mono font-bold text-base text-white"></h3>
        <div id="qr-modal-canvas" class="mx-auto w-56 h-56 rounded-2xl bg-white p-3 flex items-center justify-center"></div>
        <div id="qr-modal-details" class="text-xs font-mono text-white/80 space-y-1"></div>
        <a id="qr-modal-upi-link" href="#" class="rg-pill-btn w-full py-2.5 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
            Open UPI App to Pay ↗
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
    function buildUpiUrl(upi, name, amount, note) {
        const params = new URLSearchParams({
            pa: upi,
            pn: name || 'Remote Ghar AI',
            am: Number(amount).toFixed(2),
            cu: 'INR',
            tn: (note || 'Work Payment').slice(0, 50)
        });
        return 'upi://pay?' + params.toString();
    }

    function renderQrInto(container, text, size) {
        container.innerHTML = '';
        if (window.QRCode && typeof window.QRCode.toCanvas === 'function') {
            const canvas = document.createElement('canvas');
            window.QRCode.toCanvas(canvas, text, { width: size, margin: 1 }, function (err) {
                if (err) {
                    renderQrFallbackImg(container, text, size);
                } else {
                    container.appendChild(canvas);
                }
            });
        } else {
            renderQrFallbackImg(container, text, size);
        }
    }

    function renderQrFallbackImg(container, text, size) {
        const img = document.createElement('img');
        img.src = 'https://api.qrserver.com/v1/create-qr-code/?size=' + size + 'x' + size + '&data=' + encodeURIComponent(text);
        img.alt = 'UPI QR Code';
        img.className = 'w-full h-full object-contain';
        container.appendChild(img);
    }

    function onWorkMemberChange(select) {
        const opt = select.options[select.selectedIndex];
        if (opt && opt.value) {
            const nameInput = document.getElementById('work-worker-name');
            const upiInput = document.getElementById('work-worker-upi');
            if (nameInput) nameInput.value = opt.getAttribute('data-name') || '';
            if (upiInput) upiInput.value = opt.getAttribute('data-upi') || '';
        }
        updateLiveWorkQr();
    }

    function updateLiveWorkQr() {
        const upi = (document.getElementById('work-worker-upi')?.value || '').trim();
        const name = (document.getElementById('work-worker-name')?.value || '').trim();
        const amount = parseFloat(document.getElementById('work-amount-input')?.value || '0');
        const title = (document.getElementById('work-title-input')?.value || 'Work Payment').trim();
        const box = document.getElementById('live-work-qr-box');
        const meta = document.getElementById('live-work-qr-meta');
        const link = document.getElementById('live-work-upi-link');
        if (!box || !meta || !link) return;

        if (!upi || !(amount > 0)) {
            box.innerHTML = '<span class="text-slate-500">Enter UPI &amp; Amount</span>';
            meta.textContent = 'Waiting for UPI ID & ₹ amount';
            link.classList.add('hidden');
            return;
        }

        const upiUrl = buildUpiUrl(upi, name, amount, title);
        renderQrInto(box, upiUrl, 176);
        meta.innerHTML = 'UPI: <strong class="text-emerald-300">' + upi + '</strong><br>Amount: <strong class="text-white">₹' + amount.toFixed(2) + '</strong>';
        link.href = upiUrl;
        link.classList.remove('hidden');
    }

    function openQrModal(upi, name, amount, title) {
        const modal = document.getElementById('vendor-qr-modal');
        const canvasBox = document.getElementById('qr-modal-canvas');
        const details = document.getElementById('qr-modal-details');
        const link = document.getElementById('qr-modal-upi-link');
        document.getElementById('qr-modal-title').textContent = (name || 'Worker') + ' · ₹' + Number(amount).toFixed(2);
        const upiUrl = buildUpiUrl(upi, name, amount, title);
        renderQrInto(canvasBox, upiUrl, 200);
        details.innerHTML = '<div>UPI: <span class="text-emerald-300">' + upi + '</span></div><div class="text-white/60">' + (title || '') + '</div>';
        link.href = upiUrl;
        modal.classList.remove('hidden');
    }

    function closeQrModal() {
        document.getElementById('vendor-qr-modal').classList.add('hidden');
    }

    function prefillWorkForMember(id, name, upi) {
        showVendorTab('work', 'all');
        const sel = document.getElementById('work-member-select');
        if (sel) sel.value = String(id);
        const nEl = document.getElementById('work-worker-name');
        const uEl = document.getElementById('work-worker-upi');
        if (nEl) nEl.value = name || '';
        if (uEl) uEl.value = upi || '';
        updateLiveWorkQr();
        document.getElementById('vendor-work-form')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function filterVendorWork(status) {
        document.querySelectorAll('.work-filter-btn').forEach(btn => {
            btn.classList.remove('bg-[#0ea5e9]', 'border-[#0ea5e9]', 'text-white');
            btn.classList.add('border-white/20', 'text-white/75');
        });
        const activeBtn = document.getElementById('work-filter-btn-' + status);
        if (activeBtn) {
            activeBtn.classList.remove('border-white/20', 'text-white/75');
            activeBtn.classList.add('bg-[#0ea5e9]', 'border-[#0ea5e9]', 'text-white');
        }
        document.querySelectorAll('.vendor-work-row').forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            if (status === 'all' || rowStatus === status) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });
    }

    function showVendorTab(key, workFilter) {
        const panel = document.getElementById('vendor-tab-' + key);
        if (!panel) key = 'overview';

        document.querySelectorAll('.vendor-tab-panel').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.vendor-tab-btn').forEach(btn => {
            btn.classList.remove('bg-[#0ea5e9]', 'border-[#0ea5e9]', 'text-white');
            btn.classList.add('bg-[#0b1f3a]/60', 'border-transparent', 'text-white/75');
        });
        const targetPanel = document.getElementById('vendor-tab-' + key);
        const btn = document.getElementById('vendor-tab-btn-' + key);
        if (targetPanel) targetPanel.classList.remove('hidden');
        if (btn) {
            btn.classList.remove('bg-[#0b1f3a]/60', 'border-transparent', 'text-white/75');
            btn.classList.add('bg-[#0ea5e9]', 'border-[#0ea5e9]', 'text-white');
        }
        if (key === 'work' && workFilter) {
            filterVendorWork(workFilter);
        }
        try {
            localStorage.setItem('rg_vendor_tab', key);
            history.replaceState(null, '', '#' + key);
        } catch (e) {}
    }

    document.addEventListener('DOMContentLoaded', () => {
        const hashKey = (window.location.hash || '').replace('#', '');
        const savedKey = (() => { try { return localStorage.getItem('rg_vendor_tab'); } catch (e) { return null; } })();
        if (hashKey === 'work-due') {
            showVendorTab('work', 'due');
        } else {
            showVendorTab(hashKey || savedKey || 'overview');
        }
    });
</script>
@endpush
