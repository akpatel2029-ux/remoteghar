@extends('layouts.app')

@section('title', 'Live Chat with Team — Remote Ghar AI')

@section('content')
@php
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="pt-32 pb-10 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="rg-eyebrow mb-3">[ LIVE CHAT WITH TEAM ]</p>
            <h1 class="rg-display-l text-[#f5f3ef]">Ask Your <span class="text-[#fe5015]">Query Live.</span></h1>
            <p class="mt-3 text-sm text-[#f5f3ef]/75 max-w-2xl">
                Send your question directly to the Remote Ghar AI team. Admin replies appear live right here in the chat feed.
            </p>
        </div>
        <a href="https://wa.me/{{ $waPrefix }}" target="_blank" rel="noopener"
           class="rg-pill-btn px-5 py-2.5 text-xs bg-emerald-600 hover:bg-emerald-500 text-white self-start md:self-auto">
            WhatsApp Team →
        </a>
    </div>
</section>

<section class="py-10 px-4 sm:px-6 max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    {{-- Live Chat Feed --}}
    <div class="lg:col-span-7 rounded-2xl border border-white/15 bg-[#13132b] p-6">
        <div class="flex items-center justify-between pb-4 border-b border-white/10 mb-4">
            <div class="flex items-center gap-2 font-mono text-xs text-white">
                <span class="w-2 h-2 rounded-full bg-emerald-400 rg-live-dot"></span>
                <span>TEAM CHAT DESK</span>
            </div>
            <button type="button" onclick="refreshLiveChat()" class="font-mono text-[11px] text-[#fe5015] hover:underline">Refresh</button>
        </div>

        <div id="rgLiveChatFeed" class="space-y-3 max-h-[420px] overflow-y-auto pr-1">
            @forelse($messages as $msg)
                <div class="rounded-xl bg-[#0f0f24]/90 border border-white/10 p-4 text-xs">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <strong class="text-white">{{ $msg->name }}</strong>
                        <span class="font-mono text-[10px] text-[#f5f3ef]/45">{{ optional($msg->created_at)->format('d M, H:i') }}</span>
                    </div>
                    <p class="text-[#f5f3ef]/85">{{ $msg->question }}</p>
                    @if($msg->admin_answer)
                        <div class="mt-2.5 pl-3 border-l-2 border-[#fe5015] text-emerald-300">
                            <span class="font-mono text-[10px] uppercase text-[#fe5015] block">Remote Ghar AI Team:</span>
                            {{ $msg->admin_answer }}
                        </div>
                    @else
                        <div class="mt-1.5 font-mono text-[10px] text-amber-300/80">Waiting for team reply...</div>
                    @endif
                </div>
            @empty
                <div class="text-center py-8 text-xs text-[#f5f3ef]/50">
                    No chat messages yet. Ask your first question using the form!
                </div>
            @endforelse
        </div>
    </div>

    {{-- Send Message Form --}}
    <div class="lg:col-span-5 rounded-2xl border border-white/15 bg-[#13132b] p-6">
        <h2 class="font-mono font-bold text-lg text-white mb-2">Send a Message</h2>
        <p class="text-xs text-[#f5f3ef]/60 mb-5">Our team will reply here and can also reach you on WhatsApp/Email.</p>

        <form id="rgLiveChatForm" method="POST" action="{{ route('live-chat.store') }}" class="space-y-4 text-xs sm:text-sm">
            @csrf
            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Your Name *</label>
                <input type="text" name="name" id="chatName" required placeholder="Enter your name"
                       class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
            </div>
            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">WhatsApp or Email *</label>
                <input type="text" name="contact" id="chatContact" required placeholder="WhatsApp number or email"
                       class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
            </div>
            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Your Query / Message *</label>
                <textarea name="question" id="chatQuestion" rows="3" required minlength="2" placeholder="Ask about projects, certificate, vendor..."
                          class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none"></textarea>
            </div>
            <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-white">
                Send to Team →
            </button>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    async function refreshLiveChat() {
        try {
            const res = await fetch(`{{ route('live-chat.messages') }}`);
            const data = await res.json();
            const feed = document.getElementById('rgLiveChatFeed');
            if (!feed || !Array.isArray(data.messages)) return;
            if (data.messages.length === 0) {
                feed.innerHTML = '<div class="text-center py-8 text-xs text-[#f5f3ef]/50">No chat messages yet. Ask your first question using the form!</div>';
                return;
            }
            feed.innerHTML = data.messages.map(m => `
                <div class="rounded-xl bg-[#0f0f24]/90 border border-white/10 p-4 text-xs">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <strong class="text-white">${m.name}</strong>
                        <span class="font-mono text-[10px] text-[#f5f3ef]/45">${m.time || ''}</span>
                    </div>
                    <p class="text-[#f5f3ef]/85">${m.question}</p>
                    ${m.admin_answer
                        ? `<div class="mt-2.5 pl-3 border-l-2 border-[#fe5015] text-emerald-300"><span class="font-mono text-[10px] uppercase text-[#fe5015] block">Remote Ghar AI Team:</span>${m.admin_answer}</div>`
                        : `<div class="mt-1.5 font-mono text-[10px] text-amber-300/80">Waiting for team reply...</div>`
                    }
                </div>
            `).join('');
            feed.scrollTop = feed.scrollHeight;
        } catch (e) {}
    }

    document.getElementById('rgLiveChatForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const name = document.getElementById('chatName').value.trim();
        const contact = document.getElementById('chatContact').value.trim();
        const question = document.getElementById('chatQuestion').value.trim();
        if (!name || !contact || question.length < 2) return;

        try {
            const res = await fetch(`{{ route('live-chat.store') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ name, contact, question })
            });
            const data = await res.json();
            if (data.ok) {
                document.getElementById('chatQuestion').value = '';
                await refreshLiveChat();
            }
        } catch (err) {}
    });

    setInterval(refreshLiveChat, 12000);
</script>
@endpush
