<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk_wirausaha', function (Blueprint $table) {
            $table->json('bahan_baku')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('produk_wirausaha', function (Blueprint $table) {
            $table->dropColumn('bahan_baku');
        });
    }
};
