@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="text-sm text-gray-500 mt-1">Browse, search, and manage enrolled students.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition">
            Add Student
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">
        <div class="mb-4 max-w-sm">
            <label for="student-search" class="block text-sm font-medium text-gray-700 mb-1">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                autocomplete="off"
                class="block w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <div class="overflow-x-auto">
            <table id="students-table" class="w-full min-w-[600px] text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-700">
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
            <button type="button" id="student-previous"
                    class="inline-flex items-center justify-center px-3 py-1.5 bg-gray-100 text-gray-700 text-xs font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled>
                Previous
            </button>
            <span id="student-page" class="text-sm text-gray-600 font-medium">Page 1</span>
            <button type="button" id="student-next"
                    class="inline-flex items-center justify-center px-3 py-1.5 bg-gray-100 text-gray-700 text-xs font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled>
                Next
            </button>
        </div>
    </div>

    <x-modal id="student-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/students.js') }}"></script>
@endpush
