@extends('admin.layouts.app')

@section('page-title', 'Edit Data Keuangan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Data Keuangan Desa</h3>
        <a href="{{ route('admin.keuangan.index') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.keuangan.update', $keuangan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #0f3d2e;">
                    Tahun Anggaran <span style="color: #ef4444;">*</span>
                </label>
                <input 
                    type="number" 
                    name="tahun_anggaran" 
                    value="{{ old('tahun_anggaran', $keuangan->tahun_anggaran) }}" 
                    min="2020" 
                    max="2100"
                    required
                    style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem;"
                >
                @error('tahun_anggaran')
                    <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #0f3d2e;">
                    Total Anggaran (Rp) <span style="color: #ef4444;">*</span>
                </label>
                <input 
                    type="number" 
                    name="total_anggaran" 
                    value="{{ old('total_anggaran', $keuangan->total_anggaran) }}" 
                    min="0"
                    step="0.01"
                    required
                    style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem;"
                >
                @error('total_anggaran')
                    <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #0f3d2e;">
                    Total Realisasi (Rp)
                </label>
                <input 
                    type="number" 
                    name="total_realisasi" 
                    value="{{ old('total_realisasi', $keuangan->total_realisasi) }}" 
                    min="0"
                    step="0.01"
                    style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem;"
                >
                @error('total_realisasi')
                    <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #0f3d2e;">
                    Status <span style="color: #ef4444;">*</span>
                </label>
                <select 
                    name="status" 
                    required
                    style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem;"
                >
                    <option value="aktif" {{ old('status', $keuangan->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status', $keuangan->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status')
                    <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-gold" style="padding: 0.875rem 2rem;">
                    <i class="fas fa-save"></i> Update Data
                </button>
                <a href="{{ route('admin.keuangan.index') }}" class="btn" style="background: #6b7280; color: white; padding: 0.875rem 2rem;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection