@extends('layouts.app')

@section('title', 'Artikel')

@section('content')
    <!-- ══════ PAGE HEADER ══════ -->
    <section class="page-header">
        <div class="breadcrumb">📄 Konten Desa</div>
        <h1>Artikel <span>Pattirolokka</span></h1>
        <p>Kumpulan artikel informatif seputar kegiatan, program, dan kehidupan warga Desa Pattirolokka.</p>
    </section>

    <!-- ══════ DAFTAR ARTIKEL ══════ -->
    <section class="section">
        <div style="margin-bottom: 2rem;" class="fade-up">
            <div class="section-label">📄 Total {{ $artikel->count() }} Artikel</div>
            <h2 class="section-title">Semua Artikel</h2>
        </div>

        @if($artikel->count() > 0)
            <div class="grid-3">
                @foreach($artikel as $index => $a)
                <a href="{{ route('artikel.show', $a->id) }}" class="card-artikel fade-up" style="transition-delay: {{ $index * 0.05 }}s">
                    <div class="card-tag">Artikel</div>
                    <h3 class="card-title">{{ $a->judul }}</h3>
                    <p class="card-excerpt">{{ Str::limit($a->isi, 120) }}</p>
                    <div class="card-footer">
                        <span class="card-date">{{ $a->created_at->format('d M Y') }}</span>
                        <span class="card-read">Selengkapnya →</span>
                    </div>
                </a>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 60px 20px; background: var(--white); border-radius: 14px; border: 1px solid #ede8df;">
                <div style="font-size: 48px; margin-bottom: 1rem;">📄</div>
                <h3 style="font-family: 'Playfair Display', serif; color: var(--green-deep); margin-bottom: 0.5rem;">Belum Ada Artikel</h3>
                <p style="color: var(--muted); font-size: 0.9rem;">Artikel akan segera dipublikasikan.</p>
            </div>
        @endif
    </section>
@endsection