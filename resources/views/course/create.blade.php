@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Add Course</h1>
                <p class="text-sm text-gray-500 mt-1">Create a new course in the training institute.</p>
            </div>
            <a href="{{ route('courses.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition">
                Back to Courses
            </a>
        </div>

        <div class="w-full bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            @include('partials.errors')

            <form action="{{ route('courses.store') }}" method="POST" class="space-y-4">
                @csrf

                <x-form-input name="name" label="Course Name" type="text" required />

                <x-form-textarea name="description" label="Description" rows="3" />

                <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" required />

                <x-form-input name="fee" label="Fee" type="number" step="0.01" min="0" required />

                <x-form-select name="difficulty" label="Difficulty" required>
                    <option value="Easy" {{ old('difficulty') === 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty', 'Medium') === 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty') === 'Hard' ? 'selected' : '' }}>Hard</option>
                </x-form-select>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                           class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label for="is_active" class="text-sm text-gray-700">Active</label>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition cursor-pointer">
                        Save Course
                    </button>
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
