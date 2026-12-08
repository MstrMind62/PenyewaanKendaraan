<style>
    .ai-assistant-toggle {
        position: fixed;
        right: 230px;
        bottom: 22px;
        z-index: 1000;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 0;
        border-radius: 999px;
        padding: 13px 18px;
        background: linear-gradient(135deg, #F7A04A, #F5817A 55%, #EE6A93);
        color: #fff;
        font: inherit;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 8px 22px rgba(238, 106, 147, .32);
        transition: transform .2s, box-shadow .2s;
    }

    .ai-assistant-toggle:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(238, 106, 147, .42);
    }

    .ai-assistant-panel {
        position: fixed;
        right: 22px;
        bottom: 78px;
        z-index: 1000;
        display: none;
        flex-direction: column;
        width: min(380px, calc(100vw - 28px));
        max-height: min(540px, calc(100vh - 190px));
        overflow: hidden;
        border: 1px solid #F1E4DE;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 18px 44px rgba(32, 42, 53, .18);
    }

    .ai-assistant-panel.open {
        display: flex;
        animation: ai-pop .22s cubic-bezier(.2, .8, .2, 1) both;
    }

    @keyframes ai-pop {
        from { opacity: 0; transform: translateY(10px) scale(.97); }
        to { opacity: 1; transform: none; }
    }

    @media (max-width: 700px) {
        .ai-assistant-toggle { right: 16px; bottom: 102px; }
        .ai-assistant-panel { right: 16px; bottom: 158px; }
    }

    .ai-assistant-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 14px 16px;
        background: linear-gradient(135deg, #FFF0DF, #FFDCE6);
        border-bottom: 1px solid #F5E2D8;
    }

    .ai-head-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ai-head-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #F7A04A, #EE6A93);
        color: #fff;
        font-size: 16px;
        flex-shrink: 0;
    }

    .ai-head-title {
        color: #202A35;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.2;
    }

    .ai-head-sub {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #6B7280;
        font-size: 11px;
        font-weight: 600;
        margin-top: 2px;
    }

    .ai-online-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #16A34A;
    }

    .ai-head-actions {
        display: flex;
        gap: 6px;
    }

    .ai-head-btn {
        width: 28px;
        height: 28px;
        border: 0;
        border-radius: 8px;
        background: rgba(255, 255, 255, .75);
        color: #4B5563;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background .15s, color .15s;
    }

    .ai-head-btn:hover {
        background: #fff;
        color: #D97706;
    }

    .ai-assistant-messages {
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex: 1;
        min-height: 200px;
        max-height: 320px;
        overflow-y: auto;
        padding: 14px;
        font-size: 13px;
        background: #FFFCFA;
    }

    .ai-message {
        max-width: 88%;
        padding: 10px 13px;
        border-radius: 14px;
        line-height: 1.5;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .ai-message.bot {
        align-self: flex-start;
        background: #FFF4EC;
        border: 1px solid #FDE4D2;
        color: #202A35;
        border-bottom-left-radius: 4px;
    }

    .ai-message.user {
        align-self: flex-end;
        background: linear-gradient(135deg, #F28C28, #EE6A93);
        color: #fff;
        border-bottom-right-radius: 4px;
    }

    .ai-action-row {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 2px;
    }

    .ai-action-link {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 11px;
        border-radius: 9px;
        background: linear-gradient(135deg, #FFF0DF, #FFDCE6);
        color: #D97706;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: background .2s, color .2s, transform .15s;
    }

    .ai-action-link:hover {
        background: linear-gradient(135deg, #F7A04A, #EE6A93);
        color: #fff;
        transform: translateY(-1px);
    }

    .ai-suggestions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 8px 12px 10px;
        background: #fff;
        border-top: 1px solid #F5ECE7;
    }

    .ai-chip {
        border: 1px solid #F3D5C0;
        border-radius: 999px;
        padding: 5px 10px;
        background: #FFF9F5;
        color: #D97706;
        font: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background .15s, color .15s, border-color .15s;
    }

    .ai-chip:hover {
        background: #F28C28;
        border-color: #F28C28;
        color: #fff;
    }

    .ai-typing {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 2px;
    }

    .ai-typing span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #F28C28;
        animation: ai-bounce 1.2s infinite ease-in-out;
    }

    .ai-typing span:nth-child(2) { animation-delay: .15s; }
    .ai-typing span:nth-child(3) { animation-delay: .3s; }

    @keyframes ai-bounce {
        0%, 80%, 100% { transform: scale(.6); opacity: .4; }
        40% { transform: scale(1); opacity: 1; }
    }

    .ai-assistant-form {
        display: flex;
        gap: 7px;
        padding: 10px 12px;
        border-top: 1px solid #F1E4DE;
        background: #fff;
    }

    .ai-assistant-form input {
        min-width: 0;
        flex: 1;
        padding: 10px 12px;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        font: inherit;
        font-size: 13px;
        outline: 0;
    }

    .ai-assistant-form input:focus {
        border-color: #F28C28;
        box-shadow: 0 0 0 3px rgba(242, 140, 40, .12);
    }

    .ai-assistant-form button {
        border: 0;
        border-radius: 10px;
        padding: 0 15px;
        background: linear-gradient(135deg, #F7A04A, #EE6A93);
        color: #fff;
        font: inherit;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
    }

    .ai-assistant-form button:disabled {
        opacity: .55;
        cursor: not-allowed;
    }
</style>

<button type="button" class="ai-assistant-toggle" id="aiAssistantToggle">💬 Tanya AI</button>

<div class="ai-assistant-panel" id="aiAssistantPanel" aria-label="AI Assistant">
    <div class="ai-assistant-head">
        <div class="ai-head-info">
            <div class="ai-head-avatar">🚘</div>
            <div>
                <div class="ai-head-title">Asisten DriveEase</div>
                <div class="ai-head-sub">
                    <span class="ai-online-dot"></span> Online · Siap membantu
                </div>
            </div>
        </div>
        <div class="ai-head-actions">
            <button type="button" class="ai-head-btn" id="aiAssistantReset" title="Mulai ulang chat">↻</button>
            <button type="button" class="ai-head-btn" id="aiAssistantClose" title="Tutup">✕</button>
        </div>
    </div>

    <div class="ai-assistant-messages" id="aiAssistantMessages">
        <div class="ai-message bot">Halo! Saya asisten rental DriveEase. Mau cari kendaraan apa hari ini? Kamu bisa tanya harga, rekomendasi mobil, kapasitas, atau syarat sewa.</div>
    </div>

    <div class="ai-suggestions" id="aiAssistantSuggestions"></div>

    <form class="ai-assistant-form" id="aiAssistantForm">
        @csrf
        <input id="aiAssistantInput" maxlength="1000" placeholder="Tulis pertanyaan..." autocomplete="off" required>
        <button type="submit" id="aiAssistantSend">Kirim</button>
    </form>
</div>

<script>
(function () {
    var toggle = document.getElementById('aiAssistantToggle');
    var panel = document.getElementById('aiAssistantPanel');
    var closeBtn = document.getElementById('aiAssistantClose');
    var resetBtn = document.getElementById('aiAssistantReset');
    var form = document.getElementById('aiAssistantForm');
    var input = document.getElementById('aiAssistantInput');
    var sendBtn = document.getElementById('aiAssistantSend');
    var messages = document.getElementById('aiAssistantMessages');
    var suggestionsBox = document.getElementById('aiAssistantSuggestions');
    if (!toggle || !panel || !form) return;

    var chatHistory = [];
    var initialSuggestions = [
        'Rekomendasi mobil keluarga',
        'Kendaraan paling murah',
        'Bisa sewa pakai supir?',
        'Lokasi & jam buka'
    ];

    function renderSuggestions(items) {
        if (!suggestionsBox) return;
        suggestionsBox.innerHTML = '';
        (items || []).forEach(function (label) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ai-chip';
            btn.textContent = label;
            btn.addEventListener('click', function () {
                sendMessage(label);
            });
            suggestionsBox.appendChild(btn);
        });
    }

    function appendActions(actions) {
        if (!actions || !actions.length) return;
        var row = document.createElement('div');
        row.className = 'ai-action-row';
        actions.forEach(function (act) {
            var a = document.createElement('a');
            a.className = 'ai-action-link';
            a.href = act.url;
            a.textContent = act.label + ' →';
            row.appendChild(a);
        });
        messages.appendChild(row);
    }

    async function sendMessage(rawText) {
        var text = (rawText || '').trim();
        if (!text || input.disabled) return;

        var userBubble = document.createElement('div');
        userBubble.className = 'ai-message user';
        userBubble.textContent = text;
        messages.appendChild(userBubble);

        input.value = '';
        input.disabled = true;
        if (sendBtn) sendBtn.disabled = true;

        var loading = document.createElement('div');
        loading.className = 'ai-message bot';
        loading.innerHTML = '<div class="ai-typing" aria-label="Sedang mengetik"><span></span><span></span><span></span></div>';
        messages.appendChild(loading);
        messages.scrollTop = messages.scrollHeight;

        try {
            var response = await fetch('{{ route('ai.chat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    message: text,
                    history: chatHistory.slice(-8)
                })
            });

            var data = await response.json();
            var replyText = data.reply || 'Maaf, jawaban belum tersedia.';
            loading.textContent = replyText;

            chatHistory.push({ role: 'user', text: text });
            chatHistory.push({ role: 'model', text: replyText });

            appendActions(data.actions);
            renderSuggestions(data.suggestions && data.suggestions.length ? data.suggestions : initialSuggestions);
        } catch (error) {
            loading.textContent = 'AI Assistant tidak dapat dihubungi. Silakan coba lagi.';
        }

        input.disabled = false;
        if (sendBtn) sendBtn.disabled = false;
        input.focus();
        messages.scrollTop = messages.scrollHeight;
    }

    toggle.addEventListener('click', function () {
        panel.classList.toggle('open');
        if (panel.classList.contains('open')) {
            setTimeout(function () { input.focus(); }, 60);
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            panel.classList.remove('open');
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            chatHistory = [];
            messages.innerHTML = '<div class="ai-message bot">Halo! Saya asisten rental DriveEase. Mau cari kendaraan apa hari ini? Kamu bisa tanya harga, rekomendasi mobil, kapasitas, atau syarat sewa.</div>';
            renderSuggestions(initialSuggestions);
            input.focus();
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        sendMessage(input.value);
    });

    renderSuggestions(initialSuggestions);
})();
</script>
