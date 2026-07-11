@extends('layouts.app')
@section('title', 'Dashboard')
@section('nav_dashboard', 'active')

@section('content')
<div class="space-y-6">

    {{-- Welcome Banner --}}
    <div class="rounded-2xl bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-5 flex items-center justify-between flex-wrap gap-4 shadow-sm">
        <div>
            <p class="text-white text-sm font-medium mb-1">Selamat datang kembali</p>
            <h1 class="text-2xl font-extrabold text-white">{{ auth()->user()->name }}</h1>
            @if(auth()->user()->clientProfile?->nama_instansi)
                <p class="text-primary-300 text-sm mt-1">{{ auth()->user()->clientProfile->nama_instansi }}</p>
            @endif
        </div>
        <a href="{{ route('client.events.create') }}"
            class="inline-flex items-center gap-2 bg-white text-primary-700 hover:bg-primary-50 font-bold text-sm px-5 py-2.5 rounded-xl transition-all shadow-sm hover:shadow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Event Baru
        </a>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('client.dashboard') }}"
           class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:border-primary-200 hover:shadow-md transition-all {{ !request('status') ? 'ring-2 ring-primary-200 border-primary-200' : '' }}">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-gray-900">{{ $stats['total'] }}</div>
            <div class="text-sm text-gray-500 mt-1 font-medium">Total Event</div>
        </a>

        <a href="{{ route('client.dashboard', ['status' => 'Pending']) }}"
           class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:border-amber-200 hover:shadow-md transition-all {{ request('status') === 'Pending' ? 'ring-2 ring-amber-200 border-amber-200' : '' }}">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-amber-500">{{ $stats['pending'] }}</div>
            <div class="text-sm text-gray-500 mt-1 font-medium">Pending</div>
        </a>

        <a href="{{ route('client.dashboard', ['status' => 'In Progress']) }}"
           class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:border-blue-200 hover:shadow-md transition-all {{ request('status') === 'In Progress' ? 'ring-2 ring-blue-200 border-blue-200' : '' }}">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-blue-500">{{ $stats['in_progress'] }}</div>
            <div class="text-sm text-gray-500 mt-1 font-medium">Berjalan</div>
        </a>

        <a href="{{ route('client.dashboard', ['status' => 'Done']) }}"
           class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:border-green-200 hover:shadow-md transition-all {{ request('status') === 'Done' ? 'ring-2 ring-green-200 border-green-200' : '' }}">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-green-500">{{ $stats['done'] }}</div>
            <div class="text-sm text-gray-500 mt-1 font-medium">Selesai</div>
        </a>
    </div>

    @if(request('status'))
    <div class="flex items-center gap-2">
        <span class="text-xs text-gray-400">Filter aktif:</span>
        <span class="inline-flex items-center gap-1 text-xs font-medium bg-primary-50 text-primary-700 border border-primary-200 px-2.5 py-1 rounded-full">
            Status: {{ request('status') }}
        </span>
        <a href="{{ route('client.dashboard') }}" class="text-xs text-primary-600 hover:underline">Reset</a>
    </div>
    @endif

    {{-- Event List --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-900">Event Saya</h2>
            <p class="text-xs text-gray-400 mt-0.5">Daftar semua event yang Anda ajukan</p>
        </div>

        @if($events->isEmpty())
            <div class="text-center py-20 px-6">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                @if(request('status'))
                    <p class="text-gray-600 font-semibold mb-1">Tidak ada event dengan status ini</p>
                    <p class="text-gray-400 text-sm mb-4">Coba filter status lain</p>
                    <a href="{{ route('client.dashboard') }}" class="btn-secondary text-sm">Reset Filter</a>
                @else
                    <p class="text-gray-600 font-semibold mb-1">Belum ada event</p>
                    <p class="text-gray-400 text-sm mb-4">Mulai kelola event lari pertama Anda</p>
                    <a href="{{ route('client.events.create') }}" class="btn-primary inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Buat Event Pertama
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto px-6">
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
            @if($events->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between flex-wrap gap-2">
                <p class="text-xs text-gray-400">
                    Menampilkan <span class="font-semibold text-gray-600">{{ $events->firstItem() }}–{{ $events->lastItem() }}</span>
                    dari <span class="font-semibold text-gray-600">{{ $events->total() }}</span> event
                </p>
                <div>{{ $events->links() }}</div>
            </div>
            @else
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-100">
                <p class="text-xs text-gray-400">{{ $events->total() }} event ditemukan</p>
            </div>
            @endif
        @endif
    </div>
</div>
@endsection
