@props([
    'event',
    'compact' => false,
])

@php
    $accentColor = $event['accent'];
    $progressFilled = (int) round($event['progress_percent'] / 10);
@endphp

<div class="block bg-white border border-slate-200 rounded-2xl overflow-hidden"
     style="border-left: 3px solid {{ $accentColor }};">
    <div class="{{ $compact ? 'pl-3 pr-3 pt-3 pb-2.5' : 'pl-5 pr-5 pt-5 pb-4' }}">
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0 flex-1">
                <h3 class="font-bold text-slate-900 truncate {{ $compact ? 'text-[11px]' : 'text-sm' }}">
                    {{ $event['nama'] }}
                </h3>
                <div class="flex items-center gap-1.5 mt-1 flex-wrap">
                    <span class="text-slate-400 flex items-center gap-0.5 {{ $compact ? 'text-[9px]' : 'text-xs' }}">
                        <svg class="{{ $compact ? 'w-2.5 h-2.5' : 'w-3 h-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        {{ $event['kategori'] }}
                    </span>
                    <span class="text-slate-200">·</span>
                    <span class="text-slate-400 flex items-center gap-0.5 {{ $compact ? 'text-[9px]' : 'text-xs' }}">
                        <svg class="{{ $compact ? 'w-2.5 h-2.5' : 'w-3 h-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $event['tanggal'] }}
                    </span>
                    @if(!empty($event['days_until']) && !in_array($event['status'], ['Completed', 'Rejected', 'Done', 'Cancelled']))
                        <span class="font-bold text-accent-500 bg-accent-50 px-1.5 py-0.5 rounded-full {{ $compact ? 'text-[8px]' : 'text-[11px]' }}">
                            D-{{ $event['days_until'] }}
                        </span>
                    @endif
                </div>
            </div>
            @include('components.status-badge', ['status' => $event['status']])
        </div>

        <div class="mt-3 grid grid-cols-2 gap-3 border-t border-slate-100 pt-3">
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="font-bold text-slate-400 uppercase tracking-wide {{ $compact ? 'text-[8px]' : 'text-[10px]' }}">Tahapan</span>
                    <span class="font-black text-slate-600 {{ $compact ? 'text-[8px]' : 'text-[10px]' }}">{{ $event['progress_percent'] }}%</span>
                </div>
                <div class="flex gap-0.5">
                    @for($i = 0; $i < 10; $i++)
                        <div class="{{ $compact ? 'h-1' : 'h-1.5' }} flex-1 rounded-full {{ $i < $progressFilled ? 'bg-gradient-to-r from-primary-500 to-track-400' : 'bg-slate-100' }}"></div>
                    @endfor
                </div>
                <p class="text-slate-400 mt-0.5 {{ $compact ? 'text-[8px]' : 'text-[10px]' }}">
                    {{ $event['progress_done'] }} dari {{ $event['progress_total'] }} tahap
                </p>
            </div>
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="font-bold text-slate-400 uppercase tracking-wide {{ $compact ? 'text-[8px]' : 'text-[10px]' }}">Peserta</span>
                    <span class="font-black text-slate-600 {{ $compact ? 'text-[8px]' : 'text-[10px]' }}">
                        {{ number_format($event['peserta_count']) }}<span class="text-slate-300 font-normal">/{{ number_format($event['target_peserta']) }}</span>
                    </span>
                </div>
                <div class="{{ $compact ? 'h-1' : 'h-1.5' }} bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full" style="width: {{ $event['peserta_percent'] }}%; background: #60a5fa;"></div>
                </div>
                <p class="text-slate-400 mt-0.5 {{ $compact ? 'text-[8px]' : 'text-[10px]' }}">{{ $event['peserta_percent'] }}% dari target</p>
            </div>
        </div>
    </div>

    <div class="{{ $compact ? 'px-3 py-1.5' : 'px-5 py-2.5' }} bg-slate-50/80 border-t border-slate-100 flex items-center justify-end">
        <span class="inline-flex items-center gap-1 font-bold text-primary-600 {{ $compact ? 'text-[9px]' : 'text-xs' }}">
            Lihat Detail
            <svg class="{{ $compact ? 'w-3 h-3' : 'w-3.5 h-3.5' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </span>
    </div>
</div>
