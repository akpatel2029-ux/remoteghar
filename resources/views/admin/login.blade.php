@extends('layouts.app')

@section('title', 'Admin Login — REMOTE GHAR AI LLP')

@section('content')
<section class="pt-32 pb-20 px-4 sm:px-6 max-w-md mx-auto">
    <div class="rounded-3xl border border-white/15 bg-[#13132b] p-8">
        <p class="rg-eyebrow mb-2">[ ADMIN CONSOLE ]</p>
        <h1 class="font-mono font-bold text-2xl text-white">Administrator Sign In</h1>
        <form method="POST" action="{{ route('admin.login') }}" class="mt-6 space-y-4 text-xs sm:text-sm">
            @csrf
            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Admin Email</label>
                <input type="email" name="email" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white">
            </div>
            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Password</label>
                <input type="password" name="password" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white">
            </div>
            <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#fe5015] text-white">Enter Admin Console →</button>
        </form>
    </div>
</section>
@endsection
