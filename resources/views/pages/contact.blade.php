@extends('layouts.app')

@section('title', 'Contact Us — Remote Ghar AI')

@section('content')
<section class="pt-32 pb-14 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ CONTACT US ]</p>
        <h1 class="rg-display-l text-[#f5f3ef]">Get in <span class="text-[#fe5015]">Touch.</span></h1>
    </div>
</section>

<section class="py-14 px-4 sm:px-6 max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-7 rounded-2xl border border-white/15 bg-[#13132b] p-6 sm:p-8">
        <form method="POST" action="{{ route('query.store') }}" class="space-y-4 text-xs sm:text-sm">
            @csrf
            <input type="hidden" name="persona_type" value="general">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Full Name *</label>
                    <input type="text" name="name" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Email or WhatsApp *</label>
                    <input type="text" name="contact" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Company / Organization (Optional)</label>
                <input type="text" name="company" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Message / Inquiry *</label>
                <textarea name="question" rows="4" required minlength="5" placeholder="Tell us your question or project details..."
                          class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none"></textarea>
            </div>

            <button type="submit" class="rg-pill-btn px-7 py-3.5 text-xs bg-[#fe5015] text-white hover:bg-[#e5450e]">
                Send Inquiry →
            </button>
        </form>
    </div>

    <div class="lg:col-span-5 space-y-5">
        <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6">
            <div class="font-mono text-xs text-[#fe5015] mb-2">DIRECT CHANNELS</div>
            <h2 class="font-mono font-bold text-lg text-white">Remote Ghar AI</h2>
            <div class="mt-4 space-y-2.5 text-xs sm:text-sm text-[#f5f3ef]/75">
                <p>Email: <a href="mailto:{{ $settings['support_email'] ?? 'mdsarfraz@remoteghar.com' }}" class="text-white underline">{{ $settings['support_email'] ?? 'mdsarfraz@remoteghar.com' }}</a></p>
                <p>WhatsApp: <a href="https://wa.me/91{{ preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398') }}" target="_blank" class="text-white underline">+91 {{ $settings['whatsapp_number'] ?? '8228847398' }}</a></p>
                <p>Payments: Every project payment via <strong class="text-white">Bank-to-Bank &amp; UPI</strong></p>
                <p>Location: India</p>
            </div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6">
            <div class="font-mono text-xs text-[#fe5015] mb-2">QUICK CHAT</div>
            <p class="text-xs sm:text-sm text-[#f5f3ef]/70 mb-4">Need a quick answer? Message our team directly in Live Chat.</p>
            <a href="{{ route('live-chat') }}" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/25 text-white hover:border-[#fe5015]">💬 Open Live Chat →</a>
        </div>
    </div>
</section>
@endsection
