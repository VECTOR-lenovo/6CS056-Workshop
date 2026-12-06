<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Gate::allows('access-admin')
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', compact('courses'));
    }

    public function create(): View
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course): View|RedirectResponse
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'You are not authorized to view this course.');
        }

        return view('course.detail', compact('course'));
    }

    public function edit(Course $course): View|RedirectResponse
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'You are not authorized to edit this course.');
        }

        return view('course.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'You are not authorized to update this course.');
        }

        $course->update($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'You are not authorized to delete this course.');
        }

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
