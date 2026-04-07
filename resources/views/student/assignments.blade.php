@extends('layouts.main')

@section('title', 'My Assignments')

@section('content')
<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">
        <h5 class="fw-bold mb-4">MyBTS</h5>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="/student/home" class="nav-link text-white"><i class="bi bi-house me-2"></i>Dashboard</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/student/courses" class="nav-link text-white"><i class="bi bi-book me-2"></i>My Courses</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/student/assignments" class="nav-link text-white fw-bold text-warning"><i class="bi bi-pencil-square me-2"></i>Assignments</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/student/profile" class="nav-link text-white"><i class="bi bi-person me-2"></i>Profile</a>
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
        <h2 class="fw-bold mb-4">My Assignments</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Course</th>
                            <th>Teacher</th>
                            <th>Description</th>
                            <th>Due Date</th>
                            <th class="text-center">File</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                        <tr>
                            <td class="fw-bold">{{ $assignment->title }}</td>
                            <td><span class="badge bg-primary">{{ $assignment->course->name ?? 'N/A' }}</span></td>
                            <td>{{ $assignment->teacher_name }}</td>
                            <td class="text-muted small">{{ $assignment->description }}</td>
                            <td>
                                <span class="badge bg-danger">
                                    <i class="bi bi-calendar me-1"></i>{{ $assignment->due_date }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($assignment->file_path)
                                    <a href="{{ asset('storage/' . $assignment->file_path) }}" class="btn btn-success btn-sm" download>
                                        <i class="bi bi-cloud-arrow-down-fill me-1"></i>Download
                                    </a>
                                @else
                                    <span class="text-muted small">No file</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-folder-x fs-1"></i>
                                <p>No assignments available.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection