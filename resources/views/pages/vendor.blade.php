@extends('layouts.app')

@section('title', 'Apply as Vendor — Remote Ghar AI')

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Remote Ghar AI';
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="pt-32 pb-12 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="rg-eyebrow mb-3">[ VENDOR PARTNER APPLICATION ]</p>
            <h1 class="rg-display-l text-[#ffffff]">Apply as <span class="text-[#0ea5e9]">Vendor.</span></h1>
            <p class="mt-4 text-sm text-[#ffffff]/75 max-w-2xl">
                Submit your Name, Email, WhatsApp Number, and Team Size. Once Admin approves your application, you can access your dedicated Vendor Panel.
            </p>
        </div>
        <a href="{{ route('vendor.panel') }}" class="rg-pill-btn px-5 py-3 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white shrink-0">
            Approved Vendor? Open Vendor Panel →
        </a>
    </div>
</section>

<section class="py-12 px-4 sm:px-6 max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-7 rounded-2xl border border-white/15 bg-[#102a43] p-6 sm:p-8">
        <h2 class="font-mono font-bold text-xl text-white mb-2">Vendor Application Form</h2>
        <p class="text-xs text-[#ffffff]/60 mb-6">Fill in your details below to apply as a vendor with {{ $siteName }}.</p>

        @if(session('vendor_success'))
            <div class="mb-5 p-4 rounded-xl bg-emerald-500/15 border border-emerald-400/40 text-emerald-200 text-xs sm:text-sm">
                {{ session('vendor_success') }}
            </div>
        @endif

        <form action="{{ route('vendor.store') }}" method="POST" class="space-y-4 text-xs sm:text-sm">
            @csrf
            <div>
                <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Enter your full name"
                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">WhatsApp Number *</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="10-digit WhatsApp number"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">Team Size *</label>
                    <input type="text" name="team_size" value="{{ old('team_size') }}" required placeholder="e.g. 10 Members"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">Additional Notes (Optional)</label>
                <textarea name="message" rows="3" placeholder="Languages, skills, or availability..."
                          class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="rg-pill-btn px-7 py-3.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                Submit Vendor Application →
            </button>
        </form>
    </div>

    <div class="lg:col-span-5 space-y-5">
        <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
            <h3 class="font-mono font-bold text-base text-white">Check Approval Status</h3>
            <p class="text-xs text-[#ffffff]/60 mt-1 mb-4">Enter your registered Email or WhatsApp number to check if Admin has approved your request.</p>
            <div class="flex gap-2">
                <input id="vendorStatusInput" type="text" placeholder="Email or WhatsApp..."
                       class="flex-1 min-w-0 rounded-xl bg-[#0b1f3a] border border-white/20 px-3.5 py-2.5 text-xs text-white focus:border-[#0ea5e9] focus:outline-none">
                <button type="button" onclick="checkVendorStatus()"
                        class="rg-pill-btn px-4 py-2.5 text-xs bg-[#0ea5e9] text-white shrink-0">
                    Check
                </button>
            </div>
            <div id="vendorStatusResult" class="mt-4 hidden rounded-xl bg-[#0b1f3a] border border-white/15 p-3.5 text-xs"></div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-[#102a43]/85 p-6 text-xs space-y-3">
            <div class="font-mono text-[#0ea5e9] uppercase">HOW IT WORKS</div>
            <p class="text-[#ffffff]/75">1. Submit Name, Email, WhatsApp &amp; Team Size.</p>
            <p class="text-[#ffffff]/75">2. Admin reviews and approves your application.</p>
            <p class="text-[#ffffff]/75">3. Once approved, our team contacts you on WhatsApp.</p>
            <a href="https://wa.me/{{ $waPrefix }}" target="_blank" rel="noopener" class="inline-flex text-[#0ea5e9] font-mono hover:underline pt-1">
                Direct WhatsApp Support →
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function checkVendorStatus() {
        const input = document.getElementById('vendorStatusInput');
        const box = document.getElementById('vendorStatusResult');
        const q = (input?.value || '').trim();
        if (!q) return;

        try {
            const res = await fetch(`{{ route('vendor.status') }}?q=${encodeURIComponent(q)}`);
            const data = await res.json();
            box.classList.remove('hidden');
            if (!data.found) {
                box.innerHTML = '<span class="text-[#ffffff]/60">No vendor application found for this Email or WhatsApp.</span>';
                return;
            }
            const color = data.status === 'Approved' ? 'text-emerald-400' : (data.status === 'Rejected' ? 'text-rose-400' : 'text-amber-300');
            box.innerHTML = `
                <div class="flex items-center justify-between">
                    <strong class="text-white">${data.name}</strong>
                    <span class="font-mono font-bold ${color}">${data.status}</span>
                </div>
                <div class="text-[#ffffff]/60 mt-1">Team Size: ${data.team_size}</div>
                ${data.admin_note ? `<div class="mt-2 text-[#ffffff]/80 border-t border-white/10 pt-2">Note: ${data.admin_note}</div>` : ''}
            `;
        } catch (e) {}
    }
</script>
@endpush
