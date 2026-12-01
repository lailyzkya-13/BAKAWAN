<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('sekolahs', 'nama_sekolah')) {
            Schema::table('sekolahs', function (Blueprint $table) {
                $table->string('nama_sekolah')->nullable();
            });
        }

        if (!Schema::hasColumn('sekolahs', 'kode_sekolah')) {
            Schema::table('sekolahs', function (Blueprint $table) {
                $table->string('kode_sekolah')->nullable()->unique();
            });
        }
    }

    public function down(): void
    {
        // Pertahankan kolom sekolah yang sudah ada.
    }
};