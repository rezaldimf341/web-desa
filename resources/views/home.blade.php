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
            <div style="font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--green-mid);">2025</div>
            <div style="font-size: 0.78rem; color: var(--muted); font-weight: 500; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.08em;">Tahun Anggaran</div>
        </div>
    </div>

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
@endsection