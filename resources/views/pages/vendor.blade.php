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

<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-9">
        <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Optional Partner Program</p>
        <h1 class="mt-1.5 text-2xl sm:text-3xl font-bold text-slate-900">Apply as a Vendor (Optional)</h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">
            Regular users can join projects directly. If you manage a team or agency and want bulk allocations, you can optionally apply as a vendor here.
        </p>

        {{-- 3-Step Onboarding Strip --}}
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200">
                <strong class="block text-sm font-semibold text-slate-900">1. Submit Details</strong>
                <span class="text-slate-600 mt-0.5 block">Fill out your agency/team size &amp; WhatsApp.</span>
            </div>
            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200">
                <strong class="block text-sm font-semibold text-slate-900">2. Admin Verification</strong>
                <span class="text-slate-600 mt-0.5 block">Track status live using the Status Checker.</span>
            </div>
            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200">
                <strong class="block text-sm font-semibold text-slate-900">3. WhatsApp Onboarding</strong>
                <span class="text-slate-600 mt-0.5 block">Get added to verified vendor project groups.</span>
            </div>
        </div>
    </div>
</section>

<section class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 p-5 sm:p-8">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-5">Vendor Registration Form</h2>

                @if(session('vendor_success'))
                    <div class="mb-5 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium">
                        {{ session('vendor_success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium space-y-1">
                        @foreach($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('vendor.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name / Agency Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Apex Remote Ops"
                                   class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="agency@example.com"
                                   class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">WhatsApp Number *</label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="10-digit WhatsApp no."
                                   class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Experience *</label>
                            <input type="text" name="experience" value="{{ old('experience') }}" required placeholder="e.g. 2 Years"
                                   class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Team Size *</label>
                            <input type="text" name="team_size" value="{{ old('team_size') }}" required placeholder="e.g. 10 Members"
                                   class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Skills / Domain</label>
                        <input type="text" name="skills" value="{{ old('skills') }}" placeholder="e.g. Data Annotation, Catalog QA, Multilingual"
                               class="w-full px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Additional Notes</label>
                        <textarea name="message" rows="3" placeholder="Share availability or past project experience..."
                                  class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 min-h-[44px] rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm transition-colors">
                        Submit Vendor Application →
                    </button>
                </form>
            </div>

            <div class="lg:col-span-5 space-y-5 min-w-0">
                <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6">
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Instant Lookup</span>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-900 mt-1">Check Vendor Status</h3>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Enter your registered Email or WhatsApp number.</p>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input id="vendorStatusInput" type="text" placeholder="Email or WhatsApp..."
                               class="flex-1 min-w-0 px-3.5 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-base sm:text-sm text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none">
                        <button type="button" onclick="checkVendorStatus()"
                                class="px-5 py-2.5 min-h-[44px] rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold transition-colors shrink-0">
                            Check
                        </button>
                    </div>
                    <div id="vendorStatusResult" class="mt-4 hidden p-4 rounded-lg bg-slate-50 border border-slate-200 text-sm"></div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-2.5">
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 mb-1">Direct Vendor Support</h3>
                    <a href="https://wa.me/{{ $waPrefix }}?text={{ urlencode('Need help with Vendor Application on ' . $siteName) }}" target="_blank" rel="noopener"
                       class="flex items-center justify-between gap-2 p-3 min-h-[44px] rounded-lg bg-slate-50 hover:bg-emerald-50 border border-slate-200 text-slate-800 font-semibold text-xs sm:text-sm transition-colors min-w-0">
                        <span class="truncate">WhatsApp (+91 {{ $whatsappNum }})</span>
                        <span class="text-emerald-700 shrink-0">Open →</span>
                    </a>
                    <a href="https://www.instagram.com/{{ $instagramHandle }}/" target="_blank" rel="noopener"
                       class="flex items-center justify-between gap-2 p-3 min-h-[44px] rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-800 font-semibold text-xs sm:text-sm transition-colors min-w-0">
                        <span class="truncate">Instagram ({{ '@' . $instagramHandle }})</span>
                        <span class="text-slate-600 shrink-0">Visit →</span>
                    </a>
                    <a href="mailto:{{ $mailtoAddress }}?subject={{ urlencode('Vendor Support - ' . $siteName) }}"
                       class="flex items-center justify-between gap-2 p-3 min-h-[44px] rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-800 font-semibold text-xs sm:text-sm transition-colors min-w-0">
                        <span class="truncate">Email ({{ $supportEmailRaw }})</span>
                        <span class="text-slate-600 shrink-0">Mail →</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function checkVendorStatus() {
        const q = document.getElementById('vendorStatusInput').value.trim();
        const box = document.getElementById('vendorStatusResult');
        box.classList.remove('hidden');
        box.textContent = 'Checking...';
        try {
            const res = await fetch(`{{ route('vendor.status') }}?q=${encodeURIComponent(q)}`);
            const data = await res.json();
            if (!data.found) {
                box.innerHTML = `<span class="text-slate-700 font-medium">${data.message}</span>`;
            } else {
                const badgeColor = data.status === 'Approved'
                    ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                    : (data.status === 'Rejected' ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-amber-50 text-amber-800 border-amber-200');
                box.innerHTML = `
                    <div class="font-bold text-slate-900">${data.name} (${data.team_size})</div>
                    <div class="mt-1.5">Status: <span class="px-2.5 py-0.5 rounded-md border font-semibold text-xs ${badgeColor}">${data.status}</span></div>
                    <div class="text-xs text-slate-500 mt-1.5">Submitted: ${data.submitted_at}</div>
                    ${data.admin_note ? `<div class="text-xs text-slate-700 mt-1">Admin Note: ${data.admin_note}</div>` : ''}
                `;
            }
        } catch (e) {
            box.textContent = 'Unable to check status right now.';
        }
    }
</script>
@endpush
