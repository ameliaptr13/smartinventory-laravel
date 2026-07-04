<!-- 
    SmartInventory AI Chatbot Component 
    Design: Premium, Unique, Proactive 
-->

<style>
    /* Animasi Robot Melayang & Melambai */
    @keyframes robot-float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-12px) rotate(4deg); }
    }

    /* Animasi Muncul Halus dari Samping */
    @keyframes slide-pop {
        from { opacity: 0; transform: translateX(40px) scale(0.8); }
        to { opacity: 1; transform: translateX(0) scale(1); }
    }

    /* Jendela Chat Transisi */
    #chatbot-window {
        transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform: translateY(40px) scale(0.8);
        opacity: 0;
        pointer-events: none;
        transform-origin: bottom right;
    }

    #chatbot-window.active {
        transform: translateY(0) scale(1);
        opacity: 1;
        pointer-events: auto;
    }

    /* Indikator Mengetik AI */
    .typing-dot {
        width: 7px; height: 7px; background-color: #6b0f1a; border-radius: 50%;
        animation: typing-bounce 1.4s infinite ease-in-out both; display: inline-block;
    }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typing-bounce { 
        0%, 80%, 100% { transform: scale(0.5); opacity: 0.4; } 
        40% { transform: scale(1.2); opacity: 1; } 
    }

    /* Custom Scrollbar */
    #chat-box::-webkit-scrollbar { width: 4px; }
    #chat-box::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

<!-- CONTAINER UTAMA -->
<div class="fixed bottom-6 right-6 lg:bottom-10 lg:right-10 z-[9999] flex flex-col items-end">
    
    <!-- GREETING BUBBLE (Robot Nyapa Otomatis) -->
    <div id="greeting-bubble" class="hidden bg-white border border-red-50 shadow-[0_10px_40px_rgba(0,0,0,0.1)] p-5 rounded-[2rem] rounded-br-none mb-5 max-w-[280px] relative pointer-events-auto border-l-4 border-l-[#6b0f1a]">
        <div class="flex items-start gap-4">
            <div class="bg-red-50 p-3 rounded-2xl text-[#6b0f1a] shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/></svg>
            </div>
            <div>
                <p class="text-[13px] font-extrabold text-gray-800 mb-1">Butuh Bantuan? 😊</p>
                <p class="text-[11px] text-gray-500 leading-relaxed font-medium">Saya asisten AI SmartInventory. Tanya apa saja di sini!</p>
            </div>
        </div>
        <button onclick="hideGreeting()" class="absolute -top-2 -left-2 bg-gray-100 hover:bg-red-900 hover:text-white text-gray-500 rounded-full h-7 w-7 flex items-center justify-center text-[11px] transition-all shadow-sm border-2 border-white">✕</button>
    </div>

    <!-- FLOATING ACTION BUTTON (TRIGGER) -->
    <button onclick="toggleChat()" id="chat-trigger" class="bg-gradient-to-br from-[#6b0f1a] to-[#4a0a12] text-white p-4 rounded-full shadow-[0_15px_35px_rgba(107,15,26,0.4)] flex items-center justify-center h-16 w-16 transition-all hover:scale-110 active:scale-90 border border-white/20 relative group">
        <!-- Robot Icon dengan Animasi Gerak -->
        <svg class="animate-[robot-float_3s_infinite_ease-in-out]" xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8.01" y2="16"/><line x1="16" y1="16" x2="16.01" y2="16"/>
        </svg>
        
        <!-- Online Indicator Glow -->
        <span class="absolute top-0 right-0 flex h-6 w-6">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-6 w-6 bg-green-500 border-2 border-white"></span>
        </span>
    </button>

    <!-- JENDELA CHAT (WINDOW) -->
    <div id="chatbot-window" class="fixed bottom-28 right-6 lg:right-10 w-[400px] max-w-[calc(100vw-2.5rem)] bg-white rounded-[2.8rem] shadow-[0_25px_80px_rgba(0,0,0,0.2)] overflow-hidden flex flex-col h-[620px] max-h-[85vh] border border-gray-100">
        
        <!-- Header Section -->
<div class="bg-gradient-to-r from-[#6b0f1a] to-[#4a0a12] p-6 flex justify-between items-center text-white shrink-0 relative overflow-hidden">
    
    <!-- FIX: Tambahkan pointer-events-none agar efek bulatan transparan tidak menghalangi klik -->
    <div class="absolute right-0 top-0 w-32 h-32 bg-white opacity-5 rounded-full -mr-12 -mt-12 pointer-events-none"></div>
    
    <div class="flex items-center gap-4 relative z-10">
        <div class="bg-white/15 backdrop-blur-md p-3 rounded-2xl border border-white/10 shadow-inner">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/></svg>
        </div>
        <div>
            <h3 class="font-bold text-[17px] tracking-tight">Smart AI Assistant</h3>
            <div class="flex items-center gap-2 mt-0.5">
                <span class="h-2 w-2 bg-green-400 rounded-full animate-pulse"></span>
                <span class="text-[10px] text-white/70 font-bold uppercase tracking-widest">Active Now</span>
            </div>
        </div>
    </div>
    
    <!-- FIX: Tambahkan relative z-50 agar tombol silang ini maju ke lapisan paling depan -->
    <button onclick="toggleChat()" class="relative z-50 p-2.5 hover:bg-white/10 rounded-2xl transition-colors cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
    </button>
</div>

        <!-- Chat Content Area -->
        <div id="chat-box" class="flex-1 p-6 overflow-y-auto bg-[#f8fafc] flex flex-col gap-6 text-[14.5px]">
            <!-- Bot Start Message -->
            <div class="flex gap-3 max-w-[92%]">
                <div class="bg-white text-[#6b0f1a] rounded-full h-8 w-8 flex-shrink-0 flex items-center justify-center mt-1 shadow-sm border border-gray-100 font-bold">🤖</div>
                <div class="bg-white border border-gray-100 p-4 rounded-[1.8rem] rounded-tl-none shadow-sm text-gray-700 leading-relaxed">
                    Halo! Saya asisten cerdas <strong>SmartInventory</strong>. 👋 Ada yang bisa saya bantu terkait peminjaman barang atau prosedur kampus hari ini?
                </div>
            </div>

            <!-- Quick Action Chips -->
            <div id="quick-chips" class="flex flex-wrap gap-2 pl-11">
                <button onclick="sendQuickMsg('Bagaimana cara meminjam barang?')" class="bg-white border border-gray-100 px-4 py-2.5 rounded-full text-[11px] font-bold text-[#6b0f1a] shadow-sm hover:bg-[#6b0f1a] hover:text-white transition-all transform active:scale-95 flex items-center gap-2">📦 Cara Pinjam</button>
                <button onclick="sendQuickMsg('Cek status peminjaman')" class="bg-white border border-gray-100 px-4 py-2.5 rounded-full text-[11px] font-bold text-[#6b0f1a] shadow-sm hover:bg-[#6b0f1a] hover:text-white transition-all transform active:scale-95 flex items-center gap-2">🔍 Cek Status</button>
            </div>
        </div>

        <!-- Message Input -->
        <div class="p-6 bg-white border-t border-gray-100">
            <div class="flex items-center gap-3 relative">
                <input type="text" id="chat-input" placeholder="Ketik pesan Anda..." autocomplete="off"
                       class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-6 py-4 text-sm focus:ring-4 focus:ring-[#6b0f1a]/10 focus:bg-white focus:outline-none transition-all placeholder-gray-400">
                
                <button onclick="sendMessage()" id="send-btn" class="bg-[#6b0f1a] hover:bg-[#4a0a12] text-white rounded-2xl h-[56px] w-[56px] flex items-center justify-center shadow-lg shadow-[#6b0f1a]/20 transition-all active:scale-90 flex-shrink-0 group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="ml-1 transition-transform group-hover:translate-x-1"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                </button>
            </div>
            <div class="mt-4 text-center">
                <p class="text-[10px] text-gray-400 font-bold tracking-widest uppercase">SmartInventory AI • UM BOGOR RAYA</p>
            </div>
        </div>
    </div>
</div>

<script>
    const chatWindow = document.getElementById('chatbot-window');
    const chatInput = document.getElementById('chat-input');
    const box = document.getElementById('chat-box');
    const trigger = document.getElementById('chat-trigger');
    const greeting = document.getElementById('greeting-bubble');
    let hasGreeted = false;

    // SCROLL DETECTOR (Trigger Unique)
    window.addEventListener('scroll', () => {
        // Jika scroll lebih dari 450px dan belum pernah nyapa
        if (window.scrollY > 450 && !hasGreeted && !chatWindow.classList.contains('active')) {
            greeting.style.display = 'block';
            greeting.style.animation = 'slide-pop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards';
            hasGreeted = true;

            // Sembunyi otomatis dalam 10 detik agar tidak ganggu
            setTimeout(() => { hideGreeting(); }, 10000);
        }
    });

    function hideGreeting() {
        if (greeting) {
            greeting.style.opacity = '0';
            setTimeout(() => { greeting.style.display = 'none'; }, 400);
        }
    }

    function toggleChat() {
        chatWindow.classList.toggle('active');
        if (chatWindow.classList.contains('active')) {
            hideGreeting();
            chatInput.focus();
            trigger.style.transform = 'scale(0.9) rotate(8deg)';
        } else {
            trigger.style.transform = 'scale(1) rotate(0)';
        }
    }

    function sendQuickMsg(text) {
        chatInput.value = text;
        const chips = document.getElementById('quick-chips');
        if(chips) chips.style.display = 'none';
        sendMessage();
    }

    async function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;

        // User Chat UI
        box.innerHTML += `
            <div class="flex gap-3 max-w-[88%] ml-auto flex-row-reverse opacity-0 translate-y-3 animate-[fadeInUp_0.4s_ease_forwards]">
                <div class="bg-gradient-to-br from-[#6b0f1a] to-[#4a0a12] text-white p-4 rounded-[1.6rem] rounded-tr-none shadow-md text-[14.5px] leading-relaxed break-words font-medium">
                    ${message}
                </div>
            </div>
        `;
        chatInput.value = '';
        box.scrollTop = box.scrollHeight;

        // AI Typing Indicator
        const loadingId = 'loading-' + Date.now();
        box.innerHTML += `
            <div id="${loadingId}" class="flex gap-3 max-w-[90%] opacity-0 translate-y-3 animate-[fadeInUp_0.4s_ease_forwards]">
                <div class="bg-white text-[#6b0f1a] rounded-full h-8 w-8 flex-shrink-0 flex items-center justify-center mt-1 shadow-sm border border-gray-100 font-bold">🤖</div>
                <div class="bg-white border border-gray-100 px-5 py-3 rounded-[1.8rem] rounded-tl-none shadow-sm flex items-center gap-1.5 h-[52px]">
                    <span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span>
                </div>
            </div>
        `;
        box.scrollTop = box.scrollHeight;

        try {
            // CSRF Security (Wajib di Laravel)
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            const response = await fetch('{{ route("chat.send") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();
            document.getElementById(loadingId).remove();
            
            // Format Response (Bolding **teks**)
            const formattedReply = data.reply.replace(/\*\*(.*?)\*\*/g, '<strong class="text-gray-900 font-bold">$1</strong>').replace(/\n/g, '<br>');

            box.innerHTML += `
                <div class="flex gap-3 max-w-[92%] opacity-0 translate-y-3 animate-[fadeInUp_0.4s_ease_forwards]">
                    <div class="bg-white text-[#6b0f1a] rounded-full h-8 w-8 flex-shrink-0 flex items-center justify-center mt-1 shadow-sm border border-gray-100 font-bold">🤖</div>
                    <div class="bg-white border border-gray-100 p-4 rounded-[1.8rem] rounded-tl-none shadow-sm text-gray-700 leading-relaxed break-words">
                        ${formattedReply}
                    </div>
                </div>
            `;
            box.scrollTop = box.scrollHeight;

        } catch (error) {
            if(document.getElementById(loadingId)) document.getElementById(loadingId).remove();
            box.innerHTML += `<div class="bg-red-50 text-red-700 p-4 rounded-3xl text-xs text-center border border-red-100">Maaf, terjadi gangguan pada server AI. Silakan coba lagi.</div>`;
        }
    }

    // Listener Key Enter
    chatInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') sendMessage(); });
</script>

<style>
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>