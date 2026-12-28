@extends('layouts.panel')

@section('title', 'Vendor Panel Login — Remote Ghar AI')
@section('panel_badge', 'VENDOR PARTNER')
@section('panel_footer', 'Vendor Authentication')

@section('content')
<section class="pt-32 pb-20 px-4 sm:px-6 max-w-md mx-auto">
    <div class="rounded-3xl border border-white/15 bg-[#102a43] p-8 shadow-2xl">
        <p class="rg-eyebrow mb-2">[ VENDOR PARTNER PORTAL ]</p>
        <h1 class="font-mono font-bold text-2xl text-white">Vendor Sign In</h1>
        <p class="mt-1.5 text-xs text-white/65">Approved vendor partners can access their project workspace here.</p>

        <form method="POST" action="{{ route('vendor.login.post') }}" class="mt-6 space-y-4 text-xs sm:text-sm">
            @csrf
            <div>
                <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Vendor Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Enter approved vendor email"
                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
            </div>
            <div>
                <label class="block font-mono text-[11px] uppercase text-white/70 mb-1.5">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
            </div>
            <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                Enter Vendor Panel →
            </button>
        </form>
    </div>
</section>
@endsection
