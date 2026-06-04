@extends('admin.layouts.app')

@section('page-title', 'Input Anggaran')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Anggaran</h3>
        <a href="{{ route('admin.anggaran.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Anggaran
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Program/Kegiatan</th>
                        <th>Kategori</th>
                        <th>Jumlah Anggaran</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggaran as $index => $a)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $a->kode }}</td>
                        <td>{{ $a->nama_kegiatan }}</td>
                        <td>{{ $a->kategori }}</td>
                        <td>Rp {{ number_format($a->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $a->tahun }}</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.anggaran.edit', $a->id) }}" class="btn btn-sm btn-gold">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.anggaran.destroy', $a->id) }}" method="POST" style="display: inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background: var(--danger); color: white;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            Belum ada data anggaran
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection