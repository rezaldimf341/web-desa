@extends('admin.layouts.app')

@section('page-title', 'Edit APBDes')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">✏️ Edit Item APBDes</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.apbdes.update', $apbdes->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">📅 Tahun Anggaran</label>
                    <select name="tahun" required style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px;">
                        @for($t = date('Y') - 2; $t <= date('Y') + 5; $t++)
                            <option value="{{ $t }}" {{ $t == $apbdes->tahun ? 'selected' : '' }}>{{ $t }}</option>
                        @endfor
                    </select>
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">📂 Kategori</label>
                    <select name="kategori" required style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px;">
                        <option value="Pendapatan" {{ $apbdes->kategori == 'Pendapatan' ? 'selected' : '' }}>💰 Pendapatan</option>
                        <option value="Belanja" {{ $apbdes->kategori == 'Belanja' ? 'selected' : '' }}>💸 Belanja</option>
                        <option value="Pembiayaan" {{ $apbdes->kategori == 'Pembiayaan' ? 'selected' : '' }}>📊 Pembiayaan</option>
                    </select>
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">🏷️ Tipe</label>
                    <select name="tipe" required style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px;">
                        <option value="total" {{ $apbdes->tipe == 'total' ? 'selected' : '' }}>Total</option>
                        <option value="subtotal" {{ $apbdes->tipe == 'subtotal' ? 'selected' : '' }}>Subtotal</option>
                        <option value="rincian" {{ $apbdes->tipe == 'rincian' ? 'selected' : '' }}>Rincian</option>
                    </select>
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">🔢 Kode</label>
                    <input type="text" name="kode" value="{{ $apbdes->kode }}" required style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px;">
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">🏛️ Bidang / Uraian</label>
                    <input type="text" name="bidang" value="{{ $apbdes->bidang }}" required style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px;">
                </div>

                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">💵 Jumlah (Rp)</label>
                    <input type="number" name="jumlah" value="{{ $apbdes->jumlah }}" required min="0" style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px;">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">📝 Keterangan</label>
                    <textarea name="keterangan" rows="3" style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px;">{{ $apbdes->keterangan }}</textarea>
                </div>

                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                    <a href="{{ route('admin.apbdes.index', ['tahun' => $apbdes->tahun]) }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection