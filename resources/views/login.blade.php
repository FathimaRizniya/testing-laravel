<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <h2>User Login</h2>

    {{-- Show error or success messages --}}
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- User Login Form --}}
    <form method="POST" action="/login">
        @csrf
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p>Don’t have an account? <a href="account">create a account</a></p>

    <hr>

  
    <div class="admin" style="text-align: center; margin-top: 15px;">
        <p><strong>Are you an Admin?</strong></p>
        <a href="/admin/login">Login as Admin</a>
    </div>
</div>

</body>
</html>
