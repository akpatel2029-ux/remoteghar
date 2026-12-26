@extends('layouts.app')

@section('title', 'Live Chat with Team — Remote Ghar AI')

@section('content')
@php
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
@endphp

<section class="pt-28 sm:pt-32 pb-16 px-4 sm:px-6 max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <p class="rg-eyebrow mb-1">[ 💬 LIVE CHAT WITH TEAM ]</p>
            <h1 class="font-mono font-bold text-2xl sm:text-3xl text-white">Remote Ghar AI Team Chat</h1>
        </div>
        <a href="https://wa.me/{{ $waPrefix }}" target="_blank" rel="noopener"
           class="rg-pill-btn px-4 py-2 text-xs bg-emerald-600 hover:bg-emerald-500 text-white self-start sm:self-auto">
            WhatsApp Team →
        </a>
    </div>

    {{-- Messenger / Chatting View --}}
    <div class="rounded-3xl border border-white/15 bg-[#13132b] overflow-hidden shadow-2xl flex flex-col h-[560px]">
        {{-- Chat Header --}}
        <div class="px-5 py-3.5 bg-[#111129] border-b border-white/10 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 rg-live-dot"></span>
                <div>
                    <div class="font-mono text-xs font-bold text-white">Remote Ghar AI Support Desk</div>
                    <div class="text-[11px] text-[#f5f3ef]/55">Ask any query — team replies appear here</div>
                </div>
            </div>
            <button type="button" onclick="refreshLiveChat()" class="font-mono text-[11px] text-[#fe5015] hover:underline">Refresh</button>
        </div>

        {{-- Chat Messages Area --}}
        <div id="rgLiveChatFeed" class="flex-1 overflow-y-auto p-5 space-y-4 bg-[#0f0f24]/60">
            @forelse($messages as $msg)
                {{-- User Bubble (Right) --}}
                <div class="flex justify-end">
                    <div class="max-w-[80%] rounded-2xl rounded-br-sm bg-[#fe5015] text-white px-4 py-2.5 text-xs sm:text-sm shadow">
                        <div class="font-mono text-[10px] opacity-90 mb-0.5">{{ $msg->name }} @if($msg->ticket_id)· {{ $msg->ticket_id }}@endif · {{ optional($msg->created_at)->format('H:i') }}</div>
                        <div>{{ $msg->question }}</div>
                    </div>
                </div>
                {{-- Team Reply Bubble (Left) --}}
                @if($msg->admin_answer)
                    <div class="flex justify-start">
                        <div class="max-w-[80%] rounded-2xl rounded-bl-sm bg-[#1c1c3f] border border-white/15 text-[#f5f3ef] px-4 py-2.5 text-xs sm:text-sm shadow">
                            <div class="font-mono text-[10px] text-[#fe5015] font-bold mb-0.5">Remote Ghar AI Team</div>
                            <div>{{ $msg->admin_answer }}</div>
                        </div>
                    </div>
                @endif
            @empty
                <div class="text-center py-16 text-xs text-[#f5f3ef]/50">
                    💬 Start chatting! Type your name, contact, and message below.
                </div>
            @endforelse
        </div>

        {{-- Bottom Chat Input Bar --}}
        <form id="rgLiveChatForm" method="POST" action="{{ route('live-chat.store') }}" class="p-3.5 sm:p-4 bg-[#111129] border-t border-white/10 space-y-2.5">
            @csrf
            <div class="grid grid-cols-2 gap-2">
                <input type="text" name="name" id="chatName" required placeholder="Your Name *"
                       class="rounded-xl bg-[#0f0f24] border border-white/15 px-3 py-2 text-xs text-white focus:border-[#fe5015] focus:outline-none">
                <input type="text" name="contact" id="chatContact" required placeholder="WhatsApp / Email *"
                       class="rounded-xl bg-[#0f0f24] border border-white/15 px-3 py-2 text-xs text-white focus:border-[#fe5015] focus:outline-none">
            </div>
            <div class="flex gap-2">
                <input type="text" name="question" id="chatQuestion" required minlength="2" placeholder="Type your message..."
                       class="flex-1 rounded-full bg-[#0f0f24] border border-white/20 px-4 py-2.5 text-xs sm:text-sm text-white focus:border-[#fe5015] focus:outline-none">
                <button type="submit" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-white shrink-0">
                    Send ➤
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const chatNameInput = document.getElementById('chatName');
    const chatContactInput = document.getElementById('chatContact');
    if (chatNameInput && localStorage.getItem('rg_chat_name')) {
        chatNameInput.value = localStorage.getItem('rg_chat_name');
    }
    if (chatContactInput && localStorage.getItem('rg_chat_contact')) {
        chatContactInput.value = localStorage.getItem('rg_chat_contact');
    }

    async function refreshLiveChat() {
        try {
            const res = await fetch(`{{ route('live-chat.messages') }}`);
            const data = await res.json();
            const feed = document.getElementById('rgLiveChatFeed');
            if (!feed || !Array.isArray(data.messages)) return;
            if (data.messages.length === 0) {
                feed.innerHTML = '<div class="text-center py-16 text-xs text-[#f5f3ef]/50">💬 Start chatting! Type your name, contact, and message below.</div>';
                return;
            }
            feed.innerHTML = data.messages.map(m => `
                <div class="flex justify-end">
                    <div class="max-w-[80%] rounded-2xl rounded-br-sm bg-[#fe5015] text-white px-4 py-2.5 text-xs sm:text-sm shadow">
                        <div class="font-mono text-[10px] opacity-90 mb-0.5">${m.name}${m.ticket_id ? ' · ' + m.ticket_id : ''} · ${m.time || ''}</div>
                        <div>${m.question}</div>
                    </div>
                </div>
                ${m.admin_answer ? `
                    <div class="flex justify-start">
                        <div class="max-w-[80%] rounded-2xl rounded-bl-sm bg-[#1c1c3f] border border-white/15 text-[#f5f3ef] px-4 py-2.5 text-xs sm:text-sm shadow">
                            <div class="font-mono text-[10px] text-[#fe5015] font-bold mb-0.5">Remote Ghar AI Team</div>
                            <div>${m.admin_answer}</div>
                        </div>
                    </div>
                ` : ''}
            `).join('');
            feed.scrollTop = feed.scrollHeight;
        } catch (e) {}
    }

    document.getElementById('rgLiveChatForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const name = chatNameInput.value.trim();
        const contact = chatContactInput.value.trim();
        const question = document.getElementById('chatQuestion').value.trim();
        if (!name || !contact || question.length < 2) return;

        localStorage.setItem('rg_chat_name', name);
        localStorage.setItem('rg_chat_contact', contact);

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

    const feedEl = document.getElementById('rgLiveChatFeed');
    if (feedEl) feedEl.scrollTop = feedEl.scrollHeight;
    setInterval(refreshLiveChat, 10000);
</script>
@endpush
