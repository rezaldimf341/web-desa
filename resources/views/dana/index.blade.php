@extends('layouts.app')

@section('title', 'Dana Desa Tahun ' . $tahunAktif)

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="breadcrumb">💰 Transparansi Anggaran</div>
        <h1>Dana <span>Desa</span></h1>
        <p>Laporan transparan penggunaan dana desa untuk pembangunan dan kesejahteraan warga Pattirolokka.</p>
    </section>

    <!-- ══════ ✅ BARU: DROPDOWN TAHUN ══════ -->
    <section class="section" style="padding-bottom: 0;">
        <div class="fade-up" style="max-width: 1100px; margin: 0 auto;">
            <div style="background: var(--white); border-radius: 14px; padding: 1.5rem 2rem; border: 1px solid #ede8df; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                <div>
                    <div style="font-size: 0.78rem; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.25rem;">
                        📅 Tahun Anggaran
                    </div>
                    <div style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--green-deep);">
                        APBDes {{ $tahunAktif }}
                    </div>
                </div>
                
                <!-- Dropdown Pilih Tahun -->
                <form method="GET" action="{{ route('dana.index') }}" style="display: flex; gap: 0.75rem; align-items: center;">
                    <label style="font-size: 0.88rem; font-weight: 600; color: var(--text);">Lihat Tahun:</label>
                    <select name="tahun" onchange="this.form.submit()" style="
                        padding: 0.65rem 2.5rem 0.65rem 1rem; 
                        border: 2px solid var(--green-bright); 
                        border-radius: 8px;
                        font-size: 0.95rem; 
                        font-weight: 700; 
                        background: white; 
                        cursor: pointer;
                        color: var(--green-deep);
                        appearance: none;
                        background-image: url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2212%22 height=%2212%22 viewBox=%220 0 12 12%22><path fill=%22%2325a264%22 d=%22M6 9L1 4h10z%22/></svg>');
                        background-repeat: no-repeat;
                        background-position: right 0.75rem center;
                    ">
                        @foreach($tahunTersedia as $tahun)
                            <option value="{{ $tahun }}" {{ $tahun == $tahunAktif ? 'selected' : '' }}>
                                Tahun {{ $tahun }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </section>

    <!-- Ringkasan Anggaran -->
    <section class="section">
        <div class="fade-up">
            <div class="section-label">📊 TAHUN ANGGARAN {{ $tahunAktif }}</div>
            <h2 class="section-title">Ringkasan Anggaran</h2>
        </div>

        <div class="dana-summary fade-up">
            <div class="summary-card">
                <div class="icon green">💰</div>
                <div class="value">Rp {{ number_format(($totalPendapatan + $totalPembiayaan) / 1000000, 1, ',', '.') }} Jt</div>
                <div class="label">Total Anggaran</div>
            </div>
            <div class="summary-card">
                <div class="icon gold">📋</div>
                <div class="value">{{ $apbdes->count() }}</div>
                <div class="label">Pos Anggaran</div>
            </div>
            <div class="summary-card">
                <div class="icon green">✅</div>
                <div class="value">{{ $tahunAktif }}</div>
                <div class="label">Tahun Anggaran</div>
            </div>
            <div class="summary-card">
                <div class="icon gold">🏘️</div>
                <div class="value">Pattirolokka</div>
                <div class="label">Desa</div>
            </div>
        </div>

        @if($apbdes->count() > 0)
            <!-- Detail Pendapatan -->
            <div style="margin-top: 3rem;" class="fade-up">
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: var(--green-deep); margin-bottom: 1.5rem;">
                    💵 Pendapatan Desa
                </h3>
                <div style="background: var(--white); border-radius: 14px; padding: 2rem; border: 1px solid #ede8df;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                        @foreach($sumberPendapatan as $sumber)
                        <div style="background: var(--green-light); border-radius: 12px; padding: 1.5rem;">
                            <div style="font-size: 0.8rem; color: var(--green-mid); font-weight: 600; margin-bottom: 0.5rem; text-transform: uppercase;">
                                {{ $sumber->bidang }}
                            </div>
                            <div style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: var(--green-deep); margin-bottom: 0.5rem;">
                                Rp {{ number_format($sumber->jumlah, 0, ',', '.') }}
                            </div>
                            <div style="font-size: 0.85rem; color: var(--muted);">
                                {{ $sumber->keterangan }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 2px solid var(--green-light);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 700; color: var(--green-deep); font-size: 1.1rem;">Total Pendapatan</span>
                            <span style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: var(--green-bright);">
                                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Belanja per Bidang -->
            <div style="margin-top: 3rem;" class="fade-up">
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: var(--green-deep); margin-bottom: 1.5rem;">
                    💸 Belanja per Bidang
                </h3>
                
                @foreach($bidangBelanja as $bidang)
                <div style="background: var(--white); border-radius: 14px; padding: 2rem; border: 1px solid #ede8df; margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
                        <div>
                            <div style="font-size: 0.75rem; color: var(--muted); margin-bottom: 0.25rem;">Kode {{ $bidang->kode }}</div>
                            <h4 style="font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 700; color: var(--green-deep);">
                                {{ $bidang->bidang }}
                            </h4>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: var(--green-bright);">
                                Rp {{ number_format($bidang->jumlah, 0, ',', '.') }}
                            </div>
                            <div style="font-size: 0.8rem; color: var(--muted);">
                                @if($totalBelanja > 0)
                                    {{ number_format(($bidang->jumlah / $totalBelanja) * 100, 1) }}% dari total belanja
                                @else
                                    0% dari total belanja
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    @php
                        $persen = $totalBelanja > 0 ? ($bidang->jumlah / $totalBelanja) * 100 : 0;
                    @endphp
                    <div style="background: var(--green-light); height: 10px; border-radius: 100px; overflow: hidden;">
                        <div style="width: {{ $persen }}%; height: 100%; background: linear-gradient(90deg, var(--green-bright), var(--green-mid)); border-radius: 100px;"></div>
                    </div>

                    <!-- Detail Item -->
                    <div style="margin-top: 1.5rem;">
                        @php
                            // Ambil prefix bidang (misal: "5.1" dari "5.1")
                            $bidangPrefix = $bidang->kode;
                            
                            // Filter detail items yang kode-nya dimulai dengan prefix bidang ini
                            $detailItems = $apbdes->filter(function($item) use ($bidangPrefix) {
                                return $item->tipe === 'detail' 
                                    && $item->kategori === 'Belanja'
                                    && str_starts_with($item->kode, $bidangPrefix . '.');
                            });
                        @endphp
                        
                        @foreach($detailItems as $item)
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #f0ece4;">
                            <div style="flex: 1;">
                                <div style="font-size: 0.75rem; color: var(--muted); margin-bottom: 0.25rem;">{{ $item->kode }}</div>
                                <div style="color: var(--text);">{{ $item->uraian }}</div>
                                @if($item->keterangan)
                                <div style="font-size: 0.8rem; color: var(--muted); margin-top: 0.25rem;">{{ $item->keterangan }}</div>
                                @endif
                            </div>
                            <div style="font-weight: 600; color: var(--green-deep); white-space: nowrap; margin-left: 1rem;">
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pembiayaan -->
            <div style="margin-top: 3rem;" class="fade-up">
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: var(--green-deep); margin-bottom: 1.5rem;">
                    📊 Pembiayaan
                </h3>
                <div style="background: var(--white); border-radius: 14px; padding: 2rem; border: 1px solid #ede8df;">
                    @php
                        $pembiayaan = $apbdes->where('kategori', 'Pembiayaan');
                    @endphp
                    
                    @if($pembiayaan->count() > 0)
                        @foreach($pembiayaan as $item)
                        <div style="display: flex; justify-content: space-between; padding: 1rem 0; @if(!$loop->last) border-bottom: 1px solid #f0ece4; @endif">
                            <div>
                                <div style="font-size: 0.75rem; color: var(--muted); margin-bottom: 0.25rem;">{{ $item->kode }}</div>
                                <div style="color: var(--text); font-weight: 500;">{{ $item->uraian }}</div>
                            </div>
                            <div style="font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 700; color: var(--green-bright);">
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p style="text-align: center; color: var(--muted); padding: 2rem;">Tidak ada data pembiayaan tahun {{ $tahunAktif }}</p>
                    @endif
                </div>
            </div>
        @else
            <!-- ══════ ✅ UPDATED: Empty State dengan Tahun Lain ══════ -->
            <div class="fade-up" style="text-align: center; padding: 4rem 2rem; background: var(--white); border-radius: 14px; border: 1px solid #ede8df; margin-top: 2rem;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">📊</div>
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--green-deep); margin-bottom: 0.5rem;">
                    Belum Ada Data APBDes {{ $tahunAktif }}
                </h3>
                <p style="color: var(--muted); margin-bottom: 1.5rem;">
                    Data APBDes tahun {{ $tahunAktif }} belum tersedia.
                    @if(count($tahunTersedia) > 1)
                        Silakan pilih tahun lain di dropdown di atas.
                    @else
                        Silakan hubungi admin untuk informasi lebih lanjut.
                    @endif
                </p>
                
                @if(count($tahunTersedia) > 1)
                <div style="margin-top: 1.5rem;">
                    <p style="font-size: 0.88rem; color: var(--muted); margin-bottom: 0.75rem;">Tahun yang tersedia:</p>
                    <div style="display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap;">
                        @foreach($tahunTersedia as $tahun)
                            @if($tahun != $tahunAktif)
                            <a href="{{ route('dana.index', ['tahun' => $tahun]) }}" 
                               style="padding: 0.5rem 1rem; background: var(--green-light); color: var(--green-deep); border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.88rem; transition: all 0.2s;">
                                Tahun {{ $tahun }}
                            </a>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        @endif
    </section>
@endsection