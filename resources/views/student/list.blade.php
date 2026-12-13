@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="header-row">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
    </div>

    <div class="card">
        <x-searchbar id="search" placeholder="Search students..." />

        <table id="students-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('students.show', $student) }}" class="btn btn-secondary btn-sm">View</a>
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <button type="button" class="btn btn-danger btn-sm" data-id="{{ $student->id }}" onclick="openDeleteModal(this)">Delete</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <h3>No students found</h3>
                                <p>Add a student to get started.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-modal id="student-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/students.js') }}"></script>
@endpush
