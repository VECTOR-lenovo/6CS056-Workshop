@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="header-row">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">Create Course</a>
    </div>

    <div class="card">
        <div class="form-group search-bar">
            <label for="course-search">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                autocomplete="off"
            >
        </div>

        <table id="courses-table" data-is-admin="{{ auth()->user()->isAdmin() ? '1' : '0' }}">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    @can('access-admin')
                        <th>Owner</th>
                    @endcan
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td><a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a></td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>${{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>
                            <span class="badge {{ $course->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        @can('access-admin')
                            <td>{{ $course->user?->name ?? 'N/A' }}</td>
                        @endcan
                        <td>
                            <div class="actions">
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary btn-sm">View</a>
                                @can('manage-course', $course)
                                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <button type="button" class="btn btn-danger btn-sm" data-id="{{ $course->id }}" onclick="openDeleteModal(this)">Delete</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}">
                            <div class="empty-state">
                                <h3>No courses found.</h3>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-modal id="course-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/courses.js') }}"></script>
@endpush
