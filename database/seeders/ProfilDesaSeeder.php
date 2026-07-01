<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProfilDesa;

class ProfilDesaSeeder extends Seeder
{
    public function run(): void
    {
        ProfilDesa::create([
            'tentang_desa' => 'Desa Pattirolokka terletak di Kecamatan Keera, Kabupaten Wajo, Sulawesi Selatan. Desa ini merupakan wilayah yang kaya akan budaya dan potensi alam, dengan masyarakat yang guyub rukun dan bersemangat dalam membangun desa. Dengan komitmen terhadap transparansi dan pelayanan publik, Desa Pattirolokka terus berinovasi dalam mengelola potensi desa untuk kesejahteraan seluruh warga.',
            'visi' => 'Mewujudkan Desa Pattirolokka yang Maju, Mandiri, dan Sejahtera',
            'misi' => [
                'Meningkatkan kualitas pelayanan publik yang transparan dan akuntabel',
                'Mengembangkan potensi ekonomi lokal dan pemberdayaan masyarakat',
                'Membangun infrastruktur desa yang berkelanjutan dan ramah lingkungan',
                'Melestarikan budaya dan kearifan lokal sebagai identitas desa',
            ],
            'nilai_nilai' => [
                ['nama' => 'Gotong Royong', 'icon' => '🤝', 'deskripsi' => 'Kerja sama untuk kemajuan bersama'],
                ['nama' => 'Transparansi', 'icon' => '🔍', 'deskripsi' => 'Terbuka dalam setiap kebijakan'],
                ['nama' => 'Inovasi', 'icon' => '💡', 'deskripsi' => 'Kreatif dalam menyelesaikan masalah'],
                ['nama' => 'Berkelanjutan', 'icon' => '🌱', 'deskripsi' => 'Pembangunan untuk masa depan'],
            ],
        ]);
    }
}