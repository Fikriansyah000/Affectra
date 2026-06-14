@extends('layouts.app')

@section('title', 'Affectra — Sesi Chat')
@section('meta_description', 'Sesi asesmen chatbot Affectra. Refleksikan pengalaman belajarmu bersama guru cerdas.')
@section('hide-bottom-nav', true)
@section('main-class', 'max-w-5xl mx-auto px-3 sm:px-4 md:px-6 py-3 md:py-8 flex flex-col h-[calc(100vh-64px)]')

@section('content')
<div x-data="chatSession()" @resend-message.window="resendMessage($event.detail.text, $event.detail.errorId)" class="flex flex-col h-full">

    {{-- Header Info & Stage Indicator (Toggleable) --}}
    <section x-show="showHeader" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="mb-3 md:mb-8">
        {{-- Session Info --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6 md:mb-10">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-on-surface mb-1">{{ $sessionAsesmen->mata_pelajaran }}</h1>
                <p class="text-on-surface-variant flex items-center gap-2">
                    <span class="px-2 py-0.5 bg-secondary-fixed text-on-secondary-fixed text-xs font-bold rounded uppercase tracking-wider">Topik</span>
                    {{ $sessionAsesmen->topik }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2 items-center justify-end">
                {{-- Timer --}}
                <div class="flex items-center gap-2 px-3 py-1.5 bg-surface-container-high rounded-full">
                    <span class="material-symbols-outlined text-primary scale-75">timer</span>
                    <span class="font-mono font-bold text-primary" :class="timerClass" x-text="formattedTime"></span>
                </div>
                <button @click="showHeader = false" class="px-3 py-2 text-sm font-bold text-primary hover:bg-primary-fixed-dim/20 rounded-xl transition-all" title="Sembunyikan header">
                    <span class="material-symbols-outlined text-lg">unfold_less</span>
                </button>
                <button @click="endSession()" class="px-3 sm:px-4 py-2 text-sm font-bold text-error/80 hover:bg-error-container/30 rounded-xl transition-all">
                    <span class="sm:hidden">Stop</span>
                    <span class="hidden sm:inline">Stop Session</span>
                </button>
            </div>
        </div>

        {{-- Stage Indicator --}}
        <x-stage-indicator :currentStage="$currentStage" alpineCurrentStage="currentStage" />
    </section>

    {{-- Toggle button to show header when hidden --}}
    <div x-show="!showHeader" class="mb-2 flex items-center justify-between gap-2">
        <button @click="showHeader = true" class="flex items-center gap-2 text-sm font-bold text-primary hover:bg-primary-fixed-dim/20 px-3 py-2 rounded-xl transition-all">
            <span class="material-symbols-outlined text-lg">unfold_more</span>
            <span class="hidden sm:inline">Tampilkan Info Sesi</span>
        </button>
        <div class="flex items-center gap-1.5 sm:gap-2">
            <div class="flex items-center gap-2 px-3 py-1.5 bg-surface-container-high rounded-full">
                <span class="material-symbols-outlined text-primary scale-75">timer</span>
                <span class="font-mono font-bold text-primary" :class="timerClass" x-text="formattedTime"></span>
            </div>
            <button @click="endSession()" class="px-3 py-2 text-sm font-bold text-error/80 hover:bg-error-container/30 rounded-xl transition-all">
                Stop
            </button>
        </div>
    </div>

    {{-- Chat Canvas --}}
    <div class="flex-1 bg-surface-container-low rounded-3xl p-3 sm:p-4 md:p-6 flex flex-col gap-4 sm:gap-6 overflow-hidden relative shadow-inner min-h-0">
        <div class="chat-container flex-1 overflow-y-auto pr-1 sm:pr-2 flex flex-col gap-4 sm:gap-6" id="chat-messages">

            {{-- Existing chat logs from DB --}}
            @foreach($chatLogs as $log)
            <x-chat-bubble :role="$log->sender === 'bot' ? 'bot' : 'user'" :message="$log->message" :timestamp="$log->created_at->format('H:i')" />
            @endforeach

            {{-- Typing Indicator --}}
            <div x-show="isTyping" x-transition x-effect="if (isTyping) { $nextTick(() => { const c = document.getElementById('chat-messages'); if (c) c.scrollTop = c.scrollHeight; }) }">
                <x-typing-indicator />
            </div>
        </div>

        {{-- Chat Input --}}
        <div class="mt-1 sm:mt-2 glass-effect p-1.5 sm:p-2 rounded-2xl border border-white/40 shadow-xl">
            <div class="flex items-center gap-1.5 sm:gap-2 bg-surface-container-lowest rounded-xl p-2 pr-2 sm:pr-3">
                <button class="hidden sm:inline-flex p-2 text-outline hover:text-primary transition-colors">
                    <span class="material-symbols-outlined">attachment</span>
                </button>
                <input
                    x-model="inputText"
                    @keydown.enter.prevent="sendMessage()"
                    :disabled="isSubmitting"
                    class="flex-1 bg-transparent border-none focus:ring-0 text-sm sm:text-base text-on-surface placeholder:text-outline/60 px-2 py-2 outline-none"
                    placeholder="Ketik refleksimu di sini..."
                    type="text"
                    id="chat-input"
                />
                <button
                    @click="sendMessage()"
                    :disabled="!inputText.trim() || isSubmitting"
                    class="w-9 h-9 sm:w-10 sm:h-10 bg-primary hover:bg-primary-container text-white rounded-lg flex items-center justify-center transition-all shadow-md active:scale-90 disabled:opacity-50 disabled:cursor-not-allowed"
                    id="send-button"
                >
                    <span x-show="!isSubmitting" class="material-symbols-outlined">send</span>
                    <span x-show="isSubmitting" class="material-symbols-outlined animate-spin">progress_activity</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Summary Panel (muncul saat sesi selesai) --}}
    <div x-show="isEnd" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="translate-y-full opacity-0" x-transition:enter-end="translate-y-0 opacity-100" class="fixed inset-0 z-50 flex items-end justify-center bg-on-surface/30 backdrop-blur-sm">
        <div class="bg-white rounded-t-[32px] sm:rounded-t-[40px] shadow-[0px_-20px_50px_rgba(27,27,35,0.1)] p-6 sm:p-8 md:p-10 border-t border-outline-variant/20 w-full max-w-4xl max-h-[80vh] overflow-y-auto" id="summary-panel">
            <div class="w-16 h-1.5 bg-surface-container-high rounded-full mx-auto mb-6 sm:mb-8"></div>
            <div class="text-center mb-6 sm:mb-8">
                <div class="w-20 h-20 bg-gradient-to-br from-primary to-secondary rounded-full flex items-center justify-center shadow-lg mx-auto mb-4">
                    <span class="material-symbols-outlined text-white text-4xl" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-black text-on-surface mb-3">Sesi Asesmen Selesai!</h2>
                <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed" x-text="summaryText"></p>
            </div>
            <div class="mt-6 sm:mt-8 flex gap-4">
                <a href="{{ route('student.dashboard') }}" class="flex-1 py-3.5 sm:py-4 bg-primary text-white rounded-2xl font-bold text-sm text-center shadow-xl hover:bg-primary-container transition-all">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function chatSession() {
    return {
        sessionId: {{ $sessionAsesmen->id }},
        messages: [],
        isTyping: false,
        currentStage: {{ $currentStage }},
        isEnd: false,
        inputText: '',
        isSubmitting: false,
        errorMessage: '',
        summaryText: 'Hasil analisis sedang diproses...',
        timeRemaining: {{ $remainingSeconds }},
        closingPopupDelayMs: {{ max(0, (int) config('gemini.closing_popup_delay_seconds', 12)) * 1000 }},
        showHeader: true,
        timerInterval: null,
        boundBeforeUnloadHandler: null,
        boundPageHideHandler: null,
        boundVisibilityChangeHandler: null,

        init() {
            this.timeRemaining = Math.max(0, Math.floor(Number(this.timeRemaining) || 0));
            if (this.timeRemaining === 0) {
                this.endSession();
            } else {
                this.startTimer();
            }

            this.boundBeforeUnloadHandler = this.handleBeforeUnload.bind(this);
            this.boundPageHideHandler = this.handlePageHide.bind(this);
            this.boundVisibilityChangeHandler = this.handleVisibilityChange.bind(this);

            window.addEventListener('beforeunload', this.boundBeforeUnloadHandler);
            window.addEventListener('pagehide', this.boundPageHideHandler);
            document.addEventListener('visibilitychange', this.boundVisibilityChangeHandler);

            // Scroll to bottom on load
            this.$nextTick(() => {
                const chat = document.getElementById('chat-messages');
                if (chat) chat.scrollTop = chat.scrollHeight;
            });
        },

        destroy() {
            clearInterval(this.timerInterval);

            if (this.boundBeforeUnloadHandler) {
                window.removeEventListener('beforeunload', this.boundBeforeUnloadHandler);
            }
            if (this.boundPageHideHandler) {
                window.removeEventListener('pagehide', this.boundPageHideHandler);
            }
            if (this.boundVisibilityChangeHandler) {
                document.removeEventListener('visibilitychange', this.boundVisibilityChangeHandler);
            }
        },

        get formattedTime() {
            const safeTimeRemaining = Math.max(0, Math.floor(Number(this.timeRemaining) || 0));
            const minutes = Math.floor(safeTimeRemaining / 60);
            const seconds = safeTimeRemaining % 60;
            return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
        },

        get timerClass() {
            if (this.timeRemaining <= 180) return 'text-error animate-pulse font-black';
            if (this.timeRemaining <= 300) return 'text-amber-600';
            return 'text-primary';
        },

        startTimer() {
            if (this.timerInterval) {
                clearInterval(this.timerInterval);
            }

            this.timerInterval = setInterval(() => {
                if (this.timeRemaining > 0) {
                    this.timeRemaining--;
                    // Sync time to backend every 10 seconds
                    if (this.timeRemaining % 10 === 0) {
                        this.syncTime();
                    }
                } else {
                    clearInterval(this.timerInterval);
                    if (!this.isEnd) {
                        this.endSession();
                    }
                }
            }, 1000);
        },

        async syncTime(useBeacon = false) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const payload = JSON.stringify({
                session_id: this.sessionId,
                remaining_seconds: this.timeRemaining,
                _token: csrfToken,
            });

            if (useBeacon && navigator.sendBeacon) {
                const blob = new Blob([payload], { type: 'application/json' });
                navigator.sendBeacon('{{ route("student.chat.sync-time") }}', blob);
                return;
            }

            try {
                await fetch('{{ route("student.chat.sync-time") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    keepalive: useBeacon,
                    body: payload,
                });
            } catch (e) {
                console.warn('Failed to sync session timer.', e);
            }
        },

        handleBeforeUnload() {
            this.syncTime(true);
        },

        handlePageHide() {
            this.syncTime(true);
        },

        handleVisibilityChange() {
            if (document.visibilityState === 'hidden') {
                this.syncTime(true);
            }
        },

        resendMessage(text, errorId) {
            const errEl = document.getElementById(errorId);
            if (errEl) errEl.remove();
            
            this.sendMessage(text);
        },

        async sendMessage(textToResend = null) {
            if (!this.inputText.trim() && !textToResend) return;
            if (this.isSubmitting) return;

            const text = textToResend || this.inputText;
            
            if (!textToResend) {
                this.inputText = '';
                // Add user bubble to DOM
                this.appendBubble('user', text);
            }

            this.isSubmitting = true;
            this.errorMessage = '';

            // Show typing indicator
            this.isTyping = true;

            try {
                const response = await fetch('{{ route("student.chat.send") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        session_id: this.sessionId,
                        message: text,
                    }),
                });

                const result = await response.json();
                this.isTyping = false;

                if (result.success) {
                    const botMessage = result.data.closing_message || result.data.message;
                    if (botMessage) {
                        this.appendBubble('bot', botMessage);
                    }
                    this.currentStage = result.data.stage_number || this.currentStage;

                    if (result.data.is_end) {
                        clearInterval(this.timerInterval);
                        this.summaryText = result.data.completion_notice || 'Sesi asesmen telah selesai. Hasil analisis sedang diproses.';
                        this.showSummaryPanelWithDelay();
                    }
                } else {
                    this.errorMessage = result.message || 'Terjadi kesalahan.';
                    if (result.retry) {
                        this.appendSystemMessage('Affectra sedang mengalami gangguan. Silakan coba lagi.', text);
                    } else {
                        this.appendSystemMessage(this.errorMessage);
                    }
                }
            } catch (e) {
                this.isTyping = false;
                this.errorMessage = 'Koneksi terputus. Silakan coba lagi.';
                this.appendSystemMessage('Koneksi terputus. Periksa internet dan coba lagi.', text);
            }

            this.isSubmitting = false;
        },

        async endSession() {
            try {
                const response = await fetch('{{ route("student.chat.end") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        session_id: this.sessionId,
                        _token: document.querySelector('meta[name="csrf-token"]')?.content,
                    }),
                });
                const result = await response.json();
                if (result.success) {
                    clearInterval(this.timerInterval);

                    // Tampilkan pesan penutup bot di chat sebelum pop-up
                    if (result.data.closing_message) {
                        this.appendBubble('bot', result.data.closing_message);
                    }

                    this.summaryText = result.data.completion_notice || result.data.summary || 'Sesi asesmen telah selesai.';
                    this.showSummaryPanelWithDelay();
                } else {
                    this.errorMessage = result.message || 'Gagal mengakhiri sesi.';
                }
            } catch (e) {
                this.errorMessage = 'Gagal mengakhiri sesi.';
            }
        },

        showSummaryPanelWithDelay() {
            setTimeout(() => {
                this.isEnd = true;
            }, this.closingPopupDelayMs);
        },

        appendBubble(role, text) {
            const chatEl = document.getElementById('chat-messages');
            const bubble = document.createElement('div');
            const time = this.getCurrentTime();

            if (role === 'user') {
                bubble.className = 'flex items-start gap-3 sm:gap-4 self-end max-w-[92%] sm:max-w-[85%] flex-row-reverse';
                bubble.innerHTML = `
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-primary-container flex-shrink-0 flex items-center justify-center shadow-lg">
                        <span class="material-symbols-outlined text-white">person</span>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <div class="bg-primary p-4 sm:p-5 rounded-2xl rounded-tr-none shadow-md text-sm sm:text-base text-on-primary leading-relaxed">${this.escapeHtml(text)}</div>
                        <span class="text-[10px] font-bold uppercase tracking-tighter text-outline mr-1">Kamu • ${time}</span>
                    </div>`;
            } else {
                bubble.className = 'flex items-start gap-3 sm:gap-4 max-w-[92%] sm:max-w-[85%]';
                bubble.innerHTML = `
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white flex-shrink-0 flex items-center justify-center shadow-sm border border-outline-variant/20">
                        <span class="material-symbols-outlined text-primary">smart_toy</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <div class="bg-surface-container-lowest p-4 sm:p-5 rounded-2xl rounded-tl-none shadow-sm border border-outline-variant/10 text-sm sm:text-base text-on-surface leading-relaxed">${this.escapeHtml(text)}</div>
                        <span class="text-[10px] font-bold uppercase tracking-tighter text-outline ml-1">Affectra • ${time}</span>
                    </div>`;
            }

            chatEl.appendChild(bubble);
            chatEl.scrollTop = chatEl.scrollHeight;
        },

        appendSystemMessage(text, retryText = null) {
            const chatEl = document.getElementById('chat-messages');
            const msg = document.createElement('div');
            msg.className = 'text-center py-2 mt-1 mb-2';
            
            if (retryText) {
                const errorId = 'err_' + Date.now();
                msg.id = errorId;
                msg.innerHTML = `
                    <div class="inline-flex flex-col items-center gap-2">
                        <span class="text-xs text-error font-medium bg-error-container/20 px-4 py-2 rounded-full shadow-sm">${this.escapeHtml(text)}</span>
                        <button class="flex items-center gap-1.5 text-xs font-bold text-primary hover:text-white bg-primary/10 hover:bg-primary border border-primary/20 px-4 py-2 rounded-xl transition-all shadow-sm active:scale-95" onclick="window.dispatchEvent(new CustomEvent('resend-message', {detail: {text: decodeURIComponent('${encodeURIComponent(retryText)}'), errorId: '${errorId}'}}))">
                            <span class="material-symbols-outlined text-[16px]">refresh</span>
                            Kirim Ulang
                        </button>
                    </div>`;
            } else {
                msg.innerHTML = `<span class="text-xs text-error font-medium bg-error-container/20 px-4 py-2 rounded-full shadow-sm">${this.escapeHtml(text)}</span>`;
            }
            chatEl.appendChild(msg);
            chatEl.scrollTop = chatEl.scrollHeight;
        },

        getCurrentTime() {
            return new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        },

        escapeHtml(text) {
            const div = document.createElement('div');
            div.appendChild(document.createTextNode(text));
            return div.innerHTML;
        }
    }
}
</script>
@endpush
@endsection
