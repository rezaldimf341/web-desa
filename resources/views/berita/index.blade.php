@extends('layouts.app')

@section('title', 'Berita Desa')

@section('content')
    <!-- ══════ PAGE HEADER ══════ -->
    <section class="page-header">
        <div class="breadcrumb">📰 Informasi Terkini</div>
        <h1>Berita <span>Desa</span></h1>
        <p>Ikuti perkembangan terbaru seputar kegiatan dan program di Desa Pattirolokka.</p>
    </section>

    <!-- ══════ DAFTAR BERITA ══════ -->
    <section class="section">
        <div style="margin-bottom: 2rem;" class="fade-up">
            <div class="section-label">📰 Total {{ $berita->count() }} Berita</div>
            <h2 class="section-title">Semua Berita</h2>
        </div>

        @if($berita->count() > 0)
            <div class="grid-berita">
                @foreach($berita as $index => $b)
                <a href="{{ route('berita.show', $b->id) }}" class="card-berita fade-up" style="transition-delay: {{ $index * 0.06 }}s">
                    <div class="berita-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                    <div class="berita-content">
                        <div class="card-tag">Berita</div>
                        <h3 class="card-title">{{ $b->judul }}</h3>
                        <p class="card-excerpt">{{ Str::limit($b->isi, 110) }}</p>
                        <div class="card-footer" style="padding-top: 0.75rem; margin-top: 0.75rem;">
                            <span class="card-date">{{ $b->created_at->format('d M Y') }}</span>
                            <span class="card-read">Baca selengkapnya →</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 60px 20px; background: var(--white); border-radius: 14px; border: 1px solid #ede8df;">
                <div style="font-size: 48px; margin-bottom: 1rem;">📰</div>
                <h3 style="font-family: 'Playfair Display', serif; color: var(--green-deep); margin-bottom: 0.5rem;">Belum Ada Berita</h3>
                <p style="color: var(--muted); font-size: 0.9rem;">Berita terbaru akan segera dipublikasikan.</p>
            </div>
        @endif
    </section>
@endsection