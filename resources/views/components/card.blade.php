@props([
    'title' => null,
    'description' => null,
    'flush' => false,
])

<section {{ $attributes->class(['ui-card', 'ui-card--flush' => $flush]) }}>
    @if($title || isset($header))
        <div class="ui-card__header">
            @if(isset($header))
                {{ $header }}
            @else
                <div>
                    <h2 class="ui-card__heading">{{ $title }}</h2>
                    @if($description)
                        <p class="ui-card__description">{{ $description }}</p>
                    @endif
                </div>
            @endif
            @isset($actions)
                <div>{{ $actions }}</div>
            @endisset
        </div>
    @endif
    <div class="ui-card__body">{{ $slot }}</div>
    @isset($footer)
        <div class="ui-card__footer">{{ $footer }}</div>
    @endisset
</section>
