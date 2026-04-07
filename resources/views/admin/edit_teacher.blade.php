@extends('layouts.main')

@section('title', 'Edit Teacher')

@section('content')
<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">
        <h5 class="fw-bold mb-4">MyBTS Admin</h5>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="/admin/home" class="nav-link text-white"><i class="bi bi-house me-2"></i>Dashboard</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/admin/students" class="nav-link text-white"><i class="bi bi-people me-2"></i>Students</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/admin/teachers" class="nav-link text-white fw-bold text-warning"><i class="bi bi-person-workspace me-2"></i>Teachers</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/admin/admissions" class="nav-link text-white"><i class="bi bi-file-earmark me-2"></i>Admissions</a>
            </li>
            <li class="nav-item mt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4 bg-light">
        <h2 class="fw-bold mb-4">Edit Teacher</h2>

        <div class="card shadow-sm" style="max-width:600px;">
            <div class="card-body p-4">
                <form action="/admin/teachers/{{ $teacher->id }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $teacher->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3" required>{{ $teacher->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Profile Image</label>
                        <input type="file" name="image" class="form-control">
                        @if($teacher->image)
                            <small class="text-muted">Current: {{ $teacher->image }}</small>
                        @endif
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Teacher</button>
                        <a href="/admin/teachers" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection