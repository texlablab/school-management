@extends('layouts.app')

@section('title', 'Teachers')

@section('content')
<div class="container-lg">
    <div class="row">
        <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h2 fw-bold mb-0">Teachers</h1>
                <p class="text-muted small mt-1">Manage all teachers in your school</p>
            </div>
            <a href="{{ route('teachers.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Add New Teacher
            </a>
        </div>
        
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    @if($teachers->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="fw-semibold">Name</th>
                                        <th class="fw-semibold">Email</th>
                                        <th class="fw-semibold">Phone</th>
                                        <th class="fw-semibold">Subject</th>
                                        <th class="fw-semibold text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($teachers as $teacher)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $teacher->full_name }}</div>
                                        </td>
                                        <td>{{ $teacher->email }}</td>
                                        <td>{{ $teacher->phone ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $teacher->subject }}</span>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-sm btn-info me-2" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-warning me-2" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                            onclick="return confirm('Are you sure you want to delete this teacher?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-4">
                            {{ $teachers->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem;" class="text-muted"></i>
                            <p class="text-muted mt-3">No teachers found. <a href="{{ route('teachers.create') }}">Create one now</a></p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
