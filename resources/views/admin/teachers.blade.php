@extends('layouts.main')

@section('title', 'Manage Teachers')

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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Manage Teachers</h2>
            <a href="/admin/teachers/create" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add Teacher
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $teacher)
                        <tr>
                            <td>
                                @if($teacher->image)
                                    <img src="{{ asset('storage/' . $teacher->image) }}" class="rounded-circle" style="width:45px;height:45px;object-fit:cover;">
                                @else
                                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width:45px;height:45px;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $teacher->name }}</td>
                            <td class="text-muted small">{{ $teacher->description }}</td>
                            <td class="text-center">
                                <a href="/admin/teachers/{{ $teacher->id }}/edit" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No teachers found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection