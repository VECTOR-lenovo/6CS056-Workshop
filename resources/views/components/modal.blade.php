@props(['id' => 'modal', 'title' => ''])

<div id="{{ $id }}" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 p-4 [&.open]:flex" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="w-full max-w-md overflow-hidden rounded-lg bg-white shadow-xl border border-gray-200">
        <div class="modal-header flex items-center justify-between border-b border-gray-200 px-5 py-4">
            <h2 class="text-lg font-semibold text-gray-900">{{ $title }}</h2>
            <button type="button" class="modal-close rounded-md p-1 text-2xl leading-none text-gray-400 hover:bg-gray-100 hover:text-gray-700 cursor-pointer" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body p-5 text-sm text-gray-700"></div>
    </div>
</div>
