
@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

    <h1>Add New Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div>
            <label>Course Name:</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        <br>

        <div>
            <label>Description:</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label>Duration (days):</label>
            <input type="number" name="duration" value="{{ old('duration') }}">
        </div>

        <br>

        <div>
            <label>Fee:</label>
            <input type="number" step="0.01" name="fee" value="{{ old('fee') }}">
        </div>

        <br>

        <div>
            <label>Difficulty:</label>
            <select name="difficulty">
                <option value="">Select Difficulty</option>
                <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
            </select>
        </div>

        <br>

        <div>
            <label>
                <input type="checkbox" name="is_active" value="1"
                    {{ old('is_active') ? 'checked' : '' }}>
                Active Course
            </label>
        </div>

        <br>

        <button type="submit">Save Course</button>
    </form>

    <br>

    <a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection
