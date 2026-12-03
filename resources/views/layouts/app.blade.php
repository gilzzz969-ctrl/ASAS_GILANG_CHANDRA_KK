<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Jurusan PPLG')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8FAFC;
            color: #0F172A;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar-custom {
            background-color: #1E3A8A;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        .brand-badge-pplg {
            background-color: #FFFFFF;
            color: #1E3A8A;
            padding: 0.2rem 0.55rem;
            border-radius: 6px;
            font-weight: 800;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }
        .nav-link {
            color: rgba(255, 255, 255, 0.82) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-bottom: 2px solid transparent;
            transition: all 0.2s ease;
        }
        .nav-link:hover,
        .nav-link.active {
            color: #FFFFFF !important;
            border-bottom: 2px solid #FFFFFF;
        }
        .hero-section {
            background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 100%);
            color: #FFFFFF;
            border-radius: 16px;
            padding: 3rem 2.5rem;
        }
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
            background-color: #FFFFFF;
        }
        .avatar-guru {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #E2E8F0;
        }
        footer {
            margin-top: auto;
            background-color: #0F172A;
            color: #94A3B8;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <img src="{{ asset('images/logo-pplg.png') }}" alt="Logo PPLG" style="height: 34px; width: auto;" class="rounded object-contain">
            <span class="brand-badge-pplg">PPLG</span>
            <span>Portal Jurusan</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guru.*') ? 'active' : '' }}" href="{{ route('guru.index') }}">Data Guru</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About / Profil</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="py-3 text-center small">
    <div class="container">
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>