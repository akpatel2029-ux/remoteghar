@extends('layouts.app')

@section('title', 'Collect Payment Details — Remote Ghar AI')

@section('content')
<section class="pt-28 sm:pt-36 pb-20 px-4 sm:px-6 max-w-xl mx-auto">
    <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6 sm:p-10 shadow-2xl">
        <p class="rg-eyebrow mb-2">[ PAYMENT DEPARTMENT ]</p>
        <h1 class="rg-display-m text-white">Collect Payment <span class="text-[#0ea5e9]">Details.</span></h1>
        <p class="mt-2 text-xs sm:text-sm text-white/70">
            Submit your Name, Email ID, WhatsApp Number, and UPI ID below. Your details are sent directly to our Admin &amp; HR Payment Department.
        </p>

        @if(!empty($submitted))
            <div class="mt-5 rounded-2xl bg-emerald-500/15 border border-emerald-400/40 p-4 text-xs sm:text-sm text-emerald-200">
                Thank you, <strong>{{ $submitted }}</strong>! Your payment details have been recorded for Admin &amp; HR review.
            </div>
        @endif

        <form method="POST" action="{{ route('payment-details.store') }}" class="mt-7 space-y-4 text-xs sm:text-sm">
            @csrf
            <div>
                <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Your full name"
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
                    <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="+91 98XXXXXXXX"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">UPI ID *</label>
                <input type="text" name="upi_id" value="{{ old('upi_id') }}" required placeholder="yourname@okaxis / 98XXXXXXXX@ybl"
                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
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
                <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Project Name (Optional)</label>
                <select name="project_name" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white">
                    <option value="">Select Project (Optional)</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->title }}" {{ old('project_name') === $p->title ? 'selected' : '' }}>{{ $p->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Notes (Optional)</label>
                <textarea name="notes" rows="2" placeholder="Any payment reference or remarks"
                          class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-2.5 text-white"></textarea>
            </div>

            <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                Submit Payment Details →
            </button>
        </form>
    </div>
</section>
@endsection
