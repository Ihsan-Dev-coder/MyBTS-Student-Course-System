@extends('layouts.main')

@section('title', 'Home')

@section('content')
<nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">MyBTS</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/admission">Admission</a></li>
                <li class="nav-item"><a class="btn btn-success ms-3 px-4 rounded-pill" href="/login">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<header class="bg-dark text-white py-5">
    <div class="container">
        <h1 class="display-3 fw-bold">WE TEACH STUDENTS WITH CARE</h1>
        <p class="lead">Building the next generation of technical experts.</p>
    </div>
</header>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Our Experienced Teachers</h2>
        <div class="row g-4">
            @foreach($teachers as $teacher)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('storage/' . $teacher->image) }}" class="card-img-top" style="height:250px; object-fit:cover;" alt="Teacher">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">{{ $teacher->name }}</h5>
                        <p class="text-muted small">{{ $teacher->description }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Our Departments</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold">DAI</h6>
                        <p class="small text-muted">Développement d'Applications Informatique</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold">PME</h6>
                        <p class="small text-muted">Petite et Moyenne Entreprise</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold">EII</h6>
                        <p class="small text-muted">Electronique et Informatique Industriel</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold">ESA</h6>
                        <p class="small text-muted">Electro-Mecanique Systeme Automatisé</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">© 2026 MyBTS. All rights reserved.</p>
</footer>
@endsection