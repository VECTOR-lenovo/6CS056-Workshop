@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8 mt-4 sm:mt-8">
        <h1 class="text-2xl font-bold text-gray-900">Create an account</h1>
        <p class="text-sm text-gray-500 mt-1 mb-6">Register to manage your own students and courses</p>

        @include('partials.errors')

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input name="name" label="Name" type="text" required autofocus />

            <x-form-input name="email" label="Email" type="email" required />

            <x-form-input name="password" label="Password" type="password" required />

            <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-2">
                <button type="submit"
                        class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition cursor-pointer">
                    Register
                </button>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition">
                    I already have an account
                </a>
            </div>
        </form>
    </div>
@endsection
