<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Nafista</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg: #090c12; --card: #111520; --border: rgba(255,255,255,0.07);
            --orange: #f97316; --orange2: rgba(249,115,22,0.1);
            --white: #eef0f4; --gray: #7a8494; --muted: #3d4757;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: var(--bg); color: var(--white); font-family: 'DM Sans', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .ambient { position: fixed; top: -150px; left: 50%; transform: translateX(-50%); width: 600px; height: 400px; background: radial-gradient(ellipse, rgba(249,115,22,0.07) 0%, transparent 70%); pointer-events: none; }
        .login-box { width: 100%; max-width: 420px; padding: 2rem; position: relative; z-index: 1; }
        .login-logo { font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800; color: var(--orange); text-align: center; margin-bottom: 0.3rem; }
        .login-logo span { color: #fff; }
        .login-sub { text-align: center; color: var(--gray); font-size: 0.85rem; margin-bottom: 2rem; }
        .login-card { background: var(--card); border: 1px solid var(--border); border-radius: 16px; padding: 2rem; }
        .login-title { font-family: 'Syne', sans-serif; font-size: 1.2rem; font-weight: 800; margin-bottom: 0.3rem; }
        .login-desc  { font-size: 0.82rem; color: var(--muted); margin-bottom: 1.75rem; }
        .form-group { margin-bottom: 1.1rem; }
        .form-group label { display: block; font-size: 0.72rem; font-weight: 600; color: var(--gray); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.4rem; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 0.85rem; }
        .form-group input {
            width: 100%; background: #0d1119; border: 1px solid var(--border);
            border-radius: 8px; padding: 0.75rem 0.9rem 0.75rem 2.5rem;
            color: var(--white); font-family: 'DM Sans', sans-serif; font-size: 0.88rem;
            outline: none; transition: all 0.25s ease;
        }
        .form-group input:focus { border-color: var(--orange); box-shadow: 0 0 0 3px rgba(249,115,22,0.1); }
        .form-error { font-size: 0.72rem; color: #f87171; margin-top: 0.3rem; display: block; }
        .remember-row { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.5rem; font-size: 0.82rem; color: var(--gray); }
        .remember-row input { width: auto; padding: 0; accent-color: var(--orange); }
        .btn-login {
            width: 100%; padding: 0.85rem; background: var(--orange); color: #fff;
            font-family: 'Syne', sans-serif; font-weight: 700; font-size: 0.9rem;
            border: 2px solid var(--orange); border-radius: 10px; cursor: pointer;
            transition: all 0.25s ease; display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        }
        .btn-login:hover { background: transparent; color: var(--orange); }
        .back-link { text-align: center; margin-top: 1.25rem; font-size: 0.82rem; color: var(--muted); }
        .back-link a { color: var(--orange); }
        .alert-error { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.25); color: #f87171; padding: 0.7rem 0.9rem; border-radius: 8px; font-size: 0.82rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem; }
    </style>
</head>
<body>
<div class="ambient"></div>
<div class="login-box">
    <div class="login-logo">Nafista<span>.</span></div>
    <p class="login-sub">Admin Panel — Portofolio Digital</p>

    <div class="login-card">
        <h1 class="login-title">Masuk ke Dashboard</h1>
        <p class="login-desc">Gunakan akun admin untuk mengakses panel.</p>

        @if($errors->any())
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="admin@nafista.dev" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••" required>
                </div>
            </div>
            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn-login">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk
            </button>
        </form>

        <div class="back-link">
            <a href="{{ route('home') }}">← Kembali ke Website</a>
        </div>
        @if(session('success'))
            <div style="background: rgba(34, 197, 94, 0.1); color: #4ade80; padding: 0.8rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; border: 1px solid rgba(34, 197, 94, 0.2); font-size: 0.85rem;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
    </div>
</div>
</body>
</html>