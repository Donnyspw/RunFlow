@extends('layouts.app')
@section('title', 'Dashboard EO')
@section('nav_dashboard', 'active')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard EO</h1>
        <p class="text-gray-500 text-sm mt-1">Selamat datang, {{ auth()->user()->name }}</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="card text-center md:col-span-1">
            <div class="text-3xl font-bold text-gray-900">{{ $stats['total_events'] }}</div>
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
        <div class="card text-center">
            <div class="text-3xl font-bold text-purple-500">{{ $stats['total_clients'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Client</div>
        </div>
    </div>

    {{-- Recent events --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold">Event Terbaru</h2>
            <a href="{{ route('eo.manage-events') }}" class="text-sm text-primary-600 hover:underline">Kelola semua</a>
        </div>

        @if($recentEvents->isEmpty())
            <p class="text-gray-400 text-sm text-center py-8">Belum ada event</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 uppercase border-b">
                            <th class="pb-2 pr-4">Nama Event</th>
                            <th class="pb-2 pr-4">Client</th>
                            <th class="pb-2 pr-4">Tanggal</th>
                            <th class="pb-2 pr-4">Status</th>
                            <th class="pb-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentEvents as $event)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 pr-4 font-medium">{{ $event->nama_event }}</td>
                            <td class="py-3 pr-4 text-gray-600">{{ $event->client->name }}</td>
                            <td class="py-3 pr-4 text-gray-600">{{ $event->tanggal_event->format('d M Y') }}</td>
                            <td class="py-3 pr-4">@include('components.status-badge', ['status' => $event->status_event])</td>
                            <td class="py-3">
                                <a href="{{ route('eo.events.show', $event) }}" class="text-primary-600 hover:underline text-xs">Detail</a>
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
