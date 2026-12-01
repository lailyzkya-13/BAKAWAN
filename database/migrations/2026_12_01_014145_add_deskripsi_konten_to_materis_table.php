<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan kolom deskripsi jika belum tersedia
        if (!Schema::hasColumn('materis', 'deskripsi')) {
            Schema::table('materis', function (Blueprint $table) {
                $table->text('deskripsi')->nullable();
            });
        }

        // Menambahkan kolom konten jika belum tersedia
        if (!Schema::hasColumn('materis', 'konten')) {
            Schema::table('materis', function (Blueprint $table) {
                $table->longText('konten')->nullable();
            });
        }

        // Menyalin isi materi lama jika tersedia
        if (Schema::hasColumn('materis', 'isi')) {
            DB::table('materis')
                ->whereNull('konten')
                ->whereNotNull('isi')
                ->update([
                    'konten' => DB::raw('isi')
                ]);
        }
    }

    public function down(): void
    {
        // Kolom dipertahankan untuk menghindari
        // penghapusan data materi secara tidak sengaja.
    }
};