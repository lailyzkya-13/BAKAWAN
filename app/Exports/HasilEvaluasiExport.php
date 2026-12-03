<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;

class HasilEvaluasiExport implements FromCollection
{
    protected $kelas;

    // Menerima kelas yang dipilih
    public function __construct($kelas = null)
    {
        $this->kelas = $kelas;
    }

    // Mengambil data siswa berdasarkan kelas
    public function collection()
    {
        return Siswa::query()
            ->when($this->kelas, function ($query) {
                $query->where('kelas', $this->kelas);
            })
            ->orderBy('kelas')
            ->orderBy('nama_lengkap')
            ->get();
    }
}
