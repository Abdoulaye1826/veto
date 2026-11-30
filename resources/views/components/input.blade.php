@props([
    'id',
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'placeholder' => null,
    'required' => false,
    'hint' => null,
    'error' => null,
    'autocomplete' => null,
])

<div class="ui-form-field">
    <label class="ui-form-field__label" for="{{ $id }}">
        {{ $label }}
        @if($required)
            <span class="ui-required" aria-label="obligatoire">*</span>
        @endif
    </label>
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $value }}"
        @if($placeholder) placeholder="{{ $placeholder }}" @endif
        @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if($required) required @endif
        aria-invalid="{{ $error ? 'true' : 'false' }}"
        @if($error) aria-describedby="{{ $id }}-error" @elseif($hint) aria-describedby="{{ $id }}-hint" @endif
        {{ $attributes->class(['ui-field']) }}
    >
    @if($hint)
        <p class="ui-form-hint" id="{{ $id }}-hint">{{ $hint }}</p>
    @endif
    @if($error)
        <p class="ui-form-error" id="{{ $id }}-error" role="alert">{{ $error }}</p>
    @endif
</div>
