@extends('layouts.app')

@section('title', $teacher->full_name)

@section('content')
<div class="container-lg">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 fw-bold mb-0">{{ $teacher->full_name }}</h1>
                    <p class="text-muted small mt-1">{{ $teacher->subject }} Teacher</p>
                </div>
                <div>
                    <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-warning me-2">
                        <i class="bi bi-pencil me-2"></i>Edit
                    </a>
                    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="card-title mb-0 fw-bold">Personal Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-semibold">First Name</label>
                            <p class="fw-semibold">{{ $teacher->first_name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-semibold">Last Name</label>
                            <p class="fw-semibold">{{ $teacher->last_name }}</p>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Email</label>
                        <p class="fw-semibold">{{ $teacher->email }}</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-semibold">Phone</label>
                            <p class="fw-semibold">{{ $teacher->phone ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small text-muted fw-semibold">Subject</label>
                            <p><span class="badge bg-info">{{ $teacher->subject }}</span></p>
                        </div>
                    </div>
                </div>
            </div>

            @if($teacher->classes->count())
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="card-title mb-0 fw-bold">Classes</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="fw-semibold">Class Name</th>
                                    <th class="fw-semibold">Section</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($teacher->classes as $class)
                                <tr>
                                    <td>{{ $class->name }}</td>
                                    <td>{{ $class->section }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
