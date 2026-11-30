@props([
    'id',
    'title',
    'size' => null,
])

<div
    class="modal fade"
    id="{{ $id }}"
    tabindex="-1"
    aria-labelledby="{{ $id }}-title"
    aria-hidden="true"
    {{ $attributes }}
>
    <div class="modal-dialog {{ $size ? 'modal-'.$size : '' }}">
        <div class="modal-content ui-modal">
            <div class="modal-header ui-modal__header">
                <h2 class="modal-title ui-modal__title" id="{{ $id }}-title">{{ $title }}</h2>
                <button type="button" class="ui-icon-button" data-bs-dismiss="modal" aria-label="Fermer">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
            <div class="modal-body ui-modal__body">{{ $slot }}</div>
            @isset($footer)
                <div class="modal-footer ui-modal__footer">{{ $footer }}</div>
            @endisset
        </div>
    </div>
</div>
