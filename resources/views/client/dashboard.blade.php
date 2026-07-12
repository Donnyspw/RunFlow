@extends('layouts.app')
@section('title', 'Dashboard')
@section('nav_dashboard', 'active')

@section('content')
<div class="space-y-6">

    {{-- Personal Journey Banner --}}
    <div class="relative rounded-2xl overflow-hidden" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
        {{-- Decorative arcs --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-16 -right-16 w-56 h-56 rounded-full border border-white/[0.07]"></div>
            <div class="absolute -top-8 -right-8 w-36 h-36 rounded-full border border-white/[0.07]"></div>
            <div class="absolute bottom-0 left-12 w-20 h-20 rounded-full border border-white/[0.05] translate-y-1/2"></div>
        </div>

        <div class="relative px-7 py-7 sm:px-10 sm:py-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                <div>
                    <p class="text-[10px] font-bold text-primary-200/60 uppercase tracking-[0.18em] mb-2">Portal Client · RunFlow</p>
                    <h1 class="text-2xl sm:text-[1.75rem] font-extrabold text-white tracking-tight leading-tight">
                        Halo, {{ auth()->user()->name }}
                    </h1>
                    @if(auth()->user()->clientProfile?->nama_instansi)
                        <p class="text-primary-200 text-sm mt-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            {{ auth()->user()->clientProfile->nama_instansi }}
                        </p>
                    @else
                        <p class="text-white/50 text-sm mt-1.5">Kelola semua event lari Anda dari satu tempat</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Tab-style filter + search --}}
    <div class="flex items-center gap-2 flex-wrap">
        @php
            $tabs = [
                ['label' => 'Semua',    'key' => null,         'count' => $stats['total'],       'active' => !request('status')],
                ['label' => 'Pending',  'key' => 'Pending',    'count' => $stats['pending'],     'active' => request('status') === 'Pending'],
                ['label' => 'Berjalan', 'key' => 'In Progress','count' => $stats['in_progress'], 'active' => request('status') === 'In Progress'],
                ['label' => 'Selesai',  'key' => 'Completed',  'count' => $stats['done'],        'active' => request('status') === 'Completed'],
            ];
        @endphp
        @foreach($tabs as $tab)
        <a href="{{ $tab['key'] ? route('client.dashboard', array_filter(['status' => $tab['key'], 'q' => request('q')])) : route('client.dashboard', array_filter(['q' => request('q')])) }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold transition-all
                  {{ $tab['active']
                      ? 'bg-primary-600 text-white shadow-sm shadow-primary-600/25'
                      : 'bg-white border border-slate-200 text-slate-600 hover:border-slate-300 hover:text-slate-800' }}">
            {{ $tab['label'] }}
            <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold
                  {{ $tab['active'] ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
                {{ $tab['count'] }}
            </span>
        </a>
        @endforeach

        <form method="GET" action="{{ route('client.dashboard') }}" class="ml-auto">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari event..."
                    class="form-input pl-9 py-2 text-sm w-full sm:w-44">
            </div>
        </form>
    </div>

    @if(request('q'))
    <div class="flex items-center gap-2">
        <span class="text-xs text-slate-400">Hasil untuk:</span>
        <span class="text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 px-2.5 py-1 rounded-full">"{{ request('q') }}"</span>
        <a href="{{ route('client.dashboard', array_filter(['status' => request('status')])) }}" class="text-xs text-primary-600 font-semibold hover:underline">Reset</a>
    </div>
    @endif

    {{-- Main grid --}}
    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Event list --}}
        <div class="lg:col-span-2 space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Event Saya</h2>
                    @if(request('status') || request('q'))
                        <p class="text-xs text-slate-400 mt-0.5">{{ $events->total() }} event ditemukan</p>
                    @endif
                </div>
            </div>

            @if($events->isEmpty())
                <div class="bg-white border border-slate-200 rounded-2xl text-center py-16 px-6">
                    <div class="w-14 h-14 bg-primary-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    @if(request('status') || request('q'))
                        <p class="text-slate-800 font-bold mb-1">Tidak ada event ditemukan</p>
                        <p class="text-slate-400 text-sm mb-5">Coba ubah filter atau kata kunci pencarian</p>
                        <a href="{{ route('client.dashboard') }}" class="btn-secondary text-sm">Reset Filter</a>
                    @else
                        <p class="text-slate-800 font-bold mb-2">Belum ada event</p>
                        <p class="text-slate-400 text-sm mb-5 max-w-xs mx-auto">Ajukan event lari pertama Anda ke Event Organizer partner RunFlow</p>
                        <a href="{{ route('client.events.create') }}" class="btn-primary inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Buat Event Pertama
                        </a>
                    @endif
                </div>
            @else
                @foreach($events as $event)
                @php
                    $progressTotal = $event->progress->count();
                    $progressDone  = $event->progress->where('status_tahapan', 'Done')->count();
                    $progressPercent = $progressTotal > 0 ? round($progressDone / $progressTotal * 100) : 0;
                    $pesertaPercent  = $event->target_peserta > 0
                        ? min(100, round($event->peserta_count / $event->target_peserta * 100))
                        : 0;
                    $daysUntil = (int) now()->startOfDay()->diffInDays($event->tanggal_event, false);

                    $accentColor = match($event->status_event) {
                        'Pending'     => '#f59e0b',
                        'In Progress' => '#3b82f6',
                        'Completed'   => '#10b981',
                        'Rejected'    => '#f87171',
                        default       => '#94a3b8',
                    };
                @endphp
                <a href="{{ route('client.events.show', $event) }}"
                   class="group block bg-white border border-slate-200 rounded-2xl hover:border-primary-200 hover:shadow-md transition-all overflow-hidden"
                   style="border-left: 3px solid {{ $accentColor }};">
                    <div class="pl-5 pr-5 pt-5 pb-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-slate-900 group-hover:text-primary-700 transition-colors truncate">
                                    {{ $event->nama_event }}
                                </h3>
                                <div class="flex items-center gap-2 mt-1.5 flex-wrap">
                                    <span class="text-xs text-slate-400 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                        {{ $event->kategori_event }}
                                    </span>
                                    <span class="text-slate-200">·</span>
                                    <span class="text-xs text-slate-400 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $event->tanggal_event->format('d M Y') }}
                                    </span>
                                    @if($daysUntil >= 0 && !in_array($event->status_event, ['Completed', 'Rejected']))
                                        <span class="text-[11px] font-bold text-accent-500 bg-accent-50 px-2 py-0.5 rounded-full">
                                            D-{{ $daysUntil }}
                                        </span>
                                    @endif
                                    @if($event->status_event === 'In Progress' && $event->peserta_count === 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-100 text-amber-800">Incomplete Data</span>
                                    @endif
                                </div>
                            </div>
                            @include('components.status-badge', ['status' => $event->status_event])
                        </div>

                        {{-- Segmented progress + peserta --}}
                        <div class="mt-4 grid grid-cols-2 gap-4 border-t border-slate-100 pt-4">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Tahapan</span>
                                    <span class="text-[10px] font-black text-slate-600">{{ $progressPercent }}%</span>
                                </div>
                                <div class="flex gap-0.5">
                                    @for($i = 0; $i < 10; $i++)
                                        <div class="h-1.5 flex-1 rounded-full {{ $i < round($progressPercent / 10) ? 'bg-gradient-to-r from-primary-500 to-track-400' : 'bg-slate-100' }}"></div>
                                    @endfor
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1">
                                    {{ $progressTotal > 0 ? $progressDone . ' dari ' . $progressTotal . ' tahap' : 'Belum ada tahapan' }}
                                </p>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Peserta</span>
                                    <span class="text-[10px] font-black text-slate-600">
                                        {{ number_format($event->peserta_count) }}<span class="text-slate-300 font-normal">/{{ number_format($event->target_peserta) }}</span>
                                    </span>
                                </div>
                                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $pesertaPercent }}%; background: #60a5fa;"></div>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1">{{ $pesertaPercent }}% dari target</p>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 py-2.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-end">
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-primary-600 group-hover:gap-2 transition-all">
                            Lihat Detail
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                </a>
                @endforeach

                @if($events->hasPages())
                <div class="flex items-center justify-between flex-wrap gap-2 pt-2">
                    <p class="text-xs text-slate-400">
                        {{ $events->firstItem() }}–{{ $events->lastItem() }} dari {{ $events->total() }}
                    </p>
                    <div>{{ $events->links() }}</div>
                </div>
                @endif
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">

            {{-- Upcoming event countdown --}}
            @if($upcomingEvent)
            @php
                $sidebarDays = (int) now()->startOfDay()->diffInDays($upcomingEvent->tanggal_event, false);
                $sidebarProgress = $upcomingEvent->progress->count() > 0
                    ? round($upcomingEvent->progress->where('status_tahapan', 'Done')->count() / $upcomingEvent->progress->count() * 100)
                    : 0;
            @endphp
            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <div class="px-5 pt-5 pb-4">
                    <p class="text-[10px] font-black uppercase tracking-[0.15em] mb-3" style="color: #f97316;">Event Terdekat</p>
                    <h3 class="font-extrabold text-slate-900 leading-snug text-sm">{{ $upcomingEvent->nama_event }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $upcomingEvent->tanggal_event->format('d F Y') }}</p>

                    @if($sidebarDays >= 0)
                    <div class="mt-4 flex items-end gap-2">
                        <span class="text-5xl font-black text-primary-600 leading-none tabular-nums">{{ $sidebarDays }}</span>
                        <div class="pb-1">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wide leading-tight">hari lagi</p>
                        </div>
                    </div>
                    @endif

                    <div class="mt-4">
                        <div class="flex items-center justify-between text-[10px] mb-1.5">
                            <span class="font-bold text-slate-400 uppercase tracking-wide">Progres Tahapan</span>
                            <span class="font-black text-slate-600">{{ $sidebarProgress }}%</span>
                        </div>
                        <div class="flex gap-0.5">
                            @for($i = 0; $i < 10; $i++)
                                <div class="h-2 flex-1 rounded-sm {{ $i < round($sidebarProgress / 10) ? 'bg-gradient-to-r from-primary-500 to-track-400' : 'bg-slate-100' }}"></div>
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="border-t border-slate-100 px-5 py-3">
                    <a href="{{ route('client.events.show', $upcomingEvent) }}"
                       class="inline-flex items-center gap-1.5 text-xs font-bold text-primary-600 hover:text-primary-700 transition-colors">
                        Lihat event ini
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
