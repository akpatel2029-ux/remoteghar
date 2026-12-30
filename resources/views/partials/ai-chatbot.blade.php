{{-- Floating Remote Ghar AI Chatbot Widget --}}
<div id="rg-chatbot-root" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 font-sans">
    {{-- Toggle Button --}}
    <button type="button" id="rg-chatbot-toggle" onclick="toggleRgChatbot()"
            aria-label="Open Remote Ghar AI Assistant"
            class="flex items-center gap-2.5 rounded-full bg-[#0ea5e9] hover:bg-[#0284c7] text-white px-4 py-3 shadow-2xl shadow-[#0ea5e9]/35 border border-white/25 transition-transform hover:scale-105">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 rg-live-dot"></span>
        <span class="font-mono text-xs font-bold tracking-wide">AI Assistant</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-4 4v-4z"/>
        </svg>
    </button>

    {{-- Chat Window --}}
    <div id="rg-chatbot-window" class="hidden mt-3 w-[calc(100vw-2rem)] sm:w-[380px] max-h-[78vh] flex flex-col rounded-3xl border border-white/20 bg-[#0b1f3a]/95 backdrop-blur-xl shadow-2xl overflow-hidden">
        {{-- Header --}}
        <div class="px-4 py-3.5 bg-[#102a43] border-b border-white/10 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-[#0ea5e9]/20 border border-[#0ea5e9]/50 flex items-center justify-center font-mono text-xs font-bold text-[#38bdf8]">AI</div>
                <div>
                    <div class="font-mono text-xs font-bold text-white flex items-center gap-1.5">
                        Remote Ghar AI Bot
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    </div>
                    <div class="text-[10px] text-white/60">Projects · Certificates · Live Agent</div>
                </div>
            </div>
            <button type="button" onclick="toggleRgChatbot()" class="w-7 h-7 rounded-full hover:bg-white/10 text-white/70 hover:text-white flex items-center justify-center text-lg">&times;</button>
        </div>

        {{-- Quick Feature Chips --}}
        <div class="px-3 py-2 bg-[#0e2540] border-b border-white/10 flex flex-wrap gap-1.5 font-mono text-[10px]">
            <button type="button" onclick="sendChatbotQuick('Show live project details')" class="px-2.5 py-1 rounded-full bg-[#0ea5e9]/15 border border-[#0ea5e9]/40 text-[#7dd3fc] hover:bg-[#0ea5e9] hover:text-white transition-colors">🚀 Live Projects</button>
            <button type="button" onclick="sendChatbotQuick('How to get certificate')" class="px-2.5 py-1 rounded-full bg-white/10 border border-white/15 text-white/85 hover:border-[#0ea5e9] transition-colors">🎓 Get Certificate</button>
            <button type="button" onclick="sendChatbotQuick('Live chat with agent')" class="px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/35 text-emerald-300 hover:bg-emerald-600 hover:text-white transition-colors">💬 Live Agent</button>
            <button type="button" onclick="sendChatbotQuick('Vendor program & QR payouts')" class="px-2.5 py-1 rounded-full bg-white/10 border border-white/15 text-white/85 hover:border-[#0ea5e9] transition-colors">🤝 Vendor</button>
        </div>

        {{-- Messages --}}
        <div id="rg-chatbot-messages" class="flex-1 overflow-y-auto p-3.5 space-y-3 text-xs min-h-[240px] max-h-[360px]">
            <div class="rounded-2xl rounded-tl-sm bg-[#102a43] border border-white/10 p-3 text-white/90 space-y-2">
                <p>Namaste! Welcome to <strong>Remote Ghar AI</strong>. Ask me about live projects, getting your certificate, vendor onboarding, or connect with a live agent.</p>
                <div class="flex flex-wrap gap-1.5 pt-1">
                    <a href="{{ route('projects.index') }}" class="px-2.5 py-1 rounded-full bg-[#0ea5e9] text-white font-mono text-[10px]">Live Projects →</a>
                    <a href="{{ route('certification') }}" class="px-2.5 py-1 rounded-full border border-white/20 text-white font-mono text-[10px] hover:border-[#0ea5e9]">Get Certificate</a>
                    <a href="{{ route('live-chat') }}" class="px-2.5 py-1 rounded-full bg-emerald-600 text-white font-mono text-[10px]">Live Chat with Agent</a>
                </div>
            </div>
        </div>

        {{-- Input --}}
        <form onsubmit="submitRgChatbot(event)" class="p-2.5 bg-[#102a43] border-t border-white/10 flex items-center gap-2">
            <input type="text" id="rg-chatbot-input" placeholder="Ask about projects, certificate, agent..."
                   class="flex-1 rounded-full bg-[#0b1f3a] border border-white/20 px-3.5 py-2 text-xs text-white placeholder-white/45 focus:outline-none focus:border-[#0ea5e9]">
            <button type="submit" id="rg-chatbot-send"
                    class="rounded-full bg-[#0ea5e9] hover:bg-[#0284c7] text-white px-4 py-2 font-mono text-xs font-semibold">
                Send
            </button>
        </form>
    </div>
</div>

<script>
    function toggleRgChatbot() {
        const win = document.getElementById('rg-chatbot-window');
        const btn = document.getElementById('rg-chatbot-toggle');
        if (!win) return;
        const opening = win.classList.contains('hidden');
        win.classList.toggle('hidden');
        if (opening) {
            setTimeout(() => document.getElementById('rg-chatbot-input')?.focus(), 50);
        }
    }

    function sendChatbotQuick(text) {
        const input = document.getElementById('rg-chatbot-input');
        if (input) input.value = text;
        submitRgChatbot(new Event('submit'));
    }

    function formatBotReply(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML
            .replace(/\*\*(.+?)\*\*/g, '<strong class="text-white">$1</strong>')
            .replace(/`(.+?)`/g, '<code class="px-1 py-0.5 rounded bg-black/30 text-[#38bdf8]">$1</code>')
            .replace(/\n/g, '<br>');
    }

    async function submitRgChatbot(e) {
        e.preventDefault();
        const input = document.getElementById('rg-chatbot-input');
        const box = document.getElementById('rg-chatbot-messages');
        const sendBtn = document.getElementById('rg-chatbot-send');
        const msg = (input?.value || '').trim();
        if (!msg || !box) return;

        // Append user bubble
        const userEl = document.createElement('div');
        userEl.className = 'ml-8 rounded-2xl rounded-tr-sm bg-[#0ea5e9] text-white p-2.5 text-right';
        userEl.textContent = msg;
        box.appendChild(userEl);
        input.value = '';
        box.scrollTop = box.scrollHeight;

        if (sendBtn) sendBtn.disabled = true;

        try {
            const res = await fetch(`{{ route('api.chatbot') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ message: msg })
            });
            const data = await res.json();
            const botEl = document.createElement('div');
            botEl.className = 'mr-4 rounded-2xl rounded-tl-sm bg-[#102a43] border border-white/10 p-3 text-white/85 space-y-2';
            botEl.innerHTML = '<div>' + formatBotReply(data.reply || 'How can I help you?') + '</div>';

            if (Array.isArray(data.actions) && data.actions.length) {
                const actWrap = document.createElement('div');
                actWrap.className = 'flex flex-wrap gap-1.5 pt-1';
                data.actions.forEach(a => {
                    const link = document.createElement('a');
                    link.href = a.url;
                    link.textContent = a.label;
                    link.className = a.primary
                        ? 'px-2.5 py-1 rounded-full bg-[#0ea5e9] hover:bg-[#0284c7] text-white font-mono text-[10px]'
                        : 'px-2.5 py-1 rounded-full border border-white/20 text-white font-mono text-[10px] hover:border-[#0ea5e9]';
                    actWrap.appendChild(link);
                });
                botEl.appendChild(actWrap);
            }
            box.appendChild(botEl);
        } catch (err) {
            const errEl = document.createElement('div');
            errEl.className = 'mr-4 rounded-2xl bg-rose-500/20 border border-rose-400/30 p-2.5 text-rose-200';
            errEl.textContent = 'Connection issue. Please try Live Chat with Agent.';
            box.appendChild(errEl);
        } finally {
            if (sendBtn) sendBtn.disabled = false;
            box.scrollTop = box.scrollHeight;
        }
    }
</script>
