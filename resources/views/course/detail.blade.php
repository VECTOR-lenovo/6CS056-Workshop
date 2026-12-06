@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <div class="header-row">
        <h1>{{ $course->name }}</h1>
        <div class="actions">
            @can('manage-course', $course)
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-secondary">Edit</a>
                <form action="{{ route('courses.destroy', $course) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Delete this course?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            @endcan
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
        </div>
    </div>

    <div class="card">
        <p><strong>Description:</strong> {{ $course->description ?: 'N/A' }}</p>
        <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
        <p><strong>Fee:</strong> ${{ number_format($course->fee, 2) }}</p>
        <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
        <p><strong>Status:</strong> {{ $course->is_active ? 'Active' : 'Inactive' }}</p>
    </div>
@endsection
