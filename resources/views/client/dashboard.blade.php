@extends('layouts.app')
@section('title', 'Dashboard Client')
@section('nav_dashboard', 'active')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 text-sm mt-1">Selamat datang, {{ auth()->user()->name }}</p>
        </div>
        <a href="{{ route('client.events.create') }}" class="btn-primary flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Event
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="card text-center">
            <div class="text-3xl font-bold text-gray-900">{{ $stats['total'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Event</div>
        </div>
        <div class="card text-center">
            <div class="text-3xl font-bold text-yellow-500">{{ $stats['pending'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Pending</div>
        </div>
        <div class="card text-center">
            <div class="text-3xl font-bold text-blue-500">{{ $stats['in_progress'] }}</div>
            <div class="text-sm text-gray-500 mt-1">In Progress</div>
        </div>
        <div class="card text-center">
            <div class="text-3xl font-bold text-green-500">{{ $stats['done'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Selesai</div>
        </div>
    </div>

    {{-- Recent events --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold">Event Terbaru</h2>
            <a href="{{ route('client.events.index') }}" class="text-sm text-primary-600 hover:underline">Lihat semua</a>
        </div>

        @if($events->isEmpty())
            <div class="text-center py-8 text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p>Belum ada event. <a href="{{ route('client.events.create') }}" class="text-primary-600 hover:underline">Buat event pertama</a></p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 text-xs uppercase border-b">
                            <th class="pb-2 pr-4">Nama Event</th>
                            <th class="pb-2 pr-4">Tanggal</th>
                            <th class="pb-2 pr-4">Status</th>
                            <th class="pb-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($events as $event)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 pr-4 font-medium">{{ $event->nama_event }}</td>
                            <td class="py-3 pr-4 text-gray-500">{{ $event->tanggal_event->format('d M Y') }}</td>
                            <td class="py-3 pr-4">
                                @include('components.status-badge', ['status' => $event->status_event])
                            </td>
                            <td class="py-3">
                                <a href="{{ route('client.events.show', $event) }}" class="text-primary-600 hover:underline text-xs">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
