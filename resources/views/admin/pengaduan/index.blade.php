@extends('admin.layouts.app')

@section('page-title', 'Kelola Pengaduan')
@php
    $pengaduanPending = $pengaduan->where('status', 'pending')->count();
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pengaduan Masyarakat</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelapor</th>
                        <th>Kategori</th>
                        <th>Subjek</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduan as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->kategori }}</td>
                        <td>{{ $p->subjek }}</td>
                        <td>{{ $p->created_at->format('d M Y') }}</td>
                        <td>
                            @if($p->status == 'pending')
                                <span class="badge-status badge-warning">Pending</span>
                            @elseif($p->status == 'proses')
                                <span class="badge-status badge-success">Diproses</span>
                            @else
                                <span class="badge-status" style="background: rgba(107, 114, 128, 0.1); color: var(--text-muted);">Selesai</span>
                            @endif
                        </td>
                        <td>
                            @if($p->prioritas == 'tinggi')
                                <span class="badge-status badge-danger">Tinggi</span>
                            @elseif($p->prioritas == 'sedang')
                                <span class="badge-status badge-warning">Sedang</span>
                            @else
                                <span class="badge-status badge-success">Rendah</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.pengaduan.edit', $p->id) }}" class="btn btn-sm btn-gold">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            Belum ada pengaduan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection