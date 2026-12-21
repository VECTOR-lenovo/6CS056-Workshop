@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8 mt-4 sm:mt-8">
        <h1 class="text-2xl font-bold text-gray-900">Log in</h1>
        <p class="text-sm text-gray-500 mt-1 mb-6">Sign in to manage your students and courses</p>

        @include('partials.errors')

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input name="email" label="Email" type="email" required autofocus />

            <x-form-input name="password" label="Password" type="password" required />

            <div class="flex items-center gap-2">
                <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="remember" class="text-sm text-gray-700">Remember me</label>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-2">
                <button type="submit"
                        class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition cursor-pointer">
                    Log in
                </button>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition">
                    Create an account
                </a>
            </div>
        </form>
    </div>
@endsection
