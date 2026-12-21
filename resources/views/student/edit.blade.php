@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Student</h1>
                <p class="text-sm text-gray-500 mt-1">Update student contact and profile details.</p>
            </div>
            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition">
                Back to Students
            </a>
        </div>

        <div class="w-full bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            @include('partials.errors')

            <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <x-form-input name="name" label="Name" type="text" :value="$student->name" required />

                <x-form-input name="email" label="Email" type="email" :value="$student->email" required />

                <x-form-input name="phone" label="Phone" type="text" :value="$student->phone" required />

                <x-form-textarea name="address" label="Address" :value="$student->address" rows="3" />

                <x-form-input name="date_of_birth" label="Date of Birth" type="date" :value="$student->date_of_birth?->format('Y-m-d')" />

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition cursor-pointer">
                        Update Student
                    </button>
                    <a href="{{ route('students.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-200 transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
