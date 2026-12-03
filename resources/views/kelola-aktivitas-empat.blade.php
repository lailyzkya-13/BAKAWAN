@extends('layouts.app-guru')

@section('content')

<style>
.wirausaha-page {
    max-width: 1200px;
    margin: auto;
    color: #145545;
    font-family: 'Poppins', Arial, sans-serif;
}
.wirausaha-page .page-heading {
    text-align: center;
    margin-bottom: 30px;
}
.wirausaha-page .page-heading h1 {
    font-size: 28px;
    font-weight: 800;
}
.wirausaha-page .page-heading p {
    color: #718b84;
    font-size: 13px;
}
.wirausaha-page .panel {
    background: white;
    border: 1px solid #dce8e4;
    border-radius: 18px;
    padding: 24px;
    margin-bottom: 25px;
    box-shadow: 0 5px 20px rgba(28,70,58,.04);
}
.wirausaha-page h2 {
    font-size: 19px;
    font-weight: 800;
    margin-bottom: 20px;
}
.wirausaha-page .form-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 17px;
}
.wirausaha-page .field {
    margin-bottom: 16px;
}
.wirausaha-page label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 7px;
}
.wirausaha-page input,
.wirausaha-page textarea,
.wirausaha-page select {
    width: 100%;
    padding: 11px 12px;
    border: 1px solid #dce8e4;
    border-radius: 9px;
    font-size: 13px;
    background: white;
    color: #244b40;
}
.wirausaha-page textarea {
    min-height: 85px;
    resize: vertical;
}
.wirausaha-page input:focus,
.wirausaha-page textarea:focus,
.wirausaha-page select:focus {
    outline: none;
    border-color: #2b7b61;
}
.wirausaha-page .sub-panel {
    background: #f7faf8;
    border: 1px solid #e1ebe6;
    border-radius: 13px;
    padding: 17px;
    margin-bottom: 15px;
}
.wirausaha-page .sub-panel h3 {
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 14px;
}
.wirausaha-page .dynamic-row {
    background: white;
    border: 1px solid #e1ebe6;
    border-radius: 10px;
    padding: 13px;
    margin-bottom: 12px;
}
.wirausaha-page .btn {
    border: none;
    border-radius: 9px;
    padding: 11px 16px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}
.wirausaha-page .btn-primary {
    background: #2b7b61;
    color: white;
}
.wirausaha-page .btn-secondary {
    background: #e6f2eb;
    color: #23664f;
}
.wirausaha-page .btn-danger {
    background: #fde9e9;
    color: #bd3d3d;
}
.wirausaha-page .btn-warning {
    background: #fff1d9;
    color: #9a6718;
}
.wirausaha-page .btn:hover {
    filter: brightness(.95);
}
.wirausaha-page .product-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 18px;
}
.wirausaha-page .product-card {
    border: 1px solid #e1ebe6;
    border-radius: 15px;
    padding: 17px;
}
.wirausaha-page .product-image {
    width: 100%;
    height: 190px;
    object-fit: contain;
    background: #f7faf8;
    border-radius: 11px;
    margin-bottom: 13px;
}
.wirausaha-page .product-card h3 {
    font-size: 17px;
    font-weight: 800;
}
.wirausaha-page .product-card p {
    font-size: 12px;
    color: #718b84;
    line-height: 1.7;
}
.wirausaha-page .status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}
.wirausaha-page .active-status {
    background: #e5f4eb;
    color: #24734f;
}
.wirausaha-page .inactive-status {
    background: #fde9e9;
    color: #bd3d3d;
}
.wirausaha-page .alert {
    padding: 12px 15px;
    border-radius: 9px;
    margin-bottom: 17px;
    font-size: 13px;
}
.wirausaha-page .alert-success {
    background: #e5f4eb;
    color: #23664f;
}
.wirausaha-page .alert-error {
    background: #fde9e9;
    color: #bd3d3d;
}
.wirausaha-page .image-preview {
    width: 85px;
    height: 85px;
    object-fit: contain;
    display: block;
    margin-top: 8px;
    border-radius: 8px;
}
.wirausaha-page .actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 15px;
}
.wirausaha-page .edit-panel {
    margin-top: 15px;
    border-top: 1px solid #e1ebe6;
    padding-top: 15px;
}
.wirausaha-page .hint {
    font-size: 11px;
    color: #718b84;
    margin-top: 5px;
}
@media(max-width:750px) {
    .wirausaha-page .form-grid,
    .wirausaha-page .product-grid {
        grid-template-columns: 1fr;
    }
    .wirausaha-page .panel {
        padding: 17px;
    }
}
</style>

<div class="wirausaha-page">

    <div class="page-heading">
        <h1>Kelola Wirausaha Lahan Basah</h1>
        <p>
            Tambahkan, edit, dan kelola produk kewirausahaan
            yang akan digunakan siswa dalam permainan Aktivitas 4.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM TAMBAH PRODUK --}}
    <div class="panel">

        <h2>+ Tambah Produk Baru</h2>

        <form action="{{ route('guru.aktivitas.empat.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-grid">

                <div class="field">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk"
                           placeholder="Contoh: Tas Anyaman Purun"
                           value="{{ old('nama_produk') }}" required>
                </div>

                <div class="field">
                    <label>Kategori Produk</label>
                    <select name="kategori" required>
                        <option value="">Pilih kategori</option>
                        <option value="Kerajinan">Kerajinan</option>
                        <option value="Makanan">Makanan</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

            </div>

            <div class="field">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi"
                          placeholder="Jelaskan produk yang dibuat...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="field">
                <label>Gambar Produk</label>
                <input type="file" name="gambar_produk"
                       accept="image/jpeg,image/png,image/webp">
                <div class="hint">Format JPG, PNG, WEBP. Maksimal 2 MB.</div>
            </div>

            <div class="sub-panel">

                <h3>Bahan Baku Produk</h3>

                <div id="bahan-container"></div>

                <button type="button"
                        class="btn btn-secondary"
                        onclick="tambahBahan()">
                    + Tambah Bahan Baku
                </button>

            </div>

            <div class="sub-panel">

                <h3>Tahapan Produksi</h3>

                <div id="langkah-container"></div>

                <button type="button"
                        class="btn btn-secondary"
                        onclick="tambahLangkah()">
                    + Tambah Tahapan
                </button>

            </div>

            <div class="sub-panel">

                <h3>Modal dan Harga Jual</h3>

                <div class="field">
                    <label>Modal Produksi per Produk (Rupiah)</label>
                    <input type="number" name="modal"
                           min="0" placeholder="8000" required>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label>Harga Jual 1</label>
                        <input type="number" name="harga_jual[]"
                               min="1" placeholder="10000" required>
                    </div>

                    <div class="field">
                        <label>Harga Jual 2</label>
                        <input type="number" name="harga_jual[]"
                               min="1" placeholder="12000" required>
                    </div>

                    <div class="field">
                        <label>Harga Jual 3</label>
                        <input type="number" name="harga_jual[]"
                               min="1" placeholder="15000" required>
                    </div>
                </div>

            </div>

            <div class="field">
                <label>
                    <input type="checkbox" name="aktif" value="1"
                           checked style="width:auto;">
                    Aktifkan produk agar dapat dimainkan siswa
                </label>
            </div>

            <button type="submit" class="btn btn-primary">
                + Simpan Produk
            </button>

        </form>

    </div>


    {{-- DAFTAR PRODUK --}}
    <div class="panel">

        <h2>Daftar Produk Kewirausahaan</h2>

        @if($daftarProduk->isEmpty())

            <p>Belum ada produk yang ditambahkan.</p>

        @else

            <div class="product-grid">

                @foreach($daftarProduk as $produk)

                    <article class="product-card">

                        @if($produk->gambar_produk)
                            <img class="product-image"
                                 src="{{ asset('images/wirausaha/'.$produk->gambar_produk) }}"
                                 alt="{{ $produk->nama_produk }}">
                        @else
                            <div class="product-image"
                                 style="display:grid;place-items:center;">
                                <span>Belum ada gambar</span>
                            </div>
                        @endif

                        <h3>{{ $produk->nama_produk }}</h3>

                        <p>
                            Kategori: {{ $produk->kategori }}
                        </p>

                        <p>
                            {{ $produk->deskripsi }}
                        </p>

                        <span class="status {{ $produk->aktif ? 'active-status' : 'inactive-status' }}">
                            {{ $produk->aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>

                        <p style="margin-top:12px;">
                            <strong>Modal:</strong>
                            Rp{{ number_format($produk->modal,0,',','.') }}
                        </p>

                        <p>
                            <strong>Harga jual:</strong>
                            @foreach($produk->harga_jual ?? [] as $harga)
                                Rp{{ number_format($harga,0,',','.') }}
                                @if(!$loop->last), @endif
                            @endforeach
                        </p>

                        <p>
                            <strong>Bahan baku:</strong>
                            {{ count($produk->bahan_baku ?? []) }} jenis
                        </p>

                        <p>
                            <strong>Tahapan produksi:</strong>
                            {{ count($produk->langkah_produksi ?? []) }} tahap
                        </p>

                        <div class="actions">

                            <button type="button"
                                    class="btn btn-warning"
                                    onclick="toggleEdit('edit-{{ $produk->id }}')">
                                Edit Produk
                            </button>

                            <form action="{{ route('guru.aktivitas.empat.destroy', $produk->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger">
                                    Hapus
                                </button>
                            </form>

                        </div>


                        {{-- FORM EDIT --}}
                        <div class="edit-panel"
                             id="edit-{{ $produk->id }}"
                             hidden>

                            <h3>Edit {{ $produk->nama_produk }}</h3>

                            <form action="{{ route('guru.aktivitas.empat.update', $produk->id) }}"
                                  method="POST"
                                  enctype="multipart/form-data">

                                @csrf
                                @method('PUT')

                                <div class="field">
                                    <label>Nama Produk</label>
                                    <input type="text" name="nama_produk"
                                           value="{{ $produk->nama_produk }}" required>
                                </div>

                                <div class="field">
                                    <label>Kategori</label>
                                    <select name="kategori" required>
                                        @foreach(['Kerajinan','Makanan','Minuman','Lainnya'] as $kategori)
                                            <option value="{{ $kategori }}"
                                                @selected($produk->kategori === $kategori)>
                                                {{ $kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="field">
                                    <label>Deskripsi</label>
                                    <textarea name="deskripsi">{{ $produk->deskripsi }}</textarea>
                                </div>

                                <div class="field">
                                    <label>Gambar Produk Saat Ini</label>

                                    @if($produk->gambar_produk)
                                        <img class="image-preview"
                                             src="{{ asset('images/wirausaha/'.$produk->gambar_produk) }}">
                                    @endif

                                    <label>Ganti Gambar Produk</label>
                                    <input type="file" name="gambar_produk"
                                           accept="image/jpeg,image/png,image/webp">
                                </div>

                                <div class="field">
                                    <label>Modal Produksi</label>
                                    <input type="number" name="modal"
                                           min="0" value="{{ $produk->modal }}" required>
                                </div>

                                <div class="sub-panel">
                                    <h3>Harga Jual</h3>

                                    @foreach($produk->harga_jual ?? [] as $harga)
                                        <div class="field">
                                            <label>Harga Jual {{ $loop->iteration }}</label>
                                            <input type="number" name="harga_jual[]"
                                                   value="{{ $harga }}" min="1" required>
                                        </div>
                                    @endforeach

                                </div>

                                <div class="sub-panel">

                                    <h3>Bahan Baku</h3>

                                    <div class="edit-bahan-container"
                                         id="edit-bahan-{{ $produk->id }}">

                                        @foreach($produk->bahan_baku ?? [] as $index => $bahan)

                                            <div class="dynamic-row">

                                                <div class="field">
                                                    <label>Nama Bahan</label>
                                                    <input type="text"
                                                           name="bahan_baku[{{ $index }}][nama]"
                                                           value="{{ $bahan['nama'] ?? '' }}"
                                                           required>
                                                </div>

                                                @if(!empty($bahan['gambar']))
                                                    <img class="image-preview"
                                                         src="{{ asset('images/wirausaha/'.$bahan['gambar']) }}">
                                                @endif

                                                <input type="hidden"
                                                       name="bahan_baku[{{ $index }}][gambar_lama]"
                                                       value="{{ $bahan['gambar'] ?? '' }}">

                                                <div class="field">
                                                    <label>Ganti Gambar Bahan</label>
                                                    <input type="file"
                                                           name="bahan_baku[{{ $index }}][gambar]"
                                                           accept="image/jpeg,image/png,image/webp">
                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                    <button type="button"
                                            class="btn btn-secondary"
                                            onclick="tambahBahanEdit({{ $produk->id }})">
                                        + Tambah Bahan
                                    </button>

                                </div>


                                <div class="sub-panel">

                                    <h3>Tahapan Produksi</h3>

                                    <div id="edit-langkah-{{ $produk->id }}">

                                        @foreach($produk->langkah_produksi ?? [] as $index => $langkah)

                                            <div class="dynamic-row">

                                                <div class="field">
                                                    <label>Nama Tahapan</label>
                                                    <input type="text"
                                                           name="langkah_produksi[{{ $index }}][judul]"
                                                           value="{{ $langkah['judul'] ?? '' }}"
                                                           required>
                                                </div>

                                                @if(!empty($langkah['gambar']))
                                                    <img class="image-preview"
                                                         src="{{ asset('images/wirausaha/'.$langkah['gambar']) }}">
                                                @endif

                                                <input type="hidden"
                                                       name="langkah_produksi[{{ $index }}][gambar_lama]"
                                                       value="{{ $langkah['gambar'] ?? '' }}">

                                                <div class="field">
                                                    <label>Ganti Gambar Tahapan</label>
                                                    <input type="file"
                                                           name="langkah_produksi[{{ $index }}][gambar]"
                                                           accept="image/jpeg,image/png,image/webp">
                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                    <button type="button"
                                            class="btn btn-secondary"
                                            onclick="tambahLangkahEdit({{ $produk->id }})">
                                        + Tambah Tahapan
                                    </button>

                                </div>

                                <div class="field">
                                    <label>
                                        <input type="checkbox" name="aktif" value="1"
                                               {{ $produk->aktif ? 'checked' : '' }}
                                               style="width:auto;">
                                        Aktifkan produk
                                    </label>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    Simpan Perubahan
                                </button>

                                <button type="button"
                                        class="btn btn-secondary"
                                        onclick="toggleEdit('edit-{{ $produk->id }}')">
                                    Tutup
                                </button>

                            </form>

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

    </div>

</div>


{{-- JAVASCRIPT FORM DINAMIS --}}
<script>

let bahanIndex = 0;
let langkahIndex = 0;

function tambahBahan() {

    const container = document.getElementById('bahan-container');
    const index = bahanIndex++;

    container.insertAdjacentHTML('beforeend', `
        <div class="dynamic-row">

            <div class="field">
                <label>Nama Bahan Baku</label>
                <input type="text"
                       name="bahan_baku[${index}][nama]"
                       placeholder="Contoh: Tanaman Purun"
                       required>
            </div>

            <div class="field">
                <label>Gambar Bahan Baku</label>
                <input type="file"
                       name="bahan_baku[${index}][gambar]"
                       accept="image/jpeg,image/png,image/webp">
            </div>

            <button type="button"
                    class="btn btn-danger"
                    onclick="this.closest('.dynamic-row').remove()">
                Hapus Bahan
            </button>

        </div>
    `);
}

function tambahLangkah() {

    const container = document.getElementById('langkah-container');
    const index = langkahIndex++;

    container.insertAdjacentHTML('beforeend', `
        <div class="dynamic-row">

            <div class="field">
                <label>Nama Tahapan</label>
                <input type="text"
                       name="langkah_produksi[${index}][judul]"
                       placeholder="Contoh: Siapkan bahan"
                       required>
            </div>

            <div class="field">
                <label>Gambar Tahapan</label>
                <input type="file"
                       name="langkah_produksi[${index}][gambar]"
                       accept="image/jpeg,image/png,image/webp">
            </div>

            <button type="button"
                    class="btn btn-danger"
                    onclick="this.closest('.dynamic-row').remove()">
                Hapus Tahapan
            </button>

        </div>
    `);
}

function toggleEdit(id) {

    const element = document.getElementById(id);

    element.hidden = !element.hidden;

}

const editCounters = {};

function tambahBahanEdit(id) {

    const container = document.getElementById('edit-bahan-' + id);

    if (editCounters['bahan-' + id] === undefined) {
        editCounters['bahan-' + id] =
            container.querySelectorAll('.dynamic-row').length;
    }

    const index = editCounters['bahan-' + id]++;

    container.insertAdjacentHTML('beforeend', `
        <div class="dynamic-row">

            <div class="field">
                <label>Nama Bahan</label>
                <input type="text"
                       name="bahan_baku[${index}][nama]"
                       required>
            </div>

            <div class="field">
                <label>Gambar Bahan</label>
                <input type="file"
                       name="bahan_baku[${index}][gambar]"
                       accept="image/jpeg,image/png,image/webp">
            </div>

            <button type="button"
                    class="btn btn-danger"
                    onclick="this.closest('.dynamic-row').remove()">
                Hapus Bahan
            </button>

        </div>
    `);
}

function tambahLangkahEdit(id) {

    const container = document.getElementById('edit-langkah-' + id);

    if (editCounters['langkah-' + id] === undefined) {
        editCounters['langkah-' + id] =
            container.querySelectorAll('.dynamic-row').length;
    }

    const index = editCounters['langkah-' + id]++;

    container.insertAdjacentHTML('beforeend', `
        <div class="dynamic-row">

            <div class="field">
                <label>Nama Tahapan</label>
                <input type="text"
                       name="langkah_produksi[${index}][judul]"
                       required>
            </div>

            <div class="field">
                <label>Gambar Tahapan</label>
                <input type="file"
                       name="langkah_produksi[${index}][gambar]"
                       accept="image/jpeg,image/png,image/webp">
            </div>

            <button type="button"
                    class="btn btn-danger"
                    onclick="this.closest('.dynamic-row').remove()">
                Hapus Tahapan
            </button>

        </div>
    `);
}

// Form tambah: sediakan tiga bahan dan tiga tahapan awal.
document.addEventListener('DOMContentLoaded', function () {

    for (let i = 0; i < 3; i++) {
        tambahBahan();
        tambahLangkah();
    }

});

</script>

@endsection
