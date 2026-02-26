<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::latest()->paginate(15);
        return view('teachers.index', compact('teachers'));
    }
    
    public function create()
    {
        return view('teachers.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email|unique:users,email',
            'phone' => 'nullable|string',
            'subject' => 'required|string|max:255',
        ]);
        
        // Create user account
        $user = User::create([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => bcrypt('password'), // Default password
            'role' => 'teacher',
        ]);
        
        // Create teacher profile
        $validated['user_id'] = $user->id;
        Teacher::create($validated);
        
        return redirect()->route('teachers.index')
            ->with('success', 'Teacher created successfully!');
    }
    
    public function show(Teacher $teacher)
    {
        $teacher->load('classes');
        return view('teachers.show', compact('teacher'));
    }
    
    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }
    
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id . '|unique:users,email,' . $teacher->user_id,
            'phone' => 'nullable|string',
            'subject' => 'required|string|max:255',
        ]);
        
        $teacher->update($validated);
        $teacher->user->update([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
        ]);
        
        return redirect()->route('teachers.index')
            ->with('success', 'Teacher updated successfully!');
    }
    
    public function destroy(Teacher $teacher)
    {
        $teacher->user->delete(); // This will also delete teacher due to cascade
        return redirect()->route('teachers.index')
            ->with('success', 'Teacher deleted successfully!');
    }
}
