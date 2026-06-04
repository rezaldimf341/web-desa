@extends('admin.layouts.app')

@section('page-title', 'Kelola Data Keuangan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Keuangan Desa</h3>
        <a href="{{ route('admin.keuangan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Data Keuangan
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div style="background: #10b981; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tahun Anggaran</th>
                        <th>Total Anggaran</th>
                        <th>Total Realisasi</th>
                        <th>Sisa Dana</th>
                        <th>Persentase</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($keuangan as $index => $k)
                    <tr>
                        <td>{{ $keuangan->firstItem() + $index }}</td>
                        <td>{{ $k->tahun_anggaran }}</td>
                        <td>Rp {{ number_format($k->total_anggaran, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($k->total_realisasi ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($k->total_anggaran - ($k->total_realisasi ?? 0), 0, ',', '.') }}</td>
                        <td>
                            @php
                                $persen = $k->total_anggaran > 0 ? (($k->total_realisasi ?? 0) / $k->total_anggaran) * 100 : 0;
                            @endphp
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="flex: 1; background: #e5e7eb; border-radius: 4px; height: 8px; min-width: 100px;">
                                    <div style="width: {{ $persen }}%; background: #25a264; height: 100%; border-radius: 4px;"></div>
                                </div>
                                <span style="font-size: 0.85rem; font-weight: 600;">{{ number_format($persen, 1) }}%</span>
                            </div>
                        </td>
                        <td>
                            @if($k->status == 'aktif')
                                <span class="badge-status badge-success">Aktif</span>
                            @else
                                <span class="badge-status badge-warning">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.keuangan.edit', $k->id) }}" class="btn btn-sm btn-gold">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.keuangan.destroy', $k->id) }}" method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background: #ef4444; color: white;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 3rem; color: #6b7280;">
                            <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; display: block; opacity: 0.3;"></i>
                            Belum ada data keuangan. 
                            <a href="{{ route('admin.keuangan.create') }}" style="color: #25a264; font-weight: 600;">Tambah data pertama</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($keuangan->hasPages())
        <div style="margin-top: 1.5rem;">
            {{ $keuangan->links() }}
        </div>
        @endif
    </div>
</div>
@endsection