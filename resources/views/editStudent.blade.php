<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="{{ asset('css/addStudent.css') }}">
</head>
<body>
<div class="container">
    <h2>Edit Student</h2>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.update', $student->id) }}">
        @csrf

        <h3>Student Details</h3>
        <label>Name:</label>
        <input type="text" name="name" value="{{ $student->name }}" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $student->email }}" required><br>

        <h3>Course Details</h3>
        @php
            $course = $student->courses->first();
        @endphp

        <label>Course Name:</label>
        <input type="text" name="course_name" value="{{ $course->course_name ?? '' }}"><br>

        <label>Department:</label>
        <input type="text" name="department" value="{{ $course->department ?? '' }}"><br>

        <label>Duration:</label>
        <input type="text" name="duration" value="{{ $course->duration ?? '' }}"><br>

        <label>Phone Number:</label>
        <input type="text" name="phone_number" value="{{ $course->phone_number ?? '' }}"><br>

        <label>Address:</label>
        <textarea name="address">{{ $course->address ?? '' }}</textarea><br>

        <button type="submit">Update</button>
    </form>

    <a href="{{ route('admin.dashboard') }}">Back to Dashboard</a>
</div>
</body>
</html>
