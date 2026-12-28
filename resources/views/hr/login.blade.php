@extends('layouts.panel')

@section('title', 'HR Department Login — Remote Ghar AI')
@section('panel_badge', 'HR DEPARTMENT')
@section('panel_footer', 'HR Authentication')

@section('content')
<section class="pt-32 pb-20 px-4 sm:px-6 max-w-md mx-auto">
    <div class="rounded-3xl border border-white/15 bg-[#102a43] p-8 shadow-2xl">
        <p class="rg-eyebrow mb-2">[ HR DEPARTMENT PORTAL ]</p>
        <h1 class="font-mono font-bold text-2xl text-white">HR Sign In</h1>
        <p class="mt-1.5 text-xs text-white/65">Access hiring tools, live project counts, user UPI directory, and payouts.</p>

        <form method="POST" action="{{ route('hr.login') }}" class="mt-6 space-y-4 text-xs sm:text-sm">
            @csrf
            <div>
                <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">HR Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Enter HR email"
                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
            </div>
            <div>
                <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
            </div>
            <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                Enter HR Department →
            </button>
        </form>
    </div>
</section>
@endsection
