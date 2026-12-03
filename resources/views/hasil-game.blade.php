@extends('layouts.app-guru')

@section('content')

<link rel="stylesheet" href="{{ asset('css/hasil-game.css') }}">

<div class="hg-page">

    <!-- HEADER -->

    <div class="hg-banner">
        <div>
            <span class="hg-banner-label">MONITORING PEMBELAJARAN</span>

            <h1>Misi Satwa Banua</h1>

            <p>Pantau progres permainan dan hasil belajar siswa.</p>

            <span>{{ $sekolah->nama_sekolah ?? 'Sekolah' }}</span>
        </div>
    </div>

    <!-- RINGKASAN DATA -->

    <div class="hg-summary">

        <div class="hg-stat">
            <div class="hg-icon">
                <i data-lucide="users"></i>
            </div>
            <div>
                <p>Total Pemain</p>
                <h2>{{ $jumlahPemain }}</h2>
                <small>Siswa terdaftar</small>
            </div>
        </div>

        <div class="hg-stat">
            <div class="hg-icon">
                <i data-lucide="trophy"></i>
            </div>
            <div>
                <p>Pemain Tamat</p>
                <h2>{{ $jumlahTamat }}</h2>
                <small>Menyelesaikan 3 misi</small>
            </div>
        </div>

        <div class="hg-stat">
            <div class="hg-icon">
                <i data-lucide="star"></i>
            </div>
            <div>
                <p>Rata-rata Skor</p>
                <h2>{{ number_format($rataRataSkor, 1, ',', '.') }}</h2>
                <small>Skor per misi</small>
            </div>
        </div>

        <div class="hg-stat">
            <div class="hg-icon">
                <i data-lucide="target"></i>
            </div>
            <div>
                <p>Ketepatan Jawaban</p>
                <h2>{{ $ketepatanJawaban }}%</h2>
                <small>Seluruh hasil permainan</small>
            </div>
        </div>

    </div>

    <!-- PROGRES MISI -->

    <div class="hg-card">

        <div class="hg-heading">
            <h2>Progres Misi Siswa</h2>
            <p>Jumlah siswa yang berhasil menyelesaikan setiap misi.</p>
        </div>

        @php
            $namaMisi = [
                1 => 'Kenali Lingkungan',
                2 => 'Hubungan dalam Ekosistem',
                3 => 'Jaga Keseimbangan Alam'
            ];
        @endphp

        @foreach ($namaMisi as $nomor => $nama)

            @php
                $jumlah = $progresMisi[$nomor] ?? 0;

                $persen = $jumlahPemain > 0
                    ? min(100, ($jumlah / $jumlahPemain) * 100)
                    : 0;
            @endphp

            <div class="hg-progress-item">

                <div class="hg-progress-info">
                    <strong>Misi {{ $nomor }}: {{ $nama }}</strong>

                    <span>{{ $jumlah }} / {{ $jumlahPemain }} siswa</span>
                </div>

                <div class="hg-progress">
                    <div style="width: {{ $persen }}%"></div>
                </div>

            </div>

        @endforeach

    </div>

    <!-- DAFTAR PEMAIN -->

    <div class="hg-card">

        <div class="hg-toolbar">

            <div class="hg-heading">
                <h2>Daftar Pemain</h2>
                <p>Kelola kode pemain dan pantau hasil permainan siswa.</p>
            </div>

            <a href="{{ route('guru.hasil-game.export', request()->only('search', 'kelas')) }}"
               class="hg-btn hg-primary">

                <i data-lucide="download"></i>
                Ekspor Data

            </a>

        </div>

        <!-- FILTER -->

        <form method="GET"
              action="{{ route('guru.hasil-game.index') }}"
              class="hg-filter">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama atau kode pemain..."
                   maxlength="100">

            <select name="kelas">

                <option value="">Semua Kelas</option>

                @foreach ($daftarKelas as $kelas)

                    <option value="{{ $kelas }}"
                        @selected(request('kelas') == $kelas)>

                        {{ $kelas }}

                    </option>

                @endforeach

            </select>

            <button type="submit" class="hg-btn hg-primary">
                <i data-lucide="search"></i>
                Cari
            </button>

            <a href="{{ route('guru.hasil-game.index') }}"
               class="hg-btn hg-secondary">

                Reset

            </a>

        </form>

        <!-- TABEL PEMAIN -->

        <div class="hg-table-wrap">

            <table class="hg-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Kode Pemain</th>
                        <th>Saldo Koin</th>
                        <th>Skor Terbaik</th>
                        <th>Progres</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($daftarPemain as $pemain)

                        <tr>

                            <td>
                                {{ $daftarPemain->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $pemain->nama_lengkap }}</strong>
                            </td>

                            <td>{{ $pemain->kelas }}</td>

                            <td>

                                <div class="hg-code">

                                    <span>{{ $pemain->player_code }}</span>

                                    <button type="button"
                                            class="hg-copy"
                                            data-code="{{ $pemain->player_code }}"
                                            title="Salin kode pemain"
                                            aria-label="Salin kode pemain">

                                        <i data-lucide="copy"></i>

                                    </button>

                                </div>

                            </td>

                            <td>
                                <span class="hg-coin">
                                    {{ number_format($pemain->coins, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>{{ $pemain->best_score }}</td>

                            <td>

                                <span class="hg-badge {{ $pemain->jumlah_misi == 3 ? 'hg-complete' : '' }}">

                                    {{ $pemain->jumlah_misi }}/3 Misi

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('guru.hasil-game.show', $pemain->id) }}"
                                   class="hg-btn hg-small hg-secondary">

                                    <i data-lucide="eye"></i>
                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="hg-empty">
                                Belum ada data pemain yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="hg-pagination">

            {{ $daftarPemain->links() }}

        </div>

    </div>

    <div class="hg-toast" id="hgToast" role="status" hidden>
        Kode pemain berhasil disalin.
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        if (window.lucide) {
            lucide.createIcons();
        }

        const toast = document.getElementById('hgToast');

        let toastTimer;

        document.querySelectorAll('.hg-copy').forEach(function (button) {

            button.addEventListener('click', async function () {

                const code = button.dataset.code;

                try {

                    await navigator.clipboard.writeText(code);

                    toast.textContent = 'Kode pemain berhasil disalin.';

                } catch (error) {

                    toast.textContent = 'Gagal menyalin. Silakan salin kode secara manual.';

                }

                toast.hidden = false;

                clearTimeout(toastTimer);

                toastTimer = setTimeout(function () {

                    toast.hidden = true;

                }, 2500);

            });

        });

    });
</script>

@endsection