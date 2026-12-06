@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <div class="header-row">
        <h1>{{ $student->name }}</h1>
        <div class="actions">
            @can('manage-student', $student)
                <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary">Edit</a>
                <form action="{{ route('students.destroy', $student) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Delete this student?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            @endcan
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
        </div>
    </div>

    <div class="card">
        <p><strong>Email:</strong> {{ $student->email }}</p>
        <p><strong>Phone:</strong> {{ $student->phone }}</p>
        <p><strong>Address:</strong> {{ $student->address ?: 'N/A' }}</p>
        <p><strong>Date of Birth:</strong> {{ $student->date_of_birth?->format('Y-m-d') ?: 'N/A' }}</p>
        @if ($student->age !== null)
            <p><strong>Age:</strong> {{ $student->age }}</p>
        @endif
    </div>
@endsection
