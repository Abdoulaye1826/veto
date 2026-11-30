@props([
    'id',
    'label',
    'required' => false,
    'hint' => null,
    'error' => null,
])

<div {{ $attributes->class(['ui-form-field']) }}>
    <label class="ui-form-field__label" for="{{ $id }}">
        {{ $label }}
        @if($required)
            <span class="ui-required" aria-label="obligatoire">*</span>
        @endif
    </label>
    {{ $slot }}
    @if($hint)
        <p class="ui-form-hint" id="{{ $id }}-hint">{{ $hint }}</p>
    @endif
    @if($error)
        <p class="ui-form-error" id="{{ $id }}-error" role="alert">{{ $error }}</p>
    @endif
</div>
