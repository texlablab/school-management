<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            $data = [
                'totalStudents' => Student::count(),
                'totalTeachers' => Teacher::count(),
                'totalClasses' => SchoolClass::count(),
                'todayAttendance' => Attendance::whereDate('date', today())->count(),
            ];
            
            return view('dashboard.admin', $data);
        }
        
        if ($user->isTeacher()) {
            // Check if teacher profile exists
            if (!$user->teacher) {
                return redirect()->back()->with('error', 'Teacher profile not found. Please contact admin.');
            }
            
            $teacher = $user->teacher;
            $data = [
                'myClasses' => $teacher->classes()->with('students')->get(),
            ];
            return view('dashboard.teacher', $data);
        }
        
        if ($user->isStudent()) {
            // Check if student profile exists
            if (!$user->student) {
                return redirect()->back()->with('error', 'Student profile not found. Please contact admin.');
            }
            
            $student = $user->student;
            $data = [
                'student' => $student->load('class'),
                'recentGrades' => $student->grades()->latest()->take(5)->get(),
                'attendanceRate' => $this->calculateAttendanceRate($student),
            ];
            return view('dashboard.student', $data);
        }
        
        // Fallback for users without a role
        return redirect()->route('login')->with('error', 'Invalid user role');
    }
    
    private function calculateAttendanceRate($student)
    {
        $total = $student->attendances()->count();
        if ($total === 0) return 0;
        
        $present = $student->attendances()->where('status', 'present')->count();
        return round(($present / $total) * 100, 2);
    }
}