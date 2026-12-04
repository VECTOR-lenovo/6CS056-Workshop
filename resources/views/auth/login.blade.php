@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h1>Log in</h1>

    @include('partials.errors')

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <br>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <br>

        <div>
            <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember">Remember me</label>
        </div>
        <br>

        <button type="submit">Log in</button>
        <a href="{{ route('register') }}">Create an account</a>
    </form>
@endsection
