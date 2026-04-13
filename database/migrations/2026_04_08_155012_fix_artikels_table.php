<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('artikels', function (Blueprint $table) {

            // ❌ JANGAN TAMBAH judul (SUDAH ADA)

            // ✅ TAMBAHKAN hanya yang belum ada
            if (!Schema::hasColumn('artikels', 'isi')) {
                $table->text('isi')->nullable();
            }

            if (!Schema::hasColumn('artikels', 'foto')) {
                $table->string('foto')->nullable();
            }

            if (!Schema::hasColumn('artikels', 'keterangan_foto')) {
                $table->string('keterangan_foto')->nullable();
            }

            if (!Schema::hasColumn('artikels', 'status')) {
                $table->enum('status', ['draft', 'published'])->default('draft');
            }
        });
    }

    public function down(): void
    {
        Schema::table('artikels', function (Blueprint $table) {

            // ✅ DOWN = HAPUS kolom
            if (Schema::hasColumn('artikels', 'isi')) {
                $table->dropColumn('isi');
            }

            if (Schema::hasColumn('artikels', 'foto')) {
                $table->dropColumn('foto');
            }

            if (Schema::hasColumn('artikels', 'keterangan_foto')) {
                $table->dropColumn('keterangan_foto');
            }

            if (Schema::hasColumn('artikels', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};

