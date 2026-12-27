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
        <h1 class="rg-display-l text-[#ffffff]">
            Apply for <span class="text-[#0ea5e9]">Certificate.</span>
        </h1>
        <p class="mt-4 text-sm text-[#ffffff]/75 max-w-2xl">
            Apply below for your official Remote Ghar AI certificate. Once Admin approves your request, your verified certificate will appear here and will also be sent to your email with the certificate attached.
        </p>
    </div>
</section>

<section class="py-12 px-4 sm:px-6 max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    {{-- Apply Form --}}
    <div class="lg:col-span-5 rounded-2xl border border-white/15 bg-[#102a43] p-6 sm:p-8">
        <h2 class="font-mono font-bold text-xl text-white mb-2">Certificate Application</h2>
        <p class="text-xs text-[#ffffff]/60 mb-6">Submit your details. Admin will review and approve your certificate.</p>

        <form method="POST" action="{{ route('certification.apply') }}" class="space-y-4 text-xs sm:text-sm">
            @csrf
            @guest
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">Full Name *</label>
                    <input type="text" name="applicant_name" value="{{ old('applicant_name') }}" required placeholder="Your full name"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">Email Address *</label>
                    <input type="email" name="applicant_email" value="{{ old('applicant_email', $lookupEmail) }}" required placeholder="you@example.com"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                </div>
            @else
                <div class="rounded-xl bg-[#0b1f3a]/80 border border-white/10 p-3.5 text-xs">
                    <div class="text-[#ffffff]/60">Applying as:</div>
                    <div class="font-bold text-white mt-0.5">{{ Auth::user()->name }} ({{ Auth::user()->email }})</div>
                </div>
            @endguest

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">Language / Skill Track *</label>
                <input type="text" name="language" value="{{ old('language', 'Hindi / Multilingual') }}" required placeholder="e.g. Hindi, English, Audio Collection"
                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">Project Name (Optional)</label>
                <select name="project_name" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white">
                    <option value="">General Remote Ghar AI Certification</option>
                    @foreach($projects as $proj)
                        <option value="{{ $proj->title }}">{{ $proj->title }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                Apply for Certificate →
            </button>
        </form>
    </div>

    {{-- Certificate Status & Approved Certificate Display --}}
    <div class="lg:col-span-7 space-y-6">
        @guest
            <div class="rounded-2xl border border-white/15 bg-[#102a43] p-6">
                <h3 class="font-mono font-bold text-base text-white mb-2">Check Your Certificate</h3>
                <form method="GET" action="{{ route('certification') }}" class="flex gap-2">
                    <input type="email" name="email" value="{{ $lookupEmail }}" required placeholder="Enter your registered email..."
                           class="flex-1 rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-xs text-white focus:border-[#0ea5e9] focus:outline-none">
                    <button type="submit" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#0ea5e9] text-white">Check</button>
                </form>
            </div>
        @endguest

        @forelse($certifications as $cert)
            @if($cert->status === 'passed')
                <div class="rounded-3xl p-1.5 bg-gradient-to-r from-[#1464b4] via-[#0ea5e9] to-emerald-400 shadow-2xl shadow-[#0ea5e9]/25">
                    <div class="rounded-[22px] bg-white text-[#0b1f3a] p-7 sm:p-10 text-center relative overflow-hidden">
                        <div class="h-2 w-full rounded-full bg-gradient-to-r from-[#1464b4] via-[#0ea5e9] via-emerald-400 to-amber-400 mb-6"></div>

                        <div class="flex items-center justify-center gap-3 mb-4">
                            <img src="{{ $logoUrl }}" alt="Remote Ghar AI" class="w-12 h-12 rounded-xl object-cover border-2 border-[#0ea5e9]">
                            <div class="text-left">
                                <div class="font-mono font-extrabold text-base text-[#0b1f3a]">Remote Ghar <span class="text-[#0ea5e9]">AI</span></div>
                                <div class="font-mono text-[10px] uppercase tracking-widest text-emerald-600 font-bold">OFFICIALLY VERIFIED · COMPLETED</div>
                            </div>
                        </div>

                        <div class="inline-block px-4 py-1.5 rounded-full bg-gradient-to-r from-emerald-500 to-[#0ea5e9] text-white font-mono text-[11px] font-bold uppercase tracking-[0.18em]">
                            Congratulations!
                        </div>

                        <p class="mt-3 font-mono text-[11px] uppercase tracking-[0.2em] text-[#1464b4] font-bold">CERTIFICATE OF ACHIEVEMENT</p>
                        <h2 class="mt-2 font-serif italic text-3xl sm:text-4xl text-[#0b1f3a] border-b-2 border-[#0ea5e9] inline-block px-6 pb-2">
                            {{ $cert->applicant_name ?? ($cert->user->name ?? 'Candidate') }}
                        </h2>

                        <div class="mt-4 mx-auto max-w-lg rounded-xl bg-sky-50 border border-sky-200 px-4 py-3 text-xs sm:text-sm font-semibold text-[#0b1f3a]">
                            Congratulations on successfully completing your verification with Remote Ghar AI!
                        </div>

                        <p class="mt-3 text-xs sm:text-sm text-slate-600 max-w-lg mx-auto leading-relaxed">
                            Verified in <strong class="text-[#1464b4]">{{ $cert->language }}</strong>
                            @if($cert->project_name) (<strong class="text-[#0b1f3a]">{{ $cert->project_name }}</strong>) @endif
                            with a score of <strong class="text-emerald-600">{{ $cert->score ?? 100 }}%</strong>.
                        </p>

                        <div class="mt-6 pt-4 border-t-2 border-dashed border-slate-200 flex flex-wrap items-center justify-between gap-3 font-mono text-[11px] text-slate-600">
                            <span>CODE: <strong class="text-[#1464b4] bg-sky-100 px-2 py-1 rounded">{{ $cert->certificate_code }}</strong></span>
                            <span>ISSUED: <strong class="text-[#0b1f3a]">{{ optional($cert->issued_at)->format('d M Y') }}</strong></span>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('certification.download', $cert) }}" class="rg-pill-btn px-4 py-1.5 text-[11px] bg-emerald-600 hover:bg-emerald-500 text-white">
                                    Download Certificate ↓
                                </a>
                                <button type="button" onclick="window.print()" class="rg-pill-btn px-4 py-1.5 text-[11px] bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                                    Print / Save PDF
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($cert->status === 'pending')
                <div class="rounded-2xl border border-amber-400/40 bg-[#102a43] p-6 text-xs sm:text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <strong class="text-white">{{ $cert->applicant_name ?? ($cert->user->name ?? 'Candidate') }} — {{ $cert->language }}</strong>
                        <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 font-mono text-[10px] uppercase">Pending Admin Approval</span>
                    </div>
                    <p class="mt-2 text-[#ffffff]/70">
                        Your certificate application is waiting for Admin approval. Once approved, it will appear right here and be emailed to you with the certificate attached.
                    </p>
                </div>
            @else
                <div class="rounded-2xl border border-rose-400/40 bg-[#102a43] p-6 text-xs">
                    <div class="flex items-center justify-between">
                        <strong class="text-white">{{ $cert->language }}</strong>
                        <span class="px-3 py-1 rounded-full bg-rose-500/20 text-rose-300 font-mono text-[10px] uppercase">Not Approved</span>
                    </div>
                </div>
            @endif
        @empty
            <div class="rounded-2xl border border-white/10 bg-[#102a43]/70 p-8 text-center text-sm text-[#ffffff]/60">
                Apply for a certificate using the form, or enter your email to view your approved certificate.
            </div>
        @endforelse
    </div>
</section>
@endsection
