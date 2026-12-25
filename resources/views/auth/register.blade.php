@extends('layouts.app')

@section('title', 'Register — Remote Ghar AI')

@section('content')
<section class="pt-28 sm:pt-36 pb-20 px-4 sm:px-6 max-w-lg mx-auto">
    <div class="rounded-3xl border border-white/15 bg-[#13132b] p-6 sm:p-10">
        <p class="rg-eyebrow mb-2">[ CREATE ACCOUNT ]</p>
        <h1 class="rg-display-m text-white">Join Remote Ghar AI</h1>
        <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/65">
            Register with just your Name, Email, and Password. Every project payment is via Bank-to-Bank &amp; UPI.
        </p>

        <form method="POST" action="{{ route('register.post') }}" class="mt-7 space-y-4 text-xs sm:text-sm">
            @csrf
            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Enter your name"
                       class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                       class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Password (any password, e.g. 1234567) *</label>
                <input type="password" name="password" required placeholder="Enter password"
                       class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
            </div>

            <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-white">
                Create Account →
            </button>

            <p class="text-center text-xs text-[#f5f3ef]/60 pt-2">
                Already registered? <a href="{{ route('login') }}" class="text-[#fe5015] hover:underline">Login here</a>
            </p>
        </form>
    </div>
</section>
@endsection
