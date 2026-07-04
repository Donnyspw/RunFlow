@extends('layouts.app')
@section('title', 'Kelola Event')
@section('nav_events', 'active')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Kelola Event</h1>

    {{-- Filter --}}
    <div class="card">
        <form method="GET" action="{{ route('eo.manage-events') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-48">
                <label class="form-label">Cari Event</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Nama event...">
            </div>
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-input">
                    <option value="">Semua Status</option>
                    @foreach(['Pending', 'In Progress', 'Done', 'Cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary">Filter</button>
            <a href="{{ route('eo.manage-events') }}" class="btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card">
        @if($events->isEmpty())
            <p class="text-gray-400 text-center py-12">Tidak ada event ditemukan.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 uppercase border-b">
                            <th class="pb-3 pr-4">Nama Event</th>
                            <th class="pb-3 pr-4">Client</th>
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
                            <td class="py-3 pr-4 text-gray-600">{{ $event->client->name }}</td>
                            <td class="py-3 pr-4 text-gray-600">{{ $event->tanggal_event->format('d M Y') }}</td>
                            <td class="py-3 pr-4 text-gray-600">{{ number_format($event->target_peserta) }}</td>
                            <td class="py-3 pr-4">@include('components.status-badge', ['status' => $event->status_event])</td>
                            <td class="py-3">
                                <a href="{{ route('eo.events.show', $event) }}" class="text-primary-600 hover:underline text-xs font-medium">Detail →</a>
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
