@props([
    'initials',
    'size' => 'md',
])

<span {{ $attributes->class(['ui-avatar', 'ui-avatar--lg' => $size === 'lg']) }} aria-hidden="true">
    {{ $initials }}
</span>
