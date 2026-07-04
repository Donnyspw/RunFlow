@extends('layouts.app')
@section('title', 'Semua Pesan')
@section('nav_messages', 'active')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Semua Pesan</h1>

    <div class="card">
        @if($messages->isEmpty())
            <div class="text-center py-12 text-gray-400">
                <p>Belum ada pesan masuk.</p>
            </div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach($messages as $msg)
                <div class="py-4 flex items-start gap-4">
                    <div class="w-9 h-9 rounded-full bg-{{ $msg->pengirim->isClient() ? 'blue' : 'orange' }}-500 flex-shrink-0 flex items-center justify-center text-white text-sm font-bold">
                        {{ strtoupper(substr($msg->pengirim->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-medium text-sm">{{ $msg->pengirim->name }}</span>
                            <span class="text-xs text-gray-400">({{ $msg->pengirim->role }})</span>
                            <span class="text-xs text-gray-300">•</span>
                            <a href="{{ route('eo.events.show', $msg->event) }}" class="text-xs text-primary-600 hover:underline">{{ $msg->event->nama_event }}</a>
                        </div>
                        <p class="text-sm text-gray-700 mt-1">{{ $msg->isi_pesan }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $msg->created_at->diffForHumans() }}</p>
                    </div>
                    <a href="{{ route('eo.events.show', $msg->event) }}" class="text-xs text-primary-600 hover:underline whitespace-nowrap">Balas →</a>
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
