@extends('layouts.app')

@section('title', 'Vendor Panel — Remote Ghar AI')

@section('content')
<section class="pt-28 pb-16 px-4 sm:px-6 max-w-[1280px] mx-auto space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-white/10 pb-6">
        <div>
            <p class="rg-eyebrow mb-1">[ APPROVED VENDOR WORKSPACE ]</p>
            <h1 class="rg-display-m text-white">Vendor Panel · <span class="text-[#0ea5e9]">{{ $user->name }}</span></h1>
            <p class="mt-1 text-xs text-white/70">
                Status: <strong class="text-emerald-300 uppercase">{{ $application->status ?? 'approved' }}</strong>
                @if($application && $application->team_size) · Team Size: <strong class="text-white">{{ $application->team_size }}</strong>@endif
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('payment-details.form') }}" class="rg-pill-btn px-4 py-2 text-xs bg-[#0ea5e9] hover:bg-[#0284c7] text-white">
                Submit Payment Details →
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs border border-white/20 text-white hover:border-[#0ea5e9]">Logout</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 space-y-6">
            @if($application && $application->assignedProject)
                <div class="rounded-3xl border-2 border-[#0ea5e9] bg-[#102a43] p-6 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-mono text-[10px] uppercase">Assigned by Admin</span>
                        <span class="font-mono text-xs text-[#38bdf8]">₹{{ number_format($application->assignedProject->task_rate ?? 50, 0) }}/task</span>
                    </div>
                    <h2 class="font-mono font-bold text-xl text-white">{{ $application->assignedProject->title }}</h2>
                    <p class="text-xs sm:text-sm text-white/80">{{ $application->assignedProject->description }}</p>
                    @if($application->assignedProject->whatsapp_group_link)
                        <a href="{{ $application->assignedProject->whatsapp_group_link }}" target="_blank" rel="noopener"
                           class="inline-flex rg-pill-btn px-5 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white">
                            Join Project Group ↗
                        </a>
                    @endif
                </div>
            @endif

            @if($application && $application->admin_note)
                <div class="rounded-2xl border border-amber-400/40 bg-[#102a43] p-5 text-xs sm:text-sm">
                    <div class="font-mono text-[10px] uppercase text-amber-300 mb-1">Admin Note</div>
                    <p class="text-white/90">{{ $application->admin_note }}</p>
                </div>
            @endif

            <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6 space-y-4">
                <h2 class="font-mono font-bold text-lg text-white">Live Projects Available for Vendor Teams</h2>
                <div class="space-y-3">
                    @foreach($projects as $proj)
                        <div class="rounded-2xl bg-[#0b1f3a] border border-white/10 p-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="font-mono font-bold text-sm text-white">{{ $proj->title }}</div>
                                <div class="text-xs text-white/65">{{ $proj->language }} · ₹{{ number_format($proj->task_rate ?? 50, 0) }}/task</div>
                            </div>
                            <a href="{{ route('projects.show', $proj) }}" class="rg-pill-btn px-4 py-1.5 text-xs border border-[#0ea5e9] text-[#38bdf8] hover:bg-[#0ea5e9] hover:text-white">
                                View Details →
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Manage Vendor Profile &amp; UPI</h2>
                <form method="POST" action="{{ route('vendor.profile.update') }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="text" name="name" value="{{ $user->name }}" required placeholder="Vendor / Agency Name" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="text" name="phone" value="{{ $user->phone }}" placeholder="WhatsApp Number" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="text" name="team_size" value="{{ $application->team_size ?? '' }}" placeholder="Team Size" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="text" name="skills" value="{{ $user->skills }}" placeholder="Languages / Skills" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="text" name="upi_id" value="{{ $user->upi_id ?? ($application->upi_id ?? '') }}" placeholder="Vendor UPI ID" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs bg-[#0ea5e9] text-white">Save Vendor Profile</button>
                </form>
            </div>

            <div class="rounded-3xl border border-white/15 bg-[#102a43] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Manage Account · Change Password</h2>
                <form method="POST" action="{{ route('vendor.password.update') }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="password" name="current_password" required placeholder="Current Password *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="password" name="new_password" required placeholder="New Password *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <input type="password" name="new_password_confirmation" required placeholder="Confirm New Password *" class="w-full rounded-xl bg-[#0b1f3a] border border-white/20 px-3 py-2.5 text-white">
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs border border-white/25 text-white hover:border-[#0ea5e9]">Update Password →</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
