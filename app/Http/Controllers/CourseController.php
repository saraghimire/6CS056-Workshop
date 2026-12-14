<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Course;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;

class CourseController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $courses = Course::all();
            } else {
                $courses = auth()->user()->courses;
                }
        return view('course.list', compact('courses'));
    }

    public function search(Request $request)
    {
        $search = $request->input('search');

        $user = auth()->user();

        if ($user->role === 'admin') {
            $query = Course::query();
        } else {
            $query = $user->courses();
            }

        if (!empty($search)) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $courses = $query->latest()->get();

        return response()->json($courses);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();

        $validated['is_active'] = $request->boolean('is_active');

        $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validated();

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
