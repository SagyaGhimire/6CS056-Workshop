<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display courses
    public function index(Request $request)
    {
        // Get the currently logged-in user
        /** @var User $user */
        $user = $request->user();

        if ($user->role === 'admin') {
            // Admin can see all courses
            $courses = Course::all();
        } else {
            // Normal user can see only their own courses
            $courses = $user->courses;
        }

        return view('course.list', compact('courses'));
    }

    // Search courses
    public function search(Request $request)
    {
        // Get the search term
        $search = trim($request->query('search', ''));

        // Get the currently logged-in user
        /** @var User $user */
        $user = $request->user();

        // Build the course query based on user role
        if ($user->role === 'admin') {
            // Admin can search all courses
            $courses = Course::query();
        } else {
            // Normal users can search only their own courses
            $courses = $user->courses();
        }

        // Search courses by name
        $courses = $courses
            ->where('name', 'LIKE', '%' . $search . '%')
            ->get();

        // Return matching courses as JSON
        return response()->json($courses);
    }

    // Show create form
    public function create()
    {
        return view('course.create');
    }

    // Store a new course
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // Assign the logged-in user as the owner
        $course = $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    // Show course details
    public function show(Course $course)
    {
        $this->authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    // Show edit form
    public function edit(Course $course)
    {
        $this->authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        $this->authorize('manage-course', $course);

        $validated = $request->validate($this->rules());

        $course->update($validated);

        return redirect()->route('courses.show', $course)
            ->with('success', "Course {$course->name} updated successfully!");
    }

    // Delete course
    public function destroy(Course $course)
    {
        $this->authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    // Course validation rules
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard']),
            ],
            'is_active' => 'boolean',
        ];
    }
}
