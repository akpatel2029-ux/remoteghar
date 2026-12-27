@php
    $pdCollection = $paymentDetails ?? collect();
    $pdTotalPayable = (float) $pdCollection->sum(fn ($p) => (float) ($p->total_amount ?? 0));
    $pdTotalPaid = (float) $pdCollection->sum(fn ($p) => (float) ($p->paid_amount ?? 0));
    $pdTotalRemaining = (float) $pdCollection->sum(fn ($p) => max(0, (float) ($p->total_amount ?? 0) - (float) ($p->paid_amount ?? 0)));
    $pdPaidCount = $pdCollection->where('status', 'paid')->count();
    $pdPartialCount = $pdCollection->where('status', 'partial')->count();
    $pdPendingCount = $pdCollection->whereIn('status', ['pending', 'verified'])->count();
@endphp

<div class="rounded-2xl border border-white/15 bg-[#102a43] p-5 sm:p-6 space-y-5">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-white/10 pb-4">
        <div>
            <p class="rg-eyebrow mb-1">[ PAYMENT DEPARTMENT ]</p>
            <h2 class="font-mono font-bold text-lg sm:text-xl text-white">Collect Payment Details &amp; Settlement Tracker</h2>
            <p class="text-xs text-white/65 mt-1">
                Shareable link: <code class="text-[#38bdf8] select-all">{{ route('payment-details.form') }}</code>
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('payment-details.form') }}" target="_blank"
               class="rg-pill-btn px-4 py-2 text-xs border border-white/25 text-white hover:border-[#0ea5e9]">
                Open Form ↗
            </a>
            <a id="pdExportBtn-{{ $panelScope ?? 'main' }}"
               href="{{ route('payment-details.export', ['status' => 'all']) }}"
               class="rg-pill-btn px-4 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                Download Sheet (CSV) ↓
            </a>
        </div>
    </div>

    {{-- Payment Summary KPIs --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 font-mono">
        <div class="rounded-xl bg-[#0b1f3a]/90 border border-white/10 p-3.5">
            <div class="text-[10px] text-white/55 uppercase">Total Records</div>
            <div class="text-xl font-bold text-white mt-1">{{ $pdCollection->count() }}</div>
            <div class="text-[10px] text-white/50">Paid: {{ $pdPaidCount }} · Partial: {{ $pdPartialCount }}</div>
        </div>
        <div class="rounded-xl bg-[#0b1f3a]/90 border border-white/10 p-3.5">
            <div class="text-[10px] text-white/55 uppercase">Total Payable</div>
            <div class="text-xl font-bold text-[#38bdf8] mt-1">₹{{ number_format($pdTotalPayable, 2) }}</div>
            <div class="text-[10px] text-white/50">Assigned Total</div>
        </div>
        <div class="rounded-xl bg-[#0b1f3a]/90 border border-emerald-400/25 p-3.5">
            <div class="text-[10px] text-emerald-300/80 uppercase">Paid (Kar Diya)</div>
            <div class="text-xl font-bold text-emerald-300 mt-1">₹{{ number_format($pdTotalPaid, 2) }}</div>
            <div class="text-[10px] text-white/50">{{ $pdPaidCount }} fully settled</div>
        </div>
        <div class="rounded-xl bg-[#0b1f3a]/90 border border-amber-400/25 p-3.5">
            <div class="text-[10px] text-amber-300/80 uppercase">Remaining (Baki)</div>
            <div class="text-xl font-bold text-amber-300 mt-1">₹{{ number_format($pdTotalRemaining, 2) }}</div>
            <div class="text-[10px] text-white/50">{{ $pdPendingCount + $pdPartialCount }} pending/partial</div>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex flex-wrap gap-1.5 font-mono text-[11px]">
            @foreach([
                'all' => 'All (' . $pdCollection->count() . ')',
                'pending' => 'Pending / Baki',
                'partial' => 'Partial / Itna Kiya',
                'verified' => 'Verified',
                'paid' => 'Paid / Kar Diya',
            ] as $fk => $fl)
                <button type="button"
                        onclick="filterPaymentDetails('{{ $panelScope ?? 'main' }}', '{{ $fk }}', this)"
                        class="pd-filter-btn-{{ $panelScope ?? 'main' }} px-3 py-1.5 rounded-full border transition-colors {{ $fk === 'all' ? 'bg-[#0ea5e9] border-[#0ea5e9] text-white' : 'bg-[#0b1f3a] border-white/15 text-white/75 hover:border-[#0ea5e9]' }}">
                    {{ $fl }}
                </button>
            @endforeach
        </div>
        <input type="text"
               oninput="searchPaymentDetails('{{ $panelScope ?? 'main' }}', this.value)"
               placeholder="Search name, email, UPI, project..."
               class="w-full sm:w-64 rounded-xl bg-[#0b1f3a] border border-white/20 px-3.5 py-2 text-xs text-white focus:border-[#0ea5e9] focus:outline-none">
    </div>

    {{-- Payment Records List --}}
    <div id="pdList-{{ $panelScope ?? 'main' }}" class="space-y-3 max-h-[560px] overflow-y-auto pr-1 text-xs">
        @forelse($pdCollection as $pd)
            @php
                $totalAmt = (float) ($pd->total_amount ?? 0);
                $paidAmt = (float) ($pd->paid_amount ?? 0);
                $remAmt = max(0, $totalAmt - $paidAmt);
                $badgeClass = match($pd->status) {
                    'paid' => 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30',
                    'partial' => 'bg-sky-500/20 text-sky-300 border-sky-400/30',
                    'verified' => 'bg-indigo-500/20 text-indigo-300 border-indigo-400/30',
                    default => 'bg-amber-500/20 text-amber-300 border-amber-400/30',
                };
                $statusLabel = match($pd->status) {
                    'paid' => 'PAID (KAR DIYA)',
                    'partial' => 'PARTIAL (ITNA KIYA)',
                    'verified' => 'VERIFIED',
                    default => 'PENDING (BAKI)',
                };
            @endphp
            <form method="POST"
                  action="{{ route('payment-details.status', $pd) }}"
                  data-pd-status="{{ $pd->status }}"
                  data-pd-search="{{ strtolower($pd->name . ' ' . $pd->email . ' ' . $pd->whatsapp . ' ' . $pd->upi_id . ' ' . ($pd->project_name ?? '')) }}"
                  class="pd-item-{{ $panelScope ?? 'main' }} rounded-2xl bg-[#0b1f3a]/90 border border-white/10 p-4 space-y-3">
                @csrf @method('PUT')
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <strong class="text-white text-sm">{{ $pd->name }}</strong>
                            <span class="px-2.5 py-0.5 rounded-full border font-mono text-[10px] {{ $badgeClass }}">{{ $statusLabel }}</span>
                        </div>
                        <div class="text-white/70 mt-1">
                            {{ $pd->email }} · <span class="text-emerald-300">WA: {{ $pd->whatsapp }}</span>
                            @if($pd->project_name) · <span class="text-[#38bdf8]">{{ $pd->project_name }}</span>@endif
                        </div>
                        @if($pd->bank_account || $pd->ifsc_code)
                            <div class="text-[11px] font-mono text-white/55 mt-0.5">
                                Bank: {{ $pd->bank_account ?: '—' }} · IFSC: {{ $pd->ifsc_code ?: '—' }}
                            </div>
                        @endif
                    </div>
                    <div class="text-right font-mono">
                        <div class="text-emerald-300 font-bold">UPI: {{ $pd->upi_id }}</div>
                        <div class="text-[11px] text-white/65 mt-0.5">
                            Paid: <span class="text-emerald-300">₹{{ number_format($paidAmt, 0) }}</span> /
                            Total: <span class="text-white">₹{{ number_format($totalAmt, 0) }}</span> ·
                            Baki: <span class="text-amber-300 font-bold">₹{{ number_format($remAmt, 0) }}</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 items-end">
                    <div>
                        <label class="block font-mono text-[10px] text-white/55 mb-1">Total Payable (₹)</label>
                        <input type="number" step="0.01" min="0" name="total_amount" value="{{ $totalAmt }}"
                               class="w-full rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                    </div>
                    <div>
                        <label class="block font-mono text-[10px] text-white/55 mb-1">Paid (Itna Kiya ₹)</label>
                        <input type="number" step="0.01" min="0" name="paid_amount" value="{{ $paidAmt }}"
                               class="w-full rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                    </div>
                    <div>
                        <label class="block font-mono text-[10px] text-white/55 mb-1">Status</label>
                        <select name="status" class="w-full rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                            <option value="pending" @selected($pd->status === 'pending')>Pending (Baki)</option>
                            <option value="partial" @selected($pd->status === 'partial')>Partial (Itna Kiya)</option>
                            <option value="verified" @selected($pd->status === 'verified')>Verified</option>
                            <option value="paid" @selected($pd->status === 'paid')>Paid (Kar Diya)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-mono text-[10px] text-white/55 mb-1">UTR / Note</label>
                        <input type="text" name="admin_note" value="{{ $pd->admin_note }}" placeholder="UTR / Ref"
                               class="w-full rounded-lg bg-[#102a43] border border-white/20 px-2.5 py-1.5 text-white">
                    </div>
                    <div class="col-span-2 sm:col-span-1 flex gap-1.5">
                        <button type="submit" class="flex-1 rg-pill-btn py-1.5 px-3 bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                            Save
                        </button>
                    </div>
                </div>
            </form>
        @empty
            <div class="rounded-2xl border border-white/10 bg-[#0b1f3a]/60 p-8 text-center text-white/55">
                No payment details submitted yet. Share the link above to collect UPI &amp; bank details.
            </div>
        @endforelse
    </div>
</div>

@once
@push('scripts')
<script>
    function filterPaymentDetails(scope, status, btn) {
        const items = document.querySelectorAll('.pd-item-' + scope);
        items.forEach(el => {
            const st = el.getAttribute('data-pd-status');
            el.dataset.pdStatusHidden = (status === 'all' || st === status) ? '0' : '1';
            el.classList.toggle('hidden', el.dataset.pdStatusHidden === '1' || el.dataset.pdSearchHidden === '1');
        });
        document.querySelectorAll('.pd-filter-btn-' + scope).forEach(b => {
            b.classList.remove('bg-[#0ea5e9]', 'border-[#0ea5e9]', 'text-white');
            b.classList.add('bg-[#0b1f3a]', 'border-white/15', 'text-white/75');
        });
        if (btn) {
            btn.classList.remove('bg-[#0b1f3a]', 'border-white/15', 'text-white/75');
            btn.classList.add('bg-[#0ea5e9]', 'border-[#0ea5e9]', 'text-white');
        }
        const expBtn = document.getElementById('pdExportBtn-' + scope);
        if (expBtn) {
            const base = "{{ route('payment-details.export') }}";
            expBtn.href = base + '?status=' + encodeURIComponent(status);
        }
    }

    function searchPaymentDetails(scope, q) {
        const term = (q || '').trim().toLowerCase();
        document.querySelectorAll('.pd-item-' + scope).forEach(el => {
            const hay = el.getAttribute('data-pd-search') || '';
            el.dataset.pdSearchHidden = (!term || hay.includes(term)) ? '0' : '1';
            el.classList.toggle('hidden', el.dataset.pdStatusHidden === '1' || el.dataset.pdSearchHidden === '1');
        });
    }
</script>
@endpush
@endonce
