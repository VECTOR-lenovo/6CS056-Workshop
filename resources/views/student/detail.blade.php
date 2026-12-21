@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $student->name }}</h1>
            <p class="text-sm text-gray-500 mt-1">Student profile and contact information.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition">
                Edit
            </a>
            <form action="{{ route('students.destroy', $student) }}" method="POST" class="m-0" onsubmit="return confirm('Delete this student?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 transition cursor-pointer">
                    Delete
                </button>
            </form>
            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition">
                Back to Students
            </a>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Email</div>
                <div class="mt-1 text-base font-medium text-gray-900">{{ $student->email }}</div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Phone</div>
                <div class="mt-1 text-base font-medium text-gray-900">{{ $student->phone }}</div>
            </div>

            <div class="md:col-span-2">
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Address</div>
                <div class="mt-1 text-base text-gray-900">{{ $student->address ?: 'N/A' }}</div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Date of Birth</div>
                <div class="mt-1 text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('Y-m-d') ?: 'N/A' }}</div>
            </div>

            @if ($student->age !== null)
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Age</div>
                    <div class="mt-1 text-base font-medium text-gray-900">{{ $student->age }}</div>
                </div>
            @endif
        </div>
    </div>
@endsection
