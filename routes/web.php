
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\DashboardGuruController;
use App\Http\Controllers\KelolaObjekAktivitasController;
use App\Http\Controllers\KelolaKuisController;
use App\Http\Controllers\KelolaMateriGuruController;
use App\Http\Controllers\HasilEvaluasiController;
use App\Http\Controllers\ProfilGuruController;
use App\Http\Controllers\AuthGuruController;
use App\Http\Controllers\KelolaAktivitasController;
use App\Http\Controllers\KelolaHubunganEkosistemController;
use App\Http\Controllers\KelolaPetualanganBangauController;
use App\Http\Controllers\FoodDropController;
use App\Http\Controllers\ProdukWirausahaController;

use App\Models\Materi;
use App\Models\Siswa;
use App\Models\HasilKuis;
use App\Models\SoalKuis;


/* =====================================================
   1. HALAMAN UTAMA
===================================================== */

Route::get('/', function () {
    return redirect()->route('beranda');
});


/* =====================================================
   2. HALAMAN SISWA
===================================================== */

// BERANDA SISWA

Route::get('/beranda', function () {

    $materiBiotik = Materi::where(
        'judul',
        'Komponen Biotik dan Abiotik'
    )->first();

    $materiEkosistem = \App\Models\Materi::find(2);

    return view('beranda', compact(
        'materiBiotik',
        'materiEkosistem'
    ));

})->name('beranda');


/* =====================================================
   3. MATERI SISWA
===================================================== */

// Daftar Materi

Route::get('/materi-siswa', function () {

    $materi = Materi::orderByRaw("
        CASE
            WHEN judul = 'Komponen Biotik dan Abiotik' THEN 1
            WHEN judul = 'Hubungan dalam Ekosistem' THEN 2
            ELSE 3
        END
    ")->orderBy('id', 'asc')->get();

    return view('materi', compact('materi'));

})->name('materi.siswa');


// Detail Materi

Route::get('/materi-siswa/{materi}', function (Materi $materi) {

    $materi->load('subbab');

    $semuaSubbab = $materi->subbab;

    $idSubbab = request()->query('subbab');

    $subbabAktif = $semuaSubbab->first();

    if ($idSubbab !== null) {

        $subbabAktif = $semuaSubbab->first(
            function ($item) use ($idSubbab) {
                return (string) $item->id === (string) $idSubbab;
            }
        );

        if (!$subbabAktif) {
            abort(404);
        }
    }

    $posisi = $subbabAktif
        ? $semuaSubbab->search(
            function ($item) use ($subbabAktif) {
                return $item->id === $subbabAktif->id;
            }
        )
        : false;

    $sebelumnya = $posisi !== false && $posisi > 0
        ? $semuaSubbab->get($posisi - 1)
        : null;

    $selanjutnya = $posisi !== false
        ? $semuaSubbab->get($posisi + 1)
        : null;

    return view('materi-biotik', compact(
        'materi',
        'semuaSubbab',
        'subbabAktif',
        'sebelumnya',
        'selanjutnya'
    ));

})->name('materi.siswa.show');


// Materi Biotik dari Database

Route::get('/materi/biotik-abiotik', function () {

    $materi = Materi::where(
        'judul',
        'Komponen Biotik dan Abiotik'
    )->firstOrFail();

    return redirect()->route(
        'materi.siswa.show',
        $materi
    );

})->name('materi.biotik');


/* =====================================================
   4. AKTIVITAS SISWA
===================================================== */

// Daftar Aktivitas

Route::get('/aktivitas', [
    AktivitasController::class,
    'index'
])->name('aktivitas');


// AKTIVITAS 1 - KLASIFIKASI BIOTIK DAN ABIOTIK

Route::get('/aktivitas/klasifikasi-biotik-abiotik', [
    AktivitasController::class,
    'aktivitasSatu'
])->name('aktivitas.satu');


// AKTIVITAS 2 - HUBUNGAN DALAM EKOSISTEM

Route::get('/aktivitas/hubungan-dalam-ekosistem', [
    AktivitasController::class,
    'aktivitasDua'
])->name('aktivitas.dua');


/* ==========================================
   AKTIVITAS 3 - MISI SATWA BANUA
   GAME FOOD DROP TERBARU
========================================== */

Route::get('/aktivitas/misi-satwa-banua', [
    FoodDropController::class,
    'index'
])->name('aktivitas.bangau');


// Mengalihkan URL lama ke URL terbaru

Route::redirect(
    '/aktivitas/petualangan-bangau',
    '/aktivitas/misi-satwa-banua'
);


// Cadangan Game Petualangan Bangau 2D

Route::get('/aktivitas/petualangan-bangau-2d', [
    AktivitasController::class,
    'petualanganBangau2D'
])->name('aktivitas.bangau.2d');


// Cadangan Game Petualangan Bangau 3D

Route::get('/aktivitas/petualangan-bangau-3d', [
    AktivitasController::class,
    'petualanganBangau'
])->name('aktivitas.bangau.3d');


// AKTIVITAS 4 - WIRAUSAHA LAHAN BASAH

Route::get('/aktivitas/wirausaha-lahan-basah', [
    AktivitasController::class,
    'wirausahaLahanBasah'
])->name('aktivitas.empat');


// Aktivitas Mencocokkan

Route::get('/aktivitas/mencocokkan', function () {

    return view('aktivitas.mencocokkan');

})->name('aktivitas.mencocokkan');


/* =====================================================
   5. EVALUASI SISWA
===================================================== */

// Halaman Identitas Siswa

Route::get('/evaluasi', function () {

    return view('evaluasi');

})->name('evaluasi');


// Memulai Evaluasi

Route::post('/evaluasi/mulai', function (Request $request) {

    $data = $request->validate([
        'nama_lengkap' => 'required|string|max:100',
        'kelas' => 'required|string|max:30',
        'kode_token' => 'required|string|max:30',
    ]);

    $kodeToken = strtoupper(trim($data['kode_token']));

    $token = \App\Models\EvaluasiToken::where(
        'kode',
        $kodeToken
    )
        ->where('aktif', true)
        ->first();

    if (!$token) {

        return back()
            ->withErrors([
                'kode_token' => 'Token salah atau sudah tidak aktif.'
            ])
            ->withInput();
    }

    $siswa = Siswa::firstOrCreate([
        'nama_lengkap' => $data['nama_lengkap'],
        'kelas' => $data['kelas'],
    ]);

    session([
        'evaluasi_siswa_id' => $siswa->id,
        'evaluasi_nama' => $siswa->nama_lengkap,
        'evaluasi_kelas' => $siswa->kelas,
        'evaluasi_token_id' => $token->id,
    ]);

    return redirect()->route('evaluasi.petunjuk');

})->name('evaluasi.mulai');


// Menyimpan Hasil Evaluasi

Route::post('/evaluasi/simpan', function (Request $request) {

    $siswaId = session('evaluasi_siswa_id');

    if (!$siswaId || !Siswa::whereKey($siswaId)->exists()) {

        return response()->json([
            'message' => 'Identitas siswa tidak ditemukan.'
        ], 401);
    }

    $idsSoal = session('evaluasi_daftar_soal_ids', []);

    if (empty($idsSoal)) {

        return response()->json([
            'message' => 'Daftar soal evaluasi tidak ditemukan.'
        ], 422);
    }

    $jumlahSoal = count($idsSoal);

    $data = $request->validate([

        'jawaban' => [
            'required',
            'array',
            'size:' . $jumlahSoal
        ],

        'jawaban.*.id' => [
            'required',
            'integer',
            'distinct',
            Rule::in($idsSoal)
        ],

        'jawaban.*.pilihan' => [
            'nullable',
            'string',
            'max:255'
        ],

    ]);

    $idDikirim = array_map(
        'intval',
        array_column($data['jawaban'], 'id')
    );

    $idSeharusnya = array_map('intval', $idsSoal);

    sort($idDikirim);
    sort($idSeharusnya);

    if ($idDikirim !== $idSeharusnya) {

        return response()->json([
            'message' => 'Daftar jawaban tidak sesuai.'
        ], 422);
    }

    $daftarSoal = SoalKuis::whereIn('id', $idsSoal)
        ->get()
        ->keyBy('id');

    if ($daftarSoal->count() !== $jumlahSoal) {

        return response()->json([
            'message' => 'Ada soal yang sudah tidak tersedia.'
        ], 422);
    }

    $jumlahBenar = 0;

    foreach ($data['jawaban'] as $jawaban) {

        $soal = $daftarSoal->get(
            (int) $jawaban['id']
        );

        $kolomJawabanBenar = 'pilihan_' .
            strtolower($soal->jawaban_benar);

        if (
            !in_array($kolomJawabanBenar, [
                'pilihan_a',
                'pilihan_b',
                'pilihan_c',
                'pilihan_d'
            ], true)
        ) {
            continue;
        }

        $jawabanBenar = $soal->{$kolomJawabanBenar};

        $jawabanSiswa = $jawaban['pilihan'] ?? null;

        if (
            $jawabanSiswa !== null &&
            $jawabanSiswa === $jawabanBenar
        ) {
            $jumlahBenar++;
        }
    }

    $nilai = round(
        ($jumlahBenar / $jumlahSoal) * 100
    );

    $hasil = HasilKuis::create([

        'siswa_id' => $siswaId,
        'jumlah_benar' => $jumlahBenar,
        'jumlah_soal' => $jumlahSoal,
        'nilai' => $nilai

    ]);

    session([
        'evaluasi_hasil_id' => $hasil->id
    ]);

    return response()->json([

        'nilai' => $hasil->nilai,
        'jumlahBenar' => $hasil->jumlah_benar,
        'jumlahSoal' => $hasil->jumlah_soal

    ]);

})->name('evaluasi.simpan');


// Petunjuk Evaluasi

Route::get('/evaluasi/petunjuk', function () {

    if (
        !session()->has('evaluasi_nama') ||
        !session()->has('evaluasi_kelas')
    ) {
        return redirect()->route('evaluasi');
    }

    return view('evaluasi-petunjuk');

})->name('evaluasi.petunjuk');


// Soal Evaluasi

Route::get('/evaluasi/soal', function () {

    $daftarSoal = \App\Models\SoalKuis::orderBy('id', 'asc')
        ->get();

    if ($daftarSoal->isEmpty()) {

        return redirect()
            ->route('evaluasi')
            ->with('error', 'Belum ada soal evaluasi.');
    }

    session([
        'evaluasi_daftar_soal_ids' => $daftarSoal->pluck('id')->all()
    ]);

    return view('evaluasi-soal', compact('daftarSoal'));

})->name('evaluasi.soal');


// Hasil Evaluasi Siswa

Route::get('/evaluasi/hasil', function () {

    if (
        !session()->has('evaluasi_nama') ||
        !session()->has('evaluasi_kelas')
    ) {
        return redirect()->route('evaluasi');
    }

    return view('evaluasi-hasil');

})->name('evaluasi.hasil');


// Pembahasan Evaluasi Siswa

Route::get('/evaluasi/pembahasan', function () {

    if (
        !session()->has('evaluasi_nama') ||
        !session()->has('evaluasi_kelas')
    ) {
        return redirect()->route('evaluasi');
    }

    return view('evaluasi-pembahasan');

})->name('evaluasi.pembahasan');


/* =====================================================
   6. TENTANG BAKAWAN
===================================================== */

Route::get('/tentang', function () {

    return view('tentang');

})->name('tentang');


/* =====================================================
   7. HALAMAN GURU
===================================================== */

// LOGIN GURU

Route::get('/login-guru', [
    AuthGuruController::class,
    'showLogin'
])->name('login.guru');


// Memproses Login Guru

Route::post('/login-guru', [
    AuthGuruController::class,
    'login'
])->name('login.guru.proses');


// Alias Login Laravel

Route::get('/login', function () {

    return redirect()->route('login.guru');

})->name('login');


// Logout Guru

Route::post('/logout-guru', [
    AuthGuruController::class,
    'logout'
])->middleware('auth')->name('logout.guru');


// Dashboard Guru

Route::get('/dashboard', [
    DashboardGuruController::class,
    'index'
])->middleware('auth')->name('dashboard');


/* =====================================================
   8. CRUD MATERI GURU
===================================================== */

// Daftar Materi

Route::get('/materi', [
    KelolaMateriGuruController::class,
    'index'
])->name('materi');


// Tambah Materi

Route::get('/materi/tambah', [
    KelolaMateriGuruController::class,
    'create'
])->name('materi.create');


// Simpan Materi

Route::post('/materi', [
    KelolaMateriGuruController::class,
    'store'
])->name('materi.store');


// Detail Materi

Route::get('/materi/detail/{materi}', [
    KelolaMateriGuruController::class,
    'show'
])->name('materi.show');


// Edit Materi

Route::get('/materi/{materi}/edit', [
    KelolaMateriGuruController::class,
    'edit'
])->name('materi.edit');


// Update Materi

Route::put('/materi/{materi}', [
    KelolaMateriGuruController::class,
    'update'
])->name('materi.update');


// Hapus Materi

Route::delete('/materi/{materi}', [
    KelolaMateriGuruController::class,
    'destroy'
])->name('materi.destroy');


/* =====================================================
   9. CRUD SOAL KUIS GURU
===================================================== */

// Daftar Soal

Route::get('/soal-kuis', [
    KelolaKuisController::class,
    'index'
])->name('soal.kuis');


// Tambah Soal

Route::post('/soal-kuis', [
    KelolaKuisController::class,
    'store'
])->name('soal.kuis.store');


// Update Soal

Route::put('/soal-kuis/{soalKuis}', [
    KelolaKuisController::class,
    'update'
])->name('soal.kuis.update');


// Hapus Soal

Route::delete('/soal-kuis/{soalKuis}', [
    KelolaKuisController::class,
    'destroy'
])->name('soal.kuis.destroy');


/* =====================================================
   10. HASIL EVALUASI GURU
===================================================== */

// Menampilkan Hasil Evaluasi

Route::get('/hasil-evaluasi', [
    HasilEvaluasiController::class,
    'index'
])->name('hasil-evaluasi');


// Halaman Pengelolaan Evaluasi

Route::get('/hasil-evaluasi/kelola', [
    HasilEvaluasiController::class,
    'index'
])->name('hasil.evaluasi');


// Export PDF

Route::get('/hasil-evaluasi/export/pdf', [
    HasilEvaluasiController::class,
    'exportPdf'
])->name('hasil.evaluasi.pdf');


// Export Excel

Route::get('/hasil-evaluasi/export/excel', [
    HasilEvaluasiController::class,
    'exportExcel'
])->name('hasil.evaluasi.excel');


/* =====================================================
   11. PROFIL GURU
===================================================== */

// Menampilkan Profil

Route::get('/profil', [
    ProfilGuruController::class,
    'index'
])->name('profil');


// Menyimpan Profil

Route::post('/profil', [
    ProfilGuruController::class,
    'store'
])->name('profil.store');


// Mengubah Profil

Route::put('/profil', [
    ProfilGuruController::class,
    'update'
])->name('profil.update');


// Menghapus Profil

Route::delete('/profil', [
    ProfilGuruController::class,
    'destroy'
])->name('profil.destroy');


/* =====================================================
   12. TOKEN EVALUASI GURU
===================================================== */

Route::post('/guru/token/buat', function () {

    $guru = \Illuminate\Support\Facades\Auth::user();

    $sekolahId = $guru->guruProfile?->sekolah_id;

    if (!$sekolahId) {

        return back()->with(
            'error',
            'Akun guru belum terhubung dengan sekolah.'
        );
    }

    do {

        $kode = 'BK-' . strtoupper(
            \Illuminate\Support\Str::random(3)
        );

    } while (
        \App\Models\EvaluasiToken::where('kode', $kode)->exists()
    );

    \App\Models\EvaluasiToken::create([
        'sekolah_id' => $sekolahId,
        'user_id' => $guru->id,
        'kode' => $kode,
        'aktif' => true,
    ]);

    return back()->with('token_baru', $kode);

})->middleware('auth')->name('guru.token.buat');


/* =====================================================
   13. CRUD AKTIVITAS 1 - GURU
   KLASIFIKASI BIOTIK DAN ABIOTIK
===================================================== */

Route::middleware('auth')->group(function () {

    // READ

    Route::get(
        '/guru/aktivitas/klasifikasi',
        [KelolaObjekAktivitasController::class, 'index']
    )->name('guru.aktivitas.index');


    // CREATE

    Route::post(
        '/guru/aktivitas/klasifikasi',
        [KelolaObjekAktivitasController::class, 'store']
    )->name('guru.aktivitas.store');


    // UPDATE

    Route::put(
        '/guru/aktivitas/klasifikasi/{objekAktivitas}',
        [KelolaObjekAktivitasController::class, 'update']
    )->name('guru.aktivitas.update');


    // DELETE

    Route::delete(
        '/guru/aktivitas/klasifikasi/{objekAktivitas}',
        [KelolaObjekAktivitasController::class, 'destroy']
    )->name('guru.aktivitas.destroy');


    // Halaman Daftar Aktivitas Guru

    Route::get('/guru/aktivitas', function () {

        return view('kelola-aktivitas');

    })->name('guru.aktivitas.beranda');

});


/* =====================================================
   14. CRUD AKTIVITAS PEMBELAJARAN GURU
===================================================== */

Route::middleware('auth')->group(function () {

    // READ

    Route::get(
        '/guru/kelola-aktivitas',
        [KelolaAktivitasController::class, 'index']
    )->name('guru.kelola-aktivitas.index');


    // Menambah Aktivitas

    Route::post(
        '/guru/kelola-aktivitas',
        [KelolaAktivitasController::class, 'store']
    )->name('guru.kelola-aktivitas.store');


    // Mengedit Aktivitas

    Route::put(
        '/guru/kelola-aktivitas/{id}',
        [KelolaAktivitasController::class, 'update']
    )->name('guru.kelola-aktivitas.update');


    // Menghapus Aktivitas

    Route::delete(
        '/guru/kelola-aktivitas/{id}',
        [KelolaAktivitasController::class, 'destroy']
    )->name('guru.kelola-aktivitas.destroy');

});


/* =====================================================
   15. CRUD AKTIVITAS 2 - GURU
   HUBUNGAN DALAM EKOSISTEM
===================================================== */

Route::middleware('auth')->group(function () {

    // READ

    Route::get(
        '/guru/aktivitas/hubungan',
        [KelolaHubunganEkosistemController::class, 'index']
    )->name('guru.aktivitas.dua.index');


    // CREATE

    Route::post(
        '/guru/aktivitas/hubungan',
        [KelolaHubunganEkosistemController::class, 'store']
    )->name('guru.aktivitas.dua.store');


    // UPDATE

    Route::put(
        '/guru/aktivitas/hubungan/{hubunganEkosistem}',
        [KelolaHubunganEkosistemController::class, 'update']
    )->name('guru.aktivitas.dua.update');


    // DELETE

    Route::delete(
        '/guru/aktivitas/hubungan/{hubunganEkosistem}',
        [KelolaHubunganEkosistemController::class, 'destroy']
    )->name('guru.aktivitas.dua.destroy');

});


/* =====================================================
   16. CRUD AKTIVITAS 3 - GURU
   PETUALANGAN SI BANGAU
   ROUTE PENGELOLAAN GAME LAMA
===================================================== */

Route::middleware('auth')
    ->prefix('guru/aktivitas/petualangan-bangau')
    ->name('guru.aktivitas.tiga.')
    ->group(function () {

        // READ

        Route::get(
            '/',
            [KelolaPetualanganBangauController::class, 'index']
        )->name('index');


        // CREATE MISI

        Route::post(
            '/misi',
            [KelolaPetualanganBangauController::class, 'storeMisi']
        )->name('misi.store');


        // UPDATE MISI

        Route::put(
            '/misi/{misi}',
            [KelolaPetualanganBangauController::class, 'updateMisi']
        )->name('misi.update');


        // DELETE MISI

        Route::delete(
            '/misi/{misi}',
            [KelolaPetualanganBangauController::class, 'destroyMisi']
        )->name('misi.destroy');


        // CREATE ITEM

        Route::post(
            '/misi/{misi}/item',
            [KelolaPetualanganBangauController::class, 'storeItem']
        )->name('item.store');


        // UPDATE ITEM

        Route::put(
            '/item/{item}',
            [KelolaPetualanganBangauController::class, 'updateItem']
        )->name('item.update');


        // DELETE ITEM

        Route::delete(
            '/item/{item}',
            [KelolaPetualanganBangauController::class, 'destroyItem']
        )->name('item.destroy');

    });


/* =====================================================
   17. CRUD AKTIVITAS 4 - GURU
   WIRAUSAHA LAHAN BASAH
===================================================== */

Route::middleware('auth')
    ->prefix('guru/aktivitas/wirausaha')
    ->name('guru.aktivitas.empat.')
    ->group(function () {

        // READ - Menampilkan Daftar Produk

        Route::get(
            '/',
            [ProdukWirausahaController::class, 'index']
        )->name('index');


        // CREATE - Menambahkan Produk

        Route::post(
            '/',
            [ProdukWirausahaController::class, 'store']
        )->name('store');


        // UPDATE - Mengedit Produk

        Route::put(
            '/{id}',
            [ProdukWirausahaController::class, 'update']
        )->name('update');


        // DELETE - Menghapus Produk

        Route::delete(
            '/{id}',
            [ProdukWirausahaController::class, 'destroy']
        )->name('destroy');

    });


/* =====================================================
   18. UJI COBA AKTIVITAS 4
===================================================== */

Route::redirect(
    '/uji-aktivitas-empat',
    '/aktivitas/wirausaha-lahan-basah'
)->name('uji.aktivitas.empat');


/* =====================================================
   19. PREVIEW GAME PETUALANGAN BANGAU 3D
===================================================== */

Route::get('/game-3d-preview', [
    AktivitasController::class,
    'petualanganBangau'
])->name('game.3d.preview');


/* =====================================================
   20. MISI SATWA BANUA
   AKUN PEMAIN DAN TOP UP KOIN
===================================================== */

Route::prefix('misi-satwa-banua/api')
    ->name('food-drop.')
    ->group(function () {

        // Registrasi Pemain

        Route::post('/register', [
            \App\Http\Controllers\FoodDropPlayerController::class,
            'register'
        ])->middleware('throttle:5,1');


        // Login Pemain

        Route::post('/login', [
            \App\Http\Controllers\FoodDropPlayerController::class,
            'login'
        ])->middleware('throttle:5,1');


        // Data Pemain

        Route::get('/me', [
            \App\Http\Controllers\FoodDropPlayerController::class,
            'me'
        ]);


        // Logout Pemain

        Route::post('/logout', [
            \App\Http\Controllers\FoodDropPlayerController::class,
            'logout'
        ]);


        // Daftar Karakter

        Route::get('/characters', [
            \App\Http\Controllers\FoodDropPlayerController::class,
            'characters'
        ]);


        // Membeli Karakter

        Route::post('/characters/buy', [
            \App\Http\Controllers\FoodDropPlayerController::class,
            'buyCharacter'
        ])->middleware('throttle:20,1');


        // Memilih Karakter

        Route::post('/characters/select', [
            \App\Http\Controllers\FoodDropPlayerController::class,
            'selectCharacter'
        ]);


        // Tutorial Game

        Route::post('/tutorial', [
            \App\Http\Controllers\FoodDropPlayerController::class,
            'tutorial'
        ]);


        // Daftar Paket Koin

        Route::get('/packages', [
            \App\Http\Controllers\CoinPaymentController::class,
            'packages'
        ]);


        // Checkout Pembayaran Midtrans

        Route::post('/checkout', [
            \App\Http\Controllers\CoinPaymentController::class,
            'checkout'
        ])->middleware('throttle:5,1');


        // Riwayat Pembayaran

        Route::get('/payment/history', [
            \App\Http\Controllers\CoinPaymentController::class,
            'history'
        ]);


        // Status Pembayaran

        Route::post('/payment/{orderId}/status', [
            \App\Http\Controllers\CoinPaymentController::class,
            'status'
        ])->middleware('throttle:30,1');


        // Bukti Pembayaran

        Route::get('/payment/{orderId}/receipt', [
            \App\Http\Controllers\CoinPaymentController::class,
            'receipt'
        ])->name('payment.receipt');


        // Bantuan Pembayaran

        Route::get('/payment/{orderId}/support', [
            \App\Http\Controllers\CoinPaymentController::class,
            'support'
        ])->name('payment.support');


        // Menyimpan Hasil Misi

        Route::post('/mission/save', [
            \App\Http\Controllers\FoodDropPlayerController::class,
            'saveMission'
        ])->middleware('throttle:20,1');

    });


/* =====================================================
   21. HASIL GAME MISI SATWA BANUA - GURU
===================================================== */

Route::middleware('auth')
    ->prefix('guru/hasil-game')
    ->name('guru.hasil-game.')
    ->group(function () {

        // Dashboard Hasil Permainan

        Route::get('/', [
            \App\Http\Controllers\GuruFoodDropController::class,
            'index'
        ])->name('index');


        // Ekspor Data dan Kode Pemain

        Route::get('/export', [
            \App\Http\Controllers\GuruFoodDropController::class,
            'export'
        ])->name('export');


        // Detail Hasil Permainan Siswa

        Route::get('/{id}', [
            \App\Http\Controllers\GuruFoodDropController::class,
            'show'
        ])->whereNumber('id')->name('show');

    });
