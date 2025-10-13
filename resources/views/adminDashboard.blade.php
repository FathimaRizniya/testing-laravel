<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/adminDashboard.css') }}">
</head>
<body>

<div class="container">
    <h2>Admin Dashboard</h2>

    {{-- Student Table --}}
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Department</th>
        <th>Duration</th>
        <th>Phone Number</th>
        <th>Address</th>

        <th>Actions</th>
      </tr>
      {{-- get the list in backend --}}
      @foreach ($students as $student) 
<tr>
  <td>{{ $student->id }}</td>
  <td>{{ $student->name }}</td>
  <td>{{ $student->email }}</td>

  @if($student->courses->count())
    <td>{{ $student->courses->first()->course_name }}</td>
    <td>{{ $student->courses->first()->department }}</td>
    <td>{{ $student->courses->first()->duration }}</td>
    <td>{{ $student->courses->first()->phone_number }}</td>
    <td>{{ $student->courses->first()->address }}</td>
  @else
    <td colspan="5"><em>No courses registered</em></td>
  @endif

  <td>
  <a href="{{ route('students.edit', $student->id) }}">Edit</a> | 
  <a href="{{ route('students.delete', $student->id) }}" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
</td>
</tr>
@endforeach

  </table>

    
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
      
    </form>
<button type="button" class="add-student-btn" 
        onclick="window.location.href='{{ route('admin.addStudentForm') }}'">
    Add Student
</button>


</body>
</html>
