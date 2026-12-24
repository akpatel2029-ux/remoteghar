@extends('layouts.app')

@section('title', 'Apply as Vendor — ' . ($settings['site_name'] ?? 'Test Web'))

@section('content')
@php
    $siteName = $settings['site_name'] ?? 'Test Web';
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
    $instagramHandle = ltrim($settings['instagram_handle'] ?? 'remotegharai', '@');
    $supportEmailRaw = $settings['support_email'] ?? 'mdsarfraz.remoteghar.com';
    $mailtoAddress = str_contains($supportEmailRaw, '@') ? $supportEmailRaw : 'mdsarfraz@remoteghar.com';
@endphp

<section class="bg-white border-b border-zinc-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <h1 class="text-xl sm:text-2xl font-bold text-zinc-900">Apply as a Vendor (Optional)</h1>
        <p class="mt-1 text-xs sm:text-sm text-zinc-600 max-w-2xl">
            Regular users can join projects directly. If you manage a team or agency and want bulk allocations, you can optionally apply as a vendor here.
        </p>

        <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs">
            <div class="p-3 rounded-md bg-zinc-50 border border-zinc-200">
                <strong class="block font-semibold text-zinc-900">1. Submit Details</strong>
                <span class="text-zinc-600 mt-0.5 block">Agency/team size &amp; WhatsApp.</span>
            </div>
            <div class="p-3 rounded-md bg-zinc-50 border border-zinc-200">
                <strong class="block font-semibold text-zinc-900">2. Admin Verification</strong>
                <span class="text-zinc-600 mt-0.5 block">Track status live below.</span>
            </div>
            <div class="p-3 rounded-md bg-zinc-50 border border-zinc-200">
                <strong class="block font-semibold text-zinc-900">3. WhatsApp Onboarding</strong>
                <span class="text-zinc-600 mt-0.5 block">Join verified vendor groups.</span>
            </div>
        </div>
    </div>
</section>

<section class="py-5 sm:py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 bg-white rounded-lg border border-zinc-200 p-4 sm:p-6">
                <h2 class="text-lg font-bold text-zinc-900 mb-4">Vendor Registration Form</h2>

                @if(session('vendor_success'))
                    <div class="mb-4 p-3.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-medium">
                        {{ session('vendor_success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-3.5 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium space-y-1">
                        @foreach($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('vendor.store') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Full Name / Agency Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Apex Remote Ops"
                                   class="w-full px-3 py-2 min-h-[44px] rounded-md border border-zinc-300 text-base sm:text-sm text-zinc-900 focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="agency@example.com"
                                   class="w-full px-3 py-2 min-h-[44px] rounded-md border border-zinc-300 text-base sm:text-sm text-zinc-900 focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">WhatsApp Number *</label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="10-digit WhatsApp no."
                                   class="w-full px-3 py-2 min-h-[44px] rounded-md border border-zinc-300 text-base sm:text-sm text-zinc-900 focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Experience *</label>
                            <input type="text" name="experience" value="{{ old('experience') }}" required placeholder="e.g. 2 Years"
                                   class="w-full px-3 py-2 min-h-[44px] rounded-md border border-zinc-300 text-base sm:text-sm text-zinc-900 focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Team Size *</label>
                            <input type="text" name="team_size" value="{{ old('team_size') }}" required placeholder="e.g. 10 Members"
                                   class="w-full px-3 py-2 min-h-[44px] rounded-md border border-zinc-300 text-base sm:text-sm text-zinc-900 focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Skills / Domain</label>
                        <input type="text" name="skills" value="{{ old('skills') }}" placeholder="e.g. Data Annotation, Catalog QA, Multilingual"
                               class="w-full px-3 py-2 min-h-[44px] rounded-md border border-zinc-300 text-base sm:text-sm text-zinc-900 focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Additional Notes</label>
                        <textarea name="message" rows="3" placeholder="Share availability or past project experience..."
                                  class="w-full px-3 py-2 rounded-md border border-zinc-300 text-base sm:text-sm text-zinc-900 focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 min-h-[44px] rounded-md bg-zinc-900 hover:bg-zinc-800 text-white font-semibold text-sm transition-colors">
                        Submit Vendor Application
                    </button>
                </form>
            </div>

            <div class="lg:col-span-5 space-y-4 min-w-0">
                <div class="bg-white rounded-lg border border-zinc-200 p-4 sm:p-5">
                    <h3 class="text-base font-bold text-zinc-900">Check Vendor Status</h3>
                    <p class="text-xs text-zinc-500 mt-0.5 mb-3">Enter your registered Email or WhatsApp number.</p>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input id="vendorStatusInput" type="text" placeholder="Email or WhatsApp..."
                               class="flex-1 min-w-0 px-3 py-2 min-h-[44px] rounded-md border border-zinc-300 text-base sm:text-sm text-zinc-900 focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        <button type="button" onclick="checkVendorStatus()"
                                class="px-4 py-2 min-h-[44px] rounded-md bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition-colors shrink-0">
                            Check
                        </button>
                    </div>
                    <div id="vendorStatusResult" class="mt-3 hidden p-3 rounded-md bg-zinc-50 border border-zinc-200 text-sm"></div>
                </div>

                <div class="bg-white rounded-lg border border-zinc-200 p-4 sm:p-5 space-y-2">
                    <h3 class="text-base font-bold text-zinc-900 mb-1">Direct Vendor Support</h3>
                    <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help with Vendor Application on ' . $siteName) }}" target="_blank" rel="noopener"
                       class="flex items-center justify-between gap-2 px-3 py-2.5 min-h-[44px] rounded-md bg-zinc-50 hover:bg-emerald-50 border border-zinc-200 text-zinc-800 font-medium text-xs sm:text-sm transition-colors min-w-0">
                        <span class="truncate">WhatsApp (+91 {{ $whatsappNum }})</span>
                        <span class="text-emerald-700 shrink-0">Open</span>
                    </a>
                    <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener"
                       class="flex items-center justify-between gap-2 px-3 py-2.5 min-h-[44px] rounded-md bg-zinc-50 hover:bg-zinc-100 border border-zinc-200 text-zinc-800 font-medium text-xs sm:text-sm transition-colors min-w-0">
                        <span class="truncate">Instagram ({{ '@' . $instagramHandle }})</span>
                        <span class="text-zinc-500 shrink-0">Visit</span>
                    </a>
                    <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Vendor Support - ' . $siteName) }}"
                       class="flex items-center justify-between gap-2 px-3 py-2.5 min-h-[44px] rounded-md bg-zinc-50 hover:bg-zinc-100 border border-zinc-200 text-zinc-800 font-medium text-xs sm:text-sm transition-colors min-w-0">
                        <span class="truncate">Email ({{ $supportEmailRaw }})</span>
                        <span class="text-zinc-500 shrink-0">Mail</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.getElementById('vendorStatusInput')?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            checkVendorStatus();
        }
    });

    async function checkVendorStatus() {
        const q = document.getElementById('vendorStatusInput').value.trim();
        const box = document.getElementById('vendorStatusResult');
        box.classList.remove('hidden');
        if (!q) {
            box.innerHTML = '<span class="text-zinc-600 text-xs font-medium">Please enter your registered email or WhatsApp number.</span>';
            return;
        }
        box.textContent = 'Checking...';
        try {
            const res = await fetch(`{{ route('vendor.status') }}?q=${encodeURIComponent(q)}`);
            const data = await res.json();
            if (!data.found) {
                box.innerHTML = `<span class="text-zinc-700 font-medium">${data.message}</span>`;
            } else {
                const badgeColor = data.status === 'Approved'
                    ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                    : (data.status === 'Rejected' ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-amber-50 text-amber-800 border-amber-200');
                box.innerHTML = `
                    <div class="font-bold text-zinc-900">${data.name} (${data.team_size})</div>
                    <div class="mt-1.5">Status: <span class="px-2 py-0.5 rounded border font-medium text-xs ${badgeColor}">${data.status}</span></div>
                    <div class="text-xs text-zinc-500 mt-1">Submitted: ${data.submitted_at}</div>
                    ${data.admin_note ? `<div class="text-xs text-zinc-700 mt-1">Admin Note: ${data.admin_note}</div>` : ''}
                `;
            }
        } catch (e) {
            box.textContent = 'Unable to check status right now.';
        }
    }
</script>
@endpush
