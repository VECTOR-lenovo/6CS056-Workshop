@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="text-sm text-gray-500 mt-1">Browse, search, and manage training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition">
            Add Course
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">
        <div class="mb-4 max-w-sm">
            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                autocomplete="off"
                class="block w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <div class="overflow-x-auto">
            <table id="courses-table" data-is-admin="{{ auth()->user()->isAdmin() ? '1' : '0' }}" class="w-full min-w-[600px] text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-700">
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        @can('access-admin')
                            <th class="px-4 py-3 font-semibold">Owner</th>
                        @endcan
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-medium">
                                <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:underline">{{ $course->name }}</a>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">${{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            @can('access-admin')
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->user?->name ?? 'N/A' }}</td>
                            @endcan
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="inline-flex items-center px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded border border-gray-300 hover:bg-gray-200 transition">
                                        View
                                    </a>
                                    @can('manage-course', $course)
                                        <a href="{{ route('courses.edit', $course) }}"
                                           class="inline-flex items-center px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded border border-gray-300 hover:bg-gray-200 transition">
                                            Edit
                                        </a>
                                        <button type="button"
                                                class="inline-flex items-center px-2.5 py-1 bg-red-600 text-white text-xs font-medium rounded hover:bg-red-700 transition cursor-pointer"
                                                data-id="{{ $course->id }}"
                                                onclick="openDeleteModal(this)">
                                            Delete
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="px-4 py-8 text-center text-gray-500">
                                <h3 class="text-base font-semibold text-gray-700">No courses found.</h3>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="course-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/courses.js') }}"></script>
@endpush
