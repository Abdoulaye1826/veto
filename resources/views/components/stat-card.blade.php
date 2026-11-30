@props([
    'label',
    'value',
    'note' => null,
    'icon' => null,
    'trend' => null,
    'trendVariant' => 'neutral',
])

<article class="ui-stat-card">
    <div>
        <span class="ui-stat-card__label">{{ $label }}</span>
        <span class="ui-stat-card__value">{{ $value }}</span>
        @if($note)
            <span class="ui-stat-card__note">{{ $note }}</span>
        @endif
        @if($trend)
            <span class="ui-stat-card__trend ui-stat-card__trend--{{ $trendVariant }}">{{ $trend }}</span>
        @endif
    </div>
    @if($icon)
        <span class="ui-stat-card__icon" aria-hidden="true">
            <i class="bi {{ $icon }}"></i>
        </span>
    @endif
</article>
