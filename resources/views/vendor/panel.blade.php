@extends('layouts.panel')

@section('title', 'Vendor Panel — Remote Ghar AI')
@section('panel_badge', 'VENDOR PANEL')
@section('panel_footer', 'Vendor Partner Workspace')

@section('content')
@php
    $vPayTotal = (float) ($paymentDetails ?? collect())->sum(fn ($p) => (float) ($p->total_amount ?? 0));
    $vPayPaid = (float) ($paymentDetails ?? collect())->sum(fn ($p) => (float) ($p->paid_amount ?? 0));
    $vPayRemaining = max(0, $vPayTotal - $vPayPaid);
@endphp
<section class="pt-8 pb-16 px-4 sm:px-6 max-w-[1320px] mx-auto space-y-6">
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
            <a href="{{ route('payment-details.form') }}" target="_blank" class="rg-pill-btn px-4 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                Submit Payment Details ↗
            </a>
            <form method="POST" action="{{ route('vendor.logout') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs border border-white/20 text-white hover:border-rose-400">Logout</button>
            </form>
        </div>
    </div>

    {{-- Sidebar + Content --}}
    <div class="grid grid-cols-1 lg:grid-cols-[250px_1fr] gap-6 items-start">
        <aside class="lg:sticky lg:top-24 rounded-2xl border border-white/15 bg-[#102a43] p-3 space-y-1.5 font-mono text-xs">
            <div class="px-3 py-2 text-[10px] uppercase tracking-widest text-[#38bdf8] border-b border-white/10 mb-2">Vendor Navigation</div>
            @foreach([
                'overview' => ['label' => 'Dashboard Overview', 'badge' => null],
                'projects' => ['label' => 'Assigned & Live Projects', 'badge' => $projects->count()],
                'payments' => ['label' => 'Payments & UPI Status', 'badge' => ($paymentDetails ?? collect())->count()],
                'profile' => ['label' => 'Vendor Profile & Team', 'badge' => null],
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
                    <button type="button" onclick="showVendorTab('projects')" class="text-left rounded-2xl border border-[#0ea5e9]/40 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="text-[10px] text-white/60 uppercase">Live Projects</div>
                        <div class="mt-1 text-2xl font-bold text-[#38bdf8]">{{ $projects->count() }}</div>
                        <div class="text-[10px] text-white/50 mt-0.5">Open for teams →</div>
                    </button>
                    <button type="button" onclick="showVendorTab('profile')" class="text-left rounded-2xl border border-white/15 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="text-[10px] text-white/60 uppercase">Team Size</div>
                        <div class="mt-1 text-2xl font-bold text-white">{{ $application->team_size ?? '—' }}</div>
                        <div class="text-[10px] text-emerald-300 mt-0.5">UPI: {{ $user->upi_id ? 'Connected' : 'Add UPI' }} →</div>
                    </button>
                    <button type="button" onclick="showVendorTab('payments')" class="text-left rounded-2xl border border-emerald-400/25 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="text-[10px] text-emerald-300/80 uppercase">Paid (Settled)</div>
                        <div class="mt-1 text-2xl font-bold text-emerald-300">₹{{ number_format($vPayPaid, 0) }}</div>
                        <div class="text-[10px] text-white/50 mt-0.5">View details →</div>
                    </button>
                    <button type="button" onclick="showVendorTab('payments')" class="text-left rounded-2xl border border-amber-400/25 bg-[#102a43] hover:border-[#0ea5e9] p-4 transition-colors">
                        <div class="text-[10px] text-amber-300/80 uppercase">Remaining (Baki)</div>
                        <div class="mt-1 text-2xl font-bold text-amber-300">₹{{ number_format($vPayRemaining, 0) }}</div>
                        <div class="text-[10px] text-white/50 mt-0.5">Total: ₹{{ number_format($vPayTotal, 0) }} →</div>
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
            </div>

            {{-- 2. PROJECTS TAB --}}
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

            {{-- 3. PAYMENTS & UPI STATUS TAB --}}
            <div id="vendor-tab-payments" class="vendor-tab-panel hidden rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-mono font-bold text-lg text-white">Vendor Payments &amp; Payout Status</h2>
                        <p class="text-xs text-white/65">Every project payment is settled via Bank-to-Bank (IMPS/NEFT) or UPI.</p>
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
                        <p class="text-white/55">No payment records found for {{ $user->email }} yet. Use the button above to submit your UPI / bank details.</p>
                    @endforelse
                </div>
            </div>

            {{-- 4. PROFILE TAB --}}
            <div id="vendor-tab-profile" class="vendor-tab-panel hidden rounded-3xl border border-white/15 bg-[#102a43] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Manage Vendor Profile &amp; UPI</h2>
                <form method="POST" action="{{ route('vendor.profile.update') }}" class="space-y-3 text-xs max-w-xl">
                    @csrf
                    <div>
                        <label class="block font-mono text-[10px] text-white/60 mb-1">Vendor / Agency Name *</label>
                        <input type="text" name="name" value="{{ $user->name }}" required class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-mono text-[10px] text-white/60 mb-1">WhatsApp Number</label>
                            <input type="text" name="phone" value="{{ $user->phone }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] text-white/60 mb-1">City</label>
                            <input type="text" name="city" value="{{ $user->city }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-mono text-[10px] text-white/60 mb-1">Team Size</label>
                            <input type="text" name="team_size" value="{{ $application->team_size ?? '' }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        </div>
                        <div>
                            <label class="block font-mono text-[10px] text-white/60 mb-1">Vendor UPI ID</label>
                            <input type="text" name="upi_id" value="{{ $user->upi_id ?? ($application->upi_id ?? '') }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                        </div>
                    </div>
                    <div>
                        <label class="block font-mono text-[10px] text-white/60 mb-1">Languages / Skills</label>
                        <input type="text" name="skills" value="{{ $user->skills }}" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    </div>
                    <button type="submit" class="rg-pill-btn px-6 py-2.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">Save Vendor Profile</button>
                </form>
            </div>

            {{-- 5. ACCOUNT TAB --}}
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
@endsection

@push('scripts')
<script>
    function showVendorTab(key) {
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
        try {
            localStorage.setItem('rg_vendor_tab', key);
            history.replaceState(null, '', '#' + key);
        } catch (e) {}
    }

    document.addEventListener('DOMContentLoaded', () => {
        const hashKey = (window.location.hash || '').replace('#', '');
        const savedKey = (() => { try { return localStorage.getItem('rg_vendor_tab'); } catch (e) { return null; } })();
        showVendorTab(hashKey || savedKey || 'overview');
    });
</script>
@endpush
