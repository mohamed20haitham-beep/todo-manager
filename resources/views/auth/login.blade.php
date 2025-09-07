@extends('layouts.app')
@section('content')
<h1>Login</h1>
<form method="POST" action="{{ route('login') }}">@csrf<label>Email</label><br><input type="email" name="email" value="{{ old('email') }}" required><br><label>Password</label><br><input type="password" name="password" required><br><label><input type="checkbox" name="remember"> Remember me</label><br><button type="submit">Login</button></form>
@endsection
