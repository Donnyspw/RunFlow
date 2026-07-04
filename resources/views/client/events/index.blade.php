@extends('layouts.app')
@section('title', 'Event Saya')
@section('nav_events', 'active')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Event Saya</h1>
            <p class="text-gray-400 text-sm mt-1">Daftar semua event yang Anda ajukan</p>
        </div>
        <a href="{{ route('client.events.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Event
        </a>
    </div>

    <div class="card">
        @if($events->isEmpty())
            <div class="text-center py-20">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-gray-600 font-semibold text-lg mb-1">Belum ada event</p>
                <p class="text-gray-400 text-sm mb-5">Buat event lari pertama Anda sekarang</p>
                <a href="{{ route('client.events.create') }}" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Buat Event Pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-400 font-semibold uppercase tracking-wider border-b border-gray-100">
                            <th class="pb-3 pr-4">Nama Event</th>
                            <th class="pb-3 pr-4">Jenis</th>
                            <th class="pb-3 pr-4">Tanggal</th>
                            <th class="pb-3 pr-4">Target</th>
                            <th class="pb-3 pr-4">Status</th>
                            <th class="pb-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                            <td class="py-3.5 pr-4 font-semibold text-gray-800">{{ $event->nama_event }}</td>
                            <td class="py-3.5 pr-4">
                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-lg font-medium">{{ $event->kategori_event }}</span>
                            </td>
                            <td class="py-3.5 pr-4 text-gray-500 text-xs">{{ $event->tanggal_event->format('d M Y') }}</td>
                            <td class="py-3.5 pr-4 text-gray-600 font-medium">{{ number_format($event->target_peserta) }}</td>
                            <td class="py-3.5 pr-4">
                                @include('components.status-badge', ['status' => $event->status_event])
                            </td>
                            <td class="py-3.5">
                                <a href="{{ route('client.events.show', $event) }}"
                                   class="inline-flex items-center gap-1 text-xs font-semibold text-primary-600 hover:text-primary-700 bg-primary-50 hover:bg-primary-100 px-3 py-1.5 rounded-lg transition-colors">
                                    Detail
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
