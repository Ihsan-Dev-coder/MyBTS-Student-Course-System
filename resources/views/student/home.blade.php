@extends('layouts.main')

@section('title', 'Student Dashboard')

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
                <a href="/student/assignments" class="nav-link text-white"><i class="bi bi-pencil-square me-2"></i>Assignments</a>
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
        <div class="bg-white rounded p-4 mb-4 shadow-sm">
            <h2 class="fw-bold">Hello, {{ auth()->user()->username }}!</h2>
            <p class="text-muted">Department: <span class="badge bg-primary">{{ auth()->user()->field }}</span></p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-book fs-1"></i>
                        <h5 class="mt-2">My Courses</h5>
                        <p class="display-6 fw-bold">{{ $totalCourses }}</p>
                        <small>Available in your department</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-pencil-square fs-1"></i>
                        <h5 class="mt-2">Assignments</h5>
                        <p class="display-6 fw-bold">{{ $totalAssignments }}</p>
                        <small>Tasks to complete</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
