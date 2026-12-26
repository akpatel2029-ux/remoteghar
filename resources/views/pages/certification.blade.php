@extends('layouts.app')

@section('title', 'Get Certificate — Remote Ghar AI')

@section('content')
@php
    $logoFile = basename($settings['logo_file'] ?? 'Logo.jfif');
    $logoUrl = is_file(public_path('img/' . $logoFile)) ? asset('img/' . $logoFile) : route('media.show', ['filename' => $logoFile]);
@endphp

<section class="pt-32 pb-12 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ GET CERTIFICATE ]</p>
        <h1 class="rg-display-l text-[#f5f3ef]">
            Apply for <span class="text-[#fe5015]">Certificate.</span>
        </h1>
        <p class="mt-4 text-sm text-[#f5f3ef]/75 max-w-2xl">
            Apply below for your official Remote Ghar AI certificate. Once Admin approves your request, your verified certificate will appear here and will also be sent to your email with the certificate attached.
        </p>
    </div>
</section>

<section class="py-12 px-4 sm:px-6 max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    {{-- Apply Form --}}
    <div class="lg:col-span-5 rounded-2xl border border-white/15 bg-[#13132b] p-6 sm:p-8">
        <h2 class="font-mono font-bold text-xl text-white mb-2">Certificate Application</h2>
        <p class="text-xs text-[#f5f3ef]/60 mb-6">Submit your details. Admin will review and approve your certificate.</p>

        <form method="POST" action="{{ route('certification.apply') }}" class="space-y-4 text-xs sm:text-sm">
            @csrf
            @guest
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Full Name *</label>
                    <input type="text" name="applicant_name" value="{{ old('applicant_name') }}" required placeholder="Your full name"
                           class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Email Address *</label>
                    <input type="email" name="applicant_email" value="{{ old('applicant_email', $lookupEmail) }}" required placeholder="you@example.com"
                           class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
            @else
                <div class="rounded-xl bg-[#0f0f24]/80 border border-white/10 p-3.5 text-xs">
                    <div class="text-[#f5f3ef]/60">Applying as:</div>
                    <div class="font-bold text-white mt-0.5">{{ Auth::user()->name }} ({{ Auth::user()->email }})</div>
                </div>
            @endguest

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Language / Skill Track *</label>
                <input type="text" name="language" value="{{ old('language', 'Hindi / Multilingual') }}" required placeholder="e.g. Hindi, English, Audio Collection"
                       class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Project Name (Optional)</label>
                <select name="project_name" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white">
                    <option value="">General Remote Ghar AI Certification</option>
                    @foreach($projects as $proj)
                        <option value="{{ $proj->title }}">{{ $proj->title }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-white">
                Apply for Certificate →
            </button>
        </form>
    </div>

    {{-- Certificate Status & Approved Certificate Display --}}
    <div class="lg:col-span-7 space-y-6">
        @guest
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h3 class="font-mono font-bold text-base text-white mb-2">Check Your Certificate</h3>
                <form method="GET" action="{{ route('certification') }}" class="flex gap-2">
                    <input type="email" name="email" value="{{ $lookupEmail }}" required placeholder="Enter your registered email..."
                           class="flex-1 rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-2.5 text-xs text-white focus:border-[#fe5015] focus:outline-none">
                    <button type="submit" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#fe5015] text-white">Check</button>
                </form>
            </div>
        @endguest

        @forelse($certifications as $cert)
            @if($cert->status === 'passed')
                <div class="rounded-3xl border-2 border-[#fe5015] bg-[#13132b] p-7 sm:p-10 text-center shadow-2xl shadow-[#fe5015]/15">
                    <div class="flex items-center justify-center gap-3 mb-4">
                        <img src="{{ $logoUrl }}" alt="Remote Ghar AI" class="w-12 h-12 rounded-xl object-cover border border-[#fe5015]">
                        <div class="text-left">
                            <div class="font-mono font-bold text-base text-white">Remote Ghar <span class="text-[#fe5015]">AI</span></div>
                            <div class="font-mono text-[10px] uppercase tracking-widest text-emerald-400">OFFICIALLY VERIFIED</div>
                        </div>
                    </div>

                    <p class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#fe5015]">CERTIFICATE OF ACHIEVEMENT</p>
                    <h2 class="mt-3 font-serif italic text-3xl sm:text-4xl text-[#f5b90a]">
                        {{ $cert->applicant_name ?? ($cert->user->name ?? 'Candidate') }}
                    </h2>
                    <p class="mt-3 text-xs sm:text-sm text-[#f5f3ef]/80 max-w-lg mx-auto leading-relaxed">
                        Has successfully completed verification with <strong class="text-white">Remote Ghar AI</strong> in
                        <strong class="text-white">{{ $cert->language }}</strong>
                        @if($cert->project_name) ({{ $cert->project_name }}) @endif.
                    </p>

                    <div class="mt-6 pt-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-3 font-mono text-[11px] text-[#f5f3ef]/70">
                        <span>CODE: <strong class="text-white">{{ $cert->certificate_code }}</strong></span>
                        <span>ISSUED: <strong class="text-white">{{ optional($cert->issued_at)->format('d M Y') }}</strong></span>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('certification.download', $cert) }}" class="rg-pill-btn px-4 py-1.5 text-[11px] bg-emerald-600 hover:bg-emerald-500 text-white">
                                Download Certificate ↓
                            </a>
                            <button type="button" onclick="window.print()" class="rg-pill-btn px-4 py-1.5 text-[11px] bg-[#fe5015] text-white">
                                Print / Save PDF
                            </button>
                        </div>
                    </div>
                </div>
            @elseif($cert->status === 'pending')
                <div class="rounded-2xl border border-amber-400/40 bg-[#13132b] p-6 text-xs sm:text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <strong class="text-white">{{ $cert->applicant_name ?? ($cert->user->name ?? 'Candidate') }} — {{ $cert->language }}</strong>
                        <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 font-mono text-[10px] uppercase">Pending Admin Approval</span>
                    </div>
                    <p class="mt-2 text-[#f5f3ef]/70">
                        Your certificate application is waiting for Admin approval. Once approved, it will appear right here and be emailed to you with the certificate attached.
                    </p>
                </div>
            @else
                <div class="rounded-2xl border border-rose-400/40 bg-[#13132b] p-6 text-xs">
                    <div class="flex items-center justify-between">
                        <strong class="text-white">{{ $cert->language }}</strong>
                        <span class="px-3 py-1 rounded-full bg-rose-500/20 text-rose-300 font-mono text-[10px] uppercase">Not Approved</span>
                    </div>
                </div>
            @endif
        @empty
            <div class="rounded-2xl border border-white/10 bg-[#13132b]/70 p-8 text-center text-sm text-[#f5f3ef]/60">
                Apply for a certificate using the form, or enter your email to view your approved certificate.
            </div>
        @endforelse
    </div>
</section>
@endsection
