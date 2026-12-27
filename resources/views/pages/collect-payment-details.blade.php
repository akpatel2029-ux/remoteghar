@extends('layouts.app')

@section('title', 'Collect Payment Details — Remote Ghar AI')

@section('content')
<section class="pt-28 sm:pt-36 pb-20 px-4 sm:px-6 max-w-[1160px] mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Left Unique Live Payment Card & Steps --}}
        <div class="lg:col-span-5 space-y-6">
            <div>
                <p class="rg-eyebrow mb-2">[ PAYMENT DEPARTMENT · SECURE PORTAL ]</p>
                <h1 class="rg-display-m text-white">Collect Payment <span class="text-[#0ea5e9]">Details.</span></h1>
                <p class="mt-2 text-xs sm:text-sm text-white/75 leading-relaxed">
                    Enter your Name, Email ID, WhatsApp Number, Project Name, and UPI ID. Submitted details go directly to our Admin &amp; HR Payment Department.
                </p>
            </div>

            {{-- Live Interactive Payment Card Preview --}}
            <div class="rounded-3xl p-1 bg-gradient-to-br from-[#0ea5e9] via-[#1464b4] to-emerald-400 shadow-2xl shadow-[#0ea5e9]/20">
                <div class="rounded-[22px] bg-[#0b1f3a] p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-[10px] uppercase tracking-widest text-[#38bdf8]">REMOTE GHAR AI · PAYOUT PASS</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-mono text-[10px]">VERIFIED CHANNEL</span>
                    </div>
                    <div>
                        <div class="text-[10px] font-mono text-white/50">PAYEE NAME</div>
                        <div id="previewPayName" class="font-mono font-bold text-lg text-white truncate">Your Full Name</div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-xs font-mono">
                        <div>
                            <div class="text-[10px] text-white/50">UPI ID</div>
                            <div id="previewPayUpi" class="text-emerald-300 font-bold truncate">yourname@upi</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-white/50">WHATSAPP</div>
                            <div id="previewPayWa" class="text-white truncate">+91 98XXXXXXXX</div>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-white/10 flex items-center justify-between text-xs font-mono">
                        <span class="text-white/50">PROJECT:</span>
                        <span id="previewPayProj" class="text-[#38bdf8] font-semibold truncate max-w-[220px]">Select or Enter Project</span>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#102a43]/70 p-4 space-y-2 text-xs text-white/75">
                <div class="font-mono text-[11px] uppercase text-[#38bdf8]">Quick Checklist</div>
                <div>1. Double-check your <strong class="text-white">UPI ID</strong> before submitting.</div>
                <div>2. Enter the exact <strong class="text-white">Project Name</strong> you worked on.</div>
                <div>3. Admin &amp; HR will verify and update payout status.</div>
            </div>
        </div>

        {{-- Right Form --}}
        <div class="lg:col-span-7 rounded-3xl border border-white/15 bg-[#102a43] p-6 sm:p-9 shadow-2xl">
            @if(!empty($submitted))
                <div class="mb-6 rounded-2xl bg-emerald-500/15 border border-emerald-400/40 p-4 text-xs sm:text-sm text-emerald-200">
                    Thank you, <strong>{{ $submitted }}</strong>! Your payment details have been submitted to Admin &amp; HR.
                </div>
            @endif

            <form method="POST" action="{{ route('payment-details.store') }}" class="space-y-4 text-xs sm:text-sm">
                @csrf
                <div>
                    <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Full Name *</label>
                    <input type="text" name="name" id="payNameInput" value="{{ old('name') }}" required placeholder="Your full name"
                           oninput="document.getElementById('previewPayName').textContent=this.value||'Your Full Name'"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Email ID *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                               class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">WhatsApp Number *</label>
                        <input type="text" name="whatsapp" id="payWaInput" value="{{ old('whatsapp') }}" required placeholder="+91 98XXXXXXXX"
                               oninput="document.getElementById('previewPayWa').textContent=this.value||'+91 98XXXXXXXX'"
                               class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">UPI ID *</label>
                    <input type="text" name="upi_id" id="payUpiInput" value="{{ old('upi_id') }}" required placeholder="yourname@okaxis / 98XXXXXXXX@ybl"
                           oninput="document.getElementById('previewPayUpi').textContent=this.value||'yourname@upi'"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                </div>

                <div>
                    <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Project Name *</label>
                    <input type="text" name="project_name" id="payProjInput" list="rgProjectsList" value="{{ old('project_name') }}" required
                           placeholder="Type or select project name"
                           oninput="document.getElementById('previewPayProj').textContent=this.value||'Select or Enter Project'"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                    <datalist id="rgProjectsList">
                        @foreach($projects as $p)
                            <option value="{{ $p->title }}">
                        @endforeach
                    </datalist>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Bank Account No (Optional)</label>
                        <input type="text" name="bank_account" value="{{ old('bank_account') }}" placeholder="Account number"
                               class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">IFSC Code (Optional)</label>
                        <input type="text" name="ifsc_code" value="{{ old('ifsc_code') }}" placeholder="IFSC code"
                               class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Notes (Optional)</label>
                    <textarea name="notes" rows="2" placeholder="Task batch, remarks, or payment reference"
                              class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white"></textarea>
                </div>

                <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                    Submit Payment Details →
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
