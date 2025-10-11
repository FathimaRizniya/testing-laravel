<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="{{ asset('css/addStudent.css') }}">
</head>
<body>

<div class="container">
    <h2>Add Student</h2>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.storeStudent') }}">
    @csrf

    <h3 class="full-width">Student Details</h3>

    <div class="form-group">
        <label>Name:</label>
        <input type="text" name="name" required>
    </div>

    <div class="form-group">
        <label>Email:</label>
        <input type="email" name="email" required>
    </div>

    <div class="form-group">
        <label>Password:</label>
        <input type="password" name="password" required>
    </div>

    <div class="form-group">
        <label>Confirm Password:</label>
        <input type="password" name="password_confirmation" required>
    </div>

    <h3 class="full-width">Course Details</h3>

    <div class="form-group">
        <label>Course Name:</label>
        <input type="text" name="course_name">
    </div>

    <div class="form-group">
        <label>Department:</label>
        <input type="text" name="department">
    </div>

    <div class="form-group">
        <label>Duration:</label>
        <input type="text" name="duration">
    </div>

    <div class="form-group">
        <label>Phone Number:</label>
        <input type="text" name="phone_number">
    </div>

    <div class="form-group full-width">
        <label>Address:</label>
        <textarea name="address" rows="3"></textarea>
    </div>

    <div class="form-group full-width">
        <button type="submit">Add Student</button>
    </div>
</form>


    <a href="/admin/dashboard">Back to Dashboard</a>
</div>

</body>
</html>
