<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;

class KelolaMateriGuruController extends Controller
{
    // 1. MENAMPILKAN DAFTAR MATERI
    public function index()
    {
        $materi = Materi::oldest()->get();

        return view('materi-guru', compact('materi'));
    }


    // 2. FORM TAMBAH MATERI
    public function create()
    {
        return view('materi-form-guru', [
            'materi' => new Materi()
        ]);
    }


    // 3. MENYIMPAN MATERI BARU
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $gambar = null;

        // Upload gambar sampul
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')
                ->store('materi', 'public');
        }

        DB::transaction(function () use ($data, $gambar, $request) {

            $materi = Materi::create([
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'konten' => $data['subbab'][0]['isi'],
                'gambar' => $gambar,
                'durasi' => $data['durasi'] ?? null,
                'ringkasan' => $data['ringkasan'] ?? null,
            ]);

            // Menyimpan seluruh subbab beserta gambarnya
            $this->simpanSubbab(
                $materi,
                $data['subbab'],
                $request
            );
        });

        return redirect()
            ->route('materi')
            ->with('success', 'Materi berhasil ditambahkan!');
    }


    // 4. MELIHAT DETAIL MATERI
    public function show(Materi $materi)
    {
        $materi->load([
            'subbab' => function ($query) {
                $query->orderBy('urutan');
            }
        ]);

        $semuaSubbab = $materi->subbab->values();

        $idSubbab = request()->query('subbab');

        $subbabAktif = $semuaSubbab->first();

        if ($idSubbab !== null) {

            $subbabAktif = $semuaSubbab->first(function ($item) use ($idSubbab) {
                return (string) $item->id === (string) $idSubbab;
            });

            if (!$subbabAktif) {
                abort(404);
            }
        }

        $posisi = $subbabAktif
            ? $semuaSubbab->search(function ($item) use ($subbabAktif) {
                return $item->id === $subbabAktif->id;
            })
            : false;

        $sebelumnya = ($posisi !== false && $posisi > 0)
            ? $semuaSubbab->get($posisi - 1)
            : null;

        $selanjutnya = ($posisi !== false)
            ? $semuaSubbab->get($posisi + 1)
            : null;

        return view('materi-biotik', compact(
            'materi',
            'semuaSubbab',
            'subbabAktif',
            'sebelumnya',
            'selanjutnya'
        ));
    }


    // 5. MENAMPILKAN FORM EDIT
    public function edit(Materi $materi)
    {
        $materi->load([
            'subbab' => function ($query) {
                $query->orderBy('urutan');
            }
        ]);

        return view(
            'materi-form-guru',
            compact('materi')
        );
    }


    // 6. MENYIMPAN PERUBAHAN MATERI
    public function update(Request $request, Materi $materi)
    {
        $data = $this->validasi($request);

        $gambarLama = $materi->gambar;
        $gambar = $gambarLama;

        $adaGambarBaru = $request->hasFile('gambar');

        // Upload sampul baru jika tersedia
        if ($adaGambarBaru) {
            $gambar = $request->file('gambar')
                ->store('materi', 'public');
        }

        // Menyimpan perubahan dan memperbarui subbab
        $gambarYangPerluDihapus = DB::transaction(function () use (
            $materi,
            $data,
            $gambar,
            $request
        ) {

            $materi->update([
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'konten' => $data['subbab'][0]['isi'],
                'gambar' => $gambar,
                'durasi' => $data['durasi'] ?? null,
                'ringkasan' => $data['ringkasan'] ?? null,
            ]);

            // Memperbarui subbab tanpa menghapus semuanya
            return $this->simpanSubbab(
                $materi,
                $data['subbab'],
                $request
            );
        });

        // Hapus gambar lama yang sudah diganti atau subbabnya dihapus
        foreach ($gambarYangPerluDihapus as $file) {
            Storage::disk('public')->delete($file);
        }

        // Hapus sampul lama jika diganti
        if ($adaGambarBaru && $gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()
            ->route('materi')
            ->with('success', 'Materi berhasil diperbarui!');
    }


    // 7. MENGHAPUS MATERI
    public function destroy(Materi $materi)
    {
        // Mengumpulkan semua gambar sebelum menghapus data
        $gambarMateri = $materi->gambar;

        $gambarSubbab = $materi->subbab()
            ->whereNotNull('gambar')
            ->pluck('gambar')
            ->all();

        try {

            DB::transaction(function () use ($materi) {

                DB::table('soal_kuis')
                    ->where('materi_id', $materi->id)
                    ->delete();

                $materi->subbab()->delete();

                $materi->delete();
            });

        } catch (QueryException $e) {

            report($e);

            return redirect()
                ->route('materi')
                ->with(
                    'error',
                    'Materi gagal dihapus karena masih terhubung dengan data lain.'
                );
        }

        // Menghapus file setelah database berhasil dihapus
        $semuaGambar = array_filter(array_merge(
            [$gambarMateri],
            $gambarSubbab
        ));

        foreach ($semuaGambar as $file) {
            Storage::disk('public')->delete($file);
        }

        return redirect()
            ->route('materi')
            ->with('success', 'Materi berhasil dihapus!');
    }


    // 8. VALIDASI FORM
    private function validasi(Request $request)
    {
        return $request->validate([

            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'durasi' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string',

            // Gambar sampul
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            // Data subbab
            'subbab' => 'required|array|min:1',

            'subbab.*.id' => 'nullable|integer',

            'subbab.*.judul' => 'required|string|max:255',
            'subbab.*.pengantar' => 'required|string',
            'subbab.*.isi' => 'required|string',
            'subbab.*.contoh' => 'nullable|string',

            // Gambar setiap subbab
            'subbab.*.gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ]);
    }


    // 9. MENYIMPAN DAN MEMPERBARUI SUBBAB
    private function simpanSubbab(
        Materi $materi,
        array $daftarSubbab,
        Request $request
    ) {
        $idSubbabTersimpan = [];

        $gambarYangPerluDihapus = [];

        foreach (array_values($daftarSubbab) as $index => $subbab) {

            // Memeriksa apakah subbab merupakan data lama
            $subbabModel = null;

            if (!empty($subbab['id'])) {

                // Pastikan ID subbab benar-benar milik materi ini
                $subbabModel = $materi->subbab()
                    ->where('id', $subbab['id'])
                    ->firstOrFail();
            }

            $gambarLama = $subbabModel?->gambar;

            $gambar = $gambarLama;

            // Mengambil file gambar berdasarkan nomor subbab
            $fileGambar = $request->file(
                "subbab.$index.gambar"
            );

            // Jika guru mengunggah gambar baru
            if ($fileGambar) {

                $gambar = $fileGambar->store(
                    'subbab',
                    'public'
                );

                // Mencatat gambar lama untuk dihapus
                if ($gambarLama) {
                    $gambarYangPerluDihapus[] = $gambarLama;
                }
            }

            $dataSubbab = [
                'judul' => $subbab['judul'],
                'pengantar' => $subbab['pengantar'],
                'isi' => $subbab['isi'],
                'gambar' => $gambar,
                'contoh' => $subbab['contoh'] ?? null,
                'urutan' => $index + 1,
            ];

            if ($subbabModel) {

                // Memperbarui subbab lama
                $subbabModel->update($dataSubbab);

            } else {

                // Membuat subbab baru
                $subbabModel = $materi->subbab()
                    ->create($dataSubbab);
            }

            $idSubbabTersimpan[] = $subbabModel->id;
        }

        // Mengambil subbab lama yang sudah dihapus dari form
        $subbabDihapus = $materi->subbab()
            ->whereNotIn('id', $idSubbabTersimpan)
            ->get();

        // Mengumpulkan gambar milik subbab yang dihapus
        foreach ($subbabDihapus as $item) {

            if ($item->gambar) {
                $gambarYangPerluDihapus[] = $item->gambar;
            }

            $item->delete();
        }

        return $gambarYangPerluDihapus;
    }
}
