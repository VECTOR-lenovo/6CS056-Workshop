@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
            <p class="text-sm text-gray-500 mt-1">Course details and curriculum overview.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @can('manage-course', $course)
                <a href="{{ route('courses.edit', $course) }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition">
                    Edit
                </a>
                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="m-0" onsubmit="return confirm('Delete this course?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 transition cursor-pointer">
                        Delete
                    </button>
                </form>
            @endcan
            <a href="{{ route('courses.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition">
                Back to Courses
            </a>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Description</div>
                <div class="mt-1 text-base text-gray-900">{{ $course->description ?: 'N/A' }}</div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Duration</div>
                <div class="mt-1 text-base font-medium text-gray-900">{{ $course->duration }} weeks</div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Fee</div>
                <div class="mt-1 text-base font-medium text-gray-900">${{ number_format($course->fee, 2) }}</div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Difficulty</div>
                <div class="mt-1 text-base font-medium text-gray-900">{{ $course->difficulty }}</div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Status</div>
                <div class="mt-1">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
@endsection
