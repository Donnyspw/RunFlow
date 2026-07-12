@extends('layouts.app')
@section('title', 'Dashboard')
@section('nav_dashboard', 'active')

@section('content')
<div class="space-y-6">

    {{-- Command Center Banner --}}
    <div class="relative rounded-2xl overflow-hidden" style="background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #2563eb 100%);">
        {{-- Track lane decorative stripes --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute right-0 top-0 bottom-0 w-56 opacity-[0.04]"
                 style="background: repeating-linear-gradient(90deg, white 0px, white 2px, transparent 2px, transparent 22px);"></div>
            <div class="absolute -right-10 top-1/2 -translate-y-1/2 w-52 h-52 rounded-full border border-white/5"></div>
            <div class="absolute -right-4 top-1/2 -translate-y-1/2 w-36 h-36 rounded-full border border-white/5"></div>
        </div>

        <div class="relative px-7 py-7 sm:px-10 sm:py-8">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-accent-400 shrink-0"></span>
                        <span class="text-[10px] font-bold text-white/40 uppercase tracking-[0.18em]">Event Organizer Console</span>
                    </div>
                    <h1 class="text-2xl sm:text-[1.75rem] font-extrabold text-white leading-tight tracking-tight">
                        {{ auth()->user()->name }}
                    </h1>
                    <p class="text-primary-300 text-sm mt-1.5">Kelola semua event dari Client partner</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Stat filter cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        @php
            $statCards = [
                ['label' => 'Total Event', 'key' => null, 'value' => $stats['total_events'],
                 'active' => !request('status'), 'numColor' => 'text-slate-800',
                 'dotColor' => '#64748b', 'activeRing' => 'ring-2 ring-primary-100 border-primary-300'],
                ['label' => 'Pending', 'key' => 'Pending', 'value' => $stats['pending'],
                 'active' => request('status') === 'Pending', 'numColor' => 'text-amber-500',
                 'dotColor' => '#f59e0b', 'activeRing' => 'ring-2 ring-amber-100 border-amber-300'],
                ['label' => 'Berjalan', 'key' => 'In Progress', 'value' => $stats['in_progress'],
                 'active' => request('status') === 'In Progress', 'numColor' => 'text-primary-600',
                 'dotColor' => '#3b82f6', 'activeRing' => 'ring-2 ring-primary-100 border-primary-300'],
                ['label' => 'Selesai', 'key' => 'Completed', 'value' => $stats['done'],
                 'active' => request('status') === 'Completed', 'numColor' => 'text-track-500',
                 'dotColor' => '#10b981', 'activeRing' => 'ring-2 ring-track-400/20 border-track-400'],
            ];
        @endphp
        @foreach($statCards as $card)
        <a href="{{ $card['key'] ? route('eo.dashboard', array_filter(['status' => $card['key'], 'search' => request('search')])) : route('eo.dashboard', array_filter(['search' => request('search')])) }}"
           class="group bg-white border rounded-2xl px-5 py-4 transition-all hover:shadow-md
                  {{ $card['active'] ? $card['activeRing'] . ' shadow-sm' : 'border-slate-200 hover:border-slate-300' }}">
            <div class="flex items-center gap-1.5 mb-3">
                <span class="w-1.5 h-1.5 rounded-full {{ $card['active'] ? 'animate-pulse' : '' }}"
                      style="background-color: {{ $card['dotColor'] }};"></span>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $card['label'] }}</span>
            </div>
            <p class="text-[2.5rem] font-black leading-none tabular-nums {{ $card['numColor'] }}">{{ $card['value'] }}</p>
        </a>
        @endforeach
    </div>

    {{-- Main grid --}}
    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Event list --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex flex-col gap-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Semua Event</h2>
                        @if(request('search') || request('status'))
                            <p class="text-xs text-slate-400 mt-0.5">{{ $events->total() }} event ditemukan</p>
                        @endif
                    </div>
                </div>

                <form method="GET" action="{{ route('eo.dashboard') }}" class="flex gap-2">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <div class="relative flex-1">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="search" name="search" value="{{ request('search') }}"
                            class="form-input pl-9 py-2 text-sm w-full" placeholder="Cari event atau client...">
                    </div>
                </form>
            </div>

            @if(request('search') || request('status'))
            <div class="flex items-center flex-wrap gap-2">
                <span class="text-xs text-slate-400">Filter aktif:</span>
                @if(request('search'))
                    <span class="text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 px-2.5 py-1 rounded-full">"{{ request('search') }}"</span>
                @endif
                @if(request('status'))
                    <span class="text-xs font-semibold bg-primary-50 text-primary-700 border border-primary-200 px-2.5 py-1 rounded-full">{{ request('status') }}</span>
                @endif
                <a href="{{ route('eo.dashboard') }}" class="text-xs text-primary-600 font-semibold hover:underline">Reset</a>
            </div>
            @endif

            @if($events->isEmpty())
                <div class="bg-white border border-slate-200 rounded-2xl text-center py-16 px-6">
                    <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    @if(request('search') || request('status'))
                        <p class="text-slate-800 font-bold mb-1">Tidak ada event ditemukan</p>
                        <p class="text-slate-400 text-sm mb-5">Coba ubah filter atau kata kunci pencarian</p>
                        <a href="{{ route('eo.dashboard') }}" class="btn-secondary text-sm">Reset Filter</a>
                    @else
                        <p class="text-slate-800 font-bold mb-1">Belum ada event</p>
                        <p class="text-slate-400 text-sm">Event yang diajukan Client akan muncul di sini</p>
                    @endif
                </div>
            @else
                <div class="space-y-3">
                    @foreach($events as $event)
                    @php
                        $progressTotal = $event->progress->count();
                        $progressDone  = $event->progress->where('status_tahapan', 'Done')->count();
                        $progressPercent = $progressTotal > 0 ? round($progressDone / $progressTotal * 100) : 0;
                        $pesertaPercent  = $event->target_peserta > 0
                            ? min(100, round($event->peserta_count / $event->target_peserta * 100))
                            : 0;
                        $daysUntil     = (int) now()->startOfDay()->diffInDays($event->tanggal_event, false);
                        $clientInitial = strtoupper(substr($event->client->name, 0, 1));

                        $accentColor = match($event->status_event) {
                            'Pending'     => '#f59e0b',
                            'In Progress' => '#3b82f6',
                            'Completed'   => '#10b981',
                            'Rejected'    => '#f87171',
                            default       => '#94a3b8',
                        };
                    @endphp
                    <a href="{{ route('eo.events.show', $event) }}"
                       class="group block bg-white border border-slate-200 rounded-2xl hover:border-primary-200 hover:shadow-lg transition-all overflow-hidden"
                       style="border-left: 3px solid {{ $accentColor }};">
                        <div class="pl-5 pr-5 pt-5 pb-4">
                            {{-- Client + title row --}}
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white text-sm font-black shrink-0 shadow-sm"
                                     style="background: linear-gradient(135deg, #fb923c, #ea580c);">
                                    {{ $clientInitial }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <h3 class="font-bold text-slate-900 group-hover:text-primary-700 transition-colors truncate text-sm leading-snug">
                                                {{ $event->nama_event }}
                                            </h3>
                                            <p class="text-xs text-slate-400 mt-0.5 flex items-center gap-1.5 flex-wrap">
                                                <span class="font-medium text-slate-500">{{ $event->client->name }}</span>
                                                <span class="text-slate-200">·</span>
                                                <span>{{ $event->kategori_event }}</span>
                                            </p>
                                        </div>
                                        @include('components.status-badge', ['status' => $event->status_event])
                                    </div>

                                    <div class="flex items-center gap-3 mt-2 text-xs text-slate-400 flex-wrap">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $event->tanggal_event->format('d M Y') }}
                                        </span>
                                        @if($daysUntil > 0 && !in_array($event->status_event, ['Completed', 'Rejected']))
                                            <span class="font-bold text-accent-500">D-{{ $daysUntil }}</span>
                                        @elseif($daysUntil === 0 && !in_array($event->status_event, ['Completed', 'Rejected']))
                                            <span class="font-bold text-track-500">Hari ini!</span>
                                        @endif
                                    </div>
                                </div>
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
                                        {{ $progressTotal > 0 ? $progressDone . '/' . $progressTotal . ' tahap' : 'Belum ada tahapan' }}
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
                                Kelola
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                    @endforeach
                </div>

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
                    <p class="text-[10px] font-black uppercase tracking-[0.15em] mb-3" style="color: #f97316;">Race Day Terdekat</p>
                    <h3 class="font-extrabold text-slate-900 leading-snug text-sm">{{ $upcomingEvent->nama_event }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $upcomingEvent->tanggal_event->format('d F Y') }}</p>

                    @if($sidebarDays >= 0)
                    <div class="mt-4 flex items-end gap-2">
                        <span class="text-5xl font-black text-primary-600 leading-none tabular-nums">{{ $sidebarDays }}</span>
                        <div class="pb-1">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wide leading-tight">hari</p>
                            <p class="text-[11px] text-slate-400 leading-tight">menuju race day</p>
                        </div>
                    </div>
                    @endif

                    <div class="mt-4">
                        <div class="flex items-center justify-between text-[10px] mb-1.5">
                            <span class="font-bold text-slate-400 uppercase tracking-wide">Progres</span>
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
                    <a href="{{ route('eo.events.show', $upcomingEvent) }}"
                       class="inline-flex items-center gap-1.5 text-xs font-bold text-primary-600 hover:text-primary-700 transition-colors">
                        Kelola event ini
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
