@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h1>Admin Dashboard</h1>
    </div>
    
    <!-- Stats Cards -->
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Students</h5>
                <h2>{{ $totalStudents }}</h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Total Teachers</h5>
                <h2>{{ $totalTeachers }}</h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Total Classes</h5>
                <h2>{{ $totalClasses }}</h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Today's Attendance</h5>
                <h2>{{ $todayAttendance }}</h2>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('students.create') }}" class="btn btn-primary me-2">Add Student</a>
                <a href="{{ route('teachers.create') }}" class="btn btn-success me-2">Add Teacher</a>
                <a href="{{ route('classes.create') }}" class="btn btn-info me-2">Add Class</a>
            </div>
        </div>
    </div>
</div>
@endsection