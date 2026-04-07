@extends('layouts.main')

@section('title', 'Admission')

@section('content')
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">MyBTS</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link fw-bold" href="/admission">Admission</a></li>
                <li class="nav-item"><a class="btn btn-success ms-3 px-4 rounded-pill" href="/login">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5" style="max-width:600px;">
    <h2 class="fw-bold mb-4 text-center">Admission Form</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form action="/admission" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Department</label>
                    <select name="field" class="form-select" required>
                        <option value="">Select Department</option>
                        <option value="DAI">DAI</option>
                        <option value="PME">PME</option>
                        <option value="EII">EII</option>
                        <option value="ESA">ESA</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Message</label>
                    <textarea name="message" class="form-control" rows="3"></textarea>
                </div>
               <button type="submit" class="btn btn-success w-100">Submit Application</button>
                <a href="/" class="btn btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left me-1"></i> Back to Home
                </a>
            </form>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">© 2026 MyBTS. All rights reserved.</p>
</footer>
@endsection