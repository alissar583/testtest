@extends('layouts.app-old')

@section("content")
    <h2>Register</h2>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required><br>
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required><br>
    <button type="submit">Register</button>
</form>



<h2>Login</h2>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>


<form action="/upload" method="POST" enctype="multipart/form-data">
    @csrf
    <label for="file">Choose file to upload:</label>
    <input type="file" name="file">
    
    <button type="submit">Upload</button>
</form>

@endsection


