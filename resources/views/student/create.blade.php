
@extends('layouts.app')

@section('title', 'Add Student')

@section('content')

    <h1>Add Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div>
            <label>Name:</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        <br>

        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>

        <br>

        <div>
            <label>Phone:</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>

        <br>

        <div>
            <label>Address:</label>
            <textarea name="address">{{ old('address') }}</textarea>
        </div>

        <br>

        <div>
            <label>Date of Birth:</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        </div>

        <br>

        <button type="submit">Save Student</button>
    </form>

    <br>

    <a href="{{ route('students.index') }}">Back to Students</a>

@endsection
