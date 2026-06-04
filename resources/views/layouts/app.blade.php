<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Desa Pattirolokka') — Transparansi & Kemajuan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ══════ CSS VARIABLES ══════ */
        :root {
            --green-deep:    #0f3d2e;
            --green-mid:     #1a5c42;
            --green-bright:  #25a264;
            --green-light:   #d4edda;
            --gold:          #c9a84c;
            --gold-light:    #f5e6c0;
            --cream:         #f9f6f0;
            --ink:           #1a1a1a;
            --muted:         #6b7280;
            --white:         #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            overflow-x: hidden;
        }

        /* ══════ NAVBAR ══════ */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            background: rgba(15, 61, 46, 0.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(201, 168, 76, 0.3);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }
        .navbar-brand {
            display: flex; align-items: center; gap: 12px; text-decoration: none;
        }
        .brand-icon {
            width: 40px; height: 40px; background: var(--gold); border-radius: 8px;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .brand-text {
            font-family: 'Playfair Display', serif; font-size: 1.3rem;
            font-weight: 700; color: var(--white); line-height: 1.1;
        }
        .brand-sub {
            font-size: 0.65rem; color: var(--gold); letter-spacing: 0.12em;
            text-transform: uppercase; font-weight: 500;
        }
        .nav-links { list-style: none; display: flex; gap: 0.25rem; align-items: center; }
        .nav-links a {
            color: rgba(255,255,255,0.80); text-decoration: none; font-size: 0.88rem;
            font-weight: 500; padding: 0.45rem 1rem; border-radius: 6px;
            transition: all 0.2s; letter-spacing: 0.02em;
        }
        .nav-links a:hover { color: var(--white); background: rgba(255,255,255,0.08); }
        .nav-links a.active { color: var(--white); background: rgba(255,255,255,0.12); }
        .nav-links .btn-login {
            background: var(--gold); color: var(--green-deep) !important;
            font-weight: 600; padding: 0.45rem 1.2rem;
        }
        .nav-links .btn-login:hover { background: #e2b55a; }

        /* ══════ PAGE HEADER (untuk halaman dalam) ══════ */
        .page-header {
            padding: 140px 2rem 60px;
            background: linear-gradient(160deg, rgba(15,61,46,0.96) 0%, rgba(26,92,66,0.88) 50%, rgba(37,162,100,0.80) 100%);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .page-header::before {
            content: ''; position: absolute; bottom: -2px; left: 0; right: 0;
            height: 60px; background: var(--cream);
            clip-path: ellipse(55% 100% at 50% 100%);
        }
        .page-header .breadcrumb {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(201,168,76,0.15); border: 1px solid rgba(201,168,76,0.4);
            color: var(--gold); font-size: 0.78rem; font-weight: 600;
            letter-spacing: 0.12em; text-transform: uppercase;
            padding: 0.4rem 1rem; border-radius: 100px; margin-bottom: 1.25rem;
        }
        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 5vw, 3rem); font-weight: 900;
            color: var(--white); line-height: 1.15; margin-bottom: 0.75rem;
        }
        .page-header h1 span { color: var(--gold); }
        .page-header p {
            font-size: 1rem; color: rgba(255,255,255,0.7); max-width: 520px;
            margin: 0 auto; line-height: 1.7; font-weight: 300;
        }

        /* ══════ SECTIONS ══════ */
        .section {
            padding: 60px 2rem 80px;
            max-width: 1100px;
            margin: 0 auto;
        }
        .section-label {
            font-size: 0.72rem; font-weight: 700; letter-spacing: 0.18em;
            text-transform: uppercase; color: var(--green-bright); margin-bottom: 0.5rem;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.6rem, 3.5vw, 2.2rem); font-weight: 700;
            color: var(--green-deep); line-height: 1.2;
        }

        /* ══════ CARDS ══════ */
        .grid-3 {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;
        }
        a.card-artikel {
            display: block; background: var(--white); border-radius: 14px;
            padding: 1.75rem; border: 1px solid #ede8df; transition: all 0.25s;
            cursor: pointer; position: relative; overflow: hidden;
            text-decoration: none; color: inherit;
        }
        a.card-artikel::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--green-bright), var(--gold));
            transform: scaleX(0); transform-origin: left; transition: transform 0.3s;
        }
        a.card-artikel:hover {
            transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.10);
            border-color: transparent;
        }
        a.card-artikel:hover::before { transform: scaleX(1); }
        .card-tag {
            display: inline-block; background: var(--green-light); color: var(--green-mid);
            font-size: 0.70rem; font-weight: 700; letter-spacing: 0.10em;
            text-transform: uppercase; padding: 0.25rem 0.7rem; border-radius: 100px; margin-bottom: 1rem;
        }
        .card-title {
            font-family: 'Playfair Display', serif; font-size: 1.15rem; font-weight: 700;
            color: var(--green-deep); line-height: 1.35; margin-bottom: 0.75rem;
        }
        .card-excerpt { font-size: 0.87rem; color: var(--muted); line-height: 1.65; }
        .card-footer {
            margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #f0ece4;
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-date { font-size: 0.78rem; color: #aaa; }
        .card-read { font-size: 0.80rem; font-weight: 600; color: var(--green-bright); }

        /* ══════ BERITA CARDS ══════ */
        .grid-berita {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(480px, 1fr)); gap: 1.5rem;
        }
        a.card-berita {
            display: flex; gap: 1.25rem; align-items: flex-start; background: var(--white);
            border-radius: 14px; padding: 1.75rem; border: 1px solid #ede8df;
            transition: all 0.25s; cursor: pointer; text-decoration: none; color: inherit;
        }
        a.card-berita:hover {
            transform: translateY(-3px); box-shadow: 0 10px 36px rgba(0,0,0,0.09);
            border-color: transparent;
        }
        .berita-num {
            font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 900;
            color: var(--green-light); line-height: 1; flex-shrink: 0; min-width: 50px;
        }
        .berita-content .card-title { font-size: 1.05rem; }

        /* ══════ DANA DESA ══════ */
        .dana-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.25rem;
        }
        .card-dana {
            background: var(--white); border: 1px solid #ede8df; border-radius: 14px;
            padding: 1.75rem; transition: all 0.25s; position: relative; overflow: hidden;
        }
        .card-dana::after {
            content: ''; position: absolute; bottom: 0; left: 0; width: 40%; height: 3px;
            background: linear-gradient(90deg, var(--green-bright), transparent);
        }
        .card-dana:hover { transform: translateY(-3px); box-shadow: 0 10px 36px rgba(0,0,0,0.09); }
        .dana-badge {
            position: absolute; top: 1.25rem; right: 1.25rem;
            width: 42px; height: 42px; background: var(--green-light); border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .dana-title { font-weight: 600; color: var(--green-deep); font-size: 1rem; margin-bottom: 0.5rem; }
        .dana-amount {
            font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900;
            color: var(--green-bright); margin-bottom: 0.5rem;
        }
        .dana-keterangan { font-size: 0.82rem; color: var(--muted); line-height: 1.6; }
        .dana-meta {
            margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid #f0ece4;
            display: flex; justify-content: space-between; font-size: 0.78rem; color: #aaa;
        }

        /* ══════ DANA SUMMARY CARDS ══════ */
        .dana-summary {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem; margin-bottom: 2.5rem;
        }
        .summary-card {
            background: var(--white); border-radius: 14px; padding: 1.5rem;
            border: 1px solid #ede8df; text-align: center;
        }
        .summary-card .icon {
            width: 48px; height: 48px; border-radius: 12px; margin: 0 auto 0.75rem;
            display: flex; align-items: center; justify-content: center; font-size: 22px;
        }
        .summary-card .icon.green { background: var(--green-light); }
        .summary-card .icon.gold { background: var(--gold-light); }
        .summary-card .icon.red { background: #fde8e8; }
        .summary-card .value {
            font-family: 'Playfair Display', serif; font-size: 1.6rem;
            font-weight: 900; color: var(--green-deep);
        }
        .summary-card .label {
            font-size: 0.78rem; color: var(--muted); font-weight: 500;
            margin-top: 2px; text-transform: uppercase; letter-spacing: 0.06em;
        }

        /* ══════ FOOTER ══════ */
        footer {
            background: #0a2a1e; color: rgba(255,255,255,0.6); padding: 3rem 2rem 2rem;
        }
        .footer-inner {
            max-width: 1100px; margin: 0 auto;
            display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 3rem;
            padding-bottom: 2.5rem; border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .footer-brand .brand-text { font-size: 1.5rem; }
        .footer-desc {
            font-size: 0.85rem; line-height: 1.7; margin-top: 0.75rem;
            color: rgba(255,255,255,0.45);
        }
        .footer-heading {
            font-size: 0.72rem; font-weight: 700; letter-spacing: 0.14em;
            text-transform: uppercase; color: var(--gold); margin-bottom: 1rem;
        }
        .footer-links { list-style: none; display: flex; flex-direction: column; gap: 0.55rem; }
        .footer-links a {
            font-size: 0.88rem; color: rgba(255,255,255,0.55);
            text-decoration: none; transition: color 0.2s;
        }
        .footer-links a:hover { color: var(--white); }
        .footer-bottom {
            max-width: 1100px; margin: 1.75rem auto 0;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 1rem; font-size: 0.82rem; color: rgba(255,255,255,0.30);
        }

        /* ══════ ANIMATIONS ══════ */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up {
            opacity: 0; transform: translateY(24px);
            transition: opacity 0.55s ease, transform 0.55s ease;
        }
        .fade-up.visible { opacity: 1; transform: translateY(0); }

        /* ══════ RESPONSIVE ══════ */
        @media (max-width: 768px) {
            .navbar { padding: 0 1rem; }
            .nav-links a { padding: 0.4rem 0.6rem; font-size: 0.82rem; }
            .brand-sub { display: none; }
            .grid-berita { grid-template-columns: 1fr; }
            .footer-inner { grid-template-columns: 1fr; gap: 2rem; }
            .footer-bottom { justify-content: center; text-align: center; }
            .section { padding: 40px 1.25rem 60px; }
        }
    </style>
</head>
<body>

    <!-- ══════ NAVBAR ══════ -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">
            <div class="brand-icon">🌿</div>
            <div>
                <div class="brand-text">Desa Pattirolokka</div>
                <div class="brand-sub">Portal Resmi</div>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ route('artikel.index') }}" class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}">Artikel</a></li>
            <li><a href="{{ route('berita.index') }}" class="{{ request()->routeIs('berita.*') ? 'active' : '' }}">Berita</a></li>
            <li><a href="{{ route('dana.index') }}" class="{{ request()->routeIs('dana.*') ? 'active' : '' }}">Dana Desa</a></li>
            @auth
                <li><a href="{{ route('admin.dashboard') }}" class="btn-login">Dashboard</a></li>
            @else
                <li><a href="{{ route('login') }}" class="btn-login">Masuk</a></li>
            @endauth
        </ul>
    </nav>

    <!-- ══════ CONTENT ══════ -->
    @yield('content')

    <!-- ══════ FOOTER ══════ -->
    <footer>
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="brand-text" style="font-family:'Playfair Display',serif; color:#fff; font-size:1.4rem;">Desa Pattirolokka</div>
                <p class="footer-desc">
                    Portal resmi Desa Pattirolokka — menyajikan informasi yang transparan, terpercaya, dan bermanfaat untuk seluruh warga desa.
                </p>
            </div>
            <div>
                <div class="footer-heading">Navigasi</div>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('artikel.index') }}">Artikel</a></li>
                    <li><a href="{{ route('berita.index') }}">Berita Desa</a></li>
                    <li><a href="{{ route('dana.index') }}">Dana Desa</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-heading">Informasi</div>
                <ul class="footer-links">
                    <li><a href="#">Profil Desa</a></li>
                    <li><a href="#">Perangkat Desa</a></li>
                    <li><a href="#">Kontak</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2025 Website Desa Pattirolokka. Semua hak dilindungi.</span>
            <span>Dibuat dengan ❤️ menggunakan Laravel</span>
        </div>
    </footer>

    <script>
        // Scroll-triggered fade-up animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(el => {
                if (el.isIntersecting) {
                    el.target.classList.add('visible');
                    observer.unobserve(el.target);
                }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
    </script>
</body>
</html>