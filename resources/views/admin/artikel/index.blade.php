@extends('admin.layouts.app')

@section('page-title', 'Kelola Artikel')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Artikel</h3>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Artikel Baru
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div style="background: #10b981; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Search & Filter -->
        <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
            <form action="{{ route('admin.artikel.index') }}" method="GET" style="flex: 1; min-width: 250px;">
                <div style="display: flex; gap: 0.5rem;">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari judul artikel..."
                        style="flex: 1; padding: 0.625rem 1rem; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.9rem;"
                    >
                    <button type="submit" class="btn btn-primary" style="padding: 0.625rem 1.25rem;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            
            <form action="{{ route('admin.artikel.index') }}" method="GET">
                <select 
                    name="status" 
                    onchange="this.form.submit()"
                    style="padding: 0.625rem 1rem; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.9rem; background: white;"
                >
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="arsip" {{ request('status') == 'arsip' ? 'selected' : '' }}>Arsip</option>
                </select>
            </form>
        </div>

        <!-- Tabel Artikel -->
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Judul Artikel</th>
                        <th style="width: 150px;">Status</th>
                        <th style="width: 150px;">Tanggal</th>
                        <th style="width: 200px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($artikels as $index => $artikel)
                    <tr>
                        <td>{{ $artikels->firstItem() + $index }}</td>
                        <td>
                            <div style="font-weight: 600; color: #0f3d2e;">{{ $artikel->judul }}</div>
                            <small style="color: #6b7280;">
                                {{ Str::limit(strip_tags($artikel->isi), 80) }}
                            </small>
                        </td>
                        <td>
                            @if($artikel->status == 'aktif')
                                <span class="badge-status badge-success">
                                    <i class="fas fa-check-circle"></i> Aktif
                                </span>
                            @elseif($artikel->status == 'draft')
                                <span class="badge-status badge-warning">
                                    <i class="fas fa-clock"></i> Draft
                                </span>
                            @else
                                <span class="badge-status" style="background: rgba(107, 114, 128, 0.1); color: #6b7280;">
                                    <i class="fas fa-archive"></i> Arsip
                                </span>
                            @endif
                        </td>
                        <td>
                            <div style="font-size: 0.85rem;">
                                {{ $artikel->created_at->format('d M Y') }}
                            </div>
                            <small style="color: #6b7280; font-size: 0.75rem;">
                                {{ $artikel->created_at->diffForHumans() }}
                            </small>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <a href="{{ route('artikel.show', $artikel->id) }}" target="_blank" 
                                   class="btn btn-sm" style="background: #3b82f6; color: white;" 
                                   title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.artikel.edit', $artikel->id) }}" 
                                   class="btn btn-sm btn-gold" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.artikel.destroy', $artikel->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm" 
                                            style="background: #ef4444; color: white;"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 3rem; color: #6b7280;">
                            <i class="fas fa-newspaper" style="font-size: 3rem; margin-bottom: 1rem; display: block; opacity: 0.3;"></i>
                            Belum ada artikel. 
                            <a href="{{ route('admin.artikel.create') }}" style="color: #25a264; font-weight: 600;">Tambah artikel pertama</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($artikels->hasPages())
        <div style="margin-top: 1.5rem;">
            {{ $artikels->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-grid" style="margin-top: 1.5rem;">
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ \App\Models\Artikel::where('status', 'aktif')->count() }}</h3>
            <p>Artikel Aktif</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>{{ \App\Models\Artikel::where('status', 'draft')->count() }}</h3>
            <p>Draft</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-newspaper"></i>
        </div>
        <div class="stat-info">
            <h3>{{ \App\Models\Artikel::count() }}</h3>
            <p>Total Artikel</p>
        </div>
    </div>
</div>
@endsection