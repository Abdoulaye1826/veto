@props([
    'title',
    'description' => null,
])

<section class="ui-form-section">
    <div>
        <h2 class="ui-form-section__title">{{ $title }}</h2>
        @if($description)
            <p class="ui-form-section__description">{{ $description }}</p>
        @endif
    </div>
    <div class="ui-form-section__fields">
        {{ $slot }}
    </div>
</section>
