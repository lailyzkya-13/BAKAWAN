<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuruFoodDropController extends Controller
{
    /* ==========================================
       01. VALIDASI SEKOLAH GURU
    ========================================== */

    private function sekolahId(Request $request)
    {
        $guru = $request->user();

        $sekolahId = $guru?->guruProfile?->sekolah_id;

        abort_unless(
            $sekolahId,
            403,
            'Akun guru belum terhubung dengan sekolah.'
        );

        return $sekolahId;
    }

    /* ==========================================
       02. QUERY DAFTAR PEMAIN
    ========================================== */

    private function pemainQuery(Request $request)
    {
        $sekolahId = $this->sekolahId($request);

        return DB::table('food_drop_players as p')
            ->join(
                'siswa as s',
                's.id',
                '=',
                'p.siswa_id'
            )
            ->where('p.sekolah_id', $sekolahId)
            ->select([
                'p.id',
                'p.player_code',
                'p.coins',
                'p.best_score',
                'p.completed_missions',
                'p.selected_character',
                'p.created_at',
                's.nama_lengkap',
                's.kelas',
            ])
            ->selectSub(
                DB::table('food_drop_results as r')
                    ->selectRaw('COUNT(DISTINCT r.mission)')
                    ->whereColumn('r.player_id', 'p.id')
                    ->where('r.status', 'completed'),
                'jumlah_misi'
            );
    }

    /* ==========================================
       03. PENCARIAN DAN FILTER
    ========================================== */

    private function filterPemain(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'kelas' => 'nullable|string|max:30',
        ]);

        $query = $this->pemainQuery($request);

        $search = trim($validated['search'] ?? '');

        $kelas = $validated['kelas'] ?? '';

        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where(
                    's.nama_lengkap',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'p.player_code',
                    'like',
                    '%' . $search . '%'
                );
            });
        }

        if ($kelas !== '') {

            $query->where('s.kelas', $kelas);
        }

        return $query;
    }

    /* ==========================================
       04. DASHBOARD HASIL GAME
    ========================================== */

    public function index(Request $request)
    {
        $sekolahId = $this->sekolahId($request);

        $sekolah = DB::table('sekolahs')
            ->where('id', $sekolahId)
            ->first();

        $pemainQuery = DB::table('food_drop_players')
            ->where('sekolah_id', $sekolahId);

        $hasilQuery = DB::table('food_drop_results as r')
            ->join(
                'food_drop_players as p',
                'p.id',
                '=',
                'r.player_id'
            )
            ->where('p.sekolah_id', $sekolahId)
            ->where('r.status', 'completed');

        // Jumlah seluruh pemain sekolah

        $jumlahPemain = (clone $pemainQuery)
            ->count();

        // Jumlah percobaan misi berhasil

        $jumlahHasil = (clone $hasilQuery)
            ->count();

        // Pemain yang menyelesaikan ketiga misi

        $pemainTamat = (clone $hasilQuery)
            ->whereIn('r.mission', [1, 2, 3])
            ->select('r.player_id')
            ->groupBy('r.player_id')
            ->havingRaw('COUNT(DISTINCT r.mission) = 3');

        $jumlahTamat = DB::query()
            ->fromSub($pemainTamat, 'pemain_tamat')
            ->count();

        // Rata-rata skor per hasil misi

        $rataRataSkor = round(
            (float) (clone $hasilQuery)->avg('r.score'),
            1
        );

        // Ketepatan jawaban siswa

        $totalBenar = (clone $hasilQuery)
            ->sum('r.quiz_correct');

        $totalSoal = (clone $hasilQuery)
            ->sum('r.quiz_answered');

        $ketepatanJawaban = $totalSoal > 0
            ? round(($totalBenar / $totalSoal) * 100, 1)
            : 0;

        // Jumlah pemain yang menyelesaikan setiap misi

        $progresMisi = [];

        foreach ([1, 2, 3] as $misi) {

            $progresMisi[$misi] = (clone $hasilQuery)
                ->where('r.mission', $misi)
                ->distinct()
                ->count('r.player_id');
        }

        // Daftar kelas

        $daftarKelas = DB::table('food_drop_players as p')
            ->join(
                'siswa as s',
                's.id',
                '=',
                'p.siswa_id'
            )
            ->where('p.sekolah_id', $sekolahId)
            ->whereNotNull('s.kelas')
            ->where('s.kelas', '!=', '')
            ->distinct()
            ->orderBy('s.kelas')
            ->pluck('s.kelas');

        // Daftar pemain berdasarkan filter

        $daftarPemain = $this->filterPemain($request)
            ->orderBy('s.kelas')
            ->orderBy('s.nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        return view('hasil-game', compact(
            'sekolah',
            'jumlahPemain',
            'jumlahHasil',
            'jumlahTamat',
            'rataRataSkor',
            'ketepatanJawaban',
            'progresMisi',
            'daftarKelas',
            'daftarPemain'
        ));
    }

    /* ==========================================
       05. DETAIL PEMAIN DAN HASIL MISI
    ========================================== */

    public function show(
        Request $request,
        int $id
    ) {
        $pemain = $this->pemainQuery($request)
            ->where('p.id', $id)
            ->first();

        abort_unless(
            $pemain,
            404,
            'Pemain tidak ditemukan.'
        );

        // Riwayat hasil permainan

        $riwayatMisi = DB::table('food_drop_results')
            ->where('player_id', $pemain->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        // Karakter yang dimiliki siswa

        $koleksiKarakter = DB::table(
            'food_drop_player_characters as pc'
        )
            ->join(
                'food_drop_characters as c',
                'c.id',
                '=',
                'pc.character_id'
            )
            ->where('pc.player_id', $pemain->id)
            ->select([
                'c.code',
                'c.name',
                'c.image',
                'pc.purchase_price',
                'pc.unlocked_at',
            ])
            ->orderBy('c.price')
            ->get();

        // Rekap jawaban siswa

        $hasilQuery = DB::table('food_drop_results')
            ->where('player_id', $pemain->id)
            ->where('status', 'completed');

        $totalBenar = (clone $hasilQuery)
            ->sum('quiz_correct');

        $totalSoal = (clone $hasilQuery)
            ->sum('quiz_answered');

        $ketepatanJawaban = $totalSoal > 0
            ? round(($totalBenar / $totalSoal) * 100, 1)
            : 0;

        $totalKoinMisi = (clone $hasilQuery)
            ->sum('coins_earned');

        return view('detail-hasil-game', compact(
            'pemain',
            'riwayatMisi',
            'koleksiKarakter',
            'totalBenar',
            'totalSoal',
            'ketepatanJawaban',
            'totalKoinMisi'
        ));
    }

    /* ==========================================
       06. EKSPOR DATA PEMAIN
    ========================================== */

    public function export(Request $request)
    {
        $query = $this->filterPemain($request)
            ->orderBy('s.kelas')
            ->orderBy('s.nama_lengkap')
            ->orderBy('p.id');

        $filename = 'Data-Pemain-Misi-Satwa-Banua-'
            . now()->format('Y-m-d')
            . '.csv';

        return response()->streamDownload(
            function () use ($query) {

                $file = fopen('php://output', 'w');

                // UTF-8 agar terbaca di Excel

                fwrite($file, "\xEF\xBB\xBF");

                fputcsv($file, [
                    'No',
                    'Nama Siswa',
                    'Kelas',
                    'Kode Pemain',
                    'Saldo Koin',
                    'Skor Terbaik',
                    'Misi Selesai',
                    'Karakter Aktif',
                    'Tanggal Daftar',
                ], ';');

                $nomor = 1;

                // Mencegah formula berbahaya di Excel

                $safe = function ($value) {

                    $value = (string) $value;

                    if (preg_match(
                        '/^[\s]*[=+\-@]|^[\t\r\n]/u',
                        $value
                    )) {
                        return "'" . $value;
                    }

                    return $value;
                };

                foreach ($query->cursor() as $pemain) {

                    fputcsv($file, [
                        $nomor++,
                        $safe($pemain->nama_lengkap),
                        $safe($pemain->kelas),
                        $safe($pemain->player_code),
                        $pemain->coins,
                        $pemain->best_score,
                        $pemain->jumlah_misi . '/3',
                        $safe($pemain->selected_character),
                        $pemain->created_at,
                    ], ';');
                }

                fclose($file);

            },
            $filename,
            [
                'Content-Type' =>
                    'text/csv; charset=UTF-8',

                'Cache-Control' =>
                    'private, no-store',
            ]
        );
    }
}