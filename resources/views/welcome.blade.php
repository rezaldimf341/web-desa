<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Pattirolokka — Transparansi & Kemajuan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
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

        /* ── NAVBAR ── */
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
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-icon {
            width: 40px; height: 40px;
            background: var(--gold);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }

        .brand-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--white);
            line-height: 1.1;
        }

        .brand-sub {
            font-size: 0.65rem;
            color: var(--gold);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-weight: 500;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 0.25rem;
            align-items: center;
        }

        .nav-links a {
            color: rgba(255,255,255,0.80);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            padding: 0.45rem 1rem;
            border-radius: 6px;
            transition: all 0.2s;
            letter-spacing: 0.02em;
        }

        .nav-links a:hover {
            color: var(--white);
            background: rgba(255,255,255,0.08);
        }

        .nav-links .btn-login {
            background: var(--gold);
            color: var(--green-deep) !important;
            font-weight: 600;
            padding: 0.45rem 1.2rem;
        }

        .nav-links .btn-login:hover {
            background: #e2b55a;
        }

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            background:
                linear-gradient(160deg, rgba(15,61,46,0.96) 0%, rgba(26,92,66,0.88) 50%, rgba(37,162,100,0.80) 100%),
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 100px 2rem 60px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            bottom: -2px; left: 0; right: 0;
            height: 80px;
            background: var(--cream);
            clip-path: ellipse(55% 100% at 50% 100%);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(201,168,76,0.15);
            border: 1px solid rgba(201,168,76,0.4);
            color: var(--gold);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.4rem 1rem;
            border-radius: 100px;
            margin-bottom: 1.5rem;
            animation: fadeUp 0.6s ease both;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.4rem, 6vw, 4.2rem);
            font-weight: 900;
            color: var(--white);
            line-height: 1.1;
            margin-bottom: 1.25rem;
            animation: fadeUp 0.6s 0.1s ease both;
        }

        .hero-title span { color: var(--gold); }

        .hero-desc {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.75);
            max-width: 520px;
            margin: 0 auto 2.5rem;
            line-height: 1.7;
            font-weight: 300;
            animation: fadeUp 0.6s 0.2s ease both;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeUp 0.6s 0.3s ease both;
        }

        .btn-primary {
            background: var(--gold);
            color: var(--green-deep);
            font-weight: 700;
            font-size: 0.9rem;
            padding: 0.85rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            letter-spacing: 0.03em;
            transition: all 0.2s;
            box-shadow: 0 4px 20px rgba(201,168,76,0.35);
        }

        .btn-primary:hover {
            background: #e2b55a;
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(201,168,76,0.45);
        }

        .btn-outline {
            border: 1.5px solid rgba(255,255,255,0.4);
            color: var(--white);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.85rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.08);
            border-color: rgba(255,255,255,0.7);
        }

        /* STATS BAR */
        .stats-bar {
            background: var(--white);
            border-radius: 16px;
            padding: 2rem;
            position: relative;
            z-index: 10;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 1.5rem;
            box-shadow: 0 8px 40px rgba(0,0,0,0.10);
            max-width: 960px;
            margin: -30px auto 0;
        }

        .stat-item {
            text-align: center;
            padding: 0.5rem;
        }

        .stat-item:not(:last-child) {
            border-right: 1px solid #f0ece4;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--green-mid);
        }

        .stat-label {
            font-size: 0.78rem;
            color: var(--muted);
            font-weight: 500;
            margin-top: 2px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        /* ── SECTIONS ── */
        .section {
            padding: 80px 2rem;
            max-width: 1100px;
            margin: 0 auto;
        }

        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .section-label {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--green-bright);
            margin-bottom: 0.5rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.6rem, 3.5vw, 2.2rem);
            font-weight: 700;
            color: var(--green-deep);
            line-height: 1.2;
        }

        .section-link {
            color: var(--green-bright);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            transition: gap 0.2s;
        }

        .section-link:hover { gap: 10px; }

        /* ── ARTIKEL CARDS ── */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        a.card-artikel {
            display: block;
            background: var(--white);
            border-radius: 14px;
            padding: 1.75rem;
            border: 1px solid #ede8df;
            transition: all 0.25s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
        }

        a.card-artikel::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--green-bright), var(--gold));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s;
        }

        a.card-artikel:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.10);
            border-color: transparent;
        }

        a.card-artikel:hover::before { transform: scaleX(1); }

        .card-tag {
            display: inline-block;
            background: var(--green-light);
            color: var(--green-mid);
            font-size: 0.70rem;
            font-weight: 700;
            letter-spacing: 0.10em;
            text-transform: uppercase;
            padding: 0.25rem 0.7rem;
            border-radius: 100px;
            margin-bottom: 1rem;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--green-deep);
            line-height: 1.35;
            margin-bottom: 0.75rem;
        }

        .card-excerpt {
            font-size: 0.87rem;
            color: var(--muted);
            line-height: 1.65;
        }

        .card-footer {
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid #f0ece4;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-date {
            font-size: 0.78rem;
            color: #aaa;
        }

        .card-read {
            font-size: 0.80rem;
            font-weight: 600;
            color: var(--green-bright);
            text-decoration: none;
        }

        /* ── BERITA — featured layout ── */
        .grid-berita {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        a.card-berita {
            display: flex;
            gap: 1.25rem;
            align-items: flex-start;
            background: var(--white);
            border-radius: 14px;
            padding: 1.75rem;
            border: 1px solid #ede8df;
            transition: all 0.25s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        a.card-berita:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 36px rgba(0,0,0,0.09);
            border-color: transparent;
        }

        .berita-num {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--green-light);
            line-height: 1;
            flex-shrink: 0;
            min-width: 50px;
        }

        .berita-content .card-title { font-size: 1.05rem; }

        /* ══════ ✅ DOKUMEN DESA — BARU ══════ */
        .dokumen-section {
            background: linear-gradient(180deg, var(--cream) 0%, #f5f0e5 100%);
            padding: 80px 2rem;
            position: relative;
        }

        .dokumen-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .dokumen-filters {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .filter-btn {
            background: var(--white);
            border: 1px solid #e0d9c9;
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.5rem 1.1rem;
            border-radius: 100px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-btn:hover {
            border-color: var(--green-bright);
            color: var(--green-bright);
        }

        .filter-btn.active {
            background: var(--green-deep);
            color: var(--white);
            border-color: var(--green-deep);
        }

        .grid-dokumen {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.25rem;
        }

        .card-dokumen {
            background: var(--white);
            border-radius: 14px;
            padding: 1.5rem;
            border: 1px solid #ede8df;
            transition: all 0.25s;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            position: relative;
            overflow: hidden;
        }

        .card-dokumen::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, var(--green-bright), var(--gold));
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.3s;
        }

        .card-dokumen:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 36px rgba(0,0,0,0.08);
            border-color: transparent;
        }

        .card-dokumen:hover::before {
            transform: scaleY(1);
        }

        .dokumen-header {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .dokumen-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .dokumen-icon.pdf { background: #fee2e2; color: #dc2626; }
        .dokumen-icon.doc { background: #dbeafe; color: #2563eb; }
        .dokumen-icon.xls { background: #d1fae5; color: #059669; }
        .dokumen-icon.img { background: #fef3c7; color: #d97706; }
        .dokumen-icon.other { background: #f3f4f6; color: #6b7280; }

        .dokumen-info {
            flex: 1;
            min-width: 0;
        }

        .dokumen-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--green-deep);
            line-height: 1.3;
            margin-bottom: 0.25rem;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .dokumen-meta {
            display: flex;
            gap: 0.75rem;
            font-size: 0.75rem;
            color: var(--muted);
        }

        .dokumen-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .dokumen-category {
            display: inline-block;
            background: var(--green-light);
            color: var(--green-mid);
            font-size: 0.70rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.25rem 0.65rem;
            border-radius: 100px;
            align-self: flex-start;
        }

        .dokumen-desc {
            font-size: 0.82rem;
            color: var(--muted);
            line-height: 1.5;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .btn-download {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--green-deep);
            color: var(--white);
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.65rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
            margin-top: auto;
        }

        .btn-download:hover {
            background: var(--green-mid);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(15, 61, 46, 0.25);
        }

        .btn-download i {
            font-size: 0.9rem;
        }

        .empty-dokumen {
            grid-column: 1 / -1;
            text-align: center;
            padding: 3rem 1rem;
            color: var(--muted);
        }

        .empty-dokumen i {
            font-size: 3rem;
            color: #d1d5db;
            margin-bottom: 1rem;
            display: block;
        }

        /* ── DANA DESA ── */
        .dana-section {
            background: var(--green-deep);
            padding: 80px 2rem;
            position: relative;
            overflow: hidden;
        }

        .dana-section::before {
            content: 'DANA';
            position: absolute;
            right: -2rem;
            top: 50%;
            transform: translateY(-50%);
            font-family: 'Playfair Display', serif;
            font-size: 14rem;
            font-weight: 900;
            color: rgba(255,255,255,0.03);
            line-height: 1;
            pointer-events: none;
        }

        .dana-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .dana-inner .section-label { color: var(--gold); }
        .dana-inner .section-title { color: var(--white); }

        .grid-dana {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.25rem;
        }

        .card-dana {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 14px;
            padding: 1.75rem;
            transition: all 0.25s;
            position: relative;
            overflow: hidden;
        }

        .card-dana::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 40%;
            height: 3px;
            background: linear-gradient(90deg, var(--gold), transparent);
        }

        .card-dana:hover {
            background: rgba(255,255,255,0.09);
            transform: translateY(-3px);
        }

        .dana-title {
            font-weight: 600;
            color: var(--white);
            font-size: 1rem;
            margin-bottom: 0.75rem;
        }

        .dana-amount {
            font-family: 'Playfair Display', serif;
            font-size: 1.65rem;
            font-weight: 900;
            color: var(--gold);
            margin-bottom: 0.6rem;
        }

        .dana-keterangan {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.50);
            line-height: 1.6;
        }

        .dana-badge {
            position: absolute;
            top: 1.25rem; right: 1.25rem;
            width: 36px; height: 36px;
            background: rgba(201,168,76,0.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        /* ── FOOTER ── */
        footer {
            background: #0a2a1e;
            color: rgba(255,255,255,0.6);
            padding: 3rem 2rem 2rem;
        }

        .footer-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 3rem;
            padding-bottom: 2.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .footer-brand .brand-text { font-size: 1.5rem; }
        .footer-desc {
            font-size: 0.85rem;
            line-height: 1.7;
            margin-top: 0.75rem;
            color: rgba(255,255,255,0.45);
        }

        .footer-heading {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 1rem;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
        }

        .footer-links a {
            font-size: 0.88rem;
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-links a:hover { color: var(--white); }

        .footer-bottom {
            max-width: 1100px;
            margin: 1.75rem auto 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.82rem;
            color: rgba(255,255,255,0.30);
        }

        /* ── DIVIDER ── */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #ddd6c8, transparent);
            margin: 0;
        }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-up {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.55s ease, transform 0.55s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .navbar { padding: 0 1rem; }
            .nav-links { gap: 0; }
            .nav-links a { padding: 0.4rem 0.6rem; font-size: 0.82rem; }
            .brand-sub { display: none; }
            .stats-bar { grid-template-columns: repeat(2, 1fr); margin: -20px 1rem 0; }
            .stat-item:nth-child(2n) { border-right: none; }
            .stat-item:nth-child(-n+2) { border-bottom: 1px solid #f0ece4; padding-bottom: 1rem; }
            .grid-berita { grid-template-columns: 1fr; }
            .footer-inner { grid-template-columns: 1fr; gap: 2rem; }
            .footer-bottom { justify-content: center; text-align: center; }
            .section { padding: 60px 1.25rem; }
            .grid-dokumen { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- ── NAVBAR ── -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">
            <div class="brand-icon">🌿</div>
            <div>
                <div class="brand-text">Desa Pattirolokka</div>
                <div class="brand-sub">Portal Resmi</div>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}">Beranda</a></li>
            <li><a href="#artikel">Artikel</a></li>
            <li><a href="#berita">Berita</a></li>
            <li><a href="#dokumen">Dokumen</a></li>
            <li><a href="#dana">Dana Desa</a></li>
            
            @auth
                <li><a href="{{ route('admin.dashboard') }}" class="btn-login">Dashboard</a></li>
            @else
                <li><a href="{{ route('login') }}" class="btn-login">Masuk</a></li>
            @endauth
        </ul>
    </nav>

    <!-- ── HERO ── -->
    <section class="hero">
        <div style="position: relative; z-index: 2;">
            <div class="hero-badge">
                <span>🏡</span> Portal Resmi Desa Pattirolokka
            </div>
            <h1 class="hero-title">
                Website Resmi, Desa Pattirolokka,<br><span>Kec.Keera, Kab.Wajo</span>
            </h1>
            <p class="hero-desc">
                Informasi desa yang terbuka untuk semua warga. Temukan berita terkini, artikel, dan laporan penggunaan dana desa secara transparan.
            </p>
            <div class="hero-cta">
                <a href="#artikel" class="btn-primary">Jelajahi Konten →</a>
                <a href="#dana" class="btn-outline">Lihat Dana Desa</a>
            </div>
        </div>
    </section>

    <!-- ── STATS BAR ── -->
    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-number">{{ $artikel->count() }}+</div>
            <div class="stat-label">Artikel Dipublikasi</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $berita->count() }}+</div>
            <div class="stat-label">Berita Desa</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">Rp {{ number_format($dana->sum('jumlah') / 1000000, 0, ',', '.') }}Jt</div>
            <div class="stat-label">Total Dana Dikelola</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $files->count() }}</div>
            <div class="stat-label">Dokumen Tersedia</div>
        </div>
    </div>

    <div class="divider" style="margin-top: 60px;"></div>

    <!-- ── ARTIKEL ── -->
    <section class="section" id="artikel">
        <div class="section-header fade-up">
            <div>
                <div class="section-label">📄 Konten</div>
                <h2 class="section-title">Artikel Pilihan</h2>
            </div>
            <a href="#" class="section-link">Lihat semua →</a>
        </div>

        <div class="grid-3">
            @foreach($artikel as $index => $a)
            <a href="{{ route('artikel.show', $a->id) }}"
               class="card-artikel fade-up"
               style="transition-delay: {{ $index * 0.07 }}s">
                <div class="card-tag">Artikel</div>
                <h3 class="card-title">{{ $a->judul }}</h3>
                <p class="card-excerpt">{{ Str::limit($a->isi, 100) }}</p>
                <div class="card-footer">
                    <span class="card-date">
                        {{ isset($a->created_at) ? $a->created_at->format('d M Y') : '—' }}
                    </span>
                    <span class="card-read">Selengkapnya →</span>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <div class="divider"></div>

    <!-- ── BERITA ── -->
    <section class="section" id="berita">
        <div class="section-header fade-up">
            <div>
                <div class="section-label">📰 Terkini</div>
                <h2 class="section-title">Berita Desa</h2>
            </div>
            <a href="#" class="section-link">Lihat semua →</a>
        </div>

        <div class="grid-berita">
            @foreach($berita as $index => $b)
            <a href="{{ route('berita.show', $b->id) }}"
               class="card-berita fade-up"
               style="transition-delay: {{ $index * 0.08 }}s">
                <div class="berita-num">0{{ $index + 1 }}</div>
                <div class="berita-content">
                    <div class="card-tag">Berita</div>
                    <h3 class="card-title">{{ $b->judul }}</h3>
                    <p class="card-excerpt">{{ Str::limit($b->isi, 90) }}</p>
                    <div class="card-footer" style="padding-top: 0.75rem; margin-top: 0.75rem;">
                        <span class="card-date">
                            {{ isset($b->created_at) ? $b->created_at->format('d M Y') : '—' }}
                        </span>
                        <span class="card-read">Baca →</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- ══════ ✅ DOKUMEN DESA — BARU ══════ -->
    <section class="dokumen-section" id="dokumen">
        <div class="dokumen-inner">
            <div class="section-header fade-up">
                <div>
                    <div class="section-label">📁 Arsip Digital</div>
                    <h2 class="section-title">Dokumen Desa</h2>
                </div>
                <div style="font-size: 0.85rem; color: var(--muted);">
                    <i class="fas fa-info-circle"></i> Klik tombol download untuk mengunduh dokumen
                </div>
            </div>

            <!-- Filter Kategori -->
            <div class="dokumen-filters fade-up">
                <button class="filter-btn active" data-filter="all">Semua Dokumen</button>
                <button class="filter-btn" data-filter="Peraturan Desa">Peraturan Desa</button>
                <button class="filter-btn" data-filter="APBDes">APBDes</button>
                <button class="filter-btn" data-filter="Laporan">Laporan</button>
                <button class="filter-btn" data-filter="Surat Menyurat">Surat Menyurat</button>
                <button class="filter-btn" data-filter="Lainnya">Lainnya</button>
            </div>

            <!-- Grid Dokumen -->
            <div class="grid-dokumen">
                @forelse($files as $index => $file)
                    @php
                        // Tentukan icon class berdasarkan extension
                        $ext = strtolower($file->extension);
                        if (in_array($ext, ['pdf'])) {
                            $iconClass = 'pdf';
                            $iconFa = 'fa-file-pdf';
                        } elseif (in_array($ext, ['doc', 'docx'])) {
                            $iconClass = 'doc';
                            $iconFa = 'fa-file-word';
                        } elseif (in_array($ext, ['xls', 'xlsx'])) {
                            $iconClass = 'xls';
                            $iconFa = 'fa-file-excel';
                        } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                            $iconClass = 'img';
                            $iconFa = 'fa-file-image';
                        } else {
                            $iconClass = 'other';
                            $iconFa = 'fa-file';
                        }
                        
                        // Format ukuran file
                        $size = $file->size;
                        if ($size >= 1048576) {
                            $sizeFormatted = number_format($size / 1048576, 2) . ' MB';
                        } else {
                            $sizeFormatted = number_format($size / 1024, 2) . ' KB';
                        }
                    @endphp
                    <div class="card-dokumen fade-up" 
                         data-category="{{ $file->category }}"
                         style="transition-delay: {{ $index * 0.05 }}s">
                        <div class="dokumen-header">
                            <div class="dokumen-icon {{ $iconClass }}">
                                <i class="fas {{ $iconFa }}"></i>
                            </div>
                            <div class="dokumen-info">
                                <div class="dokumen-name" title="{{ $file->original_name }}">
                                    {{ $file->original_name }}
                                </div>
                                <div class="dokumen-meta">
                                    <span><i class="fas fa-calendar"></i> {{ $file->created_at->format('d M Y') }}</span>
                                    <span><i class="fas fa-weight-hanging"></i> {{ $sizeFormatted }}</span>
                                </div>
                            </div>
                        </div>
                        <span class="dokumen-category">{{ $file->category }}</span>
                        @if($file->description)
                            <p class="dokumen-desc">{{ $file->description }}</p>
                        @endif
                        <a href="{{ route('public.files.download', $file->id) }}" class="btn-download">
                            <i class="fas fa-download"></i> Unduh Dokumen
                        </a>
                    </div>
                @empty
                    <div class="empty-dokumen">
                        <i class="fas fa-folder-open"></i>
                        <p>Belum ada dokumen yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <div class="divider"></div>

    <!-- ── DANA DESA ── -->
    <section class="dana-section" id="dana">
        <div class="dana-inner">
            <div class="section-header fade-up">
                <div>
                    <div class="section-label">💰 Transparansi</div>
                    <h2 class="section-title">Dana Desa</h2>
                </div>
                <a href="#" class="section-link" style="color: var(--gold);">Laporan lengkap →</a>
            </div>

            <div class="grid-dana">
                @foreach($dana as $index => $d)
                <div class="card-dana fade-up" style="transition-delay: {{ $index * 0.08 }}s">
                    <div class="dana-badge">💰</div>
                    <div class="dana-title">{{ $d->judul }}</div>
                    <div class="dana-amount">Rp {{ number_format($d->jumlah, 0, ',', '.') }}</div>
                    <div class="dana-keterangan">{{ $d->keterangan }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ── FOOTER ── -->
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
                    <li><a href="#artikel">Artikel</a></li>
                    <li><a href="#berita">Berita Desa</a></li>
                    <li><a href="#dokumen">Dokumen</a></li>
                    <li><a href="#dana">Dana Desa</a></li>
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

        // Active nav link on scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-links a[href^="#"]');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(s => {
                if (window.scrollY >= s.offsetTop - 100) current = s.id;
            });
            navLinks.forEach(a => {
                a.style.color = a.getAttribute('href') === `#${current}`
                    ? 'var(--white)'
                    : '';
                a.style.background = a.getAttribute('href') === `#${current}`
                    ? 'rgba(255,255,255,0.08)'
                    : '';
            });
        });

        // ══════ ✅ Filter Dokumen by Kategori ══════
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Update active state
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.dataset.filter;
                const cards = document.querySelectorAll('.card-dokumen');
                
                cards.forEach(card => {
                    if (filter === 'all' || card.dataset.category === filter) {
                        card.style.display = '';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, 10);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(10px)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
    </script>

</body>
</html>