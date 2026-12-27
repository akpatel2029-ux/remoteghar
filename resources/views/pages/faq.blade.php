@extends('layouts.app')

@section('title', 'FAQ — RemoteGhar AI')

@section('content')
<section class="pt-28 sm:pt-36 pb-12 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1040px] mx-auto">
        <p class="rg-eyebrow mb-3">[ FREQUENTLY ASKED QUESTIONS ]</p>
        <h1 class="rg-display-l text-white">
            Questions, <span class="text-[#0ea5e9]">answered.</span>
        </h1>
        <p class="mt-4 text-sm text-white/75 max-w-2xl">
            Everything you need to know before you join RemoteGhar AI projects, certification, and Bank-to-Bank &amp; UPI payouts.
        </p>
    </div>
</section>

<section class="py-12 px-4 sm:px-6 max-w-[1040px] mx-auto">
    <div class="rg-flow-line w-full mb-8 opacity-70"></div>
    <div class="space-y-4">
        @php
            $faqs = [
                [
                    'q' => 'Is it free to join?',
                    'a' => 'Yes. Creating a candidate account costs nothing.'
                ],
                [
                    'q' => 'What do I need to get started?',
                    'a' => 'Usually just a smartphone, a quiet space and fluency in at least one language. Some projects need an iPhone or a laptop.'
                ],
                [
                    'q' => 'How much can I earn?',
                    'a' => 'Each project shows its pay rate before you apply. Some rates are announced when the project opens.'
                ],
                [
                    'q' => 'Can I work part-time?',
                    'a' => 'Yes. Most projects let you work whenever you like until the target is filled.'
                ],
                [
                    'q' => 'Which languages are supported?',
                    'a' => '22+ Indian languages plus global ones like English and Hebrew, depending on the project.'
                ],
                [
                    'q' => 'How is my work checked?',
                    'a' => 'Every submission goes through quality review. Clear feedback helps you improve and qualify for more projects.'
                ],
                [
                    'q' => 'How and when are project payments made?',
                    'a' => 'Every project payment is processed transparently via Bank-to-Bank (IMPS/NEFT) or UPI directly to the UPI ID saved in your profile or Payment Department form once your submitted tasks pass QA review.'
                ],
                [
                    'q' => 'Can vendors or regional teams apply together?',
                    'a' => 'Yes! Use the Vendor Portal to onboard a 10 to 500+ contributor team with dedicated project coordination and direct payouts.'
                ],
            ];
        @endphp
        @foreach($faqs as $idx => $item)
            <div class="rounded-2xl border border-white/15 bg-[#102a43]/90 p-6 hover:border-[#0ea5e9]/60 transition-colors">
                <div class="flex items-start gap-4">
                    <span class="font-mono text-xs font-bold text-[#0ea5e9] bg-[#0ea5e9]/15 border border-[#0ea5e9]/30 px-2.5 py-1 rounded-full shrink-0">
                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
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
