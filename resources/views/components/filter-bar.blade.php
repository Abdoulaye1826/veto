@props([
    'method' => 'GET',
    'action' => null,
])

<form method="{{ $method }}" @if($action) action="{{ $action }}" @endif {{ $attributes->class(['ui-filter-bar']) }}>
    {{ $slot }}
</form>
