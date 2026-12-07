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

        .nav-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #8492a6;
            letter-spacing: 0.4px;
            margin-bottom: 10px;
            padding-left: 12px;
        }

        .nav-link {
            color: #5b688a;
            font-weight: 600;
            padding: 12px 18px;
            border-radius: 14px;
            margin-bottom: 6px;
            transition: all 0.22s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-link:hover,
        .nav-link.active {
            background: linear-gradient(135deg, #4318ff 0%, #7c3aed 100%);
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(67, 24, 255, 0.26);
            transform: translateX(3px);
        }

        .badge-baru {
            background: #6366f1;
            color: #fff;
            font-size: 0.68rem;
            padding: 3px 8px;
            border-radius: 20px;
        }

        .nav-link.active .badge-baru {
            background: rgba(255, 255, 255, 0.25);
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
            transform: translateY(-3px);
            box-shadow:
                0 20px 44px rgba(67, 24, 255, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 1);
        }

        .glass-pill {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.95);
            box-shadow: 0 8px 20px rgba(26, 35, 66, 0.05);
            border-radius: 50px;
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
    @stack('styles')
</head>
<body>
<div class="bg-orb orb-1"></div>
<div class="bg-orb orb-2"></div>
<div class="bg-orb orb-3"></div>

<div class="d-flex app-shell">
    <!-- SIDEBAR -->
    <div class="sidebar p-4 d-none d-md-flex flex-column">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-primary text-white rounded-3 p-2 me-2 shadow-sm">
                <i class="bi bi-journal-bookmark-fill fs-4"></i>
            </div>
            <h4 class="fw-bold mb-0 text-dark">E-Materi<span class="text-primary">.</span></h4>
        </div>

        <div class="nav-label">Student-Friendly Navigation</div>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <span><i class="bi bi-grid-1x2-fill me-2"></i> Dashboard</span>
                    @if(request()->routeIs('dashboard')) <i class="bi bi-stars"></i> @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('mapel.*') ? 'active' : '' }}" href="{{ route('mapel.index') }}">
                    <span><i class="bi bi-book-half me-2"></i> Mata Pelajaran</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('materi.*') ? 'active' : '' }}" href="{{ route('materi.index') }}">
                    <span><i class="bi bi-folder2-open me-2"></i> Kelola Materi</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('kuis.*') ? 'active' : '' }}" href="{{ route('kuis.index') }}">
                    <span><i class="bi bi-check2-square me-2"></i> Tugas & Kuis</span>
                    <span class="badge-baru">Baru</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('sertifikat.*') ? 'active' : '' }}" href="{{ route('sertifikat.index') }}">
                    <span><i class="bi bi-award-fill me-2"></i> Sertifikat & Prestasi</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">
                    <span><i class="bi bi-calendar-week-fill me-2"></i> Jadwal Belajar</span>
                </a>
            </li>
        </ul>

        <div class="mt-auto pt-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger w-100 rounded-3 fw-semibold">
                    <i class="bi bi-box-arrow-left me-2"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-grow-1 p-4">
        <!-- Top Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <p class="text-muted small mb-0">Selamat datang kembali,</p>
                <h4 class="fw-bold mb-0">{{ auth()->user()->name ?? 'Muhammad Ibrahim' }}! 👋</h4>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Streak Badge -->
                <div class="glass-pill px-3 py-2 d-flex align-items-center gap-2 small fw-bold">
                    <span>🔥</span> 5 Hari Beruntun
                </div>

                <!-- Lonceng Notifikasi -->
                <button class="glass-pill border-0 position-relative d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;" title="1 Materi Baru">
                    <i class="bi bi-bell-fill text-primary"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">1</span>
                </button>

                <!-- Dosen Pengajar -->
                <div class="glass-pill px-3 py-1 d-flex align-items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name=Ahmad+Zaki&background=4318ff&color=fff" class="rounded-circle" width="30" height="30" alt="Dosen">
                    <div style="line-height: 1.15;">
                        <div class="text-muted" style="font-size: 0.68rem;">Dosen Pengajar:</div>
                        <div class="fw-bold" style="font-size: 0.8rem;">Ahmad Zaki, M.Kom</div>
                    </div>
                </div>
            </div>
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