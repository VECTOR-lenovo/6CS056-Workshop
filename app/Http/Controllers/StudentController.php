<?php

namespace App\Http\Controllers;

use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Gate::allows('access-admin')
            ? Student::latest()->get()
            : $request->user()->students()->latest()->get();

        return view('student.list', [
            'students' => $students,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(StoreStudentRequest $request)
    {
        $student = $request->user()->students()->create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        if (Gate::denies('manage-student', $student)) {
            return redirect()
                ->route('students.index')
                ->with('error', 'You are not authorized to view this student.');
        }

        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student)
    {
        if (Gate::denies('manage-student', $student)) {
            return redirect()
                ->route('students.index')
                ->with('error', 'You are not authorized to edit this student.');
        }

        return view('student.edit', ['student' => $student]);
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        if (Gate::denies('manage-student', $student)) {
            return redirect()
                ->route('students.index')
                ->with('error', 'You are not authorized to update this student.');
        }

        $student->update($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        if (Gate::denies('manage-student', $student)) {
            return redirect()
                ->route('students.index')
                ->with('error', 'You are not authorized to delete this student.');
        }

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
