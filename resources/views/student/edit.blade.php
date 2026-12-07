<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>

    <h1>Edit Student</h1>

    @if ($errors->any())
        <div>
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Name:</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $student->name) }}"
            >
        </div>

        <br>

        <div>
            <label>Email:</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $student->email) }}"
            >
        </div>

        <br>

        <div>
            <label>Phone:</label>
            <input
                type="text"
                name="phone"
                value="{{ old('phone', $student->phone) }}"
            >
        </div>

        <br>

        <div>
            <label>Address:</label>
            <textarea name="address">{{ old('address', $student->address) }}</textarea>
        </div>

        <br>

        <div>
            <label>Date of Birth:</label>
            <input
                type="date"
                name="date_of_birth"
                value="{{ old('date_of_birth', $student->date_of_birth) }}"
            >
        </div>

        <br>

        <button type="submit">Update Student</button>
    </form>

    <br>

    <a href="{{ route('students.index') }}">Back to Students</a>

</body>
</html>