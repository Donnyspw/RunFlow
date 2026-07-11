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
                <p class="text-[11px] font-bold text-accent-400 uppercase tracking-widest mb-2">Dashboard Client</p>
                <h1 class="text-2xl sm:text-[1.65rem] font-extrabold text-white tracking-tight">{{ auth()->user()->name }}</h1>
                @if(auth()->user()->clientProfile?->nama_instansi)
                    <p class="text-primary-200 text-sm mt-1">{{ auth()->user()->clientProfile->nama_instansi }}</p>
                @else
                    <p class="text-white/50 text-sm mt-1">Kelola event lari Anda dari satu tempat</p>
                @endif
            </div>
            <a href="{{ route('client.events.create') }}"
                class="inline-flex items-center justify-center gap-2 bg-white text-primary-700 hover:bg-primary-50 font-bold text-sm px-5 py-2.5 rounded-xl transition-all shadow-lg shadow-black/10 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Event Baru
            </a>
        </div>
    </div>

    {{-- Stat filters --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        @php
            $filters = [
                ['label' => 'Total Event', 'key' => null, 'value' => $stats['total'], 'color' => 'text-slate-900', 'active' => !request('status')],
                ['label' => 'Pending', 'key' => 'Pending', 'value' => $stats['pending'], 'color' => 'text-amber-500', 'active' => request('status') === 'Pending'],
                ['label' => 'Berjalan', 'key' => 'In Progress', 'value' => $stats['in_progress'], 'color' => 'text-primary-600', 'active' => request('status') === 'In Progress'],
                ['label' => 'Selesai', 'key' => 'Done', 'value' => $stats['done'], 'color' => 'text-track-500', 'active' => request('status') === 'Done'],
            ];
        @endphp
        @foreach($filters as $filter)
        <a href="{{ $filter['key'] ? route('client.dashboard', ['status' => $filter['key']]) : route('client.dashboard') }}"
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
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Event Saya</h2>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $events->total() }} event{{ $events->total() !== 1 ? '' : '' }} ditemukan</p>
                </div>
                <form method="GET" action="{{ route('client.dashboard') }}" class="flex gap-2">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari event..."
                        class="form-input py-2 text-sm w-full sm:w-52">
                </form>
            </div>

            @if(request('status') || request('q'))
            <div class="flex items-center flex-wrap gap-2">
                <span class="text-xs text-slate-400">Filter:</span>
                @if(request('status'))
                    <span class="text-xs font-semibold bg-primary-50 text-primary-700 border border-primary-200 px-2.5 py-1 rounded-full">{{ request('status') }}</span>
                @endif
                @if(request('q'))
                    <span class="text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 px-2.5 py-1 rounded-full">"{{ request('q') }}"</span>
                @endif
                <a href="{{ route('client.dashboard') }}" class="text-xs text-primary-600 font-semibold hover:underline">Reset</a>
            </div>
            @endif

            @if($events->isEmpty())
                <div class="bg-white border border-slate-200 rounded-2xl text-center py-16 px-6">
                    <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    @if(request('status') || request('q'))
                        <p class="text-slate-800 font-bold mb-1">Tidak ada event ditemukan</p>
                        <p class="text-slate-400 text-sm mb-5">Coba ubah filter atau kata kunci pencarian</p>
                        <a href="{{ route('client.dashboard') }}" class="btn-secondary text-sm">Reset Filter</a>
                    @else
                        <p class="text-slate-800 font-bold mb-1">Belum ada event</p>
                        <p class="text-slate-400 text-sm mb-5">Ajukan event lari pertama Anda ke Event Organizer</p>
                        <a href="{{ route('client.events.create') }}" class="btn-primary inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Buat Event Pertama
                        </a>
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
                    @endphp
                    <a href="{{ route('client.events.show', $event) }}"
                       class="group block bg-white border border-slate-200 rounded-2xl p-5 hover:border-primary-200 hover:shadow-md transition-all">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="min-w-0">
                                <h3 class="font-bold text-slate-900 group-hover:text-primary-700 transition-colors truncate">{{ $event->nama_event }}</h3>
                                <p class="text-xs text-slate-400 mt-1 flex items-center flex-wrap gap-x-2 gap-y-0.5">
                                    <span>{{ $event->kategori_event }}</span>
                                    <span class="text-slate-300">·</span>
                                    <span>{{ $event->tanggal_event->format('d M Y') }}</span>
                                    @if($daysUntil >= 0 && $event->status_event !== 'Done' && $event->status_event !== 'Cancelled')
                                        <span class="text-slate-300">·</span>
                                        <span class="text-accent-500 font-semibold">D-{{ $daysUntil }}</span>
                                    @endif
                                </p>
                            </div>
                            @include('components.status-badge', ['status' => $event->status_event])
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1.5">
                                    <span class="font-semibold text-slate-500 uppercase tracking-wide">Tahapan</span>
                                    <span class="font-bold text-slate-700">{{ $progressPercent }}%</span>
                                </div>
                                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-primary-500 to-track-400 rounded-full transition-all" style="width: {{ $progressPercent }}%"></div>
                                </div>
                                @if($progressTotal > 0)
                                    <p class="text-[10px] text-slate-400 mt-1">{{ $progressDone }} dari {{ $progressTotal }} tahap selesai</p>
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
                                    <div class="h-full bg-primary-400 rounded-full transition-all" style="width: {{ $pesertaPercent }}%"></div>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1">{{ $pesertaPercent }}% dari target</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="text-xs text-slate-400">Klik untuk lihat detail</span>
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-primary-600 group-hover:gap-2 transition-all">
                                Detail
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
            @if($upcomingEvent)
            @php
                $sidebarDays = (int) now()->startOfDay()->diffInDays($upcomingEvent->tanggal_event, false);
                $sidebarProgress = $upcomingEvent->progress->count() > 0
                    ? round($upcomingEvent->progress->where('status_tahapan', 'Done')->count() / $upcomingEvent->progress->count() * 100)
                    : 0;
            @endphp
            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-[11px] font-bold text-accent-500 uppercase tracking-widest mb-3">Event Terdekat</p>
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
                <a href="{{ route('client.events.show', $upcomingEvent) }}"
                   class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-primary-600 hover:text-primary-700">
                    Lihat event
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            @endif

            @if($unreadCount > 0)
            <a href="{{ route('client.messages.index') }}"
               class="block bg-white border border-slate-200 rounded-2xl p-5 hover:border-primary-200 hover:shadow-md transition-all group">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-slate-900 group-hover:text-primary-700 transition-colors">{{ $unreadCount }} pesan belum dibaca</p>
                        <p class="text-xs text-slate-400 mt-0.5">Dari Event Organizer — tap untuk balas</p>
                    </div>
                </div>
            </a>
            @endif

            <div class="bg-primary-50 border border-primary-100 rounded-2xl p-5">
                <p class="font-bold text-slate-900 text-sm">Butuh event baru?</p>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">Ajukan event lari ke EO partner RunFlow. Proses mulai dari upload TOR.</p>
                <a href="{{ route('client.events.create') }}"
                   class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-primary-700 hover:text-primary-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Event Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
