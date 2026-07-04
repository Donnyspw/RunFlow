@extends('layouts.app')
@section('title', 'Inbox Pesan')
@section('nav_messages', 'active')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Inbox Pesan</h1>
        <p class="text-gray-400 text-sm mt-1">Semua pesan dari EO untuk event Anda</p>
    </div>

    <div class="card">
        @if($messages->isEmpty())
            <div class="text-center py-20">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <p class="text-gray-600 font-semibold mb-1">Belum ada pesan</p>
                <p class="text-gray-400 text-sm">Pesan dari EO akan muncul di sini</p>
            </div>
        @else
            <div class="divide-y divide-gray-50">
                @foreach($messages as $msg)
                <div class="py-4 flex items-start gap-4 hover:bg-gray-50 -mx-6 px-6 transition-colors rounded-lg">
                    <div class="w-10 h-10 rounded-full {{ $msg->pengirim->isEO() ? 'bg-accent-500' : 'bg-primary-600' }} flex-shrink-0 flex items-center justify-center text-white text-sm font-bold shadow-sm">
                        {{ strtoupper(substr($msg->pengirim->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <span class="font-semibold text-sm text-gray-800">{{ $msg->pengirim->name }}</span>
                            <span class="text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded font-medium">{{ $msg->pengirim->role }}</span>
                            <span class="text-gray-300">·</span>
                            <a href="{{ route('client.events.show', $msg->event) }}" class="text-xs text-primary-600 hover:text-primary-700 hover:underline font-medium">
                                {{ $msg->event->nama_event }}
                            </a>
                        </div>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $msg->isi_pesan }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $msg->created_at->diffForHumans() }}</p>
                    </div>
                    <a href="{{ route('client.events.show', $msg->event) }}"
                       class="flex-shrink-0 text-xs font-semibold text-primary-600 hover:text-primary-700 bg-primary-50 hover:bg-primary-100 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                        Balas
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                @endforeach
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
