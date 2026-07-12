<div id="eo-msg-chat-body" class="flex-1 overflow-y-auto overflow-x-hidden px-5 py-5 space-y-5 bg-slate-50/70">
    @forelse($event->messages as $msg)
    @php $isMe = $msg->id_pengirim === auth()->id(); @endphp
    <div class="flex items-end gap-2 {{ $isMe ? 'flex-row-reverse' : '' }}"
         {{ isset($firstUnreadId) && $msg->id === $firstUnreadId ? 'id=eo-msg-first-unread' : '' }}>
        <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center text-white text-xs font-bold shadow-sm
            {{ $isMe ? 'bg-primary-600' : 'bg-slate-500' }}">
            {{ strtoupper(substr($msg->pengirim->name, 0, 1)) }}
        </div>
        <div class="min-w-0 max-w-[75%] space-y-1">
            <p class="text-xs text-gray-400 {{ $isMe ? 'text-right' : '' }} px-1">
                {{ $isMe ? 'Saya' : $msg->pengirim->name }} · {{ $msg->created_at->format('H:i') }}
            </p>
            <div class="px-4 py-3 text-sm leading-relaxed shadow-sm break-words
                {{ $isMe
                    ? 'bg-primary-600 text-white rounded-2xl rounded-br-sm'
                    : 'bg-white text-gray-800 rounded-2xl rounded-bl-sm border border-gray-200' }}">
                {{ $msg->isi_pesan }}
            </div>
        </div>
    </div>
    @empty
    <div class="flex flex-col items-center justify-center h-full py-8 text-center" id="eo-empty-msg">
        <div class="w-12 h-12 bg-white border border-gray-200 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-sm">
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
        </div>
        <p class="text-gray-500 font-semibold text-sm">Belum ada pesan</p>
        <p class="text-gray-400 text-xs mt-1">Kirim pesan pertama ke Client</p>
    </div>
    @endforelse
</div>

<div class="bg-white border-t border-gray-100 px-4 py-3 flex-shrink-0">
    <form id="eo-msg-form" class="flex items-end gap-2">
        @csrf
        <textarea
            id="eo-msg-input"
            rows="1"
            required
            autocomplete="off"
            maxlength="1000"
            class="flex-1 px-4 py-3 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-2xl resize-none focus:outline-none focus:ring-2 focus:ring-primary-300 focus:border-primary-200 placeholder-gray-400 transition-all leading-relaxed"
            placeholder="Balas pesan client…"
            oninput="this.style.height='auto'; this.style.height=Math.min(this.scrollHeight,96)+'px';"
            style="max-height:96px; overflow-y:auto;"
        ></textarea>
        <button type="submit" id="eo-msg-btn"
            class="w-10 h-10 bg-primary-600 hover:bg-primary-700 disabled:bg-primary-300 text-white rounded-full flex items-center justify-center flex-shrink-0 transition-all shadow-sm hover:shadow active:scale-95 self-end"
            title="Kirim">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </button>
    </form>
    <p class="text-xs text-gray-400 mt-1.5 px-1">Tekan Enter untuk kirim, Shift+Enter untuk baris baru</p>
</div>
