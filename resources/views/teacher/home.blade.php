@extends('layouts.main')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">
        <h5 class="fw-bold mb-4">MyBTS Teacher</h5>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="/teacher/home" class="nav-link text-white fw-bold text-warning"><i class="bi bi-house me-2"></i>Dashboard</a>
            </li>
            <li class="nav-item mb-2">
                <a href="/teacher/courses" class="nav-link text-white"><i class="bi bi-book me-2"></i>My Courses</a>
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
        <div class="bg-white rounded p-4 mb-4 shadow-sm">
            <h2 class="fw-bold">Welcome back, Prof. {{ auth()->user()->username }}!</h2>
            <p class="text-muted">Here is what's happening with your courses today.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-book fs-1"></i>
                        <h5 class="mt-2">Active Courses</h5>
                        <p class="display-6 fw-bold">{{ $totalCourses }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection