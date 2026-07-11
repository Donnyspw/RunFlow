@extends('layouts.app')
@section('title', 'Dashboard')
@section('nav_dashboard', 'active')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-500 text-sm mt-1">Selamat datang, {{ auth()->user()->name }} — kelola semua event dari Client</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <a href="{{ route('eo.dashboard') }}"
           class="card text-center hover:border-primary-200 hover:shadow-md transition-all {{ !request('status') ? 'ring-2 ring-primary-200 border-primary-200' : '' }}">
            <div class="text-3xl font-bold text-gray-900">{{ $stats['total_events'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Event</div>
        </a>
        <a href="{{ route('eo.dashboard', ['status' => 'Pending']) }}"
           class="card text-center hover:border-amber-200 hover:shadow-md transition-all {{ request('status') === 'Pending' ? 'ring-2 ring-amber-200 border-amber-200' : '' }}">
            <div class="text-3xl font-bold text-yellow-500">{{ $stats['pending'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Pending</div>
        </a>
        <a href="{{ route('eo.dashboard', ['status' => 'In Progress']) }}"
           class="card text-center hover:border-blue-200 hover:shadow-md transition-all {{ request('status') === 'In Progress' ? 'ring-2 ring-blue-200 border-blue-200' : '' }}">
            <div class="text-3xl font-bold text-blue-500">{{ $stats['in_progress'] }}</div>
            <div class="text-sm text-gray-500 mt-1">In Progress</div>
        </a>
        <a href="{{ route('eo.dashboard', ['status' => 'Done']) }}"
           class="card text-center hover:border-green-200 hover:shadow-md transition-all {{ request('status') === 'Done' ? 'ring-2 ring-green-200 border-green-200' : '' }}">
            <div class="text-3xl font-bold text-green-500">{{ $stats['done'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Selesai</div>
        </a>
        <a href="{{ route('eo.users.index') }}"
           class="card text-center hover:border-purple-200 hover:shadow-md transition-all">
            <div class="text-3xl font-bold text-purple-500">{{ $stats['total_clients'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Client</div>
        </a>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm px-5 py-4">
        <form method="GET" action="{{ route('eo.dashboard') }}" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-52">
                <label class="text-xs font-semibold text-gray-500 mb-1.5 block">Cari Event</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-input pl-9" placeholder="Nama event atau nama client...">
                </div>
            </div>

            <div class="min-w-40">
                <label class="text-xs font-semibold text-gray-500 mb-1.5 block">Status</label>
                <select name="status" class="form-input">
                    <option value="">Semua Status</option>
                    @foreach(['Pending', 'In Progress', 'Done', 'Cancelled'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 items-center">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Filter
                </button>
                @if(request('search') || request('status'))
                <a href="{{ route('eo.dashboard') }}"
                   class="btn-secondary flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Reset
                </a>
                @endif
            </div>
        </form>

        @if(request('search') || request('status'))
        <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100">
            <span class="text-xs text-gray-400">Filter aktif:</span>
            @if(request('search'))
            <span class="inline-flex items-center gap-1 text-xs font-medium bg-primary-50 text-primary-700 border border-primary-200 px-2.5 py-1 rounded-full">
                Nama: "{{ request('search') }}"
            </span>
            @endif
            @if(request('status'))
            <span class="inline-flex items-center gap-1 text-xs font-medium bg-primary-50 text-primary-700 border border-primary-200 px-2.5 py-1 rounded-full">
                Status: {{ request('status') }}
            </span>
            @endif
        </div>
        @endif
    </div>

    {{-- Event List --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        @if($events->isEmpty())
            <div class="text-center py-20 px-6">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                @if(request('search') || request('status'))
                    <p class="text-gray-600 font-semibold mb-1">Tidak ada event yang cocok</p>
                    <p class="text-gray-400 text-sm mb-4">Coba ubah atau hapus filter pencarian</p>
                    <a href="{{ route('eo.dashboard') }}" class="btn-secondary text-sm">Reset Filter</a>
                @else
                    <p class="text-gray-600 font-semibold mb-1">Belum ada event</p>
                    <p class="text-gray-400 text-sm">Event yang diajukan Client akan muncul di sini</p>
                @endif
            </div>
        @else
            <div class="grid grid-cols-12 gap-4 px-5 py-3 bg-gray-50 border-b border-gray-100 text-xs font-bold text-gray-400 uppercase tracking-wider">
                <div class="col-span-4">Event</div>
                <div class="col-span-3">Client</div>
                <div class="col-span-2">Tanggal</div>
                <div class="col-span-1 text-center">Target</div>
                <div class="col-span-1 text-center">Status</div>
                <div class="col-span-1"></div>
            </div>

            <div class="divide-y divide-gray-50">
                @foreach($events as $event)
                @php
                    $statusColor = match($event->status_event) {
                        'Pending'     => 'bg-amber-400',
                        'In Progress' => 'bg-blue-500',
                        'Done'        => 'bg-green-500',
                        'Cancelled'   => 'bg-red-400',
                        default       => 'bg-gray-300',
                    };
                    $daysUntil = (int) now()->diffInDays($event->tanggal_event, false);
                @endphp
                <div class="grid grid-cols-12 gap-4 px-5 py-4 items-center hover:bg-blue-50/30 transition-colors group">

                    <div class="col-span-4">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-gray-900 text-sm leading-snug truncate">{{ $event->nama_event }}</p>
                                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-md font-medium mt-1 inline-block">
                                    {{ $event->kategori_event }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-3">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-accent-100 flex items-center justify-center text-accent-700 text-xs font-bold flex-shrink-0">
                                {{ strtoupper(substr($event->client->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-700 truncate">{{ $event->client->name }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ $event->client->email }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-2">
                        <p class="text-sm text-gray-700 font-medium">{{ $event->tanggal_event->format('d M Y') }}</p>
                        @if($daysUntil > 0)
                            <p class="text-xs text-blue-500 font-medium mt-0.5">{{ $daysUntil }} hari lagi</p>
                        @elseif($daysUntil === 0)
                            <p class="text-xs text-green-500 font-medium mt-0.5">Hari ini</p>
                        @else
                            <p class="text-xs text-gray-400 mt-0.5">{{ abs($daysUntil) }} hari lalu</p>
                        @endif
                    </div>

                    <div class="col-span-1 text-center">
                        <span class="text-sm font-bold text-gray-800">{{ number_format($event->target_peserta) }}</span>
                        <p class="text-xs text-gray-400">peserta</p>
                    </div>

                    <div class="col-span-1 flex justify-center">
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full border
                            {{ match($event->status_event) {
                                'Pending'     => 'bg-amber-50 text-amber-700 border-amber-200',
                                'In Progress' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'Done'        => 'bg-green-50 text-green-700 border-green-200',
                                'Cancelled'   => 'bg-red-50 text-red-600 border-red-200',
                                default       => 'bg-gray-50 text-gray-600 border-gray-200',
                            } }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $statusColor }}"></span>
                            {{ $event->status_event }}
                        </span>
                    </div>

                    <div class="col-span-1 flex justify-end">
                        <a href="{{ route('eo.events.show', $event) }}"
                           class="opacity-0 group-hover:opacity-100 inline-flex items-center gap-1 text-xs font-semibold text-primary-600 hover:text-white bg-primary-50 hover:bg-primary-600 border border-primary-200 hover:border-primary-600 px-3 py-1.5 rounded-lg transition-all">
                            Buka
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            @if($events->hasPages())
            <div class="px-5 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between flex-wrap gap-2">
                <p class="text-xs text-gray-400">
                    Menampilkan <span class="font-semibold text-gray-600">{{ $events->firstItem() }}–{{ $events->lastItem() }}</span>
                    dari <span class="font-semibold text-gray-600">{{ $events->total() }}</span> event
                </p>
                <div>{{ $events->links() }}</div>
            </div>
            @else
            <div class="px-5 py-3 bg-gray-50 border-t border-gray-100">
                <p class="text-xs text-gray-400">{{ $events->total() }} event ditemukan</p>
            </div>
            @endif
        @endif
    </div>
</div>
@endsection
