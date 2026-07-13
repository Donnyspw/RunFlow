@extends('layouts.app')
@section('title', 'Inbox Pesan')
@section('nav_messages', 'active')

@section('content')
<div class="max-w-2xl mx-auto space-y-4">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Inbox</h1>
        <p class="text-gray-400 text-sm mt-1">Percakapan dengan Client per event</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        @if($conversations->isEmpty())
            <div class="text-center py-20 px-6">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <p class="text-gray-600 font-semibold mb-1">Belum ada percakapan</p>
                <p class="text-gray-400 text-sm">Pesan dari Client akan muncul di sini</p>
            </div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach($conversations as $event)
                @php
                    $lastMsg    = $event->messages->first();
                    $isMe       = $lastMsg->id_pengirim === auth()->id();
                    $initial    = strtoupper(substr($event->nama_event, 0, 1));
                    $unreadCnt  = $event->messages->where('id_pengirim', '!=', auth()->id())->whereNull('read_at')->whereNull('deleted_at')->count();
                    $hasUnread  = $unreadCnt > 0;
                @endphp
                <a href="{{ route('eo.events.show', ['event' => $event, 'open' => 'chat']) }}"
                   class="flex items-center gap-4 px-5 py-4 transition-colors group {{ $hasUnread ? 'bg-primary-50 hover:bg-primary-100' : 'hover:bg-gray-50 active:bg-gray-100' }}">

                    {{-- Avatar event --}}
                    <div class="relative flex-shrink-0">
                        <div class="w-12 h-12 bg-accent-100 rounded-full flex items-center justify-center">
                            <span class="text-accent-700 font-extrabold text-lg">{{ $initial }}</span>
                        </div>
                        @if($hasUnread)
                            <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 bg-red-500 border-2 border-white rounded-full"></span>
                        @endif
                    </div>

                    {{-- Isi percakapan --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2 mb-0.5">
                            <p class="text-sm truncate {{ $hasUnread ? 'font-bold text-gray-900' : 'font-semibold text-gray-800' }}">
                                {{ $event->nama_event }}
                            </p>
                            <span class="text-xs flex-shrink-0 {{ $hasUnread ? 'text-red-500 font-semibold' : 'text-gray-400' }}">
                                {{ $lastMsg->created_at->isToday()
                                    ? $lastMsg->created_at->format('H:i')
                                    : ($lastMsg->created_at->isYesterday()
                                        ? 'Kemarin'
                                        : $lastMsg->created_at->format('d M')) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm truncate leading-snug {{ $hasUnread ? 'text-gray-800 font-medium' : 'text-gray-500' }}">
                                @if($isMe)
                                    <span class="text-gray-400">Saya: </span>
                                @endif
                                {{ $lastMsg->previewText() }}
                            </p>
                            @if($hasUnread)
                                <span class="flex-shrink-0 inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 bg-red-500 text-white text-[10px] font-bold rounded-full">
                                    {{ $unreadCnt > 99 ? '99+' : $unreadCnt }}
                                </span>
                            @endif
                        </div>
                        {{-- Sub-info: nama client --}}
                        @if($event->client)
                            <p class="text-xs text-gray-400 mt-0.5 truncate">{{ $event->client->name }}</p>
                        @endif
                    </div>

                    {{-- Chevron --}}
                    <div class="flex-shrink-0 text-gray-300 group-hover:text-gray-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
