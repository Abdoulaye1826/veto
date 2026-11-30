@props([
    'items',
])

<dl {{ $attributes->class(['ui-description-list']) }}>
    @foreach($items as $item)
        <div class="ui-description-list__item">
            <dt>{{ $item['label'] }}</dt>
            <dd>{{ $item['value'] ?: '—' }}</dd>
        </div>
    @endforeach
</dl>
