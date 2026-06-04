<?php

namespace App\Imports;

use App\Models\ApbDes;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ApbDesImport implements ToModel, WithStartRow
{
    protected $tahun;

    public function __construct($tahun = '2025')
    {
        $this->tahun = $tahun;
    }

    /**
     * Data pertama ada di BARIS 13 (baris **4** - **PENDAPATAN DESA**)
     * Baris 1-4: Judul
     * Baris 6-9: Tahun Anggaran
     * Baris 11-12: Kosong
     * Baris 13: Header kolom
     * Baris 14: Data pertama (**4**)
     */
    public function startRow(): int
    {
        return 2; // Mulai dari baris header
    }

    public function model(array $row)
    {
        // Ambil data dari 4 kolom
        $kodeRaw = $row[0] ?? '';
        $uraianRaw = $row[1] ?? '';
        $jumlahRaw = $row[2] ?? 0;
        $keteranganRaw = $row[3] ?? '';

        // Bersihkan tanda ** dan spasi
        $kode = trim(str_replace(['**', '*'], '', (string) $kodeRaw));
        $uraian = trim(str_replace(['**', '*'], '', (string) $uraianRaw));
        $keterangan = trim(str_replace(['**', '*'], '', (string) $keteranganRaw));
        $jumlah = $this->parseNumber($jumlahRaw);

        // Skip baris kosong
        if (empty($kode) && empty($uraian)) {
            return null;
        }

        // Skip baris header kolom (Kode, Uraian, Jumlah, Keterangan)
        if (strtolower($kode) === 'kode' || strtolower($uraian) === 'uraian') {
            return null;
        }

        // Skip baris tanda tangan
        $skipUraian = ['mengetahui,', 'mengetahui', 'sekretaris desa', 'kepala desa', '(............................)'];
        if (in_array(strtolower($uraian), $skipUraian)) {
            return null;
        }

        $kategori = $this->determineKategori($kode);
        $bidang = $this->determineBidang($kode, $uraian);
        $tipe = $this->determineTipe($kode);

        return new ApbDes([
            'tahun' => $this->tahun,
            'kode' => $kode,
            'kategori' => $kategori,
            'bidang' => $bidang,
            'uraian' => $uraian,
            'jumlah' => $jumlah,
            'keterangan' => $keterangan,
            'tipe' => $tipe,
        ]);
    }

    /**
     * Parse angka dari format Indonesia: 890.549.900,00 → 890549900.00
     */
    protected function parseNumber($value)
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        if (is_string($value)) {
            // Hapus tanda **
            $value = str_replace(['**', '*'], '', $value);
            $value = trim($value);
            
            if (empty($value)) return 0;
            
            // Format Indonesia: 890.549.900,00
            $value = str_replace('.', '', $value); // Hapus titik ribuan
            $value = str_replace(',', '.', $value); // Ganti koma dengan titik desimal
            
            return (float) $value;
        }

        return 0;
    }

    /**
     * Tentukan kategori berdasarkan kode
     */
    protected function determineKategori($kode)
    {
        if (empty($kode)) return 'Lainnya';

        // Pendapatan (kode 4)
        if ($kode === '4' || strpos($kode, '4.') === 0) return 'Pendapatan';
        
        // Belanja (kode 5)
        if ($kode === '5' || strpos($kode, '5.') === 0) return 'Belanja';
        
        // Pembiayaan (kode 6)
        if ($kode === '6' || strpos($kode, '6.') === 0) return 'Pembiayaan';

        return 'Lainnya';
    }

    /**
     * Tentukan bidang berdasarkan kode
     */
    protected function determineBidang($kode, $uraian)
    {
        if (empty($kode)) return null;

        // Pendapatan
        if ($kode === '4') return 'Total Pendapatan';
        if ($kode === '4.1') return 'Dana Desa (DD)';
        if ($kode === '4.2') return 'Bagi Hasil Pajak & Retribusi Daerah';
        if ($kode === '4.3') return 'Pendapatan Asli Desa (PADes)';

        // Belanja
        if ($kode === '5') return 'Total Belanja';
        if ($kode === '5.1') return 'Penyelenggaraan Pemerintahan Desa';
        if ($kode === '5.2') return 'Pelaksanaan Pembangunan Desa';
        if ($kode === '5.3') return 'Pembinaan Masyarakat';
        if ($kode === '5.4') return 'Pemberdayaan Masyarakat';
        if ($kode === '5.5') return 'Penanggulangan Bencana, Darurat & Mendesak';

        // Pembiayaan
        if ($kode === '6') return 'Total Pembiayaan';
        if ($kode === '6.1') return 'SILPA';

        return null;
    }

    /**
     * Tentukan tipe baris
     */
    protected function determineTipe($kode)
    {
        if (empty($kode)) return 'detail';

        // Total utama (4, 5, 6)
        if (in_array($kode, ['4', '5', '6'])) {
            return 'total';
        }

        // Subtotal bidang (4.1, 4.2, 4.3, 5.1, 5.2, 5.3, 5.4, 5.5, 6.1)
        if (preg_match('/^[456]\.\d+$/', $kode)) {
            return 'subtotal';
        }

        // Detail (5.1.1, 5.2.1, dst)
        return 'detail';
    }
}