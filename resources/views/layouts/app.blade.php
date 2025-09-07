<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do Manager</title>
    <style>body{font-family:Arial, sans-serif;margin:20px}.container{max-width:900px;margin:0 auto}nav a{margin-right:10px}</style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ route('tasks.index') }}">Home</a>
            @auth
                <span>Welcome, {{ auth()->user()->name }} |</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button type="submit">Logout</button></form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
        <hr>
        @if(session('success'))<p style="color:green">{{ session('success') }}</p>@endif
        @yield('content')
    </div>
</body>
</html>
