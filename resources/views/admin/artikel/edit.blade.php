@extends('admin.layouts.app')

@section('page-title', 'Edit Artikel')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Artikel</h3>
        <a href="{{ route('admin.artikel.index') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #0f3d2e;">
                    Judul Artikel <span style="color: #ef4444;">*</span>
                </label>
                <input 
                    type="text" 
                    name="judul" 
                    value="{{ old('judul', $artikel->judul) }}" 
                    required
                    style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem;"
                >
                @error('judul')
                    <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #0f3d2e;">
                    Isi Artikel <span style="color: #ef4444;">*</span>
                </label>
                <textarea 
                    name="isi" 
                    rows="10" 
                    required
                    style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; font-family: inherit;"
                >{{ old('isi', $artikel->isi) }}</textarea>
                @error('isi')
                    <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #0f3d2e;">
                    Gambar Artikel
                </label>
                @if($artikel->gambar)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ asset('storage/' . $artikel->gambar) }}" 
                             alt="{{ $artikel->judul }}" 
                             style="max-width: 300px; border-radius: 8px; border: 2px solid #e5e7eb;">
                    </div>
                @endif
                <input 
                    type="file" 
                    name="gambar" 
                    accept="image/*"
                    style="width: 100%; padding: 0.75rem; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem;"
                >
                <small style="color: #6b7280; font-size: 0.8rem;">Kosongkan jika tidak ingin mengganti gambar</small>
                @error('gambar')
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
                    <option value="draft" {{ old('status', $artikel->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="aktif" {{ old('status', $artikel->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="arsip" {{ old('status', $artikel->status) == 'arsip' ? 'selected' : '' }}>Arsip</option>
                </select>
                @error('status')
                    <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-gold" style="padding: 0.875rem 2rem;">
                    <i class="fas fa-save"></i> Update Artikel
                </button>
                <a href="{{ route('admin.artikel.index') }}" class="btn" style="background: #6b7280; color: white; padding: 0.875rem 2rem;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection