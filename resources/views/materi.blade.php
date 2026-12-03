
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Materi Pembelajaran | BAKAWAN</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS HEADER -->
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">

    <style>
        /* =========================================
           RESET
        ========================================= */

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            background: #fffaf4;
            color: #174f3f;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }


        /* =========================================
           HALAMAN MATERI
        ========================================= */

        .materi-page {
            width: 100%;
            min-height: calc(100vh - 92px);
            padding: 58px 20px 75px;
            background: #fffaf4;
        }

        .materi-container {
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
        }


        /* =========================================
           JUDUL HALAMAN
        ========================================= */

        .materi-heading {
            text-align: center;
            margin: 0 auto 48px;
        }

        .materi-heading h1 {
            margin: 0 0 12px;
            color: #174f3f;
            font-size: 38px;
            font-weight: 800;
            line-height: 1.25;
        }

        .materi-heading h1 span {
            color: #ed5f7d;
        }

        .materi-heading p {
            margin: 0;
            color: #62776f;
            font-size: 16px;
            font-weight: 400;
            line-height: 1.7;
        }


        /* =========================================
           GRID MATERI
        ========================================= */

        .materi-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: stretch;
            gap: 25px;
        }


        /* =========================================
           CARD MATERI
        ========================================= */

        .materi-card {
            width: 100%;
            min-width: 0;
            height: 100%;
            min-height: 390px;

            display: flex;
            flex-direction: column;

            overflow: hidden;

            border: none;
            border-radius: 20px;

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .materi-card:hover {
            transform: translateY(-4px);

            box-shadow:
                0 12px 28px
                rgba(34, 73, 59, 0.10);
        }


        /* =========================================
           WARNA CARD MATERI
        ========================================= */

        /* MATERI PERTAMA - HIJAU */

        .materi-page .materi-card.card-hijau {
            background: #dceee2;
        }

        /* MATERI KEDUA - PINK */

        .materi-page .materi-card.card-pink {
            background: #f7d9df;
        }


        /* =========================================
           GAMBAR MATERI
        ========================================= */

        .materi-card-image {
            width: 100%;
            height: 200px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .materi-card-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .materi-no-image {
            width: 100%;
            height: 100%;

            display: flex;
            justify-content: center;
            align-items: center;

            background: rgba(255, 255, 255, 0.35);
            color: #62776f;

            font-size: 14px;
            font-weight: 500;
        }


        /* =========================================
           ISI CARD
        ========================================= */

        .materi-card-content {
            width: 100%;
            min-width: 0;

            flex: 1;

            padding: 22px 36px 25px;

            display: flex;
            flex-direction: column;
            align-items: flex-start;

            background: transparent;
        }


        /* =========================================
           NOMOR MATERI
        ========================================= */

        .materi-number {
            width: 38px;
            height: 38px;

            margin-bottom: 12px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            background: #28735b;
            color: #ffffff;

            border-radius: 6px;

            font-size: 15px;
            font-weight: 800;
            line-height: 1;
        }

        .materi-number.pink {
            background: #ed5f7d;
        }


        /* =========================================
           JUDUL CARD
        ========================================= */

        .materi-card-content h2 {
            width: 100%;

            margin: 0 0 12px;

            color: #17604a;

            font-size: 22px;
            font-weight: 800;
            line-height: 1.4;

            overflow-wrap: anywhere;
        }


        /* =========================================
           DESKRIPSI CARD
        ========================================= */

        .materi-card-content p {
            width: 100%;

            margin: 0 0 22px;

            color: #62776f;

            font-size: 15px;
            font-weight: 400;
            line-height: 1.75;

            overflow-wrap: anywhere;
        }


        /* =========================================
           AREA TOMBOL
        ========================================= */

        .materi-card-action {
            width: 100%;

            margin-top: auto;

            display: flex;
            align-items: center;
            justify-content: center;

            align-self: stretch;
        }


        /* =========================================
           TOMBOL PELAJARI MATERI
        ========================================= */

        .btn-pelajari-materi {
            width: fit-content;
            min-width: 155px;
            min-height: 45px;

            margin: 0 auto;
            padding: 10px 20px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            background: #ed5f7d;
            color: #ffffff;

            border: none;
            border-radius: 9px;

            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 700;

            text-align: center;
            text-decoration: none;

            cursor: pointer;

            transition:
                background-color 0.2s ease,
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }

        .btn-pelajari-materi:hover {
            background: #db526f;
            color: #ffffff;

            transform: translateY(-1px);

            box-shadow:
                0 7px 15px
                rgba(237, 95, 125, 0.18);
        }

        .btn-pelajari-materi:focus-visible {
            outline: 3px solid #174f3f;
            outline-offset: 3px;
        }


        /* =========================================
           JIKA BELUM ADA MATERI
        ========================================= */

        .materi-kosong {
            grid-column: 1 / -1;

            width: 100%;

            padding: 45px 25px;

            background: #ffffff;

            border: 1px solid #dceee2;
            border-radius: 20px;

            text-align: center;
        }

        .materi-kosong h3 {
            margin: 0 0 12px;

            color: #174f3f;

            font-size: 22px;
            font-weight: 700;
        }

        .materi-kosong p {
            margin: 0;

            color: #62776f;

            font-size: 15px;
            line-height: 1.7;
        }


        /* =========================================
           RESPONSIVE LAPTOP
        ========================================= */

        @media (max-width: 1200px) {

            .materi-page {
                padding: 55px 25px 70px;
            }

            .materi-heading {
                margin-bottom: 42px;
            }

            .materi-heading h1 {
                font-size: 36px;
            }

            .materi-card {
                min-height: 385px;
            }

            .materi-card-image {
                height: 195px;
            }

            .materi-card-content {
                padding: 22px 30px 25px;
            }

            .materi-card-content h2 {
                font-size: 21px;
            }

        }


        /* =========================================
           RESPONSIVE TABLET
        ========================================= */

        @media (max-width: 991.98px) {

            .materi-page {
                min-height: calc(100vh - 78px);
                padding: 50px 20px 65px;
            }

            .materi-heading {
                margin-bottom: 38px;
            }

            .materi-heading h1 {
                font-size: 34px;
            }

            .materi-grid {
                gap: 22px;
            }

            .materi-card-image {
                height: 190px;
            }

            .materi-card-content {
                padding: 22px 24px 25px;
            }

            .materi-card-content h2 {
                font-size: 20px;
            }

            .materi-card-content p {
                font-size: 15px;
            }

        }


        /* =========================================
           RESPONSIVE MOBILE
        ========================================= */

        @media (max-width: 767.98px) {

            .materi-page {
                min-height: calc(100vh - 72px);
                padding: 40px 18px 55px;
            }

            .materi-heading {
                margin-bottom: 32px;
            }

            .materi-heading h1 {
                font-size: 30px;
                line-height: 1.3;
            }

            .materi-heading p {
                font-size: 15px;
            }

            .materi-grid {
                grid-template-columns: 1fr;
                max-width: 500px;
                margin: 0 auto;
                gap: 24px;
            }

            .materi-card {
                min-height: 0;
                border-radius: 18px;
            }

            .materi-card-image {
                height: 220px;
            }

            .materi-card-content {
                padding: 22px 24px 25px;
            }

            .materi-card-content h2 {
                font-size: 21px;
            }

            .materi-card-content p {
                font-size: 15px;
                margin-bottom: 20px;
            }

            .btn-pelajari-materi {
                min-width: 160px;
                min-height: 47px;
            }

        }


        /* =========================================
           RESPONSIVE HP KECIL
        ========================================= */

        @media (max-width: 575.98px) {

            .materi-page {
                padding: 35px 16px 50px;
            }

            .materi-heading {
                margin-bottom: 28px;
            }

            .materi-heading h1 {
                font-size: 28px;
            }

            .materi-grid {
                max-width: 420px;
            }

            .materi-card-image {
                height: 190px;
            }

            .materi-card-content {
                padding: 21px 20px 23px;
            }

            .materi-card-content h2 {
                font-size: 20px;
            }

            .btn-pelajari-materi {
                min-width: 155px;
                min-height: 45px;
            }

        }


        /* =========================================
           RESPONSIVE HP SANGAT KECIL
        ========================================= */

        @media (max-width: 380px) {

            .materi-page {
                padding: 32px 13px 45px;
            }

            .materi-heading h1 {
                font-size: 26px;
            }

            .materi-card-image {
                height: 175px;
            }

            .materi-card-content {
                padding: 20px 18px 22px;
            }

            .materi-card-content h2 {
                font-size: 19px;
            }

            .materi-number {
                width: 36px;
                height: 36px;
                font-size: 14px;
            }

            .btn-pelajari-materi {
                min-width: 150px;
                min-height: 45px;
            }

        }
    </style>
</head>

<body>

    <!-- HEADER BAKAWAN -->
    @include('components.header')


    <!-- =========================================
         HALAMAN MATERI SISWA
    ========================================= -->

    <main class="materi-page">

        <div class="materi-container">


            <!-- JUDUL HALAMAN -->

            <section class="materi-heading">

                <h1>
                    Materi <span>Pembelajaran</span>
                </h1>

                <p>
                    Pilih materi yang ingin kamu pelajari.
                </p>

            </section>


            <!-- =================================
                 DAFTAR CARD MATERI
            ================================== -->

            <div class="materi-grid">

                @forelse ($materi as $item)

                    <article class="materi-card {{ $loop->iteration % 2 == 0 ? 'card-pink' : 'card-hijau' }}">


                        {{-- GAMBAR MATERI --}}

                        <div class="materi-card-image">

                            @if ($item->gambar)

                                <img
                                    src="{{ asset('storage/' . $item->gambar) }}"
                                    alt="{{ $item->judul }}"
                                >

                            @else

                                <div class="materi-no-image">
                                    Tidak Ada Gambar
                                </div>

                            @endif

                        </div>


                        {{-- ISI CARD MATERI --}}

                        <div class="materi-card-content">


                            {{-- NOMOR MATERI OTOMATIS --}}

                            <div class="materi-number {{ $loop->iteration % 2 == 0 ? 'pink' : '' }}">

                                {{ $loop->iteration }}

                            </div>


                            {{-- JUDUL MATERI --}}

                            <h2>
                                {{ $item->judul }}
                            </h2>


                            {{-- DESKRIPSI MATERI --}}

                            <p>
                                {{ $item->deskripsi ?: 'Belum ada deskripsi materi.' }}
                            </p>


                            {{-- TOMBOL PELAJARI MATERI --}}

                            <div class="materi-card-action">

                                <a
                                    href="{{ route('materi.siswa.show', $item->id) }}"
                                    class="btn-pelajari-materi"
                                >

                                    Pelajari Materi

                                </a>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="materi-kosong">

                        <h3>
                            Belum ada materi pembelajaran.
                        </h3>

                        <p>
                            Silakan tunggu guru menambahkan materi.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </main>


    <!-- BOOTSTRAP JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>
