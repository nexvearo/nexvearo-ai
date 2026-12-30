@props(['variant' => 'dark', 'size' => 'md'])

@php
    $isLight = $variant === 'light';
    $textColor = $isLight ? 'text-white' : 'text-secondary';
    $subColor = $isLight ? 'text-white/60' : 'text-secondary/50';
    $boxSize = $size === 'sm' ? 'size-8' : 'size-9';
    $fontSize = $size === 'sm' ? 'text-[1.1rem]' : 'text-[1.22rem]';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <span class="{{ $boxSize }} flex shrink-0 items-center justify-center rounded-[11px] {{ $isLight ? 'bg-white/10 ring-1 ring-white/20' : 'bg-[#142e6e] shadow-sm' }}">
        <svg class="size-5" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect x="5" y="5" width="8" height="8" rx="2.2" fill="#83e7ee" />
            <rect x="19" y="5" width="8" height="8" rx="2.2" fill="#ffffff" />
            <rect x="5" y="19" width="8" height="8" rx="2.2" fill="#ffffff" fill-opacity="0.9" />
            <rect x="19" y="19" width="8" height="8" rx="2.2" fill="#c6f56f" />
            <path d="M13 9H19M9 13V19M23 13V19M13 23H19" stroke="#83e7ee" stroke-width="1.8" stroke-linecap="round" />
        </svg>
    </span>
    <span class="flex flex-col leading-none">
        <span class="{{ $fontSize }} font-semibold tracking-[-0.03em] {{ $textColor }}">Nexvearo</span>
        @if ($size !== 'sm')
            <span class="text-[0.6rem] font-medium tracking-[0.14em] uppercase {{ $subColor }} mt-0.5">GPU Cloud OS</span>
        @endif
    </span>
</span>
