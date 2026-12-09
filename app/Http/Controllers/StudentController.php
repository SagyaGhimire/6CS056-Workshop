<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display the student page
    public function index()
    {
        return view('student.list');
    }

    // Get student data for search and pagination
    public function data(Request $request)
    {
        // Get the search term
        $search = $request->query('search', '');

        // Get the requested page number
        $page = $request->query('page', 1);

        // Number of students displayed per page
        $perPage = 5;

        // Start building the student query
        $query = Student::query();

        // Search students by name
        if ($search !== '') {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        // Count all matching students
        $totalStudents = $query->count();

        // Calculate the total number of pages
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Make sure the requested page is valid
        $page = max(1, min((int) $page, $lastPage));

        // Retrieve students for the requested page
        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return student data as JSON
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    // Display the create student form
    public function create()
    {
        return view('student.create');
    }

    // Store a new student
    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Display a specific student
    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    // Display the edit student form
    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    // Update an existing student
    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()->route('students.show', $student)
            ->with('success', "Student {$student->name} updated successfully!");
    }

    // Delete a student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }

    // Reusable validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],

            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
