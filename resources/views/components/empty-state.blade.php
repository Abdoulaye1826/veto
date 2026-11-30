@props([
    'icon' => 'bi-inbox',
    'title',
    'description' => null,
])

<div class="ui-empty-state">
    <i class="ui-empty-state__icon bi {{ $icon }}" aria-hidden="true"></i>
    <h3 class="ui-empty-state__title">{{ $title }}</h3>
    @if($description)
        <p class="ui-empty-state__description">{{ $description }}</p>
    @endif
    {{ $slot }}
</div>
