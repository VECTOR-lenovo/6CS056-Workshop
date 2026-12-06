@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <div class="card" style="max-width: 440px; margin: 2rem auto;">
        <h1 style="margin-bottom: 0.25rem;">Log in</h1>
        <p style="color: #64748b; margin-top: 0; margin-bottom: 1.25rem;">Sign in to manage your students and courses</p>

        @include('partials.errors')

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} style="width: auto;">
                <label for="remember" style="margin: 0; font-weight: 400;">Remember me</label>
            </div>

            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <button type="submit" class="btn btn-primary">Log in</button>
                <a href="{{ route('register') }}" class="btn btn-secondary">Create an account</a>
            </div>
        </form>
    </div>
@endsection
