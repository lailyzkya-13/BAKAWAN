<?php

namespace App\Http\Controllers;

use App\Models\ProdukWirausaha;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ProdukWirausahaController extends Controller
{
    // Mengambil sekolah dari akun guru
    private function sekolahId()
    {
        return auth()->user()->guruProfile?->sekolah_id;
    }

    // Menyimpan gambar
    private function simpanGambar($file)
    {
        $folder = public_path('images/wirausaha');

        File::ensureDirectoryExists($folder);

        $namaFile = Str::uuid() . '.' . $file->extension();

        $file->move($folder, $namaFile);

        return $namaFile;
    }

    // Menghapus gambar
    private function hapusGambar($namaFile)
    {
        if (!$namaFile) {
            return;
        }

        $path = public_path('images/wirausaha/' . $namaFile);

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    // READ - Menampilkan daftar produk
    public function index()
    {
        $sekolahId = $this->sekolahId();

        if (!$sekolahId) {
            return redirect()->route('dashboard')
                ->with('error', 'Akun guru belum terhubung dengan sekolah.');
        }

        $daftarProduk = ProdukWirausaha::where(
            'sekolah_id',
            $sekolahId
        )->latest()->get();

        return view(
            'kelola-aktivitas-empat',
            compact('daftarProduk')
        );
    }

    // CREATE - Menambahkan produk
    public function store(Request $request)
    {
        $sekolahId = $this->sekolahId();

        if (!$sekolahId) {
            return back()->with('error', 'Sekolah guru belum terdaftar.');
        }

        $data = $request->validate([
            'nama_produk' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',

            'gambar_produk' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'modal' => 'required|integer|min:0',

            'harga_jual' => 'required|array|min:1',
            'harga_jual.*' => 'required|integer|min:1',

            'bahan_baku' => 'required|array|min:1',
            'bahan_baku.*.nama' => 'required|string|max:150',
            'bahan_baku.*.gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'langkah_produksi' => 'required|array|min:1',
            'langkah_produksi.*.judul' => 'required|string|max:200',
            'langkah_produksi.*.ikon' => 'nullable|string|max:100',
            'langkah_produksi.*.gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Gambar produk
        $gambarProduk = null;

        if ($request->hasFile('gambar_produk')) {
            $gambarProduk = $this->simpanGambar(
                $request->file('gambar_produk')
            );
        }

        // Mengolah bahan baku
        $bahanBaku = [];

        foreach ($request->input('bahan_baku', []) as $index => $bahan) {
            $gambar = null;

            if ($request->hasFile("bahan_baku.$index.gambar")) {
                $gambar = $this->simpanGambar(
                    $request->file("bahan_baku.$index.gambar")
                );
            }

            $bahanBaku[] = [
                'nama' => $bahan['nama'],
                'gambar' => $gambar,
            ];
        }

        // Mengolah tahapan produksi
        $langkahProduksi = [];

        foreach ($request->input('langkah_produksi', []) as $index => $langkah) {
            $gambar = null;

            if ($request->hasFile("langkah_produksi.$index.gambar")) {
                $gambar = $this->simpanGambar(
                    $request->file("langkah_produksi.$index.gambar")
                );
            }

            $langkahProduksi[] = [
                'judul' => $langkah['judul'],
                'ikon' => $langkah['ikon'] ?? null,
                'gambar' => $gambar,
            ];
        }

        ProdukWirausaha::create([
            'sekolah_id' => $sekolahId,
            'nama_produk' => $data['nama_produk'],
            'kategori' => $data['kategori'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'gambar_produk' => $gambarProduk,
            'modal' => $data['modal'],
            'harga_jual' => array_values($data['harga_jual']),
            'bahan_baku' => $bahanBaku,
            'langkah_produksi' => $langkahProduksi,
            'aktif' => $request->boolean('aktif'),
        ]);

        return back()->with(
            'success',
            'Produk kewirausahaan berhasil ditambahkan.'
        );
    }

    // UPDATE - Mengedit produk
    public function update(Request $request, $id)
    {
        $sekolahId = $this->sekolahId();

        if (!$sekolahId) {
            return back()->with('error', 'Sekolah guru belum terdaftar.');
        }

        $produk = ProdukWirausaha::where(
            'sekolah_id',
            $sekolahId
        )->findOrFail($id);

        $data = $request->validate([
            'nama_produk' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',

            'gambar_produk' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'modal' => 'required|integer|min:0',

            'harga_jual' => 'required|array|min:1',
            'harga_jual.*' => 'required|integer|min:1',

            'bahan_baku' => 'required|array|min:1',
            'bahan_baku.*.nama' => 'required|string|max:150',
            'bahan_baku.*.gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bahan_baku.*.gambar_lama' => 'nullable|string',

            'langkah_produksi' => 'required|array|min:1',
            'langkah_produksi.*.judul' => 'required|string|max:200',
            'langkah_produksi.*.ikon' => 'nullable|string|max:100',
            'langkah_produksi.*.gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'langkah_produksi.*.gambar_lama' => 'nullable|string',
        ]);

        $gambarProdukLama = $produk->gambar_produk;
        $gambarProdukBaru = $gambarProdukLama;

        if ($request->hasFile('gambar_produk')) {
            $gambarProdukBaru = $this->simpanGambar(
                $request->file('gambar_produk')
            );
        }

        // Mengolah bahan baku
        $bahanBaku = [];

        foreach ($request->input('bahan_baku', []) as $index => $bahan) {
            $gambar = $bahan['gambar_lama'] ?? null;

            if ($request->hasFile("bahan_baku.$index.gambar")) {
                $gambar = $this->simpanGambar(
                    $request->file("bahan_baku.$index.gambar")
                );
            }

            $bahanBaku[] = [
                'nama' => $bahan['nama'],
                'gambar' => $gambar,
            ];
        }

        // Mengolah langkah produksi
        $langkahProduksi = [];

        foreach ($request->input('langkah_produksi', []) as $index => $langkah) {
            $gambar = $langkah['gambar_lama'] ?? null;

            if ($request->hasFile("langkah_produksi.$index.gambar")) {
                $gambar = $this->simpanGambar(
                    $request->file("langkah_produksi.$index.gambar")
                );
            }

            $langkahProduksi[] = [
                'judul' => $langkah['judul'],
                'ikon' => $langkah['ikon'] ?? null,
                'gambar' => $gambar,
            ];
        }

        // Perbarui data produk
        $produk->update([
            'nama_produk' => $data['nama_produk'],
            'kategori' => $data['kategori'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'gambar_produk' => $gambarProdukBaru,
            'modal' => $data['modal'],
            'harga_jual' => array_values($data['harga_jual']),
            'bahan_baku' => $bahanBaku,
            'langkah_produksi' => $langkahProduksi,
            'aktif' => $request->boolean('aktif'),
        ]);

        // Hapus gambar lama yang sudah diganti
        if ($gambarProdukBaru !== $gambarProdukLama) {
            $this->hapusGambar($gambarProdukLama);
        }

        $this->hapusGambarYangTidakDipakai(
            $produk->getOriginal('bahan_baku'),
            $produk->getOriginal('langkah_produksi'),
            $bahanBaku,
            $langkahProduksi
        );

        return back()->with(
            'success',
            'Produk kewirausahaan berhasil diperbarui.'
        );
    }

    // Membersihkan gambar bahan dan langkah yang sudah tidak digunakan
    private function hapusGambarYangTidakDipakai(
        $bahanLama,
        $langkahLama,
        $bahanBaru,
        $langkahBaru
    ) {
        $bahanLama = is_string($bahanLama)
            ? json_decode($bahanLama, true)
            : [];

        $langkahLama = is_string($langkahLama)
            ? json_decode($langkahLama, true)
            : [];

        $gambarBaru = [];

        foreach ($bahanBaru as $item) {
            if (!empty($item['gambar'])) {
                $gambarBaru[] = $item['gambar'];
            }
        }

        foreach ($langkahBaru as $item) {
            if (!empty($item['gambar'])) {
                $gambarBaru[] = $item['gambar'];
            }
        }

        foreach ([$bahanLama ?? [], $langkahLama ?? []] as $kelompok) {
            foreach ($kelompok as $item) {
                $gambarLama = $item['gambar'] ?? null;

                if ($gambarLama && !in_array($gambarLama, $gambarBaru, true)) {
                    $this->hapusGambar($gambarLama);
                }
            }
        }
    }

    // DELETE - Menghapus produk
    public function destroy($id)
    {
        $sekolahId = $this->sekolahId();

        if (!$sekolahId) {
            return back()->with('error', 'Sekolah guru belum terdaftar.');
        }

        $produk = ProdukWirausaha::where(
            'sekolah_id',
            $sekolahId
        )->findOrFail($id);

        // Hapus gambar produk
        $this->hapusGambar($produk->gambar_produk);

        // Hapus gambar bahan baku
        foreach ($produk->bahan_baku ?? [] as $bahan) {
            $this->hapusGambar($bahan['gambar'] ?? null);
        }

        // Hapus gambar tahapan produksi
        foreach ($produk->langkah_produksi ?? [] as $langkah) {
            $this->hapusGambar($langkah['gambar'] ?? null);
        }

        $produk->delete();

        return back()->with(
            'success',
            'Produk kewirausahaan berhasil dihapus.'
        );
    }
}
