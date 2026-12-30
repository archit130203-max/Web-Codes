<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\GradeCalculator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }

    // READ (with search)
    public function index(Request $request, GradeCalculator $calculator)
    {
        $search = $request->string('search')->trim()->toString();

        $students = Student::query()
            ->when($search !== '', function ($query) use ($search) {
                // Eloquent uses prepared statements, so SQL injection is blocked
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('roll_no', 'like', "%{$search}%");
            })
            ->orderBy('roll_no')
            ->paginate(8)
            ->withQueryString();

        return view('students.index', compact('students', 'search', 'calculator'));
    }

    public function create()
    {
        return view('students.form', ['student' => new Student()]);
    }

    // CREATE
    public function store(Request $request)
    {
        Student::create($this->validated($request));

        return redirect()->route('students.index')->with('success', 'Student added.');
    }

    public function edit(Student $student)
    {
        return view('students.form', compact('student'));
    }

    // UPDATE
    public function update(Request $request, Student $student)
    {
        $student->update($this->validated($request, $student));

        return redirect()->route('students.index')->with('success', 'Student updated.');
    }

    // DELETE
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }

    // JSON API for the dashboard (no email, to keep private data out)
    public function api()
    {
        return response()->json(
            Student::orderByDesc('marks')->get(['roll_no', 'name', 'branch', 'marks'])
        );
    }

    // Server-side validation shared by store() and update()
    private function validated(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'roll_no'  => ['required', 'string', 'max:20', Rule::unique('students')->ignore($student)],
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', Rule::unique('students')->ignore($student)],
            'branch'   => ['required', Rule::in(['CSE', 'ECE', 'EE', 'ME', 'CE'])],
            'semester' => ['required', 'integer', 'between:1,8'],
            'marks'    => ['required', 'integer', 'between:0,100'],
        ]);
    }
}
