<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('apbdes', function (Blueprint $table) {
            $table->string('tipe')->default('detail')->after('keterangan');
        });
    }

    public function down(): void
    {
        Schema::table('apbdes', function (Blueprint $table) {
            $table->dropColumn('tipe');
        });
    }
};