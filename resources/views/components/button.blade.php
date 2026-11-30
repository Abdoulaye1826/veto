@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'icon' => null,
    'block' => false,
    'loading' => false,
])

@php
    $classes = [
        'ui-button',
        'ui-button--'.$variant,
        'ui-button--sm' => $size === 'sm',
        'ui-button--block' => $block,
        'ui-button--loading' => $loading,
    ];
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if($icon)
            <i class="bi {{ $icon }}" aria-hidden="true"></i>
        @endif
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        @disabled($loading)
        aria-busy="{{ $loading ? 'true' : 'false' }}"
        {{ $attributes->class($classes) }}
    >
        @if($loading)
            <span class="ui-button__spinner" aria-hidden="true"></span>
        @endif
        @if($icon)
            <i class="bi {{ $icon }}" aria-hidden="true"></i>
        @endif
        {{ $slot }}
    </button>
@endif
