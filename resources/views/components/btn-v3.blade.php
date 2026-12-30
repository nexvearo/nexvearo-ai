@props([
    'href' => '#',
    'variant' => 'secondary',
    'size' => 'lg',
    'type' => 'link',
])

@php
    $variantClass = match ($variant) {
        'white' => 'btn-v3-white',
        'navy' => 'btn-v3-navy',
        'stone' => 'btn-v3-stone',
        default => 'btn-v3-secondary',
    };
    $sizeClass = $size === 'sm' ? 'btn-v3-sm' : '';
@endphp

@if ($type === 'button' || $type === 'submit')
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "btn-v3 {$variantClass} {$sizeClass}"]) }}>
        <span class="btn-v3-icon" aria-hidden="true">
            <svg class="btn-v3-arrow btn-v3-arrow-primary size-4" viewBox="0 0 20 20" fill="none">
                <path d="M4.5 10h11m0 0-4.25-4.25M15.5 10l-4.25 4.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <svg class="btn-v3-arrow btn-v3-arrow-secondary size-4" viewBox="0 0 20 20" fill="none">
                <path d="M4.5 10h11m0 0-4.25-4.25M15.5 10l-4.25 4.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
        <span class="btn-v3-text">{{ $slot }}</span>
    </button>
@else
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "btn-v3 {$variantClass} {$sizeClass}"]) }}>
        <span class="btn-v3-icon" aria-hidden="true">
            <svg class="btn-v3-arrow btn-v3-arrow-primary size-4" viewBox="0 0 20 20" fill="none">
                <path d="M4.5 10h11m0 0-4.25-4.25M15.5 10l-4.25 4.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <svg class="btn-v3-arrow btn-v3-arrow-secondary size-4" viewBox="0 0 20 20" fill="none">
                <path d="M4.5 10h11m0 0-4.25-4.25M15.5 10l-4.25 4.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
        <span class="btn-v3-text">{{ $slot }}</span>
    </a>
@endif
