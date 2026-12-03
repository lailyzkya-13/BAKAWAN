<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Petualangan Bangau | BAKAWAN</title>

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    @vite([
        'resources/css/game-3d.css',
        'resources/js/game/petualangan-3d.js'
    ])

    <style>
        [hidden] {
            display: none !important;
        }

        .intro-screen {
            max-width: 1000px;
            margin: 25px auto;
            padding: 30px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 8px 30px #65465315;
        }

        .intro-heading {
            text-align: center;
            margin-bottom: 25px;
        }

        .intro-heading h1 {
            color: #416b50;
            font-size: clamp(25px, 4vw, 42px);
            margin: 10px 0;
        }

        .intro-heading p {
            line-height: 1.8;
            color: #75616a;
        }

        .intro-cover {
            padding: 45px 20px;
            background: linear-gradient(
                160deg,
                #e2f1e1,
                #fff0f4
            );
            border-radius: 22px;
            text-align: center;
        }

        .intro-cover .bird-symbol {
            font-size: 85px;
        }

        .intro-button {
            border: none;
            background: #548369;
            color: white;
            padding: 15px 28px;
            border-radius: 13px;
            font-family: inherit;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
        }

        .intro-button:hover {
            background: #416b50;
        }

        .intro-button.secondary {
            background: #f7dce5;
            color: #914865;
        }

        .intro-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 25px;
        }

        .video-area {
            width: 100%;
            background: #233d32;
            border-radius: 18px;
            overflow: hidden;
        }

        .video-area video {
            width: 100%;
            aspect-ratio: 16 / 9;
            display: block;
            object-fit: contain;
        }

        .video-placeholder {
            aspect-ratio: 16 / 9;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 25px;
            color: white;
            text-align: center;
        }

        .video-placeholder span {
            font-size: 50px;
        }

        .guide-title {
            color: #416b50;
            margin-top: 30px;
            margin-bottom: 15px;
        }

        .guide-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .guide-card {
            padding: 20px;
            background: #fff5f3;
            border: 1px solid #f2dce2;
            border-radius: 16px;
        }

        .guide-card .guide-icon {
            font-size: 28px;
        }

        .guide-card h3 {
            color: #914865;
            margin: 8px 0;
            font-size: 16px;
        }

        .guide-card p {
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .rules-box {
            padding: 20px;
            background: #eaf3e9;
            border-radius: 16px;
            margin-top: 20px;
            line-height: 1.9;
        }

        .rules-box h3 {
            color: #416b50;
            margin-top: 0;
        }

        .mission-target-card {
            padding: 20px;
            border-radius: 16px;
            background: #fff1f5;
            margin: 12px 0;
            line-height: 1.8;
        }

        .mission-target-card h3 {
            color: #914865;
            margin: 0 0 8px;
        }

        .mission-number {
            display: inline-block;
            background: #f5d8e3;
            color: #914865;
            border-radius: 30px;
            padding: 7px 20px;
            font-weight: 700;
        }

        @media (max-width: 600px) {
            .intro-screen {
                padding: 18px;
                margin: 15px auto;
            }

            .guide-grid {
                grid-template-columns: 1fr;
            }

            .intro-cover {
                padding: 25px 15px;
            }

            .intro-actions {
                flex-direction: column;
            }

            .intro-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<main class="game-page">

    <!-- HEADER -->
    <header class="game-header">

        <div class="game-brand">
            <h1>Petualangan Bangau</h1>
            <p>Jelajahi Ekosistem Lahan Basah</p>
        </div>

        <a href="{{ route('aktivitas') }}"
           class="btn-kembali">
            Kembali
        </a>

    </header>


    <!-- HALAMAN 1: PEMBUKA -->
    <section id="screenHome"
             class="intro-screen">

        <div class="intro-heading">

            <span class="mission-number">
                BAKAWAN
            </span>

            <h1>Petualangan Si Bangau</h1>

            <p>
                Belajar Asyik Kenali Alam
                dan Warisan Banua
            </p>

        </div>

        <div class="intro-cover">

            <div class="bird-symbol">🕊️</div>

            <h2>Halo, Penjelajah Cilik!</h2>

            <p>
                Si Bangau membutuhkan bantuanmu
                untuk menjelajahi ekosistem
                lahan basah Kalimantan Selatan.
            </p>

            <p>
                Kenali makhluk hidup, pelajari
                hubungan dalam ekosistem,
                dan bantu menjaga lingkungan sungai.
            </p>

            <div class="intro-actions">

                <button type="button"
                        id="btnStart"
                        class="intro-button">
                    Mulai Petualangan
                </button>

            </div>

        </div>

    </section>


    <!-- HALAMAN 2: VIDEO DAN PETUNJUK -->
    <section id="screenTutorial"
             class="intro-screen"
             hidden>

        <div class="intro-heading">

            <span class="mission-number">
                CARA BERMAIN
            </span>

            <h1>Video Tutorial Permainan</h1>

            <p>
                Pelajari cara mengendalikan Si Bangau
                sebelum memulai petualangan.
            </p>

        </div>

        <div class="video-area">

            @if(file_exists(public_path('videos/game/tutorial-bangau.mp4')))

                <video id="tutorialVideo"
                       controls
                       playsinline
                       preload="metadata">

                    <source
                        src="{{ asset('videos/game/tutorial-bangau.mp4') }}"
                        type="video/mp4">

                    Browser tidak mendukung video.

                </video>

            @else

                <div class="video-placeholder">

                    <span>▶</span>

                    <h3>Video Tutorial Petualangan Bangau</h3>

                    <p>
                        Video tutorial belum tersedia.
                        Pelajari petunjuk tertulis
                        di bawah ini.
                    </p>

                </div>

            @endif

        </div>


        <h2 class="guide-title">
            Cara Mengendalikan Si Bangau
        </h2>

        <div class="guide-grid">

            <article class="guide-card">

                <span class="guide-icon">👆</span>

                <h3>1. Bergerak</h3>

                <p>
                    Klik lokasi tujuan menggunakan
                    touchpad laptop atau sentuh lokasi
                    pada layar HP. Si Bangau akan
                    bergerak menuju lokasi tersebut.
                </p>

            </article>


            <article class="guide-card">

                <span class="guide-icon">🕹️</span>

                <h3>2. Menggunakan Joystick</h3>

                <p>
                    Pada HP, geser joystick di bagian
                    kiri bawah layar untuk mengarahkan
                    Si Bangau. Lepaskan joystick
                    untuk berhenti.
                </p>

            </article>


            <article class="guide-card">

                <span class="guide-icon">🔄</span>

                <h3>3. Mengatur Kamera</h3>

                <p>
                    Klik dan tahan touchpad, kemudian
                    geser untuk melihat lingkungan
                    dari arah yang berbeda.
                    Pada HP, sentuh dan geser layar.
                </p>

            </article>


            <article class="guide-card">

                <span class="guide-icon">🔍</span>

                <h3>4. Mengatur Jarak Kamera</h3>

                <p>
                    Gunakan gerakan scroll dua jari
                    pada touchpad untuk mendekatkan
                    atau menjauhkan kamera.
                </p>

            </article>


            <article class="guide-card">

                <span class="guide-icon">🪽</span>

                <h3>5. Terbang</h3>

                <p>
                    Tekan tombol Terbang agar
                    Si Bangau terbang.
                    Arahkan bangau menuju
                    lokasi yang diinginkan.
                </p>

            </article>


            <article class="guide-card">

                <span class="guide-icon">⬇️</span>

                <h3>6. Mendarat</h3>

                <p>
                    Tekan tombol Turun untuk
                    mendaratkan Si Bangau sebelum
                    berinteraksi dengan objek.
                </p>

            </article>


            <article class="guide-card">

                <span class="guide-icon">✋</span>

                <h3>7. Berinteraksi dengan Objek</h3>

                <p>
                    Dekati objek yang ingin diperiksa,
                    kemudian tekan tombol Aksi
                    untuk mengambil atau
                    mempelajari objek tersebut.
                </p>

            </article>


            <article class="guide-card">

                <span class="guide-icon">❓</span>

                <h3>8. Menjawab Pertanyaan</h3>

                <p>
                    Dekati objek pertanyaan,
                    tekan Aksi, baca pertanyaan,
                    lalu pilih jawaban yang benar.
                </p>

            </article>

        </div>


        <div class="rules-box">

            <h3>Aturan Petualangan</h3>

            <ol>

                <li>
                    Selesaikan seluruh target
                    pada setiap misi.
                </li>

                <li>
                    Kumpulkan objek untuk
                    mendapatkan skor.
                </li>

                <li>
                    Jawab pertanyaan berdasarkan
                    materi yang telah dipelajari.
                </li>

                <li>
                    Hindari rintangan yang dapat
                    mengurangi nyawa Si Bangau.
                </li>

                <li>
                    Setiap misi dimulai dengan
                    tiga nyawa.
                </li>

                <li>
                    Capai bendera tujuan setelah
                    seluruh target selesai.
                </li>

                <li>
                    Selesaikan ketiga misi untuk
                    mendapatkan hasil akhir.
                </li>

            </ol>

        </div>

        <div class="intro-actions">

            <button type="button"
                    id="btnBackHome"
                    class="intro-button secondary">
                Kembali
            </button>

            <button type="button"
                    id="btnToMission"
                    class="intro-button">
                Saya Sudah Mengerti
            </button>

        </div>

    </section>


    <!-- HALAMAN 3: PETUNJUK MISI -->
    <section id="screenMission"
             class="intro-screen"
             hidden>

        <div class="intro-heading">

            <span class="mission-number"
                  id="introMissionNumber">
                MISI 1
            </span>

            <h1 id="introMissionTitle">
                Kenali Lingkungan
            </h1>

            <p id="introMissionDescription">
                Bantu Si Bangau mengenali komponen
                biotik dan abiotik di lingkungan
                lahan basah.
            </p>

        </div>


        <!-- VIDEO PENGARAHAN MISI -->
        <div class="video-area"
             id="missionVideoArea">

            @if(file_exists(public_path('videos/game/misi-1.mp4')))

                <video id="missionVideo"
                       controls
                       playsinline
                       preload="metadata">

                    <source
                        src="{{ asset('videos/game/misi-1.mp4') }}"
                        type="video/mp4">

                </video>

            @else

                <div class="video-placeholder">

                    <span>▶</span>

                    <h3>Pengarahan Misi 1</h3>

                    <p>
                        Video pengarahan belum tersedia.
                        Baca target misi berikut.
                    </p>

                </div>

            @endif

        </div>


        <h2 class="guide-title">
            Target yang Harus Diselesaikan
        </h2>

        <div id="introMissionTargets">

            <article class="mission-target-card">

                <h3>🐟 Kumpulkan 5 Ikan</h3>

                <p>
                    Temukan ikan di sekitar sungai.
                    Dekati ikan dan tekan tombol Aksi.
                </p>

            </article>

            <article class="mission-target-card">

                <h3>❓ Jawab 4 Pertanyaan</h3>

                <p>
                    Temukan objek pertanyaan
                    mengenai komponen biotik
                    dan abiotik.
                </p>

            </article>

            <article class="mission-target-card">

                <h3>⚠️ Hindari Rintangan</h3>

                <p>
                    Hindari sampah dan batu
                    yang menjadi rintangan.
                    Jaga tiga nyawa Si Bangau.
                </p>

            </article>

            <article class="mission-target-card">

                <h3>🚩 Capai Bendera Tujuan</h3>

                <p>
                    Setelah seluruh ikan dan
                    pertanyaan selesai, pergilah
                    menuju bendera tujuan.
                </p>

            </article>

        </div>

        <div class="intro-actions">

            <button type="button"
                    id="btnBackTutorial"
                    class="intro-button secondary">
                Lihat Tutorial Lagi
            </button>

            <button type="button"
                    id="btnPlayMission"
                    class="intro-button">
                Mulai Misi 1
            </button>

        </div>

    </section>


    <!-- HALAMAN 4: GAME 3D -->
    <section id="screenGame" hidden>

        <section id="game-container">

            <div id="game-world"></div>


            <!-- INFORMASI MISI -->
            <div class="mission-panel">

                <span class="mission-label"
                      id="levelLabel">
                    MISI 1
                </span>

                <h2 id="levelTitle">
                    Kenali Lingkungan
                </h2>

                <p id="mission-text">
                    Jelajahi lingkungan lahan basah.
                </p>

                <div id="missionTargets"></div>

            </div>


            <!-- SKOR -->
            <div class="score-panel">

                Skor:
                <span id="score">0</span>

            </div>


            <!-- PETUNJUK LANGSUNG -->
            <div class="game-hint"
                 id="game-hint">

                Klik atau sentuh lokasi
                untuk bergerak.

            </div>


            <!-- JOYSTICK -->
            <div class="joystick"
                 id="joystick">

                <div class="joystick-knob"
                     id="joystick-knob">
                </div>

            </div>


            <!-- TOMBOL KONTROL -->
            <div class="game-actions">

                <button type="button"
                        id="btn-fly">
                    Terbang
                </button>

                <button type="button"
                        id="btn-land">
                    Turun
                </button>

                <button type="button"
                        id="btn-action">
                    Aksi
                </button>

            </div>

        </section>


        <div class="game-instructions">

            <h3>Petunjuk Singkat</h3>

            <p>
                Klik atau sentuh lokasi untuk bergerak.
                Dekati objek dan tekan Aksi.
            </p>

            <div class="intro-actions">

                <button type="button"
                        id="btnShowTutorial"
                        class="intro-button secondary">
                    Lihat Cara Bermain
                </button>

            </div>

        </div>

    </section>

</main>


<!-- DATA MISI DARI DATABASE -->
<script>

    window.BANGAU_MISSIONS =
        {{ Illuminate\Support\Js::from($daftarMisi ?? []) }};

    window.BANGAU_ASSET_BASE = {

        models: "{{ asset('models/game-bangau') }}",

        textures: "{{ asset('textures/game-bangau') }}",

        audio: "{{ asset('audio/game-bangau') }}",

        videos: "{{ asset('videos/game') }}"

    };

</script>


<!-- NAVIGASI HALAMAN PERMAINAN -->
<script>

    document.addEventListener('DOMContentLoaded', function () {

        const screens = [
            'screenHome',
            'screenTutorial',
            'screenMission',
            'screenGame'
        ];

        let gameStarted = false;

        function showScreen(screenId) {

            document.querySelectorAll('video')
                .forEach(function (video) {
                    video.pause();
                });

            screens.forEach(function (id) {

                document.getElementById(id).hidden =
                    id !== screenId;

            });

            window.scrollTo(0, 0);

            if (screenId === 'screenGame') {

                requestAnimationFrame(function () {

                    window.dispatchEvent(
                        new Event('resize')
                    );

                });

            }

        }


        // PEMBUKA KE TUTORIAL
        document.getElementById('btnStart')
            .addEventListener('click', function () {

                showScreen('screenTutorial');

            });


        // TUTORIAL KE PEMBUKA
        document.getElementById('btnBackHome')
            .addEventListener('click', function () {

                showScreen('screenHome');

            });


        // TUTORIAL KE PETUNJUK MISI
        document.getElementById('btnToMission')
            .addEventListener('click', function () {

                if (gameStarted) {

                    showScreen('screenGame');

                } else {

                    showScreen('screenMission');

                }

            });


        // PETUNJUK MISI KE TUTORIAL
        document.getElementById('btnBackTutorial')
            .addEventListener('click', function () {

                showScreen('screenTutorial');

            });


        // MULAI PERMAINAN
        document.getElementById('btnPlayMission')
            .addEventListener('click', function () {

                gameStarted = true;

                showScreen('screenGame');

            });


        // LIHAT TUTORIAL KEMBALI
        document.getElementById('btnShowTutorial')
            .addEventListener('click', function () {

                document.getElementById('btnToMission')
                    .textContent = 'Kembali ke Permainan';

                showScreen('screenTutorial');

            });

    });

</script>

</body>
</html>