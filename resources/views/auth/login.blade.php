@extends('components.layouts.app')

@section('title', 'Login')

@section('content')

    <x-navbar />

    <h1>Login</h1>

    <x-alert />

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div>
            <label for="email">Email</label><br>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
        </div>
        <br>

        <div>
            <label for="password">Password</label><br>
            <input type="password" name="password" id="password" required>
        </div>
        <br>

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>

    <x-footer />

@endsection
