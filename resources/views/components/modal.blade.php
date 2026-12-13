@props(['id' => 'modal', 'title' => ''])

<div id="{{ $id }}" class="modal" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-header">
            <h2>{{ $title }}</h2>
            <button type="button" class="modal-close" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body"></div>
    </div>
</div>
