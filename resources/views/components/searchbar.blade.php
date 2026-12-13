@props(['id' => 'search', 'placeholder' => 'Search...'])

<div class="search-bar">
    <input
        type="search"
        id="{{ $id }}"
        name="search"
        value="{{ request('search') }}"
        placeholder="{{ $placeholder }}"
        autocomplete="off"
    >
</div>
