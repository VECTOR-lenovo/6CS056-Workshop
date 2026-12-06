@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="header-row">
        <h1>Edit Course</h1>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
    </div>

    <div class="card">
        @include('partials.errors')

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Course Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3">{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="duration">Duration (weeks)</label>
                <input type="number" id="duration" name="duration" value="{{ old('duration', $course->duration) }}" min="1" required>
            </div>

            <div class="form-group">
                <label for="fee">Fee</label>
                <input type="number" id="fee" name="fee" value="{{ old('fee', $course->fee) }}" step="0.01" min="0" required>
            </div>

            <div class="form-group">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty" required>
                    <option value="Easy" {{ old('difficulty', $course->difficulty) === 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty', $course->difficulty) === 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty', $course->difficulty) === 'Hard' ? 'selected' : '' }}>Hard</option>
                </select>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }} style="width: auto;">
                <label for="is_active" style="margin: 0; font-weight: 400;">Active</label>
            </div>

            <button type="submit" class="btn btn-primary">Update Course</button>
        </form>
    </div>
@endsection
