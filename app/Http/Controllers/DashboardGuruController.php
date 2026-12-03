<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\Siswa;
use Illuminate\Http\Request;

class DashboardGuruController extends Controller
{
    public function index(Request $request)
    {
        // 1. Mengambil kelas yang dipilih guru
        $kelasDipilih = $request->query('kelas');

        // 2. Mengambil daftar kelas dari database
        $daftarKelas = Siswa::query()
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        // 3. Menghitung jumlah siswa terdaftar
        $jumlahMurid = Siswa::count();

        // 4. Mengambil daftar siswa berdasarkan filter kelas
        $daftarSiswa = Siswa::query()
            ->select('siswa.*')
            ->addSelect([
                'nilai_terakhir' => HasilKuis::query()
                    ->select('nilai')
                    ->whereColumn('hasil_kuis.siswa_id', 'siswa.id')
                    ->orderByDesc('hasil_kuis.created_at')
                    ->orderByDesc('hasil_kuis.id')
                    ->limit(1)
            ])
            ->when($kelasDipilih, function ($query) use ($kelasDipilih) {
                $query->where('siswa.kelas', $kelasDipilih);
            })
            ->orderBy('kelas')
            ->orderBy('nama_lengkap')
            ->get();

        // 5. Menghitung jumlah kelas yang berbeda
        $jumlahKelas = Siswa::query()
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->count('kelas');

        // 6. Menghitung rata-rata nilai seluruh hasil kuis
        $rataRataNilai = HasilKuis::avg('nilai');

        // 7. Menghitung rata-rata nilai masing-masing kelas
        $rekapNilaiPerKelas = Siswa::query()
            ->leftJoin('hasil_kuis', 'siswa.id', '=', 'hasil_kuis.siswa_id')
            ->whereNotNull('siswa.kelas')
            ->where('siswa.kelas', '!=', '')
            ->select('siswa.kelas')
            ->selectRaw('AVG(hasil_kuis.nilai) AS rata_rata_nilai')
            ->selectRaw('COUNT(DISTINCT siswa.id) AS jumlah_murid')
            ->groupBy('siswa.kelas')
            ->orderBy('siswa.kelas')
            ->get();

        // 8. Mengirim data ke halaman dashboard
        return view('dashboard-guru', compact(
            'jumlahMurid',
            'jumlahKelas',
            'rataRataNilai',
            'rekapNilaiPerKelas',
            'daftarSiswa',
            'daftarKelas',
            'kelasDipilih'
        ));
    }
}