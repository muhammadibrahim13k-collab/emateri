<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Materi | Sistem Pengelolaan Materi Pembelajaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --accent-primary: #4318ff;
            --accent-cyan: #06b6d4;
            --accent-pink: #ec4899;
            --ink-main: #1a2342;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink-main);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            background: linear-gradient(-45deg, #e0e7ff, #f3e8ff, #e0f2fe, #ede9fe);
            background-size: 320% 320%;
            animation: auroraShift 16s ease infinite;
        }

        @keyframes auroraShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(85px);
            pointer-events: none;
            z-index: 0;
            opacity: 0.65;
        }

        .orb-1 {
            width: 380px;
            height: 380px;
            background: rgba(67, 24, 255, 0.28);
            top: -90px;
            left: 18%;
            animation: floatSlow 12s ease-in-out infinite;
        }

        .orb-2 {
            width: 340px;
            height: 340px;
            background: rgba(6, 182, 212, 0.26);
            bottom: -70px;
            right: 8%;
            animation: floatSlow 15s ease-in-out infinite reverse;
        }

        .orb-3 {
            width: 260px;
            height: 260px;
            background: rgba(236, 72, 153, 0.18);
            top: 42%;
            right: 32%;
            animation: floatSlow 18s ease-in-out infinite;
        }

        @keyframes floatSlow {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            50% { transform: translate(24px, -28px) scale(1.06); }
        }

        .app-shell {
            position: relative;
            z-index: 1;
        }

        .sidebar {
            width: 268px;
            min-height: 100vh;
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-right: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 10px 0 35px rgba(67, 24, 255, 0.06);
        }

        .nav-link {
            color: #5b688a;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 14px;
            margin-bottom: 6px;
            transition: all 0.22s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background: linear-gradient(135deg, #4318ff 0%, #7c3aed 100%);
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(67, 24, 255, 0.26);
            transform: translateX(2px);
        }

        .card-modern {
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow:
                0 16px 38px rgba(26, 35, 66, 0.07),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card-modern:hover {
            box-shadow:
                0 20px 44px rgba(67, 24, 255, 0.10),
                inset 0 1px 0 rgba(255, 255, 255, 1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #4318ff 0%, #6d28d9 100%);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            box-shadow: 0 8px 18px rgba(67, 24, 255, 0.25);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #3410db 0%, #5b21b6 100%);
        }
    </style>
</head>
<body>
<div class="bg-orb orb-1"></div>
<div class="bg-orb orb-2"></div>
<div class="bg-orb orb-3"></div>

<div class="d-flex app-shell">
    <div class="sidebar p-4 d-none d-md-flex flex-column">
        <div class="d-flex align-items-center mb-5">
            <div class="bg-primary text-white rounded-3 p-2 me-2 shadow-sm"><i class="bi bi-journal-bookmark-fill fs-4"></i></div>
            <h4 class="fw-bold mb-0 text-dark">E-Materi<span class="text-primary">.</span></h4>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('mapel.*') ? 'active' : '' }}" href="{{ route('mapel.index') }}">
                    <i class="bi bi-book-half me-2"></i> Mata Pelajaran
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('materi.*') ? 'active' : '' }}" href="{{ route('materi.index') }}">
                    <i class="bi bi-folder2-open me-2"></i> Kelola Materi
                </a>
            </li>
        </ul>
        <div class="mt-auto pt-5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger w-100 rounded-3 fw-semibold"><i class="bi bi-box-arrow-left me-2"></i> Keluar</button>
            </form>
        </div>
    </div>

    <div class="flex-grow-1 p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <p class="text-muted small mb-0">Selamat datang</p>
                <h4 class="fw-bold mb-0">{{ auth()->user()->name }}</h4>
            </div>
            <span class="badge bg-white text-dark shadow-sm px-3 py-2 rounded-pill border">
                <i class="bi bi-person-circle text-primary me-1"></i> Dosen Pengajar: Ahmad Zaki, M.Kom
            </span>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-4 shadow-sm">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-4 shadow-sm">
                <ul class="mb-0">@foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>