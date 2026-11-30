@props([
    'id',
    'name',
    'label',
    'value' => '',
    'rows' => 4,
    'placeholder' => null,
    'required' => false,
    'hint' => null,
    'error' => null,
])

<div class="ui-form-field">
    <label class="ui-form-field__label" for="{{ $id }}">
        {{ $label }}
        @if($required)
            <span class="ui-required" aria-label="obligatoire">*</span>
        @endif
    </label>
    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if($placeholder) placeholder="{{ $placeholder }}" @endif
        @if($required) required @endif
        aria-invalid="{{ $error ? 'true' : 'false' }}"
        @if($error) aria-describedby="{{ $id }}-error" @elseif($hint) aria-describedby="{{ $id }}-hint" @endif
        {{ $attributes->class(['ui-field']) }}
    >{{ $value }}</textarea>
    @if($hint)
        <p class="ui-form-hint" id="{{ $id }}-hint">{{ $hint }}</p>
    @endif
    @if($error)
        <p class="ui-form-error" id="{{ $id }}-error" role="alert">{{ $error }}</p>
    @endif
</div>
