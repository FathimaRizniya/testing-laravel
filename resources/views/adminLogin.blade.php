<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Admin Login</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="container">
  <h2>Admin Login</h2>

  @if (session('error'))
      <div class="alert">{{ session('error') }}</div>
  @endif


  <form method="POST" action="/admin/login">
    @csrf
    <label>Username:</label>
    <input type="text" name="username" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
  </form>

  <p>back to login page? <a href="/login">Back</a></p>
</div>

</body>
</html>
