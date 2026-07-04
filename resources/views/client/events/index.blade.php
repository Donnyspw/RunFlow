@extends('layouts.app')
@section('title', 'Event Saya')
@section('nav_events', 'active')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Event Saya</h1>
        <a href="{{ route('client.events.create') }}" class="btn-primary">+ Buat Event</a>
    </div>

    <div class="card">
        @if($events->isEmpty())
            <div class="text-center py-12 text-gray-400">
                <p class="text-lg">Belum ada event</p>
                <a href="{{ route('client.events.create') }}" class="mt-3 inline-block text-primary-600 hover:underline">Buat event pertama</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 uppercase border-b">
                            <th class="pb-3 pr-4">Nama Event</th>
                            <th class="pb-3 pr-4">Jenis Event</th>
                            <th class="pb-3 pr-4">Tanggal</th>
                            <th class="pb-3 pr-4">Target</th>
                            <th class="pb-3 pr-4">Status</th>
                            <th class="pb-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($events as $event)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 pr-4 font-medium">{{ $event->nama_event }}</td>
                            <td class="py-3 pr-4 text-gray-600">{{ $event->kategori_event }}</td>
                            <td class="py-3 pr-4 text-gray-600">{{ $event->tanggal_event->format('d M Y') }}</td>
                            <td class="py-3 pr-4 text-gray-600">{{ number_format($event->target_peserta) }}</td>
                            <td class="py-3 pr-4">
                                @include('components.status-badge', ['status' => $event->status_event])
                            </td>
                            <td class="py-3">
                                <a href="{{ route('client.events.show', $event) }}" class="text-primary-600 hover:underline text-xs font-medium">Detail →</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
