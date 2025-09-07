@extends('layouts.app')
@section('content')
<h1>Register</h1>
<form method="POST" action="{{ route('register') }}">@csrf<label>Name</label><br><input type="text" name="name" value="{{ old('name') }}" required><br><label>Email</label><br><input type="email" name="email" value="{{ old('email') }}" required><br><label>Password</label><br><input type="password" name="password" required><br><label>Confirm Password</label><br><input type="password" name="password_confirmation" required><br><button type="submit">Register</button></form>
@endsection
