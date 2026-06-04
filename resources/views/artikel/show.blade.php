<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $artikel->judul }} — Desa Pattirolokka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --green-deep:   #0f3d2e;
            --green-mid:    #1a5c42;
            --green-bright: #25a264;
            --green-light:  #d4edda;
            --gold:         #c9a84c;
            --gold-light:   #f5e6c0;
            --cream:        #f9f6f0;
            --ink:          #1a1a1a;
            --muted:        #6b7280;
            --white:        #ffffff;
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
            border-bottom: 1px solid rgba(201,168,76,0.3);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }
        .navbar-brand {
            display: flex; align-items: center; gap: 12px;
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
            font-size: 1.3rem; font-weight: 700;
            color: var(--white); line-height: 1.1;
        }
        .brand-sub {
            font-size: 0.65rem; color: var(--gold);
            letter-spacing: 0.12em; text-transform: uppercase; font-weight: 500;
        }
        .nav-links { list-style: none; display: flex; gap: 0.25rem; align-items: center; }
        .nav-links a {
            color: rgba(255,255,255,0.80); text-decoration: none;
            font-size: 0.88rem; font-weight: 500;
            padding: 0.45rem 1rem; border-radius: 6px;
            transition: all 0.2s; letter-spacing: 0.02em;
        }
        .nav-links a:hover { color: var(--white); background: rgba(255,255,255,0.08); }
        .nav-links .btn-login {
            background: var(--gold); color: var(--green-deep) !important;
            font-weight: 600; padding: 0.45rem 1.2rem;
        }
        .nav-links .btn-login:hover { background: #e2b55a; }

        /* ── HERO ARTIKEL ── */
        .artikel-hero {
            padding-top: 70px;
            background: linear-gradient(160deg, var(--green-deep) 0%, var(--green-mid) 100%);
            position: relative;
            overflow: hidden;
        }
        .artikel-hero::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0; right: 0;
            height: 60px;
            background: var(--cream);
            clip-path: ellipse(55% 100% at 50% 100%);
        }
        .artikel-hero-inner {
            max-width: 800px;
            margin: 0 auto;
            padding: 60px 2rem 80px;
            position: relative; z-index: 2;
        }
        .breadcrumb {
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 1.5rem;
        }
        .breadcrumb a {
            color: rgba(255,255,255,0.55);
            text-decoration: none; font-size: 0.83rem;
            transition: color 0.2s;
        }
        .breadcrumb a:hover { color: var(--gold); }
        .breadcrumb span { color: rgba(255,255,255,0.25); font-size: 0.83rem; }
        .breadcrumb .current { color: rgba(255,255,255,0.75); font-size: 0.83rem; }

        .artikel-tag {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(201,168,76,0.15);
            border: 1px solid rgba(201,168,76,0.4);
            color: var(--gold);
            font-size: 0.75rem; font-weight: 700;
            letter-spacing: 0.12em; text-transform: uppercase;
            padding: 0.35rem 0.9rem; border-radius: 100px;
            margin-bottom: 1.25rem;
        }
        .artikel-hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4.5vw, 2.8rem);
            font-weight: 900; color: var(--white);
            line-height: 1.2; margin-bottom: 1.25rem;
        }
        .artikel-meta {
            display: flex; align-items: center; gap: 1.5rem;
            flex-wrap: wrap;
        }
        .meta-item {
            display: flex; align-items: center; gap: 6px;
            color: rgba(255,255,255,0.55); font-size: 0.83rem;
        }
        .meta-item span { font-size: 1rem; }

        /* ── MAIN CONTENT ── */
        .artikel-body {
            max-width: 800px;
            margin: 0 auto;
            padding: 50px 2rem 80px;
        }

        /* Featured Image */
        .featured-image-wrap {
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 2.5rem;
            box-shadow: 0 12px 50px rgba(0,0,0,0.13);
            position: relative;
            background: #e8e2d8;
        }
        .featured-image-wrap img {
            width: 100%; display: block;
            aspect-ratio: 16/9; object-fit: cover;
        }
        .image-caption {
            padding: 0.75rem 1.25rem;
            background: rgba(15,61,46,0.04);
            border-left: 3px solid var(--gold);
            font-size: 0.80rem; color: var(--muted);
            font-style: italic; line-height: 1.5;
        }
        .no-image-placeholder {
            width: 100%; aspect-ratio: 16/9;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            background: linear-gradient(135deg, var(--green-light), #f0ece4);
            color: var(--muted); gap: 8px;
            font-size: 0.85rem;
        }
        .no-image-placeholder .icon { font-size: 3rem; opacity: 0.4; }

        /* Isi Artikel */
        .artikel-content {
            font-size: 1.05rem;
            line-height: 1.85;
            color: #2d2d2d;
        }
        .artikel-content p { margin-bottom: 1.4rem; }
        .artikel-content p:last-child { margin-bottom: 0; }
        .artikel-content h2, .artikel-content h3 {
            font-family: 'Playfair Display', serif;
            color: var(--green-deep);
            margin: 2rem 0 0.75rem;
        }
        .artikel-content blockquote {
            border-left: 4px solid var(--gold);
            margin: 1.75rem 0;
            padding: 1rem 1.5rem;
            background: var(--gold-light);
            border-radius: 0 8px 8px 0;
            font-style: italic;
            color: var(--green-deep);
        }

        /* Galeri Foto */
        .gallery-section {
            margin-top: 3rem;
            padding-top: 2.5rem;
            border-top: 1px solid #ede8df;
        }
        .gallery-label {
            display: flex; align-items: center; gap: 10px;
            font-size: 0.72rem; font-weight: 700;
            letter-spacing: 0.18em; text-transform: uppercase;
            color: var(--green-bright); margin-bottom: 1.25rem;
        }
        .gallery-label::after {
            content: '';
            flex: 1; height: 1px;
            background: linear-gradient(90deg, var(--green-light), transparent);
        }
        .gallery-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem; font-weight: 700;
            color: var(--green-deep); margin-bottom: 1.25rem;
        }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1rem;
        }
        .gallery-item {
            border-radius: 12px; overflow: hidden;
            cursor: pointer;
            position: relative;
            aspect-ratio: 4/3;
            background: #e8e2d8;
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .gallery-item:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .gallery-item img {
            width: 100%; height: 100%; object-fit: cover;
            display: block; transition: transform 0.35s;
        }
        .gallery-item:hover img { transform: scale(1.06); }
        .gallery-item .overlay {
            position: absolute; inset: 0;
            background: rgba(15,61,46,0.55);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; transition: opacity 0.25s;
            font-size: 1.8rem;
        }
        .gallery-item:hover .overlay { opacity: 1; }

        /* Sidebar / Related */
        .artikel-layout {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 2rem 80px;
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 2.5rem;
            align-items: start;
        }
        .sidebar-card {
            background: var(--white);
            border-radius: 14px;
            border: 1px solid #ede8df;
            overflow: hidden;
            position: sticky;
            top: 90px;
        }
        .sidebar-head {
            background: var(--green-deep);
            padding: 1rem 1.25rem;
            font-family: 'Playfair Display', serif;
            font-size: 0.95rem; font-weight: 700;
            color: var(--white);
            display: flex; align-items: center; gap: 8px;
        }
        .sidebar-body { padding: 1.25rem; }
        .info-row {
            display: flex; flex-direction: column; gap: 3px;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f0ece4;
        }
        .info-row:last-child { border-bottom: none; padding-bottom: 0; }
        .info-label {
            font-size: 0.73rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.10em;
            color: var(--muted);
        }
        .info-value {
            font-size: 0.90rem; color: var(--green-deep); font-weight: 500;
        }

        /* Back button */
        .back-btn {
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--green-bright); text-decoration: none;
            font-size: 0.88rem; font-weight: 600;
            padding: 0.55rem 1.1rem;
            border: 1.5px solid var(--green-light);
            border-radius: 8px;
            transition: all 0.2s; margin-bottom: 2.5rem;
            background: var(--white);
        }
        .back-btn:hover {
            background: var(--green-light);
            border-color: var(--green-bright);
            transform: translateX(-3px);
        }

        /* Lightbox */
        .lightbox {
            display: none;
            position: fixed; inset: 0; z-index: 999;
            background: rgba(5, 20, 13, 0.93);
            align-items: center; justify-content: center;
            backdrop-filter: blur(6px);
        }
        .lightbox.open { display: flex; }
        .lightbox img {
            max-width: 90vw; max-height: 85vh;
            border-radius: 10px;
            box-shadow: 0 24px 80px rgba(0,0,0,0.5);
            object-fit: contain;
        }
        .lightbox-close {
            position: absolute; top: 1.5rem; right: 1.5rem;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            color: var(--white); font-size: 1.4rem;
            width: 44px; height: 44px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: background 0.2s;
        }
        .lightbox-close:hover { background: rgba(255,255,255,0.22); }

        /* Footer */
        footer {
            background: #0a2a1e;
            color: rgba(255,255,255,0.6);
            padding: 3rem 2rem 2rem;
        }
        .footer-inner {
            max-width: 1100px; margin: 0 auto;
            display: grid; grid-template-columns: 2fr 1fr 1fr;
            gap: 3rem; padding-bottom: 2.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .footer-brand .brand-text { font-size: 1.5rem; }
        .footer-desc {
            font-size: 0.85rem; line-height: 1.7; margin-top: 0.75rem;
            color: rgba(255,255,255,0.45);
        }
        .footer-heading {
            font-size: 0.72rem; font-weight: 700;
            letter-spacing: 0.14em; text-transform: uppercase;
            color: var(--gold); margin-bottom: 1rem;
        }
        .footer-links { list-style: none; display: flex; flex-direction: column; gap: 0.55rem; }
        .footer-links a { font-size: 0.88rem; color: rgba(255,255,255,0.55); text-decoration: none; transition: color 0.2s; }
        .footer-links a:hover { color: var(--white); }
        .footer-bottom {
            max-width: 1100px; margin: 1.75rem auto 0;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 1rem;
            font-size: 0.82rem; color: rgba(255,255,255,0.30);
        }

        @media (max-width: 768px) {
            .navbar { padding: 0 1rem; }
            .nav-links a { padding: 0.4rem 0.6rem; font-size: 0.82rem; }
            .brand-sub { display: none; }
            .artikel-layout { grid-template-columns: 1fr; }
            .sidebar-card { position: static; }
            .footer-inner { grid-template-columns: 1fr; gap: 2rem; }
            .footer-bottom { justify-content: center; text-align: center; }
            .gallery-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="{{ url('/') }}" class="navbar-brand">
            <div class="brand-icon">🌿</div>
            <div>
                <div class="brand-text">Desa Pattirolokka</div>
                <div class="brand-sub">Portal Resmi</div>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Beranda</a></li>
            <li><a href="{{ url('/') }}#artikel" class="active">Artikel</a></li>
            <li><a href="{{ url('/') }}#berita">Berita</a></li>
            <li><a href="{{ url('/') }}#dana">Dana Desa</a></li>
            <li><a href="{{ route('login') }}" class="btn-login">Masuk</a></li>
        </ul>
    </nav>

    <!-- HERO ARTIKEL -->
    <div class="artikel-hero">
        <div class="artikel-hero-inner">
            <nav class="breadcrumb">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <a href="{{ url('/') }}#artikel">Artikel</a>
                <span>/</span>
                <span class="current">{{ Str::limit($artikel->judul, 40) }}</span>
            </nav>
            <div class="artikel-tag">📄 Artikel</div>
            <h1 class="artikel-hero-title">{{ $artikel->judul }}</h1>
            <div class="artikel-meta">
                <div class="meta-item">
                    <span>📅</span>
                    {{ isset($artikel->created_at) ? $artikel->created_at->translatedFormat('d F Y') : '—' }}
                </div>
                <div class="meta-item">
                    <span>✍️</span>
                    Admin Desa Pattirolokka
                </div>
                <div class="meta-item">
                    <span>🕐</span>
                    {{ ceil(str_word_count(strip_tags($artikel->isi)) / 200) }} menit baca
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT + SIDEBAR LAYOUT -->
    <div class="artikel-layout">

        <!-- MAIN -->
        <main>
            <a href="{{ url('/') }}#artikel" class="back-btn">← Kembali ke Artikel</a>

            <!-- Featured Image -->
            <div class="featured-image-wrap">
                @if($artikel->gambar)
                    <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}">
                    @if($artikel->keterangan_foto)
                        <div class="image-caption">📷 {{ $artikel->keterangan_foto }}</div>
                    @endif
                @else
                    <div class="no-image-placeholder">
                        <div class="icon">🖼️</div>
                        <span>Tidak ada foto utama</span>
                    </div>
                @endif
            </div>

            <!-- Isi Artikel -->
            <div class="artikel-content">
                {!! nl2br(e($artikel->isi)) !!}
            </div>

            <!-- Galeri Dokumentasi -->
            @if($artikel->galeri && $artikel->galeri->count() > 0)
            <div class="gallery-section">
                <div class="gallery-label">📸 Dokumentasi</div>
                <h3 class="gallery-title">Galeri Foto</h3>
                <div class="gallery-grid">
                    @foreach($artikel->galeri as $foto)
                    <div class="gallery-item" onclick="openLightbox('{{ asset('storage/' . $foto->foto) }}')">
                        <img src="{{ asset('storage/' . $foto->foto) }}" alt="Dokumentasi {{ $artikel->judul }}" loading="lazy">
                        <div class="overlay">🔍</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </main>

        <!-- SIDEBAR -->
        <aside>
            <div class="sidebar-card">
                <div class="sidebar-head">📋 Info Artikel</div>
                <div class="sidebar-body">
                    <div class="info-row">
                        <span class="info-label">Diterbitkan</span>
                        <span class="info-value">
                            {{ isset($artikel->created_at) ? $artikel->created_at->translatedFormat('d F Y') : '—' }}
                        </span>
                    </div>
                    @if($artikel->updated_at && $artikel->updated_at != $artikel->created_at)
                    <div class="info-row">
                        <span class="info-label">Diperbarui</span>
                        <span class="info-value">
                            {{ $artikel->updated_at->translatedFormat('d F Y') }}
                        </span>
                    </div>
                    @endif
                    <div class="info-row">
                        <span class="info-label">Kategori</span>
                        <span class="info-value">Artikel Desa</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Penulis</span>
                        <span class="info-value">Admin Desa Pattirolokka</span>
                    </div>
                    @if($artikel->galeri)
                    <div class="info-row">
                        <span class="info-label">Dokumentasi</span>
                        <span class="info-value">{{ $artikel->galeri->count() }} Foto</span>
                    </div>
                    @endif
                </div>
            </div>
        </aside>
    </div>

    <!-- LIGHTBOX -->
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <button class="lightbox-close" onclick="closeLightbox()">✕</button>
        <img id="lightbox-img" src="" alt="Foto Dokumentasi">
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="brand-text" style="font-family:'Playfair Display',serif; color:#fff; font-size:1.4rem;">Desa Pattirolokka</div>
                <p class="footer-desc">Portal resmi Desa Pattirolokka — menyajikan informasi yang transparan, terpercaya, dan bermanfaat untuk seluruh warga desa.</p>
            </div>
            <div>
                <div class="footer-heading">Navigasi</div>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/') }}#artikel">Artikel</a></li>
                    <li><a href="{{ url('/') }}#berita">Berita Desa</a></li>
                    <li><a href="{{ url('/') }}#dana">Dana Desa</a></li>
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
            <span>Dibuat dengan ❤️ menggunakan Laravel & Tailwind</span>
        </div>
    </footer>

    <script>
        function openLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('open');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
    </script>
</body>
</html>