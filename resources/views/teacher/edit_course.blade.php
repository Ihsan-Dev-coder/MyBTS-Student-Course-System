@extends('layouts.main')

@section('title', 'Edit Course')

@section('content')
<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">
        <h5 class="fw-bold mb-4">MyBTS Teacher</h5>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="/teacher/home" class="nav-link text-white"><i class="bi bi-house me-2"></i>Dashboard</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/teacher/courses" class="nav-link text-white fw-bold text-warning"><i class="bi bi-book me-2"></i>My Courses</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/teacher/assignments" class="nav-link text-white"><i class="bi bi-pencil-square me-2"></i>Assignments</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/teacher/profile" class="nav-link text-white"><i class="bi bi-person me-2"></i>Profile</a>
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
        <h2 class="fw-bold mb-4">Edit Course</h2>

        <div class="card shadow-sm" style="max-width:600px;">
            <div class="card-body p-4">
                <form action="/teacher/courses/{{ $course->id }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Course Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $course->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Department</label>
                        <select name="field" class="form-select" required>
                            @foreach(['DAI','PME','EII','ESA'] as $field)
                                <option value="{{ $field }}" {{ $course->field == $field ? 'selected' : '' }}>{{ $field }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3" required>{{ $course->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Course File (PDF)</label>
                        <input type="file" name="file" class="form-control">
                        @if($course->file)
                            <small class="text-muted">Current file: {{ $course->file }}</small>
                        @endif
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Course</button>
                        <a href="/teacher/courses" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection