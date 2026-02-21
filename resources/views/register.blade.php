@extends('layouts.main')



@section('content')
<h1>Register</h1>
<form action="/register" method="POST">
    @csrf
    <label for="email">Email</label>
    <input type="email" name="email" id="email" required />
    <label for="password">Password</label>
    <input type="text" name="password" id="password"  required/>
    <button type="submit">Register</button>
</form>
<p>{{$message}}</p>
<p>Already have an account?</p>
<a href="/login">Login</a>
    
  

@endsection