<form id="delete-confirmation" method="POST" data-mode="delete" class="space-y-4">
    @csrf
    @method('DELETE')
    <p class="text-gray-700">Are you sure you want to delete this student?</p>
    <div>
        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Student</div>
        <div class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</div>
    </div>
    <p class="text-sm text-gray-500">This action cannot be undone.</p>
    <div class="flex items-center gap-3 pt-2">
        <button id="delete-button" data-id="{{ $student->id }}" type="button"
                class="inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 transition cursor-pointer"
                onclick="confirmDelete(this)">
            Yes, Delete
        </button>
        <button type="button"
                class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition cursor-pointer"
                data-modal-close>
            Cancel
        </button>
    </div>
</form>
