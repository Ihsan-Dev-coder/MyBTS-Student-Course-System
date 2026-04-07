@extends('layouts.main')

@section('title', 'Edit Assignment')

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
                <a href="/teacher/courses" class="nav-link text-white"><i class="bi bi-book me-2"></i>My Courses</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/teacher/assignments" class="nav-link text-white fw-bold text-warning"><i class="bi bi-pencil-square me-2"></i>Assignments</a>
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
        <h2 class="fw-bold mb-4">Edit Assignment</h2>

        <div class="card shadow-sm" style="max-width:600px;">
            <div class="card-body p-4">
                <form action="/teacher/assignments/{{ $assignment->id }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $assignment->title }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Course</label>
                        <select name="course_id" class="form-select" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ $assignment->course_id == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $assignment->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Due Date</label>
                        <input type="date" name="due_date" class="form-control" value="{{ $assignment->due_date }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">File (PDF)</label>
                        <input type="file" name="file_path" class="form-control">
                        @if($assignment->file_path)
                            <small class="text-muted">Current file: {{ $assignment->file_path }}</small>
                        @endif
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Assignment</button>
                        <a href="/teacher/assignments" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection