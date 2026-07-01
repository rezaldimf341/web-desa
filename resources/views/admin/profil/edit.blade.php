@extends('layouts.app')

@section('title', 'Edit Profil Desa')

@section('content')
<div style="max-width: 900px; margin: 2rem auto; padding: 0 1rem;">
    <div style="background: var(--white); border-radius: 16px; padding: 2.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
        
        <div style="margin-bottom: 2rem;">
            <h1 style="font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: var(--green-deep); margin-bottom: 0.5rem;">
                Edit Profil Desa
            </h1>
            <p style="color: var(--muted); font-size: 0.9rem;">Kelola konten profil desa yang tampil di halaman beranda</p>
        </div>

        @if(session('success'))
            <div style="background: rgba(37,162,100,0.1); border-left: 4px solid var(--green-bright); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; color: var(--green-deep);">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Tentang Desa -->
            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; color: var(--green-deep); margin-bottom: 0.5rem; font-size: 0.95rem;">
                    🏡 Tentang Desa
                </label>
                <textarea name="tentang_desa" rows="5" required style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.9rem; line-height: 1.6; resize: vertical;">{{ old('tentang_desa', $profil->tentang_desa ?? '') }}</textarea>
            </div>

            <!-- Visi -->
            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; color: var(--green-deep); margin-bottom: 0.5rem; font-size: 0.95rem;">
                    👁️ Visi Desa
                </label>
                <textarea name="visi" rows="2" required style="width: 100%; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.9rem; line-height: 1.6; resize: vertical;">{{ old('visi', $profil->visi ?? '') }}</textarea>
            </div>

            <!-- Misi -->
            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; color: var(--green-deep); margin-bottom: 0.5rem; font-size: 0.95rem;">
                    🎯 Misi Desa
                </label>
                <div id="misi-container">
                    @php
                        $misiList = old('misi', $profil->misi ?? ['']);
                    @endphp
                    @foreach($misiList as $index => $misi)
                        <div class="misi-item" style="display: flex; gap: 0.5rem; margin-bottom: 0.75rem; align-items: center;">
                            <span style="color: var(--green-bright); font-weight: 700; min-width: 24px;">{{ $index + 1 }}.</span>
                            <input type="text" name="misi[]" value="{{ $misi }}" required style="flex: 1; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.9rem;">
                            @if($index > 0)
                                <button type="button" onclick="this.parentElement.remove()" style="background: #ef4444; color: white; border: none; padding: 0.5rem 0.75rem; border-radius: 6px; cursor: pointer;">✕</button>
                            @endif
                        </div>
                    @endforeach
                </div>
                <button type="button" onclick="tambahMisi()" style="background: var(--green-bright); color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; margin-top: 0.5rem;">
                    + Tambah Misi
                </button>
            </div>

            <!-- Nilai-Nilai -->
            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; color: var(--green-deep); margin-bottom: 0.5rem; font-size: 0.95rem;">
                    ✨ Nilai-Nilai Desa
                </label>
                <div id="nilai-container">
                    @php
                        $nilaiList = old('nilai_nilai', $profil->nilai_nilai ?? []);
                    @endphp
                    @foreach($nilaiList as $index => $nilai)
                        <div class="nilai-item" style="background: var(--cream); padding: 1rem; border-radius: 8px; margin-bottom: 0.75rem;">
                            <div style="display: grid; grid-template-columns: 80px 1fr 1fr auto; gap: 0.5rem; align-items: center;">
                                <input type="text" name="nilai_icon[]" value="{{ $nilai['icon'] ?? '✨' }}" placeholder="Icon" style="padding: 0.5rem; border: 1.5px solid #e0e0e0; border-radius: 6px; font-size: 1.2rem; text-align: center;">
                                <input type="text" name="nilai_nama[]" value="{{ $nilai['nama'] ?? '' }}" placeholder="Nama Nilai" required style="padding: 0.5rem; border: 1.5px solid #e0e0e0; border-radius: 6px; font-size: 0.9rem;">
                                <input type="text" name="nilai_deskripsi[]" value="{{ $nilai['deskripsi'] ?? '' }}" placeholder="Deskripsi" required style="padding: 0.5rem; border: 1.5px solid #e0e0e0; border-radius: 6px; font-size: 0.9rem;">
                                @if($index > 0)
                                    <button type="button" onclick="this.closest('.nilai-item').remove()" style="background: #ef4444; color: white; border: none; padding: 0.5rem 0.75rem; border-radius: 6px; cursor: pointer;">✕</button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" onclick="tambahNilai()" style="background: var(--green-bright); color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; margin-top: 0.5rem;">
                    + Tambah Nilai
                </button>
            </div>

            <!-- Submit -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 1.5rem; border-top: 1px solid #f0ece4;">
                <a href="{{ url()->previous() }}" style="padding: 0.75rem 1.5rem; border: 1.5px solid #e0e0e0; border-radius: 8px; text-decoration: none; color: var(--text); font-weight: 600; font-size: 0.9rem;">
                    Batal
                </a>
                <button type="submit" style="background: var(--green-bright); color: white; border: none; padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: background 0.2s;">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function tambahMisi() {
    const container = document.getElementById('misi-container');
    const index = container.children.length + 1;
    const div = document.createElement('div');
    div.className = 'misi-item';
    div.style.cssText = 'display: flex; gap: 0.5rem; margin-bottom: 0.75rem; align-items: center;';
    div.innerHTML = `
        <span style="color: var(--green-bright); font-weight: 700; min-width: 24px;">${index}.</span>
        <input type="text" name="misi[]" required style="flex: 1; padding: 0.75rem; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.9rem;">
        <button type="button" onclick="this.parentElement.remove()" style="background: #ef4444; color: white; border: none; padding: 0.5rem 0.75rem; border-radius: 6px; cursor: pointer;">✕</button>
    `;
    container.appendChild(div);
}

function tambahNilai() {
    const container = document.getElementById('nilai-container');
    const div = document.createElement('div');
    div.className = 'nilai-item';
    div.style.cssText = 'background: var(--cream); padding: 1rem; border-radius: 8px; margin-bottom: 0.75rem;';
    div.innerHTML = `
        <div style="display: grid; grid-template-columns: 80px 1fr 1fr auto; gap: 0.5rem; align-items: center;">
            <input type="text" name="nilai_icon[]" value="✨" placeholder="Icon" style="padding: 0.5rem; border: 1.5px solid #e0e0e0; border-radius: 6px; font-size: 1.2rem; text-align: center;">
            <input type="text" name="nilai_nama[]" placeholder="Nama Nilai" required style="padding: 0.5rem; border: 1.5px solid #e0e0e0; border-radius: 6px; font-size: 0.9rem;">
            <input type="text" name="nilai_deskripsi[]" placeholder="Deskripsi" required style="padding: 0.5rem; border: 1.5px solid #e0e0e0; border-radius: 6px; font-size: 0.9rem;">
            <button type="button" onclick="this.closest('.nilai-item').remove()" style="background: #ef4444; color: white; border: none; padding: 0.5rem 0.75rem; border-radius: 6px; cursor: pointer;">✕</button>
        </div>
    `;
    container.appendChild(div);
}
</script>
@endsection