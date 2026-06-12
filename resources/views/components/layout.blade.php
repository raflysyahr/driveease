<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'DriveEase — Rental Mobil Premium' }}</title>
    <meta name="description" content="Rental mobil terpercaya dengan armada premium dan harga transparan">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Livewire Styles -->
    @livewireStyles

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --navy:    #0F172A;
            --navy-2:  #1E293B;
            --navy-3:  #334155;
            --slate:   #64748B;
            --slate-2: #94A3B8;
            --amber:   #F59E0B;
            --amber-2: #FCD34D;
            --amber-d: #D97706;
            --white:   #F8FAFC;
            --white-2: #E2E8F0;
            --success: #10B981;
            --danger:  #EF4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html { background: var(--navy); }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--navy);
            color: var(--white);
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--navy); }
        ::-webkit-scrollbar-thumb { background: var(--navy-3); border-radius: 3px; }

        /* ── NAVBAR ── */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            padding: 0 1.5rem;
            height: 68px;
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            transition: all .3s;
        }

        .navbar.scrolled {
            background: rgba(15, 23, 42, 0.98);
            box-shadow: 0 4px 32px rgba(0,0,0,0.4);
        }

        .logo {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.35rem; font-weight: 800;
            color: var(--white);
            text-decoration: none;
            display: flex; align-items: center; gap: .5rem;
        }

        .logo span { color: var(--amber); }

        .logo-icon {
            width: 34px; height: 34px;
            background: var(--amber);
            border-radius: 8px;
            display: grid; place-items: center;
        }

        .nav-links {
            display: flex; align-items: center; gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--slate-2);
            text-decoration: none;
            font-size: .9rem; font-weight: 500;
            transition: color .2s;
        }

        .nav-links a:hover, .nav-links a.active { color: var(--white); }

        .nav-cta {
            background: var(--amber);
            color: var(--navy) !important;
            padding: .5rem 1.25rem;
            border-radius: 8px;
            font-weight: 700 !important;
            transition: background .2s, transform .15s !important;
        }

        .nav-cta:hover { background: var(--amber-2) !important; transform: translateY(-1px); }

        /* Mobile nav */
        .mobile-menu-btn {
            display: none;
            flex-direction: column; gap: 5px;
            background: none; border: none; cursor: pointer; padding: 4px;
        }

        .mobile-menu-btn span {
            width: 24px; height: 2px;
            background: var(--white);
            border-radius: 2px;
            transition: all .3s;
            display: block;
        }

        .mobile-nav {
            position: fixed; inset: 0; z-index: 999;
            background: var(--navy);
            padding: 5rem 2rem 2rem;
            display: flex; flex-direction: column; gap: 1.5rem;
            transform: translateX(100%);
            transition: transform .35s cubic-bezier(.4,0,.2,1);
        }

        .mobile-nav.open { transform: translateX(0); }

        .mobile-nav a {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.5rem; font-weight: 700;
            color: var(--white);
            text-decoration: none;
            padding: .5rem 0;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex; align-items: center; gap: .5rem;
            padding: .7rem 1.5rem;
            border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .9rem; font-weight: 700;
            cursor: pointer;
            border: none;
            transition: all .2s;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--amber);
            color: var(--navy);
        }
        .btn-primary:hover { background: var(--amber-2); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(245,158,11,0.35); }

        .btn-outline {
            background: transparent;
            color: var(--white);
            border: 1.5px solid rgba(255,255,255,0.2);
        }
        .btn-outline:hover { border-color: var(--amber); color: var(--amber); transform: translateY(-1px); }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }
        .btn-danger:hover { background: #dc2626; }

        .btn-success {
            background: var(--success);
            color: #fff;
        }

        .btn-ghost {
            background: rgba(255,255,255,0.06);
            color: var(--white);
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.12); }

        .btn-sm { padding: .45rem 1rem; font-size: .8rem; }
        .btn-lg { padding: .9rem 2rem; font-size: 1rem; }
        .btn-full { width: 100%; justify-content: center; }

        /* ── CARDS ── */
        .card {
            background: var(--navy-2);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px;
            overflow: hidden;
        }

        .card-hover {
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 48px rgba(0,0,0,0.4);
            border-color: rgba(245,158,11,0.25);
        }

        /* ── BADGE ── */
        .badge {
            display: inline-flex; align-items: center; gap: .3rem;
            padding: .25rem .75rem;
            border-radius: 999px;
            font-size: .75rem; font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .badge-amber { background: rgba(245,158,11,0.15); color: var(--amber); }
        .badge-green { background: rgba(16,185,129,0.15); color: var(--success); }
        .badge-red   { background: rgba(239,68,68,0.15);  color: var(--danger); }
        .badge-blue  { background: rgba(59,130,246,0.15); color: #60A5FA; }
        .badge-slate { background: rgba(100,116,139,0.2); color: var(--slate-2); }

        /* ── FORM ── */
        .form-group { display: flex; flex-direction: column; gap: .4rem; }

        .form-label {
            font-size: .8rem; font-weight: 600; color: var(--slate-2);
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: .04em; text-transform: uppercase;
        }

        .form-control {
            background: rgba(255,255,255,0.05);
            border: 1.5px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: var(--white);
            padding: .7rem 1rem;
            font-family: 'Inter', sans-serif;
            font-size: .9rem;
            transition: border-color .2s, background .2s;
            outline: none; width: 100%;
        }

        .form-control:focus {
            border-color: var(--amber);
            background: rgba(245,158,11,0.06);
        }

        .form-control::placeholder { color: var(--slate); }

        select.form-control option { background: var(--navy-2); }

        .form-error {
            font-size: .78rem; color: var(--danger);
            display: flex; align-items: center; gap: .3rem;
        }

        /* ── DIVIDER ── */
        .divider { height: 1px; background: rgba(255,255,255,0.07); }

        /* ── SECTION ── */
        .section { padding: 5rem 0; }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .section-tag {
            display: inline-flex; align-items: center; gap: .5rem;
            font-size: .8rem; font-weight: 700;
            color: var(--amber);
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: .1em; text-transform: uppercase;
            margin-bottom: .75rem;
        }

        .section-title {
            font-size: clamp(1.75rem, 4vw, 2.75rem);
            line-height: 1.2;
            color: var(--white);
        }

        .section-sub {
            font-size: 1rem; color: var(--slate-2);
            line-height: 1.7; max-width: 520px;
        }

        /* ── TOAST / FLASH ── */
        .toast-container {
            position: fixed; bottom: 1.5rem; right: 1.5rem;
            z-index: 9999;
            display: flex; flex-direction: column; gap: .75rem;
            max-width: 360px; width: calc(100vw - 3rem);
        }

        .toast {
            background: var(--navy-2);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            display: flex; align-items: flex-start; gap: .75rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            animation: slideUp .3s ease;
        }
        .toast.success { border-left: 3px solid var(--success); }
        .toast.error   { border-left: 3px solid var(--danger); }
        .toast.info    { border-left: 3px solid #60A5FA; }
        .toast.warning { border-left: 3px solid var(--amber); }

        .toast-icon { font-size: 1.1rem; flex-shrink: 0; margin-top: 1px; }
        .toast-body { flex: 1; }
        .toast-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: .88rem; font-weight: 700; color: var(--white); }
        .toast-msg   { font-size: .82rem; color: var(--slate-2); margin-top: .15rem; }
        .toast-close { background: none; border: none; color: var(--slate); cursor: pointer; font-size: 1rem; padding: 0; flex-shrink: 0; }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── GLOBAL MODAL ── */
        .modal-backdrop {
            position: fixed; inset: 0; z-index: 5000;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(4px);
            display: flex; align-items: center; justify-content: center;
            padding: 1rem;
            animation: fadeIn .2s ease;
        }

        .modal-box {
            background: var(--navy-2);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            width: 100%; max-width: 520px;
            max-height: 90vh;
            overflow-y: auto;
            animation: scaleIn .25s cubic-bezier(.34,1.56,.64,1);
            box-shadow: 0 32px 80px rgba(0,0,0,0.6);
        }

        .modal-box.modal-lg { max-width: 720px; }
        .modal-box.modal-sm { max-width: 380px; }
        .modal-box.modal-full { max-width: 95vw; max-height: 95vh; }

        /* Mobile: bottom sheet */
        @media (max-width: 640px) {
            .modal-backdrop { align-items: flex-end; padding: 0; }
            .modal-box {
                border-radius: 20px 20px 0 0;
                max-height: 92vh;
                animation: slideUpModal .3s cubic-bezier(.4,0,.2,1);
            }
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(.94); }
            to   { opacity: 1; transform: scale(1); }
        }
        @keyframes slideUpModal {
            from { transform: translateY(100%); }
            to   { transform: translateY(0); }
        }

        .modal-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.4rem 1.5rem 0;
        }

        .modal-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.1rem; font-weight: 800; color: var(--white);
        }

        .modal-close {
            width: 32px; height: 32px;
            background: rgba(255,255,255,0.07);
            border: none; border-radius: 8px;
            color: var(--slate-2);
            cursor: pointer; font-size: 1rem;
            display: grid; place-items: center;
            transition: background .2s, color .2s;
        }

        .modal-close:hover { background: rgba(255,255,255,0.14); color: var(--white); }

        .modal-body { padding: 1.25rem 1.5rem; }
        .modal-footer {
            padding: 0 1.5rem 1.5rem;
            display: flex; gap: .75rem;
            flex-direction: row-reverse;
        }

        /* ── MOBILE BOTTOM NAV ── */
        .bottom-nav {
            display: none;
            position: fixed; bottom: 0; left: 0; right: 0;
            z-index: 900;
            background: rgba(15,23,42,0.96);
            backdrop-filter: blur(16px);
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: .5rem 0 calc(.5rem + env(safe-area-inset-bottom));
        }

        .bottom-nav-inner {
            display: grid; grid-template-columns: repeat(5,1fr);
        }

        .bottom-nav-item {
            display: flex; flex-direction: column; align-items: center; gap: .2rem;
            padding: .4rem;
            color: var(--slate);
            text-decoration: none;
            font-size: .65rem; font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: color .2s;
        }

        .bottom-nav-item svg { width: 20px; height: 20px; }
        .bottom-nav-item.active { color: var(--amber); }

        /* ── UTILITY ── */
        .mt-1 { margin-top: .25rem; } .mt-2 { margin-top: .5rem; } .mt-3 { margin-top: .75rem; }
        .mt-4 { margin-top: 1rem; }   .mt-6 { margin-top: 1.5rem; } .mt-8 { margin-top: 2rem; }
        .mb-1 { margin-bottom: .25rem; } .mb-2 { margin-bottom: .5rem; } .mb-4 { margin-bottom: 1rem; }
        .mb-6 { margin-bottom: 1.5rem; } .mb-8 { margin-bottom: 2rem; }
        .gap-2 { gap: .5rem; } .gap-3 { gap: .75rem; } .gap-4 { gap: 1rem; } .gap-6 { gap: 1.5rem; }
        .flex { display: flex; } .flex-col { flex-direction: column; }
        .items-center { align-items: center; } .justify-between { justify-content: space-between; }
        .text-amber { color: var(--amber); } .text-slate { color: var(--slate-2); }
        .text-sm { font-size: .875rem; } .text-xs { font-size: .75rem; }
        .font-bold { font-weight: 700; } .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3,1fr); gap: 1rem; }

        @media (max-width: 768px) {
            .grid-2 { grid-template-columns: 1fr; }
            .grid-3 { grid-template-columns: 1fr; }
            .mobile-menu-btn { display: flex; }
            .nav-links { display: none; }
            .bottom-nav { display: block; }
            body { padding-bottom: 80px; }
            .hide-mobile { display: none !important; }
            .show-mobile { display: block !important; }
            .section { padding: 3rem 0; }
        }

        @media (min-width: 769px) {
            .show-mobile { display: none !important; }
        }

        /* Loading spinner */
        .spinner {
            width: 20px; height: 20px;
            border: 2px solid rgba(255,255,255,0.2);
            border-top-color: var(--white);
            border-radius: 50%;
            animation: spin .6s linear infinite;
            display: inline-block;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── STAR RATING ── */
        .stars { color: var(--amber); letter-spacing: 2px; }

        /* ── PRICE HIGHLIGHT ── */
        .price-tag {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.5rem; font-weight: 800;
            color: var(--amber);
        }
        .price-unit { font-size: .8rem; font-weight: 500; color: var(--slate-2); }

        /* Progress steps */
        .steps { display: flex; align-items: center; gap: 0; }
        .step {
            display: flex; align-items: center; gap: .5rem;
            font-size: .8rem; font-weight: 600;
            color: var(--slate);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .step.active { color: var(--amber); }
        .step.done   { color: var(--success); }
        .step-num {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            display: grid; place-items: center;
            font-size: .8rem; font-weight: 700; flex-shrink: 0;
        }
        .step.active .step-num { background: var(--amber); color: var(--navy); }
        .step.done   .step-num { background: var(--success); color: #fff; }
        .step-line { flex: 1; height: 1px; background: rgba(255,255,255,0.1); min-width: 24px; }
        .step.done + .step-line { background: var(--success); }
    </style>
</head>
<body x-data="{
    mobileOpen: false,
    scrolled: false,
    toasts: [],
    modals: {},
    addToast(type, title, msg) {
        const id = Date.now();
        this.toasts.push({id, type, title, msg});
        setTimeout(() => this.removeToast(id), 4500);
    },
    removeToast(id) { this.toasts = this.toasts.filter(t => t.id !== id); },
    openModal(name, data={}) {
        this.modals[name] = {open: true, ...data};
        document.body.style.overflow = 'hidden';
    },
    closeModal(name) {
        if (this.modals[name]) this.modals[name].open = false;
        document.body.style.overflow = '';
    },
    isModalOpen(name) { return this.modals[name]?.open; }
}" @scroll.window="scrolled = window.scrollY > 20">

    <!-- ── NAVBAR ── -->
    <nav class="navbar" :class="{ scrolled }">
        <a href="/" class="logo">
            <div class="logo-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2.5">
                    <path d="M5 17H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v9a2 2 0 0 1-2 2h-3"/>
                    <circle cx="7.5" cy="17.5" r="2.5"/>
                    <circle cx="17.5" cy="17.5" r="2.5"/>
                </svg>
            </div>
            Drive<span>Ease</span>
        </a>

        <ul class="nav-links">
            <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="/armada" class="{{ request()->is('armada*') ? 'active' : '' }}">Armada</a></li>
            <li><a href="/booking" class="{{ request()->is('booking*') ? 'active' : '' }}">Pesan</a></li>
            <li><a href="/tentang">Tentang</a></li>
            @auth
            <li><a href="/dashboard">Dashboard</a></li>
            <li>
                <form action="/logout" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                </form>
            </li>
            @else
            <li><a href="/login">Masuk</a></li>
            <li><a href="/booking" class="nav-cta">Pesan Sekarang</a></li>
            @endauth
        </ul>

        <button class="mobile-menu-btn" @click="mobileOpen = !mobileOpen" aria-label="Menu">
            <span :style="mobileOpen ? 'transform:rotate(45deg) translate(5px,5px)' : ''"></span>
            <span :style="mobileOpen ? 'opacity:0' : ''"></span>
            <span :style="mobileOpen ? 'transform:rotate(-45deg) translate(5px,-5px)' : ''"></span>
        </button>
    </nav>

    <!-- ── MOBILE NAV OVERLAY ── -->
    <div class="mobile-nav" :class="{ open: mobileOpen }">
        <a href="/" @click="mobileOpen=false">Beranda</a>
        <a href="/armada" @click="mobileOpen=false">Armada</a>
        <a href="/booking" @click="mobileOpen=false">Pesan Mobil</a>
        <a href="/tentang" @click="mobileOpen=false">Tentang Kami</a>
        @auth
        <a href="/dashboard" @click="mobileOpen=false">Dashboard</a>
        @else
        <a href="/login" @click="mobileOpen=false">Masuk</a>
        @endauth
        <a href="/booking" @click="mobileOpen=false" style="color: var(--amber); margin-top: 1rem; font-size: 1.1rem;">→ Pesan Sekarang</a>
    </div>

    <!-- ── MAIN CONTENT ── -->
    <main style="padding-top: 68px">
        {{ $slot }}
    </main>

    <!-- ── FOOTER ── -->
    <footer style="background: var(--navy-2); border-top: 1px solid rgba(255,255,255,0.07); padding: 3rem 0 2rem; margin-top: 4rem;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 2rem; margin-bottom: 2.5rem;">
                <div>
                    <a href="/" class="logo" style="margin-bottom: 1rem; display: inline-flex;">
                        <div class="logo-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2.5">
                                <path d="M5 17H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v9a2 2 0 0 1-2 2h-3"/>
                                <circle cx="7.5" cy="17.5" r="2.5"/>
                                <circle cx="17.5" cy="17.5" r="2.5"/>
                            </svg>
                        </div>
                        Drive<span>Ease</span>
                    </a>
                    <p style="color: var(--slate-2); font-size: .88rem; line-height: 1.7; margin-top: .75rem; max-width: 260px;">
                        Rental mobil premium dengan standar keamanan tinggi dan layanan 24 jam untuk perjalanan nyaman Anda.
                    </p>
                    <div style="display: flex; gap: .75rem; margin-top: 1.25rem;">
                        @foreach(['📱', '📧', '🌐'] as $icon)
                        <div style="width:36px;height:36px;background:rgba(255,255,255,0.06);border-radius:8px;display:grid;place-items:center;cursor:pointer;font-size:1rem;transition:background .2s;" onmouseover="this.style.background='rgba(255,255,255,0.12)'" onmouseout="this.style.background='rgba(255,255,255,0.06)'">{{ $icon }}</div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);margin-bottom:1rem;">Layanan</p>
                    @foreach(['Sewa Harian', 'Sewa Mingguan', 'Sewa Bulanan', 'Dengan Sopir', 'Airport Transfer'] as $item)
                    <p style="margin-bottom:.5rem;"><a href="#" style="color:var(--slate-2);text-decoration:none;font-size:.85rem;transition:color .2s;" onmouseover="this.style.color='var(--white)'" onmouseout="this.style.color='var(--slate-2)'">{{ $item }}</a></p>
                    @endforeach
                </div>
                <div>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);margin-bottom:1rem;">Perusahaan</p>
                    @foreach(['Tentang Kami', 'Armada Kami', 'Karir', 'Blog', 'Kontak'] as $item)
                    <p style="margin-bottom:.5rem;"><a href="#" style="color:var(--slate-2);text-decoration:none;font-size:.85rem;transition:color .2s;" onmouseover="this.style.color='var(--white)'" onmouseout="this.style.color='var(--slate-2)'">{{ $item }}</a></p>
                    @endforeach
                </div>
                <div>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.9rem;color:var(--white);margin-bottom:1rem;">Kontak</p>
                    <p style="color:var(--slate-2);font-size:.85rem;line-height:1.9;">
                        📍 Jl. Sudirman No. 88<br>Jakarta Pusat 10220<br><br>
                        📞 +62 21 5555-0100<br>
                        ✉️ halo@driveease.id
                    </p>
                </div>
            </div>
            <div class="divider"></div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding-top:1.5rem;flex-wrap:wrap;gap:1rem;">
                <p style="color:var(--slate);font-size:.82rem;">© {{ date('Y') }} DriveEase. Seluruh hak dilindungi.</p>
                <div style="display:flex;gap:1.5rem;">
                    @foreach(['Privasi', 'Syarat & Ketentuan', 'Kebijakan Refund'] as $link)
                    <a href="#" style="color:var(--slate);font-size:.82rem;text-decoration:none;transition:color .2s;" onmouseover="this.style.color='var(--white)'" onmouseout="this.style.color='var(--slate)'">{{ $link }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </footer>

    <!-- ── BOTTOM NAV (mobile) ── -->
    <nav class="bottom-nav">
        <div class="bottom-nav-inner">
            <a href="/"       class="bottom-nav-item {{ request()->is('/') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Beranda
            </a>
            <a href="/armada" class="bottom-nav-item {{ request()->is('armada*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4l3 5v3h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                Armada
            </a>
            <a href="/booking" class="bottom-nav-item {{ request()->is('booking*') ? 'active' : '' }}">
                <div style="width:44px;height:44px;background:var(--amber);border-radius:12px;display:grid;place-items:center;margin-top:-14px;box-shadow:0 4px 16px rgba(245,158,11,0.4);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0F172A" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                </div>
                Pesan
            </a>
            <a href="/pesanan" class="bottom-nav-item {{ request()->is('pesanan*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
                Pesanan
            </a>
            <a href="/profil"  class="bottom-nav-item {{ request()->is('profil*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                Profil
            </a>
        </div>
    </nav>

    <!-- ── TOAST CONTAINER ── -->
    <div class="toast-container">
        <template x-for="t in toasts" :key="t.id">
            <div class="toast" :class="t.type">
                <span class="toast-icon" x-text="t.type==='success'?'✅':t.type==='error'?'❌':t.type==='warning'?'⚠️':'ℹ️'"></span>
                <div class="toast-body">
                    <p class="toast-title" x-text="t.title"></p>
                    <p class="toast-msg"   x-text="t.msg"   x-show="t.msg"></p>
                </div>
                <button class="toast-close" @click="removeToast(t.id)">✕</button>
            </div>
        </template>
    </div>

    <!-- ── LIVEWIRE TOAST BRIDGE ── -->
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('toast', ({type, title, msg}) => {
                document.querySelector('body').__x.$data.addToast(type ?? 'info', title, msg ?? '');
            });
        });
    </script>

    @livewireScripts
</body>
</html>
