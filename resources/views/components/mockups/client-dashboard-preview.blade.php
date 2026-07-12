@props([
    'compact' => false,
    'showSidebar' => false,
    'maxEvents' => 1,
])

@php
    $userName = 'Budi Santoso';
    $instansi = 'PT BUMN Energi';

    $stats = [
        'total' => 4,
        'pending' => 1,
        'in_progress' => 2,
        'done' => 1,
    ];

    $tabs = [
        ['label' => 'Semua', 'count' => $stats['total'], 'active' => true],
        ['label' => 'Pending', 'count' => $stats['pending'], 'active' => false],
        ['label' => 'Berjalan', 'count' => $stats['in_progress'], 'active' => false],
        ['label' => 'Selesai', 'count' => $stats['done'], 'active' => false],
    ];

    $events = [
        [
            'nama' => 'Jakarta Corporate Run 2026',
            'kategori' => 'Corporate Run',
            'tanggal' => '15 Mar 2026',
            'days_until' => 72,
            'status' => 'In Progress',
            'accent' => '#3b82f6',
            'progress_percent' => 62,
            'progress_done' => 5,
            'progress_total' => 8,
            'peserta_count' => 1240,
            'target_peserta' => 2000,
            'peserta_percent' => 62,
        ],
        [
            'nama' => 'Bandung Fun Run 2026',
            'kategori' => 'Fun Run',
            'tanggal' => '22 Apr 2026',
            'days_until' => 110,
            'status' => 'Pending',
            'accent' => '#f59e0b',
            'progress_percent' => 10,
            'progress_done' => 1,
            'progress_total' => 10,
            'peserta_count' => 85,
            'target_peserta' => 1500,
            'peserta_percent' => 6,
        ],
        [
            'nama' => 'Surabaya Night Run',
            'kategori' => 'Night Run',
            'tanggal' => '10 Jan 2026',
            'days_until' => null,
            'status' => 'Completed',
            'accent' => '#10b981',
            'progress_percent' => 100,
            'progress_done' => 8,
            'progress_total' => 8,
            'peserta_count' => 980,
            'target_peserta' => 1000,
            'peserta_percent' => 98,
        ],
    ];

    $upcoming = $events[0];
    $sidebarProgress = $upcoming['progress_percent'];
    $sidebarDays = $upcoming['days_until'];

    $visibleEvents = array_slice($events, 0, $maxEvents);
@endphp

<div {{ $attributes->merge(['class' => 'space-y-3 bg-slate-50']) }}>
    {{-- Banner --}}
    <div class="relative rounded-2xl overflow-hidden" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full border border-white/[0.07]"></div>
            <div class="absolute -top-4 -right-4 w-20 h-20 rounded-full border border-white/[0.07]"></div>
        </div>
        <div class="relative {{ $compact ? 'px-4 py-4' : 'px-7 py-7' }}">
            <p class="font-bold text-primary-200/60 uppercase tracking-[0.18em] mb-1.5 {{ $compact ? 'text-[8px]' : 'text-[10px]' }}">
                Portal Client · RunFlow
            </p>
            <h2 class="font-extrabold text-white tracking-tight leading-tight {{ $compact ? 'text-sm' : 'text-xl' }}">
                Halo, {{ $userName }}
            </h2>
            <p class="text-primary-200 mt-1 flex items-center gap-1 {{ $compact ? 'text-[10px]' : 'text-sm' }}">
                <svg class="{{ $compact ? 'w-2.5 h-2.5' : 'w-3.5 h-3.5' }} opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                {{ $instansi }}
            </p>
        </div>
    </div>

    {{-- Tab filters + search --}}
    <div class="flex items-center gap-1.5 flex-wrap">
        @foreach($tabs as $tab)
            <span class="inline-flex items-center gap-1 rounded-xl font-semibold
                {{ $compact ? 'px-2.5 py-1.5 text-[10px]' : 'px-4 py-2 text-sm' }}
                {{ $tab['active']
                    ? 'bg-primary-600 text-white shadow-sm shadow-primary-600/25'
                    : 'bg-white border border-slate-200 text-slate-600' }}">
                {{ $tab['label'] }}
                <span class="inline-flex items-center justify-center min-w-[16px] h-4 px-1 rounded-full font-bold
                    {{ $compact ? 'text-[9px]' : 'text-[11px]' }}
                    {{ $tab['active'] ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
                    {{ $tab['count'] }}
                </span>
            </span>
        @endforeach

        <div class="ml-auto relative">
            <svg class="absolute left-2 top-1/2 -translate-y-1/2 text-slate-400 {{ $compact ? 'w-3 h-3' : 'w-3.5 h-3.5' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <div class="bg-white border border-slate-200 rounded-xl text-slate-400 {{ $compact ? 'pl-7 pr-2 py-1.5 text-[10px] w-24' : 'pl-9 pr-3 py-2 text-sm w-36' }}">
                Cari event...
            </div>
        </div>
    </div>

    {{-- Main content --}}
    <div class="{{ $showSidebar ? 'grid grid-cols-3 gap-3' : '' }}">
        <div class="{{ $showSidebar ? 'col-span-2' : '' }} space-y-2">
            <h3 class="font-extrabold text-slate-900 tracking-tight {{ $compact ? 'text-[11px]' : 'text-base' }}">
                Event Saya
            </h3>

            @foreach($visibleEvents as $event)
                @include('components.mockups.partials.client-event-card', ['event' => $event, 'compact' => $compact])
            @endforeach
        </div>

        @if($showSidebar)
        <div class="space-y-2">
            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <div class="{{ $compact ? 'px-3 pt-3 pb-2.5' : 'px-5 pt-5 pb-4' }}">
                    <p class="font-black uppercase tracking-[0.15em] mb-2" style="color: #f97316; font-size: {{ $compact ? '8px' : '10px' }};">Event Terdekat</p>
                    <h4 class="font-extrabold text-slate-900 leading-snug {{ $compact ? 'text-[10px]' : 'text-sm' }}">{{ $upcoming['nama'] }}</h4>
                    <p class="text-slate-500 mt-0.5 {{ $compact ? 'text-[9px]' : 'text-xs' }}">15 Maret 2026</p>

                    <div class="mt-3 flex items-end gap-1.5">
                        <span class="font-black text-primary-600 leading-none tabular-nums {{ $compact ? 'text-3xl' : 'text-5xl' }}">{{ $sidebarDays }}</span>
                        <p class="font-bold text-slate-500 uppercase tracking-wide leading-tight pb-0.5 {{ $compact ? 'text-[8px]' : 'text-xs' }}">hari lagi</p>
                    </div>

                    <div class="mt-3">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-slate-400 uppercase tracking-wide {{ $compact ? 'text-[8px]' : 'text-[10px]' }}">Progres Tahapan</span>
                            <span class="font-black text-slate-600 {{ $compact ? 'text-[8px]' : 'text-[10px]' }}">{{ $sidebarProgress }}%</span>
                        </div>
                        <div class="flex gap-0.5">
                            @for($i = 0; $i < 10; $i++)
                                <div class="{{ $compact ? 'h-1.5' : 'h-2' }} flex-1 rounded-sm {{ $i < round($sidebarProgress / 10) ? 'bg-gradient-to-r from-primary-500 to-track-400' : 'bg-slate-100' }}"></div>
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="border-t border-slate-100 {{ $compact ? 'px-3 py-2' : 'px-5 py-3' }}">
                    <span class="inline-flex items-center gap-1 font-bold text-primary-600 {{ $compact ? 'text-[9px]' : 'text-xs' }}">
                        Lihat event ini
                        <svg class="{{ $compact ? 'w-3 h-3' : 'w-3.5 h-3.5' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
