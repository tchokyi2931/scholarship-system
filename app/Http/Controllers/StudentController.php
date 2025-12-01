<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('scholarships')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $scholarships = Scholarship::all();
        return view('students.create', compact('scholarships'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string',
            'email'          => 'required|email',
            'course'         => 'required|string',
            'scholarship_ids' => 'nullable|array',
            'scholarship_ids.*' => 'exists:scholarships,id',
        ]);

        // Create student
        $student = Student::create([
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'course' => $validated['course'],
        ]);

        // Attach multiple scholarships (if any)
        if (!empty($validated['scholarship_ids'])) {
            $student->scholarships()->attach($validated['scholarship_ids']);
        }

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully');
    }

    public function edit($id)
    {
        $student = Student::with('scholarships')->findOrFail($id);
        $scholarships = Scholarship::all();

        return view('students.edit', compact('student', 'scholarships'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'           => 'required|string',
            'email'          => 'required|email',
            'course'         => 'required|string',
            'scholarship_ids' => 'nullable|array',
            'scholarship_ids.*' => 'exists:scholarships,id',
        ]);

        $student = Student::findOrFail($id);

        // update student info
        $student->update([
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'course' => $validated['course'],
        ]);

        // Sync many-to-many (replace old ones with new)
        if (!empty($validated['scholarship_ids'])) {
            $student->scholarships()->sync($validated['scholarship_ids']);
        } else {
            // No scholarship selected → clear pivot
            $student->scholarships()->detach();
        }

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->scholarships()->detach(); // clean pivot
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully');
    }
}
