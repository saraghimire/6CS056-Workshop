
@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <h1>Login</h1>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <br>

        <div>
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>

        <br>

        <button type="submit">Login</button>
    </form>

    <p>Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>

@endsection
