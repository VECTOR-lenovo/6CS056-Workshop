<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Gate::allows('access-admin')
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'You are not authorized to view this course.');
        }

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'You are not authorized to edit this course.');
        }

        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'You are not authorized to update this course.');
        }

        $course->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'You are not authorized to delete this course.');
        }

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
