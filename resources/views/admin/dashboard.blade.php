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

<!-- ══════ MANAJEMEN FILE DOKUMEN DESA ══════ -->
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header">
        <h3 class="card-title">📁 Manajemen Dokumen Desa</h3>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('admin.files.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-folder-open"></i> Halaman Lengkap
            </a>
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadFileModal">
                <i class="fas fa-upload"></i> Upload File Baru
            </button>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success" style="margin-bottom: 1rem;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger" style="margin-bottom: 1rem;">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama File</th>
                        <th>Kategori</th>
                        <th>Ukuran</th>
                        <th>Tanggal Upload</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($files as $file)
                    <tr>
                        <td>
                            <i class="fas {{ $file->file_icon }}" style="margin-right: 5px;"></i>
                            {{ $file->original_name }}
                        </td>
                        <td><span class="badge-status badge-info">{{ $file->category }}</span></td>
                        <td>{{ $file->formatted_size }}</td>
                        <td>{{ $file->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.files.download', $file->id) }}" class="btn btn-sm btn-success" title="Download">
                                <i class="fas fa-download"></i> Download
                            </a>
                            <form action="{{ route('admin.files.destroy', $file->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                            <i class="fas fa-folder-open" style="font-size: 2rem; display: block; margin-bottom: 0.5rem;"></i>
                            Belum ada file yang diupload
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Upload File -->
<div class="modal fade" id="uploadFileModal" tabindex="-1" aria-labelledby="uploadFileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.files.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadFileModalLabel">
                        <i class="fas fa-upload"></i> Upload File Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label for="file" class="form-label">Pilih File <span style="color: red;">*</span></label>
                        <input type="file" class="form-control" id="file" name="file" required>
                        <small class="text-muted">Format: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, ZIP (Max: 10MB)</small>
                    </div>
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label for="category" class="form-label">Kategori <span style="color: red;">*</span></label>
                        <select class="form-control" id="category" name="category" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Peraturan Desa">Peraturan Desa</option>
                            <option value="APBDes">APBDes</option>
                            <option value="Laporan">Laporan</option>
                            <option value="Surat Menyurat">Surat Menyurat</option>
                            <option value="Data Penduduk">Data Penduduk</option>
                            <option value="Proposal">Proposal</option>
                            <option value="SK">Surat Keputusan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="description" class="form-label">Deskripsi (Opsional)</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Tambahkan keterangan untuk file ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload File
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ══════ RINGKASAN APBDES PER TAHUN ══════ -->
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header">
        <h3 class="card-title">💰 Ringkasan APBDes Per Tahun</h3>
        <a href="{{ route('admin.apbdes.index') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Kelola APBDes
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tahun</th>
                        <th>Total Pendapatan</th>
                        <th>Total Belanja</th>
                        <th>Selisih</th>
                        <th>Jumlah Item</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ringkasanApbdes as $tahun => $data)
                    <tr>
                        <td><strong>{{ $tahun }}</strong></td>
                        <td>Rp {{ number_format($data['pendapatan'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($data['belanja'], 0, ',', '.') }}</td>
                        <td>
                            @php
                                $selisih = $data['pendapatan'] - $data['belanja'];
                            @endphp
                            <span class="badge-status {{ $selisih >= 0 ? 'badge-success' : 'badge-danger' }}">
                                Rp {{ number_format($selisih, 0, ',', '.') }}
                            </span>
                        </td>
                        <td>{{ $data['jumlah'] }} item</td>
                        <td>
                            <a href="{{ route('admin.apbdes.index', ['tahun' => $tahun]) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted);">
                            Belum ada data APBDes
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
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
            <a href="{{ route('admin.profil.edit') }}" class="btn btn-gold">
                <i class="fas fa-landmark"></i> Edit Profil & Visi Misi
            </a>
            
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
            <a href="{{ route('admin.files.index') }}" class="btn btn-gold">
                <i class="fas fa-folder-open"></i> Kelola Dokumen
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