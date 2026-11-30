@props([
    'id',
    'name',
    'label',
    'options' => [],
    'value' => '',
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
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if($required) required @endif
        aria-invalid="{{ $error ? 'true' : 'false' }}"
        @if($error) aria-describedby="{{ $id }}-error" @elseif($hint) aria-describedby="{{ $id }}-hint" @endif
        {{ $attributes->class(['ui-field']) }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach
        {{ $slot }}
    </select>
    @if($hint)
        <p class="ui-form-hint" id="{{ $id }}-hint">{{ $hint }}</p>
    @endif
    @if($error)
        <p class="ui-form-error" id="{{ $id }}-error" role="alert">{{ $error }}</p>
    @endif
</div>
