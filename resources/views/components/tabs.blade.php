@props([
    'tabs',
    'active' => null,
    'label' => 'Sections de la fiche',
])

<nav class="ui-tabs" aria-label="{{ $label }}">
    @foreach($tabs as $tab)
        <a
            href="#{{ $tab['id'] }}"
            class="ui-tab {{ ($active ?? ($loop->first ? $tab['id'] : null)) === $tab['id'] ? 'is-active' : '' }}"
            @if(($active ?? ($loop->first ? $tab['id'] : null)) === $tab['id']) aria-current="location" @endif
        >
            {{ $tab['label'] }}
        </a>
    @endforeach
</nav>
