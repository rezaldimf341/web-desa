@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- ══════ HERO ══════ -->
    <section class="hero" style="
        min-height: 100vh;
        background: linear-gradient(160deg, rgba(15,61,46,0.96) 0%, rgba(26,92,66,0.88) 50%, rgba(37,162,100,0.80) 100%),
            url(&quot;data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E&quot;);
        display: flex; align-items: center; justify-content: center; text-align: center;
        padding: 100px 2rem 60px; position: relative; overflow: hidden;
    ">
        <div style="position: absolute; bottom: -2px; left: 0; right: 0; height: 80px; background: var(--cream); clip-path: ellipse(55% 100% at 50% 100%);"></div>
        <div style="position: relative; z-index: 2;">
            <div style="
                display: inline-flex; align-items: center; gap: 8px;
                background: rgba(201,168,76,0.15); border: 1px solid rgba(201,168,76,0.4);
                color: var(--gold); font-size: 0.78rem; font-weight: 600;
                letter-spacing: 0.12em; text-transform: uppercase;
                padding: 0.4rem 1rem; border-radius: 100px; margin-bottom: 1.5rem;
                animation: fadeUp 0.6s ease both;
            ">
                <span>🏡</span> Portal Resmi Desa Pattirolokka
            </div>
            <h1 style="
                font-family: 'Playfair Display', serif; font-size: clamp(2.4rem, 6vw, 4.2rem);
                font-weight: 900; color: var(--white); line-height: 1.1; margin-bottom: 1.25rem;
                animation: fadeUp 0.6s 0.1s ease both;
            ">
                Website Resmi, Desa Pattirolokka,<br><span style="color: var(--gold);">Kec.Keera, Kab.Wajo</span>
            </h1>
            <p style="
                font-size: 1.1rem; color: rgba(255,255,255,0.75); max-width: 520px;
                margin: 0 auto 2.5rem; line-height: 1.7; font-weight: 300;
                animation: fadeUp 0.6s 0.2s ease both;
            ">
                Informasi desa yang terbuka untuk semua warga. Temukan berita terkini, artikel, dan laporan penggunaan dana desa secara transparan.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; animation: fadeUp 0.6s 0.3s ease both;">
                <a href="{{ route('artikel.index') }}" style="
                    background: var(--gold); color: var(--green-deep); font-weight: 700; font-size: 0.9rem;
                    padding: 0.85rem 2rem; border-radius: 8px; text-decoration: none;
                    letter-spacing: 0.03em; transition: all 0.2s; box-shadow: 0 4px 20px rgba(201,168,76,0.35);
                ">Jelajahi Artikel →</a>
                <a href="{{ route('dana.index') }}" style="
                    border: 1.5px solid rgba(255,255,255,0.4); color: var(--white); font-weight: 500;
                    font-size: 0.9rem; padding: 0.85rem 2rem; border-radius: 8px; text-decoration: none; transition: all 0.2s;
                ">Lihat Dana Desa</a>
            </div>
        </div>
    </section>

    <!-- ══════ STATS BAR ══════ -->
    <div style="
        background: var(--white); border-radius: 16px; padding: 2rem; position: relative; z-index: 10;
        display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 1.5rem;
        box-shadow: 0 8px 40px rgba(0,0,0,0.10); max-width: 960px; margin: -30px auto 0;
    ">
        <div style="text-align: center; padding: 0.5rem; border-right: 1px solid #f0ece4;">
            <div style="font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--green-mid);">{{ $artikel->count() }}+</div>
            <div style="font-size: 0.78rem; color: var(--muted); font-weight: 500; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.08em;">Artikel</div>
        </div>
        <div style="text-align: center; padding: 0.5rem; border-right: 1px solid #f0ece4;">
            <div style="font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--green-mid);">{{ $berita->count() }}+</div>
            <div style="font-size: 0.78rem; color: var(--muted); font-weight: 500; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.08em;">Berita</div>
        </div>
        <div style="text-align: center; border-right: 1px solid #f0ece4; padding: 0.5rem;">
            <div style="font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--green-mid);">Rp {{ number_format($dana->sum('jumlah') / 1000000, 0, ',', '.') }}Jt</div>
            <div style="font-size: 0.78rem; color: var(--muted); font-weight: 500; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.08em;">Total Dana</div>
        </div>
        <div style="text-align: center; padding: 0.5rem;">
            <div style="font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--green-mid);">{{ $files->count() }}</div>
            <div style="font-size: 0.78rem; color: var(--muted); font-weight: 500; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.08em;">Dokumen</div>
        </div>
    </div>

    <!-- ══════ PROFIL DESA ══════ -->
    @if(isset($profil) && $profil)
    <section class="section" style="padding-top: 80px; padding-bottom: 80px; background: var(--cream);">
        <div style="max-width: 1100px; margin: 0 auto;">
            
            <!-- Header Section -->
            <div style="text-align: center; margin-bottom: 3.5rem;" class="fade-up">
                <div class="section-label" style="justify-content: center;">🏛️ Profil Desa</div>
                <h2 class="section-title" style="margin-bottom: 1rem;">Mengenal Desa Pattirolokka</h2>
                <p style="color: var(--muted); max-width: 600px; margin: 0 auto; line-height: 1.7; font-size: 0.95rem;">
                    Desa yang berdedikasi untuk mewujudkan kesejahteraan masyarakat melalui pembangunan berkelanjutan dan pelayanan publik yang transparan.
                </p>
            </div>

            <!-- Tentang Desa -->
            <div class="fade-up" style="background: var(--white); border-radius: 16px; padding: 2.5rem; margin-bottom: 2.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid rgba(0,0,0,0.04);">
                <div style="display: grid; grid-template-columns: auto 1fr; gap: 2rem; align-items: start;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--green-mid), var(--green-bright)); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; flex-shrink: 0;">
                        🏡
                    </div>
                    <div>
                        <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--green-deep); margin-bottom: 1rem;">
                            Tentang Desa
                        </h3>
                        <p style="color: var(--text); line-height: 1.8; font-size: 0.95rem;">
                            {{ $profil->tentang_desa }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Visi & Misi Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
                
                <!-- Visi Card -->
                <div class="fade-up" style="background: linear-gradient(135deg, var(--green-deep) 0%, var(--green-mid) 100%); border-radius: 16px; padding: 2.5rem; position: relative; overflow: hidden; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position: absolute; top: -2rem; right: -2rem; width: 120px; height: 120px; background: rgba(201,168,76,0.1); border-radius: 50%;"></div>
                    <div style="position: relative; z-index: 2;">
                        <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(201,168,76,0.2); border: 1px solid rgba(201,168,76,0.4); color: var(--gold); font-size: 0.75rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; padding: 0.4rem 0.9rem; border-radius: 100px; margin-bottom: 1.25rem;">
                            <span>👁️</span> Visi Desa
                        </div>
                        <h3 style="font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--white); line-height: 1.5; margin-bottom: 1rem;">
                            "{{ $profil->visi }}"
                        </h3>
                        <p style="color: rgba(255,255,255,0.7); font-size: 0.88rem; line-height: 1.7;">
                        Desa yang unggul dalam pelayanan publik, berdaya saing, dan berlandaskan nilai-nilai kearifan lokal.
                        </p>
                    </div>
                </div>

                <!-- Misi Card -->
                <div class="fade-up" style="background: var(--white); border-radius: 16px; padding: 2.5rem; border: 2px solid var(--green-bright); position: relative; overflow: hidden; transition: transform 0.3s; box-shadow: 0 4px 20px rgba(37,162,100,0.1);" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position: absolute; top: 0; right: 0; width: 100px; height: 100px; background: linear-gradient(135deg, rgba(37,162,100,0.05), transparent); border-radius: 0 0 0 100%;"></div>
                    <div style="position: relative; z-index: 2;">
                        <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(37,162,100,0.1); border: 1px solid rgba(37,162,100,0.3); color: var(--green-bright); font-size: 0.75rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; padding: 0.4rem 0.9rem; border-radius: 100px; margin-bottom: 1.25rem;">
                            <span>🎯</span> Misi Desa
                        </div>
                        <h3 style="font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--green-deep); margin-bottom: 1.5rem;">
                            Langkah Nyata untuk Desa
                        </h3>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            @foreach($profil->misi as $index => $misi)
                            <li style="display: flex; align-items: flex-start; gap: 0.75rem; margin-bottom: 1rem; {{ !$loop->last ? 'padding-bottom: 1rem; border-bottom: 1px solid #f0ece4;' : '' }}">
                                <span style="width: 24px; height: 24px; background: var(--green-bright); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; flex-shrink: 0;">{{ $index + 1 }}</span>
                                <span style="color: var(--text); font-size: 0.9rem; line-height: 1.6;">{{ $misi }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Nilai-Nilai Desa -->
            @if(is_array($profil->nilai_nilai) && count($profil->nilai_nilai) > 0)
            <div class="fade-up" style="background: var(--white); border-radius: 16px; padding: 2.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid rgba(0,0,0,0.04);">
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--green-deep); margin-bottom: 1.5rem; text-align: center;">
                    ✨ Nilai-Nilai Desa
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem;">
                    @foreach($profil->nilai_nilai as $nilai)
                    <div style="text-align: center; padding: 1.5rem; background: var(--cream); border-radius: 12px; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div style="font-size: 2rem; margin-bottom: 0.75rem;">{{ $nilai['icon'] }}</div>
                        <div style="font-weight: 700; color: var(--green-deep); font-size: 0.95rem; margin-bottom: 0.5rem;">{{ $nilai['nama'] }}</div>
                        <div style="font-size: 0.82rem; color: var(--muted); line-height: 1.5;">{{ $nilai['deskripsi'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </section>
    @endif

    <!-- ══════ ARTIKEL TERBARU (preview 3) ══════ -->
    <section class="section" style="padding-top: 80px;">
        <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;" class="fade-up">
            <div>
                <div class="section-label">📄 Konten</div>
                <h2 class="section-title">Artikel Terbaru</h2>
            </div>
            <a href="{{ route('artikel.index') }}" style="color: var(--green-bright); text-decoration: none; font-size: 0.88rem; font-weight: 600;">Lihat semua →</a>
        </div>
        <div class="grid-3">
            @foreach($artikel->take(3) as $index => $a)
            <a href="{{ route('artikel.show', $a->id) }}" class="card-artikel fade-up" style="transition-delay: {{ $index * 0.07 }}s">
                <div class="card-tag">Artikel</div>
                <h3 class="card-title">{{ $a->judul }}</h3>
                <p class="card-excerpt">{{ Str::limit($a->isi, 100) }}</p>
                <div class="card-footer">
                    <span class="card-date">{{ $a->created_at->format('d M Y') }}</span>
                    <span class="card-read">Selengkapnya →</span>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- ══════ BERITA TERBARU (preview 4) ══════ -->
    <section class="section">
        <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;" class="fade-up">
            <div>
                <div class="section-label">📰 Terkini</div>
                <h2 class="section-title">Berita Desa</h2>
            </div>
            <a href="{{ route('berita.index') }}" style="color: var(--green-bright); text-decoration: none; font-size: 0.88rem; font-weight: 600;">Lihat semua →</a>
        </div>
        <div class="grid-berita">
            @foreach($berita->take(4) as $index => $b)
            <a href="{{ route('berita.show', $b->id) }}" class="card-berita fade-up" style="transition-delay: {{ $index * 0.08 }}s">
                <div class="berita-num">0{{ $index + 1 }}</div>
                <div class="berita-content">
                    <div class="card-tag">Berita</div>
                    <h3 class="card-title">{{ $b->judul }}</h3>
                    <p class="card-excerpt">{{ Str::limit($b->isi, 90) }}</p>
                    <div class="card-footer" style="padding-top: 0.75rem; margin-top: 0.75rem;">
                        <span class="card-date">{{ $b->created_at->format('d M Y') }}</span>
                        <span class="card-read">Baca →</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- ══════ ✅ DOKUMEN DESA (BARU) ══════ -->
    <section style="background: linear-gradient(180deg, var(--cream) 0%, #f5f0e5 100%); padding: 80px 2rem; position: relative;">
        <div style="max-width: 1100px; margin: 0 auto;">
            
            <!-- Header Section -->
            <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;" class="fade-up">
                <div>
                    <div class="section-label">📁 Arsip Digital</div>
                    <h2 class="section-title">Dokumen Desa</h2>
                    <p style="color: var(--muted); margin-top: 0.5rem; max-width: 600px; line-height: 1.6; font-size: 0.95rem;">
                        Unduh dokumen resmi Desa Pattirolokka — peraturan, laporan, APBDes, dan arsip penting lainnya.
                    </p>
                </div>
                <div style="font-size: 0.85rem; color: var(--muted); display: flex; align-items: center; gap: 6px;">
                    <span style="width: 8px; height: 8px; background: var(--green-bright); border-radius: 50%; display: inline-block;"></span>
                    {{ $files->count() }} dokumen tersedia
                </div>
            </div>

            <!-- Filter Kategori -->
            <div class="fade-up" style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 2rem;">
                <button class="filter-btn-dokumen active" data-filter="all" style="
                    background: var(--green-deep); color: var(--white); border: 1px solid var(--green-deep);
                    font-size: 0.82rem; font-weight: 600; padding: 0.5rem 1.1rem; border-radius: 100px;
                    cursor: pointer; transition: all 0.2s;
                ">Semua Dokumen</button>
                <button class="filter-btn-dokumen" data-filter="Peraturan Desa" style="
                    background: var(--white); border: 1px solid #e0d9c9; color: var(--muted);
                    font-size: 0.82rem; font-weight: 600; padding: 0.5rem 1.1rem; border-radius: 100px;
                    cursor: pointer; transition: all 0.2s;
                ">Peraturan Desa</button>
                <button class="filter-btn-dokumen" data-filter="APBDes" style="
                    background: var(--white); border: 1px solid #e0d9c9; color: var(--muted);
                    font-size: 0.82rem; font-weight: 600; padding: 0.5rem 1.1rem; border-radius: 100px;
                    cursor: pointer; transition: all 0.2s;
                ">APBDes</button>
                <button class="filter-btn-dokumen" data-filter="Laporan" style="
                    background: var(--white); border: 1px solid #e0d9c9; color: var(--muted);
                    font-size: 0.82rem; font-weight: 600; padding: 0.5rem 1.1rem; border-radius: 100px;
                    cursor: pointer; transition: all 0.2s;
                ">Laporan</button>
                <button class="filter-btn-dokumen" data-filter="Surat Menyurat" style="
                    background: var(--white); border: 1px solid #e0d9c9; color: var(--muted);
                    font-size: 0.82rem; font-weight: 600; padding: 0.5rem 1.1rem; border-radius: 100px;
                    cursor: pointer; transition: all 0.2s;
                ">Surat Menyurat</button>
                <button class="filter-btn-dokumen" data-filter="Lainnya" style="
                    background: var(--white); border: 1px solid #e0d9c9; color: var(--muted);
                    font-size: 0.82rem; font-weight: 600; padding: 0.5rem 1.1rem; border-radius: 100px;
                    cursor: pointer; transition: all 0.2s;
                ">Lainnya</button>
            </div>

            <!-- Grid Dokumen -->
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem;">
                @forelse($files as $index => $file)
                    @php
                        // Tentukan icon dan warna berdasarkan extension
                        $ext = strtolower($file->extension);
                        if (in_array($ext, ['pdf'])) {
                            $iconBg = '#fee2e2';
                            $iconColor = '#dc2626';
                            $iconEmoji = '📕';
                        } elseif (in_array($ext, ['doc', 'docx'])) {
                            $iconBg = '#dbeafe';
                            $iconColor = '#2563eb';
                            $iconEmoji = '📘';
                        } elseif (in_array($ext, ['xls', 'xlsx'])) {
                            $iconBg = '#d1fae5';
                            $iconColor = '#059669';
                            $iconEmoji = '📗';
                        } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                            $iconBg = '#fef3c7';
                            $iconColor = '#d97706';
                            $iconEmoji = '🖼️';
                        } else {
                            $iconBg = '#f3f4f6';
                            $iconColor = '#6b7280';
                            $iconEmoji = '📄';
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
                         style="
                            background: var(--white); border-radius: 14px; padding: 1.5rem;
                            border: 1px solid #ede8df; transition: all 0.25s;
                            display: flex; flex-direction: column; gap: 0.75rem;
                            position: relative; overflow: hidden;
                         "
                         onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 36px rgba(0,0,0,0.08)'; this.style.borderColor='transparent'"
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'; this.style.borderColor='#ede8df'"
                         >
                        
                        <!-- Accent bar di kiri -->
                        <div style="position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(180deg, var(--green-bright), var(--gold));"></div>
                        
                        <!-- Header: Icon + Info -->
                        <div style="display: flex; align-items: center; gap: 0.85rem;">
                            <div style="
                                width: 48px; height: 48px; border-radius: 12px;
                                background: {{ $iconBg }}; color: {{ $iconColor }};
                                display: flex; align-items: center; justify-content: center;
                                font-size: 1.4rem; flex-shrink: 0;
                            ">
                                {{ $iconEmoji }}
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="
                                    font-weight: 600; font-size: 0.95rem; color: var(--green-deep);
                                    line-height: 1.3; margin-bottom: 0.25rem;
                                    overflow: hidden; text-overflow: ellipsis;
                                    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
                                " title="{{ $file->original_name }}">
                                    {{ $file->original_name }}
                                </div>
                                <div style="display: flex; gap: 0.75rem; font-size: 0.75rem; color: var(--muted);">
                                    <span>📅 {{ $file->created_at->format('d M Y') }}</span>
                                    <span>⚖️ {{ $sizeFormatted }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Kategori Badge -->
                        <div style="
                            display: inline-block; background: var(--green-light); color: var(--green-mid);
                            font-size: 0.70rem; font-weight: 700; letter-spacing: 0.08em;
                            text-transform: uppercase; padding: 0.25rem 0.65rem; border-radius: 100px;
                            align-self: flex-start;
                        ">
                            {{ $file->category }}
                        </div>

                        <!-- Deskripsi (jika ada) -->
                        @if($file->description)
                            <p style="
                                font-size: 0.82rem; color: var(--muted); line-height: 1.5;
                                overflow: hidden; text-overflow: ellipsis;
                                display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
                                margin: 0;
                            ">
                                {{ $file->description }}
                            </p>
                        @endif

                        <!-- Tombol Download -->
                        <a href="{{ route('public.files.download', $file->id) }}" style="
                            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
                            background: var(--green-deep); color: var(--white);
                            font-size: 0.85rem; font-weight: 600; padding: 0.65rem 1.2rem;
                            border-radius: 8px; text-decoration: none; transition: all 0.2s;
                            margin-top: auto;
                        " onmouseover="this.style.background='var(--green-mid)'; this.style.transform='translateY(-1px)'" onmouseout="this.style.background='var(--green-deep)'; this.style.transform='translateY(0)'">
                            ⬇️ Unduh Dokumen
                        </a>
                    </div>
                @empty
                    <div style="
                        grid-column: 1 / -1; text-align: center; padding: 3rem 1rem;
                        background: var(--white); border-radius: 14px; border: 1px solid #ede8df;
                    ">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">📁</div>
                        <p style="color: var(--muted); font-size: 0.95rem; margin-bottom: 0.5rem;">
                            Belum ada dokumen yang tersedia.
                        </p>
                        <p style="color: var(--muted); font-size: 0.82rem;">
                            Silakan cek kembali nanti atau hubungi admin desa.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

<!-- ══════ APBDes 2025 ══════ -->
<section style="background: var(--green-deep); padding: 80px 2rem; position: relative; overflow: hidden;">
    <!-- Background decoration -->
    <div style="position: absolute; right: -2rem; top: 50%; transform: translateY(-50%); font-family: 'Playfair Display', serif; font-size: 14rem; font-weight: 900; color: rgba(255,255,255,0.03); line-height: 1; pointer-events: none;">APBDes</div>
    
    <div style="max-width: 1100px; margin: 0 auto; position: relative; z-index: 2;">
        <!-- Header -->
        <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1rem;" class="fade-up">
            <div>
                <div class="section-label" style="color: var(--gold);">💰 Transparansi Anggaran</div>
                <h2 class="section-title" style="color: var(--white);">APBDes 2025</h2>
                <p style="color: rgba(255,255,255,0.7); margin-top: 0.5rem; max-width: 600px; line-height: 1.6; font-size: 0.95rem;">
                    Anggaran Pendapatan dan Belanja Desa Pattirolokka — Disusun transparan untuk kesejahteraan warga.
                </p>
            </div>
            <a href="{{ route('dana.index') }}" style="color: var(--gold); text-decoration: none; font-size: 0.88rem; font-weight: 600; display: flex; align-items: center; gap: 6px; transition: gap 0.2s;" onmouseover="this.style.gap='10px'" onmouseout="this.style.gap='6px'">
                Lihat detail lengkap →
            </a>
        </div>

        <!-- Summary Cards -->
        <div class="fade-up" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem; margin-bottom: 2.5rem;">
            
            <!-- Pendapatan -->
            <div style="background: linear-gradient(135deg, rgba(37,162,100,0.15), rgba(37,162,100,0.05)); border: 1px solid rgba(37,162,100,0.3); border-radius: 14px; padding: 1.75rem; position: relative; overflow: hidden; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="position: absolute; top: 1rem; right: 1rem; width: 48px; height: 48px; background: rgba(37,162,100,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                    💰
                </div>
                <div style="font-size: 0.78rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--green-bright); margin-bottom: 0.5rem;">
                    Total Pendapatan
                </div>
                <div style="font-family: 'Playfair Display', serif; font-size: 1.85rem; font-weight: 900; color: var(--white); line-height: 1.1; margin-bottom: 0.25rem;">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
                <div style="font-size: 0.82rem; color: rgba(255,255,255,0.5); margin-top: 0.5rem;">
                    Dari DD, Bagi Hasil Pajak & PADes
                </div>
            </div>

            <!-- Belanja -->
            <div style="background: linear-gradient(135deg, rgba(201,168,76,0.15), rgba(201,168,76,0.05)); border: 1px solid rgba(201,168,76,0.3); border-radius: 14px; padding: 1.75rem; position: relative; overflow: hidden; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="position: absolute; top: 1rem; right: 1rem; width: 48px; height: 48px; background: rgba(201,168,76,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                    
                </div>
                <div style="font-size: 0.78rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--gold); margin-bottom: 0.5rem;">
                    Total Belanja
                </div>
                <div style="font-family: 'Playfair Display', serif; font-size: 1.85rem; font-weight: 900; color: var(--white); line-height: 1.1; margin-bottom: 0.25rem;">
                    Rp {{ number_format($totalBelanja, 0, ',', '.') }}
                </div>
                <div style="font-size: 0.82rem; color: rgba(255,255,255,0.5); margin-top: 0.5rem;">
                    Untuk 5 Bidang Pembangunan
                </div>
            </div>

            <!-- Pembiayaan -->
            <div style="background: linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02)); border: 1px solid rgba(255,255,255,0.15); border-radius: 14px; padding: 1.75rem; position: relative; overflow: hidden; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="position: absolute; top: 1rem; right: 1rem; width: 48px; height: 48px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                    📊
                </div>
                <div style="font-size: 0.78rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.7); margin-bottom: 0.5rem;">
                    Pembiayaan (SiLPA)
                </div>
                <div style="font-family: 'Playfair Display', serif; font-size: 1.85rem; font-weight: 900; color: var(--white); line-height: 1.1; margin-bottom: 0.25rem;">
                    Rp {{ number_format($totalPembiayaan, 0, ',', '.') }}
                </div>
                <div style="font-size: 0.82rem; color: rgba(255,255,255,0.5); margin-top: 0.5rem;">
                    Sisa Lebih Perhitungan Anggaran
                </div>
            </div>
        </div>

        <!-- Breakdown Bidang Belanja -->
        <div class="fade-up" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px; padding: 2rem; margin-bottom: 2rem;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--white); margin-bottom: 1.5rem;">
                📋 Alokasi Belanja per Bidang
            </h3>
            
            <div style="display: grid; gap: 1.25rem;">
                @php
                    $maxBelanja = $bidangBelanja->max('jumlah') ?: 1;
                    $bidangColors = ['#25a264', '#c9a84c', '#3b82f6', '#a855f7', '#ef4444'];
                    $bidangIcons = ['🏛️', '🛠️', '👥', '💼', '🚨'];
                @endphp
                
                @foreach($bidangBelanja as $index => $bidang)
                    @php
                        $persen = round(($bidang->jumlah / $maxBelanja) * 100, 1);
                        $warna = $bidangColors[$index % count($bidangColors)];
                        $icon = $bidangIcons[$index % count($bidangIcons)];
                        $persenTotal = $totalBelanja > 0 ? round(($bidang->jumlah / $totalBelanja) * 100, 1) : 0;
                    @endphp
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 0.5rem; flex-wrap: wrap; gap: 0.5rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem; flex: 1;">
                                <span style="font-size: 1.2rem;">{{ $icon }}</span>
                                <div>
                                    <div style="font-weight: 600; color: var(--white); font-size: 0.95rem;">
                                        {{ $bidang->bidang }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: rgba(255,255,255,0.4);">
                                        Kode {{ $bidang->kode }}
                                    </div>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-family: 'Playfair Display', serif; font-size: 1.15rem; font-weight: 700; color: var(--gold);">
                                    Rp {{ number_format($bidang->jumlah, 0, ',', '.') }}
                                </div>
                                <div style="font-size: 0.75rem; color: rgba(255,255,255,0.5);">
                                    {{ $persenTotal }}% dari total belanja
                                </div>
                            </div>
                        </div>
                        <!-- Progress Bar -->
                        <div style="background: rgba(255,255,255,0.08); height: 8px; border-radius: 100px; overflow: hidden;">
                            <div style="width: {{ $persen }}%; height: 100%; background: linear-gradient(90deg, {{ $warna }}, {{ $warna }}cc); border-radius: 100px; transition: width 1s ease;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Sumber Pendapatan -->
        <div class="fade-up" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px; padding: 2rem;">
            <h3 style="font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--white); margin-bottom: 1.5rem;">
                💵 Sumber Pendapatan Desa
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                @php
                    $sumberPendapatan = $apbdes->where('tipe', 'subtotal')->where('kategori', 'Pendapatan');
                @endphp
                @foreach($sumberPendapatan as $sumber)
                    <div style="background: rgba(37,162,100,0.1); border-left: 3px solid var(--green-bright); border-radius: 8px; padding: 1.25rem; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div style="font-size: 0.78rem; color: rgba(255,255,255,0.5); margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">
                            {{ $sumber->bidang }}
                        </div>
                        <div style="font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 700; color: var(--white); margin-bottom: 0.25rem;">
                            Rp {{ number_format($sumber->jumlah, 0, ',', '.') }}
                        </div>
                        <div style="font-size: 0.75rem; color: rgba(255,255,255,0.4);">
                            {{ $sumber->keterangan }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

<!-- ══════ ✅ JAVASCRIPT FILTER DOKUMEN ══════ -->
@push('scripts')
<script>
    // Filter Dokumen by Kategori
    document.querySelectorAll('.filter-btn-dokumen').forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active state
            document.querySelectorAll('.filter-btn-dokumen').forEach(b => {
                b.style.background = 'var(--white)';
                b.style.color = 'var(--muted)';
                b.style.borderColor = '#e0d9c9';
                b.classList.remove('active');
            });
            this.style.background = 'var(--green-deep)';
            this.style.color = 'var(--white)';
            this.style.borderColor = 'var(--green-deep)';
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
@endpush

@endsection