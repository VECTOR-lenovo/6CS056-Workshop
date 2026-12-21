@props(['id' => 'search', 'placeholder' => 'Search...'])

<div class="mb-4 max-w-sm">
    <input
        type="search"
        id="{{ $id }}"
        name="search"
        value="{{ request('search') }}"
        placeholder="{{ $placeholder }}"
        autocomplete="off"
        class="block w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
    >
</div>
