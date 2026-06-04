@extends('admin.layouts.app')

@section('page-title', 'Kelola Aspirasi')
@php
    $aspirasiPending = $aspirasi->where('status', 'pending')->count();
@endphp

@section('content')
<div class="stats-grid" style="margin-bottom: 1.5rem;">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-inbox"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $aspirasi->where('status', 'pending')->count() }}</h3>
            <p>Pending</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-check"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $aspirasi->where('status', 'diproses')->count() }}</h3>
            <p>Diproses</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $aspirasi->where('status', 'selesai')->count() }}</h3>
            <p>Selesai</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Aspirasi Masyarakat</h3>
        <div style="display: flex; gap: 0.5rem;">
            <select class="btn btn-sm" style="border: 1px solid var(--border); background: white;">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="diproses">Diproses</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Subjek</th>
                        <th>Isi Aspirasi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasi as $index => $a)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $a->nama }}</td>
                        <td>{{ $a->subjek }}</td>
                        <td>{{ Str::limit($a->isi, 50) }}</td>
                        <td>{{ $a->created_at->format('d M Y') }}</td>
                        <td>
                            @if($a->status == 'pending')
                                <span class="badge-status badge-warning">Pending</span>
                            @elseif($a->status == 'diproses')
                                <span class="badge-status badge-success">Diproses</span>
                            @else
                                <span class="badge-status" style="background: rgba(107, 114, 128, 0.1); color: var(--text-muted);">Selesai</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.aspirasi.show', $a->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                                <a href="{{ route('admin.aspirasi.edit', $a->id) }}" class="btn btn-sm btn-gold">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            Belum ada aspirasi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection