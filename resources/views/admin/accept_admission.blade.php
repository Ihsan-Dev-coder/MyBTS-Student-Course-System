@extends('layouts.main')

@section('title', 'Accept Admission')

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
                <a href="/admin/admissions" class="nav-link text-white fw-bold text-warning"><i class="bi bi-file-earmark me-2"></i>Admissions</a>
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
        <h2 class="fw-bold mb-4">Accept Admission</h2>

        <div class="card shadow-sm" style="max-width:600px;">
            <div class="card-body p-4">
                <form action="/admin/admissions/{{ $admission->id }}/confirm" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control" value="{{ $admission->name }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" value="{{ $admission->email }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" class="form-control" value="{{ $admission->phone }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Department</label>
                        <input type="text" class="form-control" value="{{ $admission->field }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Set Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Set a password for this student">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i> Confirm & Create Account
                        </button>
                        <a href="/admin/admissions" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection