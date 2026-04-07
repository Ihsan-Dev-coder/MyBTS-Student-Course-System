@extends('layouts.main')

@section('title', 'Admin Dashboard')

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
                <a href="/admin/teachers" class="nav-link text-white"><i class="bi bi-person-workspace me-2"></i>Teachers</a>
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
        <div class="bg-white rounded p-4 mb-4 shadow-sm">
            <h2 class="fw-bold">Welcome, System Admin!</h2>
            <p class="text-muted">Manage your students, teachers, and system settings.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-person-workspace fs-1"></i>
                        <h5 class="mt-2">Teachers</h5>
                        <p class="display-6 fw-bold">{{ $totalTeachers }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-people fs-1"></i>
                        <h5 class="mt-2">Students</h5>
                        <p class="display-6 fw-bold">{{ $totalStudents }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white shadow-sm">
                    <div class="card-body text-center py-4">
                        <i class="bi bi-file-earmark fs-1"></i>
                        <h5 class="mt-2">Admissions</h5>
                        <p class="display-6 fw-bold">{{ $totalAdmissions }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection