@props([
    'title',
    'description' => null,
    'breadcrumbs' => [],
])

<header class="page-heading">
    <div class="page-heading__copy">
        @if($breadcrumbs)
            <nav class="breadcrumbs" aria-label="Fil d’Ariane">
                @foreach($breadcrumbs as $breadcrumb)
                    @if($loop->last)
                        <span aria-current="page">{{ $breadcrumb['label'] }}</span>
                    @else
                        <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a>
                        <span aria-hidden="true">/</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <h1 class="page-heading__title">{{ $title }}</h1>
        @if($description)
            <p class="page-heading__description">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="page-heading__actions">{{ $actions }}</div>
    @endisset
</header>
