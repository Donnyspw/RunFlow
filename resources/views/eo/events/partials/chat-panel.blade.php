<div id="eo-msg-chat-body" class="flex-1 overflow-y-auto px-4 py-4 space-y-3 bg-gray-50">
    @forelse($event->messages as $msg)
    @php $isMe = $msg->id_pengirim === auth()->id(); @endphp
    <div class="flex items-end gap-2 {{ $isMe ? 'flex-row-reverse' : '' }}"
         {{ isset($firstUnreadId) && $msg->id === $firstUnreadId ? 'id=eo-msg-first-unread' : '' }}>
        <div class="w-7 h-7 rounded-full flex-shrink-0 flex items-center justify-center text-white text-xs font-bold shadow-sm
            {{ $isMe ? 'bg-accent-500' : 'bg-primary-600' }}">
            {{ strtoupper(substr($msg->pengirim->name, 0, 1)) }}
        </div>
        <div class="max-w-[72%] space-y-1">
            <p class="text-xs text-gray-400 {{ $isMe ? 'text-right' : '' }} px-1">
                {{ $isMe ? 'Saya' : $msg->pengirim->name }} · {{ $msg->created_at->format('H:i') }}
            </p>
            <div class="px-3.5 py-2.5 text-sm leading-relaxed shadow-sm
                {{ $isMe
                    ? 'bg-accent-500 text-white rounded-2xl rounded-br-sm'
                    : 'bg-white text-gray-800 rounded-2xl rounded-bl-sm border border-gray-200' }}">
                {{ $msg->isi_pesan }}
            </div>
        </div>
    </div>
    @empty
    <div class="flex flex-col items-center justify-center h-full py-8 text-center" id="eo-empty-msg">
        <svg class="w-10 h-10 text-gray-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        <p class="text-gray-400 text-sm">Belum ada pesan dari Client.</p>
    </div>
    @endforelse
</div>

<div class="bg-white border-t border-gray-100 px-3 py-3 flex-shrink-0">
    <form id="eo-msg-form" class="flex items-center gap-2">
        @csrf
        <input id="eo-msg-input" type="text" required autocomplete="off"
            class="flex-1 px-4 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-full focus:outline-none focus:ring-2 focus:ring-accent-400 focus:border-transparent placeholder-gray-400 transition-all"
            placeholder="Balas pesan client…">
        <button type="submit" id="eo-msg-btn"
            class="w-9 h-9 bg-accent-500 hover:bg-accent-600 text-white rounded-full flex items-center justify-center flex-shrink-0 transition-all shadow-sm hover:shadow active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
        </button>
    </form>
</div>
