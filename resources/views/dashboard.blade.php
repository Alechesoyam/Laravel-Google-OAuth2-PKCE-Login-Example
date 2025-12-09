<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <span class="navbar-brand">Dashboard</span>
        <a href="{{ url('/logout') }}" class="btn btn-outline-danger">Logout</a>
    </div>
</nav>

<div class="container mt-5">
    <h3>Welcome, {{ $user['name'] }}</h3>
    <p>Email: {{ $user['email'] }}</p>
    <img src="{{ $user['avatar'] }}" class="rounded-circle" width="100">
</div>
</body>
</html>
