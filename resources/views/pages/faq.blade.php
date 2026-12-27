@extends('layouts.app')

@section('title', 'FAQ — Remote Ghar AI')

@section('content')
<section class="pt-28 sm:pt-36 pb-12 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1040px] mx-auto">
        <p class="rg-eyebrow mb-3">[ FREQUENTLY ASKED QUESTIONS ]</p>
        <h1 class="rg-display-l text-white">
            Questions &amp; <span class="text-[#0ea5e9]">Answers.</span>
        </h1>
        <p class="mt-4 text-sm text-white/75 max-w-2xl">
            Everything you need to know about joining Remote Ghar AI projects, certification, and Bank-to-Bank &amp; UPI payouts.
        </p>
    </div>
</section>

<section class="py-12 px-4 sm:px-6 max-w-[1040px] mx-auto">
    <div class="rg-flow-line w-full mb-8 opacity-70"></div>
    <div class="space-y-4">
        @php
            $faqs = [
                [
                    'q' => 'How do I join a live AI training or data collection project?',
                    'a' => 'Browse our Projects page, click Apply This Project, and join the project group link. You can also register an account to track tasks, submissions, and payouts inside your dashboard.'
                ],
                [
                    'q' => 'How and when are project payments made?',
                    'a' => 'Every project payment is processed transparently via Bank-to-Bank (IMPS/NEFT) or UPI directly to the UPI ID saved in your profile once your submitted tasks pass our 4-Layer QA review.'
                ],
                [
                    'q' => 'How do I get my official Remote Ghar AI Certificate?',
                    'a' => 'Visit the Get Certificate page, submit your application with your language/skill track, and once Admin approves your verification, your unique REMOTEGHARAI certificate is available for download and emailed to you.'
                ],
                [
                    'q' => 'Can vendors or regional teams apply together?',
                    'a' => 'Yes! Use the Apply as Vendor page to onboard a 10 to 500+ contributor team with dedicated project coordination and direct payouts.'
                ],
                [
                    'q' => 'How can I contact the Remote Ghar AI team?',
                    'a' => 'You can use Live Chat with Team anytime, submit an inquiry on Contact Us to receive a tracked Ticket ID, or connect via WhatsApp and Email.'
                ],
            ];
        @endphp
        @foreach($faqs as $idx => $item)
            <div class="rounded-2xl border border-white/15 bg-[#102a43]/90 p-6 hover:border-[#0ea5e9]/60 transition-colors">
                <div class="flex items-start gap-4">
                    <span class="font-mono text-xs font-bold text-[#0ea5e9] bg-[#0ea5e9]/15 border border-[#0ea5e9]/30 px-2.5 py-1 rounded-full shrink-0">
                        0{{ $idx + 1 }}
                    </span>
                    <div>
                        <h2 class="font-mono font-bold text-base sm:text-lg text-white">{{ $item['q'] }}</h2>
                        <p class="mt-2 text-xs sm:text-sm text-white/75 leading-relaxed">{{ $item['a'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
