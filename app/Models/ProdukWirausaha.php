<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukWirausaha extends Model
{
    protected $table = 'produk_wirausaha';

    protected $fillable = [
        'sekolah_id',
        'nama_produk',
        'kategori',
        'deskripsi',
        'gambar_produk',
        'nama_bahan',
        'gambar_bahan',
        'bahan_baku',
        'modal',
        'harga_jual',
        'langkah_produksi',
        'aktif',
    ];

    protected $casts = [
        'harga_jual' => 'array',
        'bahan_baku' => 'array',
        'langkah_produksi' => 'array',
        'aktif' => 'boolean',
    ];

    // Relasi dengan sekolah
    public function sekolah()
    {
        return $this->belongsTo(
            Sekolah::class,
            'sekolah_id'
        );
    }
}
