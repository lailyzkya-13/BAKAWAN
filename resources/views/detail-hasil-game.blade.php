@extends('layouts.app-guru')

@section('content')

<link rel="stylesheet" href="{{ asset('css/hasil-game.css') }}">

<div class="hg-page">

    <a href="{{ route('guru.hasil-game.index') }}"
       class="hg-btn hg-secondary hg-back">

        <i data-lucide="arrow-left"></i>
        Kembali

    </a>

    <!-- IDENTITAS PEMAIN -->

    <div class="hg-banner">

        <div>

            <span class="hg-banner-label">DETAIL PEMAIN</span>

            <h1>{{ $pemain->nama_lengkap }}</h1>

            <p>Kelas {{ $pemain->kelas }}</p>

            <span>Kode Pemain: {{ $pemain->player_code }}</span>

        </div>

    </div>

    <!-- RINGKASAN PEMAIN -->

    <div class="hg-summary">

        <div class="hg-stat">
            <div class="hg-icon">
                <i data-lucide="coins"></i>
            </div>
            <div>
                <p>Saldo Koin</p>
                <h2>{{ number_format($pemain->coins, 0, ',', '.') }}</h2>
                <small>Saldo saat ini</small>
            </div>
        </div>

        <div class="hg-stat">
            <div class="hg-icon">
                <i data-lucide="star"></i>
            </div>
            <div>
                <p>Skor Terbaik</p>
                <h2>{{ $pemain->best_score }}</h2>
                <small>Pencapaian tertinggi</small>
            </div>
        </div>

        <div class="hg-stat">
            <div class="hg-icon">
                <i data-lucide="trophy"></i>
            </div>
            <div>
                <p>Progres Misi</p>
                <h2>{{ $pemain->jumlah_misi }}/3</h2>
                <small>Misi diselesaikan</small>
            </div>
        </div>

        <div class="hg-stat">
            <div class="hg-icon">
                <i data-lucide="target"></i>
            </div>
            <div>
                <p>Ketepatan Jawaban</p>
                <h2>{{ $ketepatanJawaban }}%</h2>
                <small>{{ $totalBenar }} dari {{ $totalSoal }} soal</small>
            </div>
        </div>

    </div>

    <!-- INFORMASI AKUN -->

    <div class="hg-card">

        <div class="hg-heading">
            <h2>Informasi Akun</h2>
            <p>Identitas akun Misi Satwa Banua.</p>
        </div>

        <div class="hg-info-grid">

            <div>
                <small>Nama Lengkap</small>
                <strong>{{ $pemain->nama_lengkap }}</strong>
            </div>

            <div>
                <small>Kelas</small>
                <strong>{{ $pemain->kelas }}</strong>
            </div>

            <div>
                <small>Kode Pemain</small>
                <strong>{{ $pemain->player_code }}</strong>
            </div>

            <div>
                <small>Karakter Aktif</small>
                <strong>{{ ucfirst($pemain->selected_character) }}</strong>
            </div>

            <div>
                <small>Total Koin dari Misi</small>
                <strong>{{ number_format($totalKoinMisi, 0, ',', '.') }} koin</strong>
            </div>

            <div>
                <small>Tanggal Pendaftaran</small>
                <strong>
                    {{ \Carbon\Carbon::parse($pemain->created_at)->format('d/m/Y') }}
                </strong>
            </div>

        </div>

    </div>

    <!-- KOLEKSI KARAKTER -->

    <div class="hg-card">

        <div class="hg-heading">
            <h2>Koleksi Karakter</h2>
            <p>Karakter satwa yang sudah dimiliki siswa.</p>
        </div>

        <div class="hg-characters">

            @forelse ($koleksiKarakter as $karakter)

                <div class="hg-character">

                    <img src="{{ asset('assets/food-drop/characters/' . $karakter->code . '.png') }}"
                         alt="{{ $karakter->name }}">

                    <h3>{{ $karakter->name }}</h3>

                    @if ($karakter->code == $pemain->selected_character)

                        <span class="hg-badge hg-complete">Aktif</span>

                    @else

                        <span class="hg-badge">Dimiliki</span>

                    @endif

                </div>

            @empty

                <p>Belum ada koleksi karakter.</p>

            @endforelse

        </div>

    </div>

    <!-- RIWAYAT HASIL MISI -->

    <div class="hg-card">

        <div class="hg-heading">
            <h2>Riwayat Hasil Permainan</h2>
            <p>Seluruh hasil misi yang tersimpan di database.</p>
        </div>

        <div class="hg-table-wrap">

            <table class="hg-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Misi</th>
                        <th>Karakter</th>
                        <th>Skor</th>
                        <th>Makanan</th>
                        <th>Jawaban Benar</th>
                        <th>Nyawa</th>
                        <th>Koin</th>
                        <th>Medali</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($riwayatMisi as $hasil)

                        <tr>

                            <td>
                                {{ $riwayatMisi->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($hasil->created_at)->format('d/m/Y H:i') }}
                            </td>

                            <td>Misi {{ $hasil->mission }}</td>

                            <td>{{ ucfirst($hasil->character) }}</td>

                            <td>{{ $hasil->score }}</td>

                            <td>{{ $hasil->food_caught }}</td>

                            <td>
                                {{ $hasil->quiz_correct }}/{{ $hasil->quiz_answered }}
                            </td>

                            <td>{{ $hasil->remaining_lives }}/3</td>

                            <td class="hg-coin">
                                +{{ $hasil->coins_earned }}
                            </td>

                            <td>

                                <div class="hg-medal">

                                    @if (in_array($hasil->medal, ['emas', 'perak', 'perunggu']))

                                        <img src="{{ asset('assets/food-drop/ui/medali-' . $hasil->medal . '.png') }}"
                                             alt="{{ $hasil->medal }}">

                                    @endif

                                    <span>{{ ucfirst($hasil->medal ?? '-') }}</span>

                                </div>

                            </td>

                            <td>

                                @if ($hasil->status === 'completed')

                                    <span class="hg-badge hg-complete">
                                        Selesai
                                    </span>

                                @else

                                    <span class="hg-badge">
                                        {{ ucfirst($hasil->status) }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="hg-empty">
                                Siswa belum memiliki riwayat permainan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="hg-pagination">

            {{ $riwayatMisi->links() }}

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        if (window.lucide) {
            lucide.createIcons();
        }

    });
</script>

@endsection