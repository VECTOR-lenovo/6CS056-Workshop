@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="header-row">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
    </div>

    <div class="card">
        @if ($students->isEmpty())
            <p style="color: #64748b; margin: 0;">No students found.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        @can('access-admin')
                            <th>Owner</th>
                        @endcan
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            @can('access-admin')
                                <td>{{ $student->user?->name ?? 'N/A' }}</td>
                            @endcan
                            <td>
                                <div class="actions">
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-secondary btn-sm">View</a>
                                    @can('manage-student', $student)
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Delete this student?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
