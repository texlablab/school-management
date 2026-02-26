@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-lg">
    <!-- Header Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 fw-bold text-dark mb-2">Admin Dashboard</h1>
                    <p class="text-muted">Welcome back! Here's your school management overview.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card border-0 shadow-sm h-100 stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small fw-semibold mb-2">TOTAL STUDENTS</p>
                            <h2 class="fw-bold text-primary mb-0">{{ $totalStudents }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-people-fill text-primary" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> +12 this month</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card border-0 shadow-sm h-100 stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small fw-semibold mb-2">TOTAL TEACHERS</p>
                            <h2 class="fw-bold text-success mb-0">{{ $totalTeachers }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person-check-fill text-success" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> +2 this month</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card border-0 shadow-sm h-100 stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small fw-semibold mb-2">TOTAL CLASSES</p>
                            <h2 class="fw-bold text-info mb-0">{{ $totalClasses }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-building text-info" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> +1 this month</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card border-0 shadow-sm h-100 stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small fw-semibold mb-2">TODAY'S ATTENDANCE</p>
                            <h2 class="fw-bold text-warning mb-0">{{ $todayAttendance }}%</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-check-circle-fill text-warning" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <small class="text-success"><i class="bi bi-arrow-up"></i> Excellent</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Quick Actions -->
        <div class="col-12 col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0 fw-bold">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <a href="{{ route('students.create') }}" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-plus-circle me-2"></i>Add Student
                            </a>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <a href="{{ route('teachers.create') }}" class="btn btn-success w-100 py-2">
                                <i class="bi bi-plus-circle me-2"></i>Add Teacher
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('classes.create') }}" class="btn btn-info w-100 py-2">
                                <i class="bi bi-plus-circle me-2"></i>Add Class
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status -->
        <div class="col-12 col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0 fw-bold">System Status</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-semibold">Database</span>
                            <span class="badge bg-success">Online</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-semibold">Server</span>
                            <span class="badge bg-success">Running</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-semibold">Cache</span>
                            <span class="badge bg-success">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .stats-card {
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
        transform: translateY(-2px);
    }
</style>
@endsection