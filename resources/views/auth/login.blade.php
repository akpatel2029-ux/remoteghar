@extends('layouts.app')

@section('title', 'Login — Remote Ghar AI')

@section('content')
<section class="pt-28 sm:pt-36 pb-20 px-4 sm:px-6 max-w-[1040px] mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
        <div class="lg:col-span-6 rounded-3xl border border-white/10 bg-[#102a43]/85 p-7 sm:p-10 flex flex-col justify-between">
            <div>
                <p class="rg-eyebrow mb-4">[ REMOTE GHAR AI PORTAL ]</p>
                <h1 class="rg-display-m text-[#ffffff]">
                    Welcome back to <span class="text-[#0ea5e9]">Remote Ghar AI.</span>
                </h1>
                <p class="mt-4 font-serif italic text-xl text-[#ffffff]/85 leading-relaxed">
                    “Discover live projects, join project groups, and track your certificates in one place.”
                </p>
            </div>

            <div class="mt-8 pt-6 border-t border-white/10 grid grid-cols-2 gap-3 font-mono text-xs">
                <div>
                    <div class="text-white font-bold">LIVE PROJECTS</div>
                    <div class="text-[10px] text-[#ffffff]/55">DIRECT GROUP LINKS</div>
                </div>
                <div>
                    <div class="text-[#0ea5e9] font-bold">22+ INDIAN LANGUAGES</div>
                    <div class="text-[10px] text-[#ffffff]/55">VERIFIED AI WORKFORCE</div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-6 rounded-3xl border border-white/15 bg-[#102a43] p-7 sm:p-10">
            <h2 class="font-mono font-bold text-2xl text-white">Sign In</h2>
            <p class="mt-1.5 text-xs text-[#ffffff]/60">Access your Remote Ghar AI account, projects, and certificates.</p>

            <form method="POST" action="{{ route('login.post') }}" class="mt-7 space-y-4 text-xs sm:text-sm">
                @csrf
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="you@example.com"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#ffffff]/70 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-4 py-3 text-white focus:border-[#0ea5e9] focus:outline-none">
                </div>
                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-[#ffffff]/70">
                        <input type="checkbox" name="remember" class="rounded bg-[#0b1f3a] border-white/25">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ route('register') }}" class="font-mono text-[#0ea5e9] hover:underline">New user? Register →</a>
                </div>
                <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                    Login →
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
