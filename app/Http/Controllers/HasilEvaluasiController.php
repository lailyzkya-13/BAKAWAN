<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\HasilKuis;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\HasilEvaluasiExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class HasilEvaluasiController extends Controller
{
    // 1. MENAMPILKAN HASIL EVALUASI GURU
    public function index(Request $request)
    {
        // Mengambil kelas yang dipilih
        $kelasDipilih = $request->query('kelas');

        // Mengambil daftar kelas dari database
        $daftarKelas = Siswa::query()
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        // Mengambil daftar siswa berdasarkan kelas
        $daftarSiswa = Siswa::query()
            ->when($kelasDipilih, function ($query) use ($kelasDipilih) {
                $query->where('kelas', $kelasDipilih);
            })
            ->orderBy('nama_lengkap')
            ->get();

        // Mengambil riwayat hasil kuis siswa
        $hasilPerSiswa = HasilKuis::whereIn(
            'siswa_id',
            $daftarSiswa->pluck('id')
        )
            ->orderByDesc('id')
            ->get()
            ->groupBy('siswa_id');

        // Menampilkan halaman hasil evaluasi guru
        return view('evaluasi-guru', compact(
            'daftarSiswa',
            'hasilPerSiswa',
            'daftarKelas',
            'kelasDipilih'
        ));
    }

    // 2. EXPORT HASIL EVALUASI KE PDF
    public function exportPdf(Request $request)
    {
        // Mengambil kelas yang dipilih
        $kelasDipilih = $request->query('kelas');

        // Mengambil siswa berdasarkan kelas
        $daftarSiswa = Siswa::query()
            ->when($kelasDipilih, function ($query) use ($kelasDipilih) {
                $query->where('kelas', $kelasDipilih);
            })
            ->orderBy('nama_lengkap')
            ->get();

        // Mengambil riwayat hasil kuis
        $hasilPerSiswa = HasilKuis::whereIn(
            'siswa_id',
            $daftarSiswa->pluck('id')
        )
            ->orderByDesc('id')
            ->get()
            ->groupBy('siswa_id');

        // Membuat PDF
        $pdf = Pdf::loadView('export-pdf', [
            'daftarSiswa' => $daftarSiswa,
            'hasilPerSiswa' => $hasilPerSiswa,
        ]);

        // Menggunakan kertas A4 mendatar
        $pdf->setPaper('a4', 'landscape');

        // Mengunduh PDF
        return $pdf->download('hasil-evaluasi-bakawan.pdf');
    }

    // 3. EXPORT HASIL EVALUASI KE EXCEL
    public function exportExcel(Request $request)
    {
        // Mengambil kelas yang dipilih
        $kelasDipilih = $request->query('kelas');

        return Excel::download(
            new HasilEvaluasiExport($kelasDipilih),
            'hasil-evaluasi-bakawan.xlsx'
        );
    }
}