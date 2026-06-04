@extends('admin.layouts.app')

@section('page-title', 'Generate Laporan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Generate Laporan Keuangan</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.laporan.generate') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Tahun Anggaran</label>
                    <select name="tahun" class="btn" style="width: 100%; border: 1px solid var(--border); background: white; padding: 0.625rem;">
                        <option value="">Pilih Tahun</option>
                        @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Jenis Laporan</label>
                    <select name="jenis" class="btn" style="width: 100%; border: 1px solid var(--border); background: white; padding: 0.625rem;">
                        <option value="anggaran">Laporan Anggaran</option>
                        <option value="realisasi">Laporan Realisasi</option>
                        <option value="complete">Laporan Lengkap</option>
                    </select>
                </div>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-file-pdf"></i> Generate PDF
                </button>
                <button type="submit" name="excel" value="1" class="btn btn-gold">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Laporan Tersedia -->
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header">
        <h3 class="card-title">Riwayat Laporan</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis Laporan</th>
                        <th>Tahun</th>
                        <th>Tanggal Generate</th>
                        <th>Download</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $index => $l)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ ucfirst($l->jenis) }}</td>
                        <td>{{ $l->tahun }}</td>
                        <td>{{ $l->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ asset('storage/' . $l->file_path) }}" class="btn btn-sm btn-primary" download>
                                <i class="fas fa-download"></i> Download
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            Belum ada laporan yang di-generate
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection