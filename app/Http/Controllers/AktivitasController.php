<?php

namespace App\Http\Controllers;

use App\Models\ObjekAktivitas;
use App\Models\HubunganEkosistem;
use App\Models\MisiPetualangan;
use App\Models\ProdukWirausaha;

class AktivitasController extends Controller
{
    /* ==========================================
       HALAMAN DAFTAR AKTIVITAS
    ========================================== */

    public function index()
    {
        return view('aktivitas');
    }


    /* ==========================================
       AKTIVITAS 1
       KLASIFIKASI BIOTIK DAN ABIOTIK
    ========================================== */

    public function aktivitasSatu()
    {
        $objekAktivitas = ObjekAktivitas::where('aktif', true)
            ->get()
            ->shuffle();

        return view(
            'aktivitas-satu',
            compact('objekAktivitas')
        );
    }


    /* ==========================================
       AKTIVITAS 2
       HUBUNGAN DALAM EKOSISTEM
    ========================================== */

    public function aktivitasDua()
    {
        $hubunganEkosistem = HubunganEkosistem::where('aktif', true)
            ->get();

        $pasanganKanan = $hubunganEkosistem
            ->map(function ($item) {

                return [
                    'id' => $item->id,
                    'nama' => $item->objek_kanan,
                    'gambar' => $item->gambar_kanan,
                ];

            })
            ->shuffle()
            ->values();

        return view(
            'aktivitas-dua',
            compact('hubunganEkosistem', 'pasanganKanan')
        );
    }


    /* ==========================================
       AKTIVITAS 3
       PETUALANGAN BANGAU 3D
    ========================================== */

    public function petualanganBangau()
    {
        $daftarMisi = MisiPetualangan::with([

            'items' => function ($query) {

                $query->where('aktif', true)
                    ->orderBy('urutan');

            },

            'items.pertanyaan'

        ])
            ->where('aktif', true)
            ->orderBy('urutan')
            ->get();

        return view(
            'game-3d-preview',
            compact('daftarMisi')
        );
    }


    /* ==========================================
       CADANGAN PETUALANGAN BANGAU 2D
    ========================================== */

    public function petualanganBangau2D()
    {
        $daftarMisi = MisiPetualangan::with('items.pertanyaan')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->get();

        return view(
            'petualangan-bangau',
            compact('daftarMisi')
        );
    }


    /* ==========================================
       AKTIVITAS 4
       WIRAUSAHA LAHAN BASAH
    ========================================== */

    public function wirausahaLahanBasah()
    {
        $daftarProduk = ProdukWirausaha::query()
            ->where('aktif', true)
            ->whereNotNull('sekolah_id')
            ->latest()
            ->get();

        return view('aktivitas-empat', [
            'daftarProduk' => $daftarProduk,
        ]);
    }
}
