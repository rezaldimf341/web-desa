<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::table('dana_desas', function (Blueprint $table) {
    $table->enum('jenis', ['masuk', 'keluar'])->after('judul');
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('dana_desas', function (Blueprint $table) {
    $table->enum('jenis', ['masuk', 'keluar'])->after('judul');
});


    }
};
