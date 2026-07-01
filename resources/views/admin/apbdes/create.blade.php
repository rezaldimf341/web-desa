@extends('admin.layouts.app')

@section('page-title', 'Tambah APBDes')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">➕ Tambah Item APBDes</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.apbdes.store') }}" method="POST">
                @csrf
                
                <!-- Tahun Anggaran -->
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                        📅 Tahun Anggaran <span style="color: red;">*</span>
                    </label>
                    <select name="tahun" required style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.95rem;">
                        @for($t = date('Y'); $t <= date('Y') + 5; $t++)
                            <option value="{{ $t }}" {{ $t == $tahun ? 'selected' : '' }}>{{ $t }}</option>
                        @endfor
                    </select>
                    <small style="color: var(--text-muted);">Pilih tahun anggaran untuk data ini</small>
                </div>

                <!-- Kategori -->
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                        📂 Kategori <span style="color: red;">*</span>
                    </label>
                    <select name="kategori" required style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.95rem;">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Pendapatan">💰 Pendapatan</option>
                        <option value="Belanja">💸 Belanja</option>
                        <option value="Pembiayaan">📊 Pembiayaan</option>
                    </select>
                </div>

                <!-- Tipe -->
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                        🏷️ Tipe <span style="color: red;">*</span>
                    </label>
                    <select name="tipe" required style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.95rem;">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="total">Total (Jumlah Total Kategori)</option>
                        <option value="subtotal">Subtotal (Per Bidang)</option>
                        <option value="rincian">Rincian (Detail Item)</option>
                    </select>
                </div>

                <!-- Kode -->
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                        🔢 Kode <span style="color: red;">*</span>
                    </label>
                    <input type="text" name="kode" required placeholder="Contoh: 4.1.01" 
                        style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.95rem;">
                </div>

                <!-- Bidang -->
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                        🏛️ Bidang / Uraian <span style="color: red;">*</span>
                    </label>
                    <input type="text" name="bidang" required placeholder="Contoh: Dana Desa" 
                        style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.95rem;">
                </div>

                <!-- Jumlah -->
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                        💵 Jumlah (Rp) <span style="color: red;">*</span>
                    </label>
                    <input type="number" name="jumlah" required min="0" step="1" placeholder="Contoh: 500000000" 
                        style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.95rem;">
                </div>

                <!-- Keterangan -->
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">
                        📝 Keterangan (Opsional)
                    </label>
                    <textarea name="keterangan" rows="3" placeholder="Keterangan tambahan..." 
                        style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.95rem; resize: vertical;"></textarea>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 0.75rem; justify-content: flex-end; padding-top: 1rem; border-top: 1px solid #f0ece4;">
                    <a href="{{ route('admin.apbdes.index', ['tahun' => $tahun]) }}" class="btn btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection