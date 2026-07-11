@extends('layouts.app')
@section('title', 'Dashboard')
@section('nav_dashboard', 'active')

@section('content')
<div class="space-y-6">

    {{-- Welcome banner --}}
    <div class="rounded-2xl overflow-hidden relative" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
        <div class="absolute inset-0 opacity-[0.07]" style="background-image: linear-gradient(rgba(255,255,255,.15) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.15) 1px, transparent 1px); background-size: 40px 40px;"></div>
        <div class="relative px-6 py-6 sm:px-8 sm:py-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
            <div>
                <p class="text-[11px] font-bold text-accent-400 uppercase tracking-widest mb-2">Dashboard Event Organizer</p>
                <h1 class="text-2xl sm:text-[1.65rem] font-extrabold text-white tracking-tight">{{ auth()->user()->name }}</h1>
                <p class="text-white/50 text-sm mt-1">Kelola semua event dari Client partner</p>
            </div>
            <a href="{{ route('eo.data-peserta') }}"
                class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/15 border border-white/20 text-white font-bold text-sm px-5 py-2.5 rounded-xl transition-all shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Data Peserta
            </a>
        </div>
    </div>

    {{-- Stat filters --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        @php
            $filters = [
                ['label' => 'Total Event', 'key' => null, 'value' => $stats['total_events'], 'color' => 'text-slate-900', 'active' => !request('status')],
                ['label' => 'Pending', 'key' => 'Pending', 'value' => $stats['pending'], 'color' => 'text-amber-500', 'active' => request('status') === 'Pending'],
                ['label' => 'Berjalan', 'key' => 'In Progress', 'value' => $stats['in_progress'], 'color' => 'text-primary-600', 'active' => request('status') === 'In Progress'],
                ['label' => 'Selesai', 'key' => 'Done', 'value' => $stats['done'], 'color' => 'text-track-500', 'active' => request('status') === 'Done'],
            ];
        @endphp
        @foreach($filters as $filter)
        <a href="{{ $filter['key'] ? route('eo.dashboard', array_filter(['status' => $filter['key'], 'search' => request('search')])) : route('eo.dashboard', array_filter(['search' => request('search')])) }}"
           class="bg-white border rounded-2xl px-5 py-4 transition-all hover:shadow-md {{ $filter['active'] ? 'border-primary-300 ring-2 ring-primary-100 shadow-sm' : 'border-slate-200 hover:border-slate-300' }}">
            <p class="text-3xl font-extrabold {{ $filter['color'] }} leading-none">{{ $filter['value'] }}</p>
            <p class="text-xs text-slate-500 font-semibold mt-1.5 uppercase tracking-wide">{{ $filter['label'] }}</p>
        </a>
        @endforeach
    </div>

    {{-- Main grid --}}
    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Event list --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex flex-col gap-3">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Semua Event</h2>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $events->total() }} event ditemukan</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('eo.dashboard') }}" class="flex flex-col sm:flex-row gap-2">
                    <div class="relative flex-1">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="search" name="search" value="{{ request('search') }}"
                            class="form-input pl-9 py-2 text-sm w-full" placeholder="Cari event atau client...">
                    </div>
                    <select name="status" class="form-input py-2 text-sm sm:w-40">
                        <option value="">Semua Status</option>
                        @foreach(['Pending', 'In Progress', 'Done', 'Cancelled'] as $s)
                            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-primary py-2 shrink-0">Filter</button>
                </form>
            </div>

            @if(request('search') || request('status'))
            <div class="flex items-center flex-wrap gap-2">
                <span class="text-xs text-slate-400">Filter:</span>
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
                        $progressDone = $event->progress->where('status_tahapan', 'Done')->count();
                        $progressPercent = $progressTotal > 0 ? round($progressDone / $progressTotal * 100) : 0;
                        $pesertaPercent = $event->target_peserta > 0
                            ? min(100, round($event->peserta_count / $event->target_peserta * 100))
                            : 0;
                        $daysUntil = (int) now()->startOfDay()->diffInDays($event->tanggal_event, false);
                        $clientInitial = strtoupper(substr($event->client->name, 0, 1));
                    @endphp
                    <a href="{{ route('eo.events.show', $event) }}"
                       class="group block bg-white border border-slate-200 rounded-2xl p-5 hover:border-primary-200 hover:shadow-md transition-all {{ $event->status_event === 'Pending' ? 'ring-1 ring-amber-100' : '' }}">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap mb-1">
                                    <h3 class="font-bold text-slate-900 group-hover:text-primary-700 transition-colors truncate">{{ $event->nama_event }}</h3>
                                    @if($event->status_event === 'Pending')
                                        <span class="text-[10px] font-bold uppercase tracking-wide text-amber-600 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full shrink-0">Perlu tindakan</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-400 flex items-center flex-wrap gap-x-2 gap-y-0.5">
                                    <span>{{ $event->kategori_event }}</span>
                                    <span class="text-slate-300">·</span>
                                    <span>{{ $event->tanggal_event->format('d M Y') }}</span>
                                    @if($daysUntil > 0 && !in_array($event->status_event, ['Done', 'Cancelled']))
                                        <span class="text-slate-300">·</span>
                                        <span class="text-accent-500 font-semibold">D-{{ $daysUntil }}</span>
                                    @elseif($daysUntil === 0 && !in_array($event->status_event, ['Done', 'Cancelled']))
                                        <span class="text-slate-300">·</span>
                                        <span class="text-track-500 font-semibold">Hari ini</span>
                                    @endif
                                </p>
                            </div>
                            @include('components.status-badge', ['status' => $event->status_event])
                        </div>

                        {{-- Client row --}}
                        <div class="flex items-center gap-2.5 mb-4 pb-4 border-b border-slate-100">
                            <div class="w-8 h-8 rounded-full bg-accent-100 flex items-center justify-center text-accent-700 text-xs font-bold shrink-0">
                                {{ $clientInitial }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-700 truncate">{{ $event->client->name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">
                                    {{ $event->client->clientProfile?->nama_instansi ?? $event->client->email }}
                                </p>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1.5">
                                    <span class="font-semibold text-slate-500 uppercase tracking-wide">Tahapan</span>
                                    <span class="font-bold text-slate-700">{{ $progressPercent }}%</span>
                                </div>
                                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-primary-500 to-track-400 rounded-full" style="width: {{ $progressPercent }}%"></div>
                                </div>
                                @if($progressTotal > 0)
                                    <p class="text-[10px] text-slate-400 mt-1">{{ $progressDone }}/{{ $progressTotal }} tahap selesai</p>
                                @else
                                    <p class="text-[10px] text-slate-400 mt-1">Belum ada tahapan</p>
                                @endif
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1.5">
                                    <span class="font-semibold text-slate-500 uppercase tracking-wide">Peserta</span>
                                    <span class="font-bold text-slate-700">{{ number_format($event->peserta_count) }}<span class="text-slate-400 font-medium"> / {{ number_format($event->target_peserta) }}</span></span>
                                </div>
                                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-primary-400 rounded-full" style="width: {{ $pesertaPercent }}%"></div>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1">{{ $pesertaPercent }}% dari target</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <span class="text-xs text-slate-400">Kelola event ini</span>
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-primary-600 group-hover:gap-2 transition-all">
                                Buka
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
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
            @if($stats['pending'] > 0)
            <a href="{{ route('eo.dashboard', ['status' => 'Pending']) }}"
               class="block bg-amber-50 border border-amber-200 rounded-2xl p-5 hover:border-amber-300 hover:shadow-md transition-all group">
                <p class="text-[11px] font-bold text-amber-600 uppercase tracking-widest mb-2">Perlu Tindakan</p>
                <p class="text-3xl font-extrabold text-amber-600 leading-none">{{ $stats['pending'] }}</p>
                <p class="text-sm text-slate-600 mt-2">Event pending menunggu diproses</p>
                <span class="mt-3 inline-flex items-center gap-1 text-xs font-bold text-amber-700 group-hover:gap-2 transition-all">
                    Lihat semua
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>
            @endif

            @if($upcomingEvent)
            @php
                $sidebarDays = (int) now()->startOfDay()->diffInDays($upcomingEvent->tanggal_event, false);
                $sidebarProgress = $upcomingEvent->progress->count() > 0
                    ? round($upcomingEvent->progress->where('status_tahapan', 'Done')->count() / $upcomingEvent->progress->count() * 100)
                    : 0;
            @endphp
            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-[11px] font-bold text-accent-500 uppercase tracking-widest mb-3">Race Day Terdekat</p>
                <h3 class="font-extrabold text-slate-900 leading-snug">{{ $upcomingEvent->nama_event }}</h3>
                <p class="text-sm text-slate-500 mt-1">{{ $upcomingEvent->tanggal_event->format('d F Y') }}</p>
                @if($sidebarDays >= 0)
                    <p class="text-2xl font-extrabold text-primary-600 mt-3">D-{{ $sidebarDays }}</p>
                    <p class="text-xs text-slate-400">hari menuju race day</p>
                @endif
                <div class="mt-4">
                    <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-primary-500 to-track-400 rounded-full" style="width: {{ $sidebarProgress }}%"></div>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">{{ $sidebarProgress }}% tahapan selesai</p>
                </div>
                <a href="{{ route('eo.events.show', $upcomingEvent) }}"
                   class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-primary-600 hover:text-primary-700">
                    Kelola event
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            @endif

            @if($unreadCount > 0)
            <a href="{{ route('eo.messages.index') }}"
               class="block bg-white border border-slate-200 rounded-2xl p-5 hover:border-primary-200 hover:shadow-md transition-all group">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-slate-900 group-hover:text-primary-700 transition-colors">{{ $unreadCount }} pesan belum dibaca</p>
                        <p class="text-xs text-slate-400 mt-0.5">Dari Client — tap untuk balas</p>
                    </div>
                </div>
            </a>
            @endif

            <a href="{{ route('eo.users.index') }}"
               class="block bg-white border border-slate-200 rounded-2xl p-5 hover:border-primary-200 hover:shadow-md transition-all group">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2">Client Terdaftar</p>
                <p class="text-3xl font-extrabold text-slate-900 leading-none">{{ $stats['total_clients'] }}</p>
                <p class="text-xs text-slate-400 mt-2">Kelola akun Client partner</p>
                <span class="mt-3 inline-flex items-center gap-1 text-xs font-bold text-primary-600 group-hover:gap-2 transition-all">
                    Lihat pengguna
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>
        </div>
    </div>
</div>
@endsection
