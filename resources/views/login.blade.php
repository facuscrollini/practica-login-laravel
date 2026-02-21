@extends('layouts.main')



@section('content')
<h1>Login</h1>
<form action="/login" method="POST">
    @csrf
    <label for="email">Email</label>
    <input type="email" name="email" id="email" required />
    <label for="password">Password</label>
    <input type="text" name="password" id="password"  required/>
    <button type="submit">Login</button>
</form>

<p>You don't have an account?</p>
<a href="/register">Register</a>
    <p>{{$message}}</p>

    @endsection
