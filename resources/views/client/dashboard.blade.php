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
        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-gray-900">{{ $stats['total'] }}</div>
            <div class="text-sm text-gray-500 mt-1 font-medium">Total Event</div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-amber-500">{{ $stats['pending'] }}</div>
            <div class="text-sm text-gray-500 mt-1 font-medium">Pending</div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-blue-500">{{ $stats['in_progress'] }}</div>
            <div class="text-sm text-gray-500 mt-1 font-medium">Berjalan</div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-green-500">{{ $stats['done'] }}</div>
            <div class="text-sm text-gray-500 mt-1 font-medium">Selesai</div>
        </div>
    </div>

    {{-- 5 Event Terbaru --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-900">Event Terbaru</h2>
                <p class="text-xs text-gray-400 mt-0.5">5 event terakhir yang Anda buat</p>
            </div>
            <a href="{{ route('client.events.index') }}"
                class="text-xs font-semibold text-primary-600 hover:text-primary-700 bg-primary-50 hover:bg-primary-100 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                Lihat semua
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        @if($events->isEmpty())
            <div class="text-center py-16 px-6">
                <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-gray-600 font-semibold mb-1">Belum ada event</p>
                <p class="text-gray-400 text-sm mb-4">Mulai kelola event lari pertama Anda</p>
                <a href="{{ route('client.events.create') }}" class="btn-primary inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Event Pertama
                </a>
            </div>
        @else
            <div class="divide-y divide-gray-50">
                @foreach($events as $event)
                <div class="px-6 py-4 flex items-center gap-4 hover:bg-gray-50 transition-colors group">
                    {{-- Icon --}}
                    <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 text-sm truncate">{{ $event->nama_event }}</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs text-gray-400">{{ $event->tanggal_event->format('d M Y') }}</span>
                            <span class="text-gray-300">·</span>
                            <span class="text-xs text-gray-400">{{ $event->kategori_event }}</span>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="flex-shrink-0">
                        @include('components.status-badge', ['status' => $event->status_event])
                    </div>

                    {{-- Arrow --}}
                    <a href="{{ route('client.events.show', $event) }}"
                        class="opacity-0 group-hover:opacity-100 flex-shrink-0 w-8 h-8 bg-primary-50 hover:bg-primary-100 rounded-lg flex items-center justify-center text-primary-600 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                @endforeach
            </div>

            @if($stats['total'] > 5)
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 text-center">
                <a href="{{ route('client.events.index') }}"
                    class="text-sm font-semibold text-primary-600 hover:text-primary-700 transition-colors">
                    Lihat {{ $stats['total'] - 5 }} event lainnya →
                </a>
            </div>
            @endif
        @endif
    </div>

    {{-- Aksi Cepat --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('client.events.create') }}"
            class="bg-white border border-gray-200 rounded-2xl p-5 hover:border-primary-300 hover:shadow-sm transition-all group flex items-center gap-4">
            <div class="w-11 h-11 bg-primary-50 group-hover:bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-gray-900 text-sm">Buat Event Baru</p>
                <p class="text-xs text-gray-400 mt-0.5">Ajukan event lari ke EO</p>
            </div>
        </a>

        <a href="{{ route('client.events.index') }}"
            class="bg-white border border-gray-200 rounded-2xl p-5 hover:border-primary-300 hover:shadow-sm transition-all group flex items-center gap-4">
            <div class="w-11 h-11 bg-blue-50 group-hover:bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-gray-900 text-sm">Kelola Semua Event</p>
                <p class="text-xs text-gray-400 mt-0.5">Filter, cari, & pantau event</p>
            </div>
        </a>

        <a href="{{ route('client.messages.index') }}"
            class="bg-white border border-gray-200 rounded-2xl p-5 hover:border-primary-300 hover:shadow-sm transition-all group flex items-center gap-4">
            <div class="w-11 h-11 bg-purple-50 group-hover:bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-gray-900 text-sm">Pesan dari EO</p>
                <p class="text-xs text-gray-400 mt-0.5">Cek komunikasi terbaru</p>
            </div>
        </a>
    </div>

</div>
@endsection
