<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Course Registration</title>
  <link rel="stylesheet" href="{{ asset('css/course.css') }}">
</head>
<body>
<div class="container">

  <h2>Course Registration</h2>

  <form method="POST" action="/course/register">
    @csrf

    <label>Course Name:</label>
    <input type="text" name="course_name" required><br>

    <label>Department:</label>
    <input type="text" name="department" required><br>

    <label>Duration:</label>
    <input type="text" name="duration" required><br>

    <label>Phone Number:</label>
    <input type="text" name="phone_number" required><br>

    <label>Address:</label>
    <textarea name="address" rows="3" required></textarea><br>

    <button type="submit">Submit</button>
  </form>

  <a href="/dashboard">Back to Dashboard</a>

</div>
</body>
</html>
