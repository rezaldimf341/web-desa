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

    public function startRow(): int
    {
        return 10; // Data dimulai dari baris ke-10
    }

    public function model(array $row)
    {
        // Skip baris kosong
        if (!isset($row[0]) || empty(trim($row[0] ?? ''))) {
            return null;
        }

        $kode = trim($row[0] ?? '');
        $uraian = trim($row[1] ?? '');
        $jumlah = $this->parseNumber($row[2] ?? 0);
        $keterangan = trim($row[3] ?? '');

        // Skip baris header kategori (4, 5, 6 tanpa titik)
        if (in_array($kode, ['4', '5', '6'])) {
            return null;
        }

        // Skip jika uraian kosong
        if (empty($uraian)) {
            return null;
        }

        $kategori = $this->determineKategori($kode);
        $bidang = $this->determineBidang($kode);
        $tipe = $this->determineTipe($kode);

        // Debug: Tampilkan data yang akan di-import
        // echo "Kode: $kode, Uraian: $uraian, Jumlah: $jumlah, Kategori: $kategori\n";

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

    protected function parseNumber($value)
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        if (is_string($value)) {
            // Format Indonesia: 1.000.000,00
            $value = str_replace('.', '', $value); // Hapus titik ribuan
            $value = str_replace(',', '.', $value); // Ganti koma dengan titik
            return (float) $value;
        }

        return 0;
    }

    protected function determineKategori($kode)
    {
        if (empty($kode)) return 'Lainnya';

        // Pendapatan (kode 4.x)
        if (strpos($kode, '4.') === 0 || $kode === '4') return 'Pendapatan';
        
        // Belanja (kode 5.x)
        if (strpos($kode, '5.') === 0 || $kode === '5') return 'Belanja';
        
        // Pembiayaan (kode 6.x)
        if (strpos($kode, '6.') === 0 || $kode === '6') return 'Pembiayaan';

        return 'Lainnya';
    }

    protected function determineBidang($kode)
    {
        if (empty($kode)) return null;

        // Pendapatan
        if (strpos($kode, '4.1') === 0) return 'Dana Desa (DD)';
        if (strpos($kode, '4.2') === 0) return 'Bagi Hasil Pajak & Retribusi Daerah';
        if (strpos($kode, '4.3') === 0) return 'Pendapatan Asli Desa (PADes)';

        // Belanja - Bidang
        if (strpos($kode, '5.1') === 0) return 'Penyelenggaraan Pemerintahan Desa';
        if (strpos($kode, '5.2') === 0) return 'Pelaksanaan Pembangunan Desa';
        if (strpos($kode, '5.3') === 0) return 'Pembinaan Masyarakat';
        if (strpos($kode, '5.4') === 0) return 'Pemberdayaan Masyarakat';
        if (strpos($kode, '5.5') === 0) return 'Penanggulangan Bencana, Darurat & Mendesak';

        // Pembiayaan
        if (strpos($kode, '6.1') === 0) return 'SILPA';

        return null;
    }

    protected function determineTipe($kode)
    {
        if (empty($kode)) return 'detail';

        // Total utama
        if (in_array($kode, ['4', '5', '6'])) {
            return 'total';
        }

        // Subtotal bidang (5.1, 5.2, dst)
        if (preg_match('/^\d+\.\d+$/', $kode)) {
            return 'subtotal';
        }

        // Detail (5.1.1, 5.2.1, dst)
        return 'detail';
    }
}