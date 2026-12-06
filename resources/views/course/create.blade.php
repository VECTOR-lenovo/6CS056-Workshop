@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
    <div class="header-row">
        <h1>Add Course</h1>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
    </div>

    <div class="card">
        @include('partials.errors')

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Course Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="duration">Duration (weeks)</label>
                <input type="number" id="duration" name="duration" value="{{ old('duration') }}" min="1" required>
            </div>

            <div class="form-group">
                <label for="fee">Fee</label>
                <input type="number" id="fee" name="fee" value="{{ old('fee') }}" step="0.01" min="0" required>
            </div>

            <div class="form-group">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty" required>
                    <option value="Easy" {{ old('difficulty') === 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty', 'Medium') === 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty') === 'Hard' ? 'selected' : '' }}>Hard</option>
                </select>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} style="width: auto;">
                <label for="is_active" style="margin: 0; font-weight: 400;">Active</label>
            </div>

            <button type="submit" class="btn btn-primary">Save Course</button>
        </form>
    </div>
@endsection
