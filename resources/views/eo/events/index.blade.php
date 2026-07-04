@extends('layouts.app')
@section('title', 'Kelola Event')
@section('nav_events', 'active')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Kelola Event</h1>
        <p class="text-gray-400 text-sm mt-1">Semua event yang diajukan Client</p>
    </div>

    {{-- Filter --}}
    <div class="card py-4">
        <form method="GET" action="{{ route('eo.manage-events') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-48">
                <label class="form-label text-xs">Cari Event</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Nama event atau client...">
            </div>
            <div>
                <label class="form-label text-xs">Status</label>
                <select name="status" class="form-input">
                    <option value="">Semua Status</option>
                    @foreach(['Pending', 'In Progress', 'Done', 'Cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Filter
            </button>
            <a href="{{ route('eo.manage-events') }}" class="btn-secondary">Reset</a>
        </form>
    </div>

    <div class="card">
        @if($events->isEmpty())
            <div class="text-center py-16">
                <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="text-gray-500 font-medium">Tidak ada event ditemukan</p>
                <p class="text-gray-400 text-sm mt-1">Coba ubah filter pencarian</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-400 font-semibold uppercase tracking-wider border-b border-gray-100">
                            <th class="pb-3 pr-4">Nama Event</th>
                            <th class="pb-3 pr-4">Client</th>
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
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-primary-100 rounded-full flex items-center justify-center text-primary-700 text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($event->client->name, 0, 1)) }}
                                    </div>
                                    <span class="text-gray-600">{{ $event->client->name }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 pr-4 text-gray-500 text-xs">{{ $event->tanggal_event->format('d M Y') }}</td>
                            <td class="py-3.5 pr-4 text-gray-600 font-medium">{{ number_format($event->target_peserta) }}</td>
                            <td class="py-3.5 pr-4">@include('components.status-badge', ['status' => $event->status_event])</td>
                            <td class="py-3.5">
                                <a href="{{ route('eo.events.show', $event) }}"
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
