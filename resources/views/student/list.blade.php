@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="header-row">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
    </div>

    <div class="card">
        <div class="form-group search-bar">
            <label for="student-search">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                autocomplete="off"
            >
        </div>

        <table id="students-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                {{-- Students will be loaded using Fetch API --}}
            </tbody>
        </table>

        <div id="student-pagination" style="display: flex; align-items: center; justify-content: space-between; margin-top: 1rem;">
            <button type="button" id="student-previous" class="btn btn-secondary btn-sm" disabled>Previous</button>
            <span id="student-page" style="font-size: 0.9rem; color: #334155;">Page 1</span>
            <button type="button" id="student-next" class="btn btn-secondary btn-sm" disabled>Next</button>
        </div>
    </div>

    <x-modal id="student-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/students.js') }}"></script>
@endpush
