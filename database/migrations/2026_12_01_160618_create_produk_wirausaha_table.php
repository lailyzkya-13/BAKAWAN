
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk_wirausaha', function (Blueprint $table) {
            $table->id();

            // Relasi dengan sekolah
            $table->foreignId('sekolah_id')
                ->constrained('sekolahs')
                ->cascadeOnDelete();

            // Informasi produk
            $table->string('nama_produk', 150);
            $table->string('kategori', 50);
            $table->text('deskripsi')->nullable();

            // Gambar produk dan bahan baku
            $table->string('gambar_produk')->nullable();
            $table->string('nama_bahan')->nullable();
            $table->string('gambar_bahan')->nullable();

            // Perhitungan kewirausahaan
            $table->unsignedBigInteger('modal')->default(0);
            $table->json('harga_jual');

            // Tahapan produksi
            $table->json('langkah_produksi')->nullable();

            // Status produk
            $table->boolean('aktif')->default(true);

            $table->timestamps();

            $table->index(['sekolah_id', 'aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_wirausaha');
    }
};
