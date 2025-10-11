<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>

    {{-- the system who log in user and show the user name and email on dashboard page and the details get in database --}}
<div class="container dashboard">
    <h2>Welcome, {{ auth()->user()->name }}!</h2>
    <p>You are logged in with email: {{ auth()->user()->email }}</p>
    <a href="/course/register">Register a Course</a>


    {{-- logout the sytem and it have route method and also if click it move login page it in controller file --}}
    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>

        
    </form>
</div>

</body>
</html>
