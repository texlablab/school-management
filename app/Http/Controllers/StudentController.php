<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('class')->latest()->paginate(15);
        return view('students.index', compact('students'));
    }
    
    public function create()
    {
        $classes = SchoolClass::all();
        return view('students.create', compact('classes'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string',
            'date_of_birth' => 'required|date',
            'address' => 'nullable|string',
            'class_id' => 'nullable|exists:classes,id',
        ]);
        
        // Create user account
        $user = User::create([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => bcrypt('password'), // Default password
            'role' => 'student',
        ]);
        
        // Create student profile
        $validated['user_id'] = $user->id;
        Student::create($validated);
        
        return redirect()->route('students.index')
            ->with('success', 'Student created successfully!');
    }
    
    public function show(Student $student)
    {
        $student->load('class', 'grades', 'attendances');
        return view('students.show', compact('student'));
    }
    
    public function edit(Student $student)
    {
        $classes = SchoolClass::all();
        return view('students.edit', compact('student', 'classes'));
    }
    
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string',
            'date_of_birth' => 'required|date',
            'address' => 'nullable|string',
            'class_id' => 'nullable|exists:classes,id',
        ]);
        
        $student->update($validated);
        $student->user->update([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
        ]);
        
        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }
    
    public function destroy(Student $student)
    {
        $student->user->delete(); // This will also delete student due to cascade
        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
