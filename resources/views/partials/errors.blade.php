@if ($errors->any())
    <div class="p-4 mb-4 rounded-lg border border-red-200 bg-red-50 text-red-700 text-sm">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
