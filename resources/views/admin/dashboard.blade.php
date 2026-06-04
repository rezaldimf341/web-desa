@extends('admin.layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-wallet"></i>
        </div>
        <div class="stat-info">
            <h3>Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</h3>
            <p>Total Anggaran</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</h3>
            <p>Total Realisasi</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-comments"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $totalAspirasi }}</h3>
            <p>Aspirasi Masuk</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $totalPengaduan }}</h3>
            <p>Pengaduan</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Recent Activities -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Aktivitas Terbaru</h3>
            <a href="#" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Aktivitas</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentActivities as $activity)
                        <tr>
                            <td>{{ $activity->description }}</td>
                            <td>{{ $activity->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <span class="badge-status badge-success">Selesai</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted);">
                                Belum ada aktivitas
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Aksi Cepat</h3>
        </div>
        <div class="card-body" style="display: flex; flex-direction: column; gap: 0.75rem;">
            <a href="{{ route('admin.anggaran.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Input Anggaran Baru
            </a>
            <a href="{{ route('admin.realisasi.create') }}" class="btn btn-gold">
                <i class="fas fa-edit"></i> Update Realisasi
            </a>
            <a href="{{ route('admin.laporan.generate') }}" class="btn btn-primary">
                <i class="fas fa-file-download"></i> Generate Laporan
            </a>
            <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-primary">
                <i class="fas fa-inbox"></i> Kelola Aspirasi
            </a>
        </div>
    </div>
</div>

<!-- Pending Items -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1.5rem;">
    <!-- Pending Aspirations -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Aspirasi Pending</h3>
            <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-sm btn-primary">Kelola</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Pengirim</th>
                            <th>Subjek</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingAspirasi as $aspirasi)
                        <tr>
                            <td>{{ $aspirasi->nama }}</td>
                            <td>{{ Str::limit($aspirasi->subjek, 30) }}</td>
                            <td>{{ $aspirasi->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted);">
                                Tidak ada aspirasi pending
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pending Complaints -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Pengaduan Pending</h3>
            <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-sm btn-primary">Kelola</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingPengaduan as $pengaduan)
                        <tr>
                            <td>{{ $pengaduan->nama }}</td>
                            <td>
                                <span class="badge-status badge-warning">{{ $pengaduan->kategori }}</span>
                            </td>
                            <td>{{ $pengaduan->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted);">
                                Tidak ada pengaduan pending
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection