<?php

namespace App\Http\Controllers;

use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $user = $request->user();

        $query = $user->isAdmin()
            ? Course::with('user')
            : $user->courses();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $courses = $query->latest()->get();

        if ($request->ajax()) {
            return response()->json($courses, 200);
        }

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

    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function delete(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.partials.delete-confirmation', compact('course'));
    }

    public function destroy(Request $request, Course $course): Response|RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        if ($request->ajax()) {
            return response()->noContent();
        }

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
