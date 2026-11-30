@props([
    'id',
    'name',
    'label',
    'checked' => false,
    'error' => null,
])

<div class="ui-form-field">
    <label class="ui-form-check" for="{{ $id }}">
        <input
            id="{{ $id }}"
            type="checkbox"
            name="{{ $name }}"
            value="1"
            @checked($checked)
            @if($error) aria-describedby="{{ $id }}-error" aria-invalid="true" @endif
            {{ $attributes }}
        >
        <span>{{ $label }}</span>
    </label>
    @if($error)
        <p class="ui-form-error" id="{{ $id }}-error" role="alert">{{ $error }}</p>
    @endif
</div>
