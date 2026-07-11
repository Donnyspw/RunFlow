@props([
    'size' => 'md',
    'variant' => 'default',
    'showText' => true,
    'subtitle' => null,
    'hideSubtitleOnMobile' => false,
    'href' => null,
])

@php
    $sizes = [
        'sm' => ['box' => 'w-8 h-8 rounded-lg', 'svg' => 'w-[18px] h-[18px]', 'name' => 'text-lg', 'sub' => 'text-[10px]'],
        'md' => ['box' => 'w-10 h-10 rounded-xl', 'svg' => 'w-[22px] h-[22px]', 'name' => 'text-xl', 'sub' => 'text-[11px]'],
        'lg' => ['box' => 'w-11 h-11 rounded-2xl', 'svg' => 'w-6 h-6', 'name' => 'text-2xl', 'sub' => 'text-[11px]'],
    ];
    $s = $sizes[$size] ?? $sizes['md'];

    $boxClass = match ($variant) {
        'light' => 'bg-white/10 backdrop-blur-md border border-white/20 shadow-lg shadow-black/10',
        'plain' => 'bg-transparent',
        default => 'bg-gradient-to-br from-primary-500 to-primary-700 shadow-md shadow-primary-600/25',
    };

    $textClass = match ($variant) {
        'light' => 'text-white',
        default => 'text-slate-900',
    };

    $subClass = match ($variant) {
        'light' => 'text-white/50',
        default => 'text-slate-400',
    };

    $iconColor = match ($variant) {
        'light', 'default' => 'text-white',
        'plain' => 'text-primary-600',
        default => 'text-white',
    };
@endphp

@php
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 group' . ($href ? ' hover:opacity-90 transition-opacity' : '')]) }}
>
    <div class="{{ $s['box'] }} {{ $boxClass }} flex items-center justify-center shrink-0 {{ $variant === 'light' ? 'group-hover:bg-white/15 group-hover:border-white/30 transition-all duration-300' : '' }}">
        <svg class="{{ $s['svg'] }} {{ $iconColor }}" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            {{-- Track lanes + forward flow --}}
            <path d="M4 16.5C8.5 13 15.5 13 20 16.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M4 12C8.5 8.5 15.5 8.5 20 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M4 7.5C8.5 4 15.5 4 20 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity="0.45"/>
            <path d="M17 7.5L20 7.5L20 10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="20" cy="7.5" r="1.75" fill="currentColor"/>
        </svg>
    </div>

    @if($showText)
        <div>
            <span class="font-extrabold {{ $s['name'] }} {{ $textClass }} tracking-tight block leading-none">RunFlow</span>
            @if($subtitle)
                <span class="{{ $s['sub'] }} {{ $subClass }} font-medium tracking-wide uppercase mt-0.5 block {{ $hideSubtitleOnMobile ? 'hidden sm:block' : '' }}">{{ $subtitle }}</span>
            @endif
        </div>
    @endif
</{{ $tag }}>
