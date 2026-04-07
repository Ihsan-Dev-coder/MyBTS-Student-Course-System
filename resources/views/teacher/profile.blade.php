@extends('layouts.main')

@section('title', 'Teacher Profile')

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
                <a href="/teacher/assignments" class="nav-link text-white"><i class="bi bi-pencil-square me-2"></i>Assignments</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/teacher/profile" class="nav-link text-white fw-bold text-warning"><i class="bi bi-person me-2"></i>Profile</a>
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
        <h2 class="fw-bold mb-4">My Profile</h2>

        <div class="card shadow-sm" style="max-width:600px;">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    @if($teacher && $teacher->image)
                        <img src="{{ asset('storage/' . $teacher->image) }}" class="rounded-circle" style="width:100px;height:100px;object-fit:cover;" alt="Teacher">
                    @else
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width:80px;height:80px;font-size:2rem;">
                            <i class="bi bi-person-workspace"></i>
                        </div>
                    @endif
                    <h4 class="fw-bold mt-3">{{ $user->username }}</h4>
                    <span class="badge bg-warning text-dark">Teacher</span>
                </div>

                <table class="table">
                    <tr>
                        <th class="text-muted">Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Phone</th>
                        <td>{{ $user->phone ?? 'N/A' }}</td>
                    </tr>
                    @if($teacher)
                    <tr>
                        <th class="text-muted">Description</th>
                        <td>{{ $teacher->description }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection