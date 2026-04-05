<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dana_desas', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->decimal('jumlah', 15, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->enum('kategori', ['pemasukan', 'pengeluaran'])->default('pemasukan');
            $table->year('tahun')->default(date('Y'));
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dana_desas');
    }
};