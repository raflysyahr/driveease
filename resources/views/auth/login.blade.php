{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — DriveEase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root { --navy:#0F172A; --navy-2:#1E293B; --navy-3:#334155; --slate:#64748B; --slate-2:#94A3B8; --amber:#F59E0B; --amber-2:#FCD34D; --white:#F8FAFC; --danger:#EF4444; }
        * { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:'Inter',sans-serif; background:var(--navy); color:var(--white); min-height:100vh; display:grid; grid-template-columns:1fr 1fr; }

        .auth-brand {
            background:linear-gradient(135deg, var(--navy-2) 0%, #0a1628 100%);
            padding:3rem;
            display:flex; flex-direction:column; justify-content:space-between;
            border-right:1px solid rgba(255,255,255,0.06);
            position:relative; overflow:hidden;
        }
        .auth-brand::before {
            content:''; position:absolute; top:-100px; right:-100px;
            width:400px; height:400px;
            background:radial-gradient(circle, rgba(245,158,11,0.1) 0%, transparent 70%);
        }

        .auth-form {
            display:flex; align-items:center; justify-content:center;
            padding:2rem;
        }
        .auth-box {
            width:100%; max-width:420px;
        }

        .logo { font-family:'Plus Jakarta Sans',sans-serif; font-size:1.35rem; font-weight:800; color:var(--white); text-decoration:none; display:flex; align-items:center; gap:.5rem; }
        .logo span { color:var(--amber); }
        .logo-icon { width:34px; height:34px; background:var(--amber); border-radius:8px; display:grid; place-items:center; }

        .form-group { display:flex; flex-direction:column; gap:.4rem; margin-bottom:1rem; }
        .form-label { font-size:.78rem; font-weight:700; color:var(--slate-2); font-family:'Plus Jakarta Sans',sans-serif; letter-spacing:.05em; text-transform:uppercase; }
        .form-control { background:rgba(255,255,255,0.05); border:1.5px solid rgba(255,255,255,0.1); border-radius:10px; color:var(--white); padding:.75rem 1rem; font-family:'Inter',sans-serif; font-size:.9rem; outline:none; width:100%; transition:border-color .2s, background .2s; }
        .form-control:focus { border-color:var(--amber); background:rgba(245,158,11,0.06); }
        .form-control::placeholder { color:var(--slate); }

        .btn { display:flex; align-items:center; justify-content:center; gap:.5rem; padding:.75rem 1.5rem; border-radius:10px; font-family:'Plus Jakarta Sans',sans-serif; font-size:.9rem; font-weight:700; cursor:pointer; border:none; transition:all .2s; text-decoration:none; width:100%; }
        .btn-primary { background:var(--amber); color:var(--navy); }
        .btn-primary:hover { background:var(--amber-2); transform:translateY(-1px); }
        .btn-ghost { background:rgba(255,255,255,0.06); color:var(--white); }
        .btn-ghost:hover { background:rgba(255,255,255,0.1); }

        .divider-text { display:flex; align-items:center; gap:1rem; color:var(--slate); font-size:.8rem; margin:1.25rem 0; }
        .divider-text::before, .divider-text::after { content:''; flex:1; height:1px; background:rgba(255,255,255,0.08); }

        .form-error { font-size:.78rem; color:var(--danger); margin-top:.25rem; }

        @media (max-width: 768px) {
            body { grid-template-columns:1fr; }
            .auth-brand { display:none; }
            .auth-form { padding:1.5rem; align-items:flex-start; padding-top:3rem; }
        }
    </style>
</head>
<body x-data="{ showPass: false }">

    <!-- BRAND SIDE -->
    <div class="auth-brand">
        <a href="/" class="logo" style="position:relative;z-index:1;">
            <div class="logo-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2.5">
                    <path d="M5 17H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v9a2 2 0 0 1-2 2h-3"/>
                    <circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>
                </svg>
            </div>
            Drive<span>Ease</span>
        </a>

        <div style="position:relative;z-index:1;">
            <p style="font-size:5rem; margin-bottom:1.5rem; filter:drop-shadow(0 8px 24px rgba(245,158,11,0.3));">🚗</p>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.75rem;font-weight:800;color:var(--white);line-height:1.2;margin-bottom:.75rem;">
                Perjalanan impian<br>dimulai dari sini.
            </h2>
            <p style="color:var(--slate-2);line-height:1.7;font-size:.9rem;max-width:320px;">
                Masuk ke akun Anda dan nikmati kemudahan memesan kendaraan kapan saja, di mana saja.
            </p>

            <div style="display:flex;gap:1.5rem;margin-top:2rem;flex-wrap:wrap;">
                @foreach([['50+','Armada'],['4.9★','Rating'],['24/7','Support']] as $s)
                <div>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:1.3rem;color:var(--amber);">{{ $s[0] }}</p>
                    <p style="font-size:.78rem;color:var(--slate-2);">{{ $s[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <p style="font-size:.78rem;color:var(--slate);position:relative;z-index:1;">© {{ date('Y') }} DriveEase. All rights reserved.</p>
    </div>

    <!-- FORM SIDE -->
    <div class="auth-form">
        <div class="auth-box">

            <!-- Mobile logo -->
            <a href="/" class="logo" style="margin-bottom:2rem;display:none;" id="mobileLogo">
                <div class="logo-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2.5">
                        <path d="M5 17H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v9a2 2 0 0 1-2 2h-3"/>
                        <circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>
                    </svg>
                </div>
                Drive<span>Ease</span>
            </a>

            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.75rem;font-weight:800;color:var(--white);margin-bottom:.3rem;">Selamat Datang</h1>
            <p style="color:var(--slate-2);font-size:.88rem;margin-bottom:1.75rem;">Masuk ke akun DriveEase Anda</p>

            {{-- Session errors --}}
            @if(session('error'))
            <div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:10px;padding:.75rem 1rem;margin-bottom:1.25rem;font-size:.84rem;color:#EF4444;display:flex;gap:.5rem;align-items:center;">
                ⚠️ {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="email@anda.com" value="{{ old('email') }}" required autocomplete="email">
                    @error('email') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password" style="display:flex;justify-content:space-between;align-items:center;">
                        <span>Password</span>
                        <a href="/forgot-password" style="color:var(--amber);font-size:.75rem;font-weight:600;text-decoration:none;text-transform:none;letter-spacing:0;">Lupa password?</a>
                    </label>
                    <div style="position:relative;">
                        <input :type="showPass ? 'text' : 'password'" id="password" name="password" class="form-control" placeholder="••••••••" required autocomplete="current-password" style="padding-right:3rem;">
                        <button type="button" @click="showPass=!showPass" style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--slate-2);font-size:.85rem;">
                            <span x-text="showPass ? '🙈' : '👁️'"></span>
                        </button>
                    </div>
                    @error('password') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;margin-bottom:1.25rem;">
                    <input type="checkbox" name="remember" style="accent-color:var(--amber);">
                    <span style="font-size:.84rem;color:var(--slate-2);">Ingat saya selama 30 hari</span>
                </label>

                <button type="submit" class="btn btn-primary" style="margin-bottom:1rem;">
                    Masuk ke Akun
                </button>
            </form>

            <div class="divider-text">atau</div>

            <a href="/auth/google" class="btn btn-ghost" style="margin-bottom:1.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                Lanjutkan dengan Google
            </a>

            <p style="text-align:center;font-size:.85rem;color:var(--slate-2);">
                Belum punya akun?
                <a href="/register" style="color:var(--amber);font-weight:700;text-decoration:none;margin-left:.25rem;">Daftar sekarang →</a>
            </p>
        </div>
    </div>

    <style>
    @media (max-width:768px) { #mobileLogo { display:flex !important; } }
    </style>
</body>
</html>
