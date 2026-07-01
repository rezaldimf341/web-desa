@extends('admin.layouts.app')

@section('page-title', 'Manajemen Dokumen')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">📁 Manajemen Dokumen Desa</h3>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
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

        <!-- Filter Kategori -->
        <div style="margin-bottom: 1rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <button class="btn btn-sm btn-primary filter-btn active" data-filter="all">Semua</button>
            <button class="btn btn-sm btn-secondary filter-btn" data-filter="Peraturan Desa">Peraturan Desa</button>
            <button class="btn btn-sm btn-secondary filter-btn" data-filter="APBDes">APBDes</button>
            <button class="btn btn-sm btn-secondary filter-btn" data-filter="Laporan">Laporan</button>
            <button class="btn btn-sm btn-secondary filter-btn" data-filter="Surat Menyurat">Surat Menyurat</button>
            <button class="btn btn-sm btn-secondary filter-btn" data-filter="Lainnya">Lainnya</button>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama File</th>
                        <th>Kategori</th>
                        <th>Ukuran</th>
                        <th>Tanggal Upload</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($files as $index => $file)
                    <tr data-category="{{ $file->category }}">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <i class="fas {{ $file->file_icon }}" style="margin-right: 5px;"></i>
                            <strong>{{ $file->original_name }}</strong>
                            @if($file->description)
                                <br><small style="color: var(--text-muted);">{{ $file->description }}</small>
                            @endif
                        </td>
                        <td><span class="badge-status badge-info">{{ $file->category }}</span></td>
                        <td>{{ $file->formatted_size }}</td>
                        <td>{{ $file->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.files.download', $file->id) }}" class="btn btn-sm btn-success" title="Download">
                                <i class="fas fa-download"></i> Download
                            </a>
                            <form action="{{ route('admin.files.destroy', $file->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus file {{ $file->original_name }}?')">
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
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                            <i class="fas fa-folder-open" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
                            Belum ada file yang diupload. Klik tombol "Upload File Baru" untuk memulai.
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

@push('scripts')
<script>
    // Filter kategori
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('active');
                b.classList.remove('btn-primary');
                b.classList.add('btn-secondary');
            });
            this.classList.add('active');
            this.classList.remove('btn-secondary');
            this.classList.add('btn-primary');

            const filter = this.dataset.filter;
            document.querySelectorAll('tbody tr[data-category]').forEach(row => {
                if (filter === 'all' || row.dataset.category === filter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush
@endsection