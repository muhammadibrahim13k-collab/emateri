<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | E-Materi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(135deg, #4318ff 0%, #868cff 100%); height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #fff; border-radius: 24px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
    </style>
</head>
<body>
    <div class="login-card">
        <h3 class="fw-bold text-center mb-1">E-Materi<span class="text-primary">.</span></h3>
        <p class="text-muted text-center small mb-4">Silakan masuk untuk mengelola materi pembelajaran</p>
        @if($errors->any())
            <div class="alert alert-danger py-2 small rounded-3">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" class="form-control rounded-3 py-2" value="muhammadibrahim13k@gmail.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Password</label>
                <input type="password" name="password" class="form-control rounded-3 py-2" value="m.ib_raaa1112" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold" style="background:#4318ff;">Masuk Sekarang</button>
        </form>
    </div>
</body>
</html>