<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('realisasi', function (Blueprint $table) {
            $table->id();
            // Jika tabel 'anggaran' sudah ada, gunakan baris ini:
            // $table->foreignId('anggaran_id')->constrained('anggaran')->onDelete('cascade');
            
            // Jika tabel 'anggaran' belum ada atau ingin fleksibel, gunakan integer dulu:
            $table->unsignedBigInteger('anggaran_id')->nullable(); 
            
            $table->string('uraian');
            $table->decimal('jumlah', 15, 2); // Menyimpan jumlah uang
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realisasi');
    }
};