@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="header-row">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">Add Course</a>
    </div>

    <div class="card">
        @if ($courses->isEmpty())
            <p style="color: #64748b; margin: 0;">No courses found.</p>
        @else
            <table>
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
                <tbody>
                    @foreach ($courses as $course)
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
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Delete this course?');">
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
