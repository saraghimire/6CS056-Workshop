<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute Management')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f5f5f5;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #eee;
        }

        input, textarea, select {
            padding: 8px;
            margin-top: 5px;
            max-width: 100%;
        }

        button, .button {
            padding: 8px 12px;
            cursor: pointer;
        }

        .success {
            padding: 10px;
            background: #d4edda;
            color: #155724;
            margin-bottom: 15px;
        }

        .errors {
            padding: 10px;
            background: #f8d7da;
            color: #721c24;
            margin-bottom: 15px;
        }

        nav {
            margin-bottom: 20px;
        }

        nav a {
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <div class="container">

        <nav>
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>
        </nav>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @include('partials.errors')

        @yield('content')

    </div>
</body>
</html>
