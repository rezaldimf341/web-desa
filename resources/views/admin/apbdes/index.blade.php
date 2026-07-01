@extends('admin.layouts.app')

@section('page-title', 'APBDes ' . $tahunAktif)

@section('content')
<div class="content">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 1.5rem; font-weight: 700; color: var(--primary);">
                💰 APBDes {{ $tahunAktif }}
            </h1>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">
                Kelola Anggaran Pendapatan dan Belanja Desa Pattirolokka
            </p>
        </div>
        
        <!-- ✅ BAGIAN KANAN: Dropdown Tahun + Tombol Aksi -->
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
            
            <!-- DROPDOWN PILIH TAHUN -->
            <form method="GET" action="{{ route('admin.apbdes.index') }}" style="display: flex; gap: 0.5rem; align-items: center;">
                <label style="font-size: 0.85rem; font-weight: 600; color: var(--text); white-space: nowrap;">Tahun:</label>
                <select name="tahun" onchange="this.form.submit()" style="
                    padding: 0.5rem 1rem; 
                    border: 1.5px solid var(--border); 
                    border-radius: 8px;
                    font-size: 0.9rem; 
                    font-weight: 600; 
                    background: white; 
                    cursor: pointer;
                    min-width: 100px;
                    color: var(--primary);
                ">
                    @foreach($tahunTersedia as $tahun)
                        <option value="{{ $tahun }}" {{ $tahun == $tahunAktif ? 'selected' : '' }}>
                            {{ $tahun }}
                        </option>
                    @endforeach
                </select>
            </form>
            
            <!-- Tombol Upload Excel -->
            <button type="button" onclick="openModal()" class="btn btn-primary">
                <i class="fas fa-upload"></i> Upload Excel
            </button>
            
            <!-- ✅ BARU: Tombol Duplikat ke Tahun Baru -->
            @if($apbdes->flatten()->count() > 0)
            <button type="button" onclick="openDuplikatModal()" class="btn" style="background: var(--gold, #c9a84c); color: white;">
                <i class="fas fa-copy"></i> Duplikat
            </button>
            @endif
            
            <!-- Tombol Hapus Semua (per tahun) -->
            @if($apbdes->flatten()->count() > 0)
            <form action="{{ route('admin.apbdes.clear') }}" method="POST" 
                  onsubmit="return confirm('⚠️ Yakin ingin menghapus SEMUA data APBDes {{ $tahunAktif }}? Data tahun lain TIDAK akan terpengaruh.')">
                @csrf
                <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
                <button type="submit" class="btn" style="background: var(--danger); color: white;">
                    <i class="fas fa-trash"></i> Hapus Semua
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); padding: 1rem; margin-bottom: 1.5rem; border-radius: 8px;">
        <p style="font-weight: 600; color: var(--success);">✅ {{ session('success') }}</p>
    </div>
    @endif

    @if(session('error'))
    <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger); padding: 1rem; margin-bottom: 1.5rem; border-radius: 8px;">
        <p style="font-weight: 600; color: var(--danger);">❌ {{ session('error') }}</p>
    </div>
    @endif

    <!-- Summary Cards -->
    <div class="stats-grid" style="margin-bottom: 1.5rem;">
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                <p>Total Pendapatan {{ $tahunAktif }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3>Rp {{ number_format($totalBelanja, 0, ',', '.') }}</h3>
                <p>Total Belanja {{ $tahunAktif }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <div class="stat-info">
                <h3>Rp {{ number_format($totalPembiayaan, 0, ',', '.') }}</h3>
                <p>Total Pembiayaan {{ $tahunAktif }}</p>
            </div>
        </div>
    </div>

    <!-- Data Tables by Category -->
    @forelse($apbdes as $kategori => $items)
    <div class="card" style="margin-bottom: 1.5rem;">
        <div class="card-header" style="background: 
            @if($kategori == 'Pendapatan') rgba(16, 185, 129, 0.1)
            @elseif($kategori == 'Belanja') rgba(15, 61, 46, 0.1)
            @else rgba(138, 43, 226, 0.1) @endif">
            <h3 class="card-title">
                @if($kategori == 'Pendapatan') 💰
                @elseif($kategori == 'Belanja') 💸
                @else 📊 @endif
                {{ $kategori }}
                <span style="font-size: 0.8rem; color: var(--text-muted); margin-left: 0.5rem;">
                    ({{ $items->count() }} item)
                </span>
            </h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 100px;">Kode</th>
                            <th>Uraian</th>
                            <th>Bidang</th>
                            <th style="text-align: right; width: 180px;">Jumlah (Rp)</th>
                            <th style="text-align: center; width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                        <tr style="
                            @if($item->tipe == 'total') background: rgba(245, 158, 11, 0.1); font-weight: bold;
                            @elseif($item->tipe == 'subtotal') background: rgba(59, 130, 246, 0.1); font-weight: 600;
                            @endif">
                            <td><strong>{{ $item->kode }}</strong></td>
                            <td>{{ $item->uraian }}</td>
                            <td style="font-size: 0.85rem; color: var(--text-muted);">{{ $item->bidang ?? '-' }}</td>
                            <td style="text-align: right; font-weight: 600;">
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </td>
                            <td style="text-align: center;">
                                <form action="{{ route('admin.apbdes.destroy', $item->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            style="background: none; border: none; color: var(--danger); cursor: pointer; font-size: 1rem;"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body" style="text-align: center; padding: 3rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">📊</div>
            <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--primary); margin-bottom: 0.5rem;">
                Belum Ada Data APBDes {{ $tahunAktif }}
            </h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                Klik tombol "Upload Excel" untuk mengimport data APBDes {{ $tahunAktif }},<br>
                atau duplikat dari tahun sebelumnya.
            </p>
            <div style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap;">
                <button type="button" onclick="openModal()" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload Excel Sekarang
                </button>
                
                @php
    $tahunSebelumnya = (int) $tahunAktif - 1;
    $adaTahunSebelumnya = in_array((string) $tahunSebelumnya, $tahunTersedia);
@endphp
                
                @if($adaTahunSebelumnya)
                <form action="{{ route('admin.apbdes.duplicate') }}" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="tahun_asal" value="{{ $tahunSebelumnya }}">
                    <input type="hidden" name="tahun_tujuan" value="{{ $tahunAktif }}">
                    <button type="submit" class="btn" style="background: var(--gold, #c9a84c); color: white;"
                            onclick="return confirm('Duplikat data APBDes {{ $tahunSebelumnya }} ke {{ $tahunAktif }}?')">
                        <i class="fas fa-copy"></i> Duplikat dari {{ $tahunSebelumnya }}
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @endforelse
</div>

<!-- ══════ IMPORT MODAL (HANYA 1) ══════ -->
<div id="importModal" 
     style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; max-width: 500px; width: 90%; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideDown 0.3s ease;">
        
        <!-- Modal Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border);">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--primary); margin: 0;">
                📥 Upload File Excel APBDes {{ $tahunAktif }}
            </h3>
            <button type="button" 
                    onclick="closeModal()" 
                    style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted); line-height: 1;">
                &times;
            </button>
        </div>
        
        <!-- Modal Body -->
        <form action="{{ route('admin.apbdes.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- ✅ TAMBAHKAN: Hidden input tahun -->
            <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
            
            <div style="padding: 1.5rem;">
                <!-- File Input -->
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--text);">
                        Pilih File Excel untuk Tahun {{ $tahunAktif }}
                    </label>
                    <input type="file" 
                           name="file" 
                           accept=".xlsx,.xls,.csv" 
                           style="width: 100%; padding: 0.625rem; border: 1px solid var(--border); border-radius: 8px; cursor: pointer;" 
                           required>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">
                        📌 Format: .xlsx, .xls, atau .csv &nbsp;|&nbsp; 📌 Maksimal: 10MB
                    </p>
                </div>

                <!-- Info Box -->
                <div style="background: rgba(59, 130, 246, 0.1); border-left: 4px solid #3b82f6; padding: 1rem; margin-bottom: 1.25rem; border-radius: 8px;">
                    <p style="font-size: 0.85rem; color: var(--text); margin: 0; line-height: 1.6;">
                        <strong>ℹ️ Informasi:</strong><br>
                        • Data tahun <strong>{{ $tahunAktif }}</strong> akan <strong>dihapus</strong> dan diganti data baru<br>
                        • Data tahun lain <strong>TIDAK terpengaruh</strong><br>
                        • Format kolom: Kode, Uraian, Jumlah (Rp), Keterangan<br>
                        • Data dimulai dari baris ke-10 di Excel
                    </p>
                </div>

                <!-- Warning Box -->
                <div style="background: rgba(245, 158, 11, 0.1); border-left: 4px solid #f59e0b; padding: 1rem; margin-bottom: 1.25rem; border-radius: 8px;">
                    <p style="font-size: 0.85rem; color: var(--text); margin: 0;">
                        ⚠️ <strong>Perhatian:</strong> Pastikan file Excel sesuai format APBDes Desa Pattirolokka!
                    </p>
                </div>

                <!-- Modal Footer -->
                <div style="display: flex; justify-content: flex-end; gap: 0.75rem; padding-top: 0.5rem; border-top: 1px solid var(--border);">
                    <button type="button" 
                            onclick="closeModal()"
                            class="btn" 
                            style="background: var(--border); color: var(--text);">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload & Import
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ══════ ✅ BARU: MODAL DUPLIKAT KE TAHUN BARU ══════ -->
<div id="duplikatModal" 
     style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; max-width: 500px; width: 90%; border-radius: 12px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideDown 0.3s ease;">
        
        <!-- Modal Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border);">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--primary); margin: 0;">
                📋 Duplikat APBDes ke Tahun Baru
            </h3>
            <button type="button" 
                    onclick="closeDuplikatModal()" 
                    style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted); line-height: 1;">
                &times;
            </button>
        </div>
        
        <!-- Modal Body -->
        <form action="{{ route('admin.apbdes.duplicate') }}" method="POST">
            @csrf
            <div style="padding: 1.5rem;">
                <input type="hidden" name="tahun_asal" value="{{ $tahunAktif }}">
                
                <!-- Info Sumber -->
                <div style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success); padding: 1rem; margin-bottom: 1.25rem; border-radius: 8px;">
                    <p style="font-size: 0.85rem; color: var(--text); margin: 0; line-height: 1.6;">
                        <strong>📁 Sumber Data:</strong><br>
                        Tahun <strong>{{ $tahunAktif }}</strong> ({{ $apbdes->flatten()->count() }} item data)
                    </p>
                </div>

                <!-- Pilih Tahun Tujuan -->
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--text);">
                        🎯 Duplikat ke Tahun
                    </label>
                    <select name="tahun_tujuan" required style="
                        width: 100%; 
                        padding: 0.75rem; 
                        border: 1.5px solid var(--border); 
                        border-radius: 8px; 
                        font-size: 0.95rem;
                        background: white;
                        cursor: pointer;
                    ">
                        @for($t = (int) $tahunAktif + 1; $t <= (int) $tahunAktif + 5; $t++)
                            <option value="{{ $t }}">Tahun {{ $t }}</option>
                        @endfor
                    </select>
                </div>

                <!-- Warning Box -->
                <div style="background: rgba(245, 158, 11, 0.1); border-left: 4px solid #f59e0b; padding: 1rem; margin-bottom: 1.25rem; border-radius: 8px;">
                    <p style="font-size: 0.85rem; color: var(--text); margin: 0; line-height: 1.6;">
                        ⚠️ <strong>Perhatian:</strong><br>
                        • Tahun tujuan <strong>tidak boleh</strong> sudah memiliki data<br>
                        • Jika tahun tujuan sudah ada data, hapus dulu atau pilih tahun lain<br>
                        • Semua data akan disalin persis seperti tahun {{ $tahunAktif }}
                    </p>
                </div>

                <!-- Modal Footer -->
                <div style="display: flex; justify-content: flex-end; gap: 0.75rem; padding-top: 0.5rem; border-top: 1px solid var(--border);">
                    <button type="button" 
                            onclick="closeDuplikatModal()"
                            class="btn" 
                            style="background: var(--border); color: var(--text);">
                        Batal
                    </button>
                    <button type="submit" class="btn" style="background: var(--gold, #c9a84c); color: white;">
                        <i class="fas fa-copy"></i> Duplikat Sekarang
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Animasi Modal -->
<style>
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection

@push('scripts')
<script>
    // Fungsi untuk membuka modal import
    function openModal() {
        document.getElementById('importModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    // Fungsi untuk menutup modal import
    function closeModal() {
        document.getElementById('importModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // ✅ BARU: Fungsi untuk membuka modal duplikat
    function openDuplikatModal() {
        document.getElementById('duplikatModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    // ✅ BARU: Fungsi untuk menutup modal duplikat
    function closeDuplikatModal() {
        document.getElementById('duplikatModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Tutup modal import saat klik di luar area
    document.getElementById('importModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    // ✅ BARU: Tutup modal duplikat saat klik di luar area
    document.getElementById('duplikatModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDuplikatModal();
        }
    });

    // Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
            closeDuplikatModal();
        }
    });

    // Auto-hide alert setelah 5 detik
    setTimeout(function() {
        const alerts = document.querySelectorAll('[style*="border-left: 4px solid"]');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>
@endpush