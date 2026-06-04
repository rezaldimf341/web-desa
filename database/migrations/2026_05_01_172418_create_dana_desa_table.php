<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dana_desa', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->decimal('jumlah', 15, 2); // Format: 999.999.999.999,99
            $table->text('keterangan')->nullable();
            $table->year('tahun')->default(date('Y'));
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dana_desa');
    }
};