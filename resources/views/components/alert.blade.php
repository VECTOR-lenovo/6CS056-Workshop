@if (session('success'))
    <div class="p-4 mb-4 rounded-lg border border-green-200 bg-green-50 text-green-800 text-sm">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="p-4 mb-4 rounded-lg border border-red-200 bg-red-50 text-red-800 text-sm">
        {{ session('error') }}
    </div>
@endif
