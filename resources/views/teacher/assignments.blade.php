@extends('layouts.main')

@section('title', 'My Assignments')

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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">My Assignments</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAssignmentModal">
                <i class="bi bi-plus-circle me-1"></i> Add Assignment
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Course</th>
                            <th>Description</th>
                            <th>Due Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                        <tr>
                            <td class="fw-bold">{{ $assignment->title }}</td>
                            <td><span class="badge bg-primary">{{ $assignment->course->name ?? 'N/A' }}</span></td>
                            <td class="text-muted small">{{ $assignment->description }}</td>
                            <td><span class="badge bg-danger">{{ $assignment->due_date }}</span></td>
                            <td class="text-center">
                                <a href="/teacher/assignments/{{ $assignment->id }}/edit" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bi bi-folder-x fs-1"></i>
                                <p>No assignments yet!</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Assignment Modal -->
<div class="modal fade" id="addAssignmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Assignment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/teacher/assignments" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Course</label>
                        <select name="course_id" class="form-select" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Due Date</label>
                        <input type="date" name="due_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">File (PDF)</label>
                        <input type="file" name="file_path" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Assignment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection