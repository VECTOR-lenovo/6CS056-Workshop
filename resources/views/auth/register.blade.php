@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="card" style="max-width: 440px; margin: 2rem auto;">
        <h1 style="margin-bottom: 0.25rem;">Create an account</h1>
        <p style="color: #64748b; margin-top: 0; margin-bottom: 1.25rem;">Register to manage your own students and courses</p>

        @include('partials.errors')

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <button type="submit" class="btn btn-primary">Register</button>
                <a href="{{ route('login') }}" class="btn btn-secondary">I already have an account</a>
            </div>
        </form>
    </div>
@endsection
