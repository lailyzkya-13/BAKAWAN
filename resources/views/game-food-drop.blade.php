<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Misi Satwa Banua | BAKAWAN</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/header.css') }}">

    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <link rel="stylesheet" href="{{ asset('css/game-food-drop.css') }}">

    <link rel="stylesheet" href="{{ asset('css/game-food-drop-payment.css') }}">

    <style>
        /* ==========================================
       PERBAIKAN INPUT PIN PEMAIN
    =========================================== */

        #identity .fd-password-field {
            position: relative !important;
            display: block !important;
            width: 100%;
            padding: 0 !important;
        }

        #identity .fd-password-field input {
            display: block;
            width: 100%;
            box-sizing: border-box;
            margin: 0 !important;
            padding-right: 80px !important;
        }

        #identity .fd-password-toggle {
            position: absolute !important;
            top: 50% !important;
            right: 10px !important;
            bottom: auto !important;
            left: auto !important;

            transform: translateY(-50%) !important;

            width: 44px;
            height: 44px;
            padding: 0 !important;
            margin: 0 !important;

            display: flex !important;
            align-items: center;
            justify-content: center;

            border: none;
            border-radius: 12px;
            background: #f9dce6;
            color: #b34870;

            cursor: pointer;
            line-height: 1;
            z-index: 2;

            transition: background 0.2s ease;
        }

        #identity .fd-password-toggle i {
            font-size: 20px;
            line-height: 1;
            margin: 0;
        }

        #identity .fd-password-toggle:hover {
            background: #f3cbd9;
        }

        #identity .fd-password-toggle:focus-visible {
            outline: 2px solid #b34870;
            outline-offset: 2px;
        }

        #identity .fd-password-field input::-ms-reveal,
        #identity .fd-password-field input::-ms-clear {
            display: none;
        }

        @media (max-width: 576px) {
            #identity .fd-password-toggle {
                width: 36px;
                height: 36px;
                right: 8px !important;
                border-radius: 10px;
            }

            #identity .fd-password-toggle i {
                font-size: 18px;
            }

            #identity .fd-password-field input {
                padding-right: 60px !important;
            }
        }
    </style>

</head>

<body class="fd-body">

    @include('components.header')

    <main id="foodDropApp" class="fd-app">

        <!-- ==========================================
         01. NAVIGASI ATAS
    =========================================== -->

        <div class="fd-topbar">

            <a href="{{ route('aktivitas') }}" id="exitActivity" class="fd-btn fd-secondary">

                Aktivitas

            </a>

            <div class="fd-topbar-right">

                <span id="timeLabel" class="fd-time-label">
                </span>

                <div class="fd-wallet">

                    <img src="{{ asset('assets/food-drop/ui/koin.png') }}" alt="Koin">

                    <strong id="wallet">0</strong>

                    <button id="topUpButton" type="button" class="fd-wallet-add" title="Tambah Koin"
                        aria-label="Tambah Koin" disabled>

                        <i class="bi bi-plus-lg"></i>

                    </button>

                </div>

                <button id="musicToggle" type="button" class="fd-icon-btn" aria-label="Musik">

                    <img id="musicIcon" src="{{ asset('assets/food-drop/ui/musik-off.png') }}" alt="Musik">

                </button>

                <button id="settingsButton" type="button" class="fd-icon-btn" aria-label="Pengaturan">

                    <i class="bi bi-gear-fill"></i>

                </button>

            </div>

        </div>


        <!-- ==========================================
         02. MENU UTAMA
    =========================================== -->

        <section id="home" class="fd-screen">

            <div class="fd-home">

                <div class="fd-home-art">

                    <img id="homeCharacter" src="{{ asset('assets/food-drop/characters/bangau.png') }}"
                        alt="Karakter Bangau">

                </div>

                <div class="fd-home-content">

                    <span class="fd-label">
                        GAME EDUKASI IPAS
                    </span>

                    <h1>
                        Misi Satwa
                        <span>Banua</span>
                    </h1>

                    <p>
                        Tangkap makanan, kumpulkan koin,
                        dan jelajahi ekosistem lahan basah!
                    </p>

                    <div class="fd-record">

                        Rekor tertinggi:

                        <strong id="bestScore">0</strong>

                    </div>

                    <p id="playerInfo">
                        Belum ada pemain
                    </p>

                    <div id="playerAccountInfo" class="fd-account-info" hidden>

                        <span>Kode Pemain</span>

                        <strong id="activePlayerCode"></strong>

                        <button id="copyPlayerCode" type="button" class="fd-icon-btn" aria-label="Salin kode pemain">

                            <i class="bi bi-copy"></i>

                        </button>

                    </div>

                    <div class="fd-menu">

                        <button id="startButton" class="fd-btn fd-primary">

                            <i class="bi bi-play-fill"></i>
                            Mulai Bermain

                        </button>

                        <button id="collectionButton" class="fd-btn fd-secondary">

                            <i class="bi bi-grid-fill"></i>
                            Koleksi Karakter

                        </button>

                        <button id="shopButton" class="fd-btn fd-secondary">

                            <i class="bi bi-bag-fill"></i>
                            Toko Karakter

                        </button>

                        <button id="homeTopUpButton" class="fd-btn fd-secondary" disabled>

                            <i class="bi bi-wallet2"></i>
                            Top Up Koin

                        </button>

                        <button id="tutorialButton" class="fd-btn fd-secondary">

                            <i class="bi bi-book-fill"></i>
                            Cara Bermain

                        </button>

                        <button id="changePlayerButton" class="fd-btn fd-secondary">

                            <i class="bi bi-person-fill"></i>
                            Ganti Pemain

                        </button>

                    </div>

                </div>

            </div>

        </section>


        <!-- ==========================================
         03. PENDAFTARAN DAN LOGIN PEMAIN
    =========================================== -->

        <section id="identity" class="fd-screen" hidden>

            <div class="fd-card fd-small-card">

                <div class="fd-heading">

                    <span class="fd-label">
                        IDENTITAS PEMAIN
                    </span>

                    <h2>Halo, Sahabat Satwa!</h2>

                    <p>
                        Buat akun atau masuk untuk menyimpan
                        progres, karakter, dan saldo koinmu.
                    </p>

                </div>

                <div class="fd-auth-tabs">

                    <button id="registerTab" type="button" class="fd-auth-tab active">

                        <i class="bi bi-person-plus"></i>
                        Daftar Baru

                    </button>

                    <button id="loginTab" type="button" class="fd-auth-tab" disabled>

                        <i class="bi bi-box-arrow-in-right"></i>
                        Masuk Akun

                    </button>

                </div>


                <!-- FORM PENDAFTARAN -->

                <form id="identityForm">

                    <label for="playerName">
                        Nama Lengkap
                    </label>

                    <input id="playerName" name="name" type="text" maxlength="100" autocomplete="name" required
                        placeholder="Masukkan nama lengkap">

                    <label for="playerClass">
                        Kelas
                    </label>

                    <input id="playerClass" name="className" type="text" maxlength="30" required
                        placeholder="Contoh: V A">

                    <label for="playerSchoolCode">
                        Token Guru
                    </label>

                    <input id="playerSchoolCode" name="schoolCode" type="text" maxlength="100" autocomplete="off"
                        required placeholder="Masukkan token dari guru">

                    <label for="playerPin">
                        Buat PIN Pemain
                    </label>

                    <div class="fd-password-field">

                        <input id="playerPin" name="pin" type="password" inputmode="numeric" autocomplete="new-password"
                            minlength="6" maxlength="6" pattern="[0-9]{6}" required placeholder="Buat PIN 6 angka">

                        <button id="toggleRegisterPin" type="button" class="fd-password-toggle"
                            aria-label="Tampilkan PIN">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                    <label for="playerPinConfirmation">
                        Konfirmasi PIN
                    </label>

                    <div class="fd-password-field">

                        <input id="playerPinConfirmation" type="password" inputmode="numeric"
                            autocomplete="new-password" minlength="6" maxlength="6" pattern="[0-9]{6}" required
                            placeholder="Ulangi PIN">

                        <button id="toggleConfirmationPin" type="button" class="fd-password-toggle"
                            aria-label="Tampilkan konfirmasi PIN">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                    <div class="fd-notice">

                        <i class="bi bi-shield-check"></i>

                        Ingat nama lengkap dan PIN yang kamu buat.
                        Kamu dapat masuk kembali menggunakan
                        nama lengkap atau kode pemain beserta PIN.

                    </div>

                    <p id="registerError" class="fd-form-error" role="alert" hidden>
                    </p>

                    <div class="fd-actions">

                        <button type="button" data-home class="fd-btn fd-secondary">

                            Kembali

                        </button>

                        <button id="registerSubmit" type="submit" class="fd-btn fd-primary" disabled>

                            <i class="bi bi-person-check"></i>
                            Buat Akun

                        </button>

                    </div>

                </form>


                <!-- FORM LOGIN PEMAIN -->

                <form id="playerLoginForm" hidden>

                    <label for="loginPlayerCode">
                        Nama Lengkap / Kode Pemain
                    </label>

                    <input id="loginPlayerCode" name="playerCode" type="text" maxlength="100" autocomplete="username"
                        autocapitalize="off" spellcheck="false" required
                        placeholder="Masukkan nama lengkap atau kode pemain">

                    <p class="fd-muted">

                        Gunakan nama lengkap sesuai pendaftaran
                        atau kode pemain yang kamu miliki.

                    </p>

                    <label for="loginPlayerPin">
                        PIN Pemain
                    </label>

                    <div class="fd-password-field">

                        <input id="loginPlayerPin" name="pin" type="password" inputmode="numeric"
                            autocomplete="current-password" minlength="6" maxlength="6" pattern="[0-9]{6}" required
                            placeholder="Masukkan PIN 6 angka">

                        <button id="toggleLoginPin" type="button" class="fd-password-toggle" aria-label="Tampilkan PIN">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                    <p id="loginError" class="fd-form-error" role="alert" hidden>
                    </p>

                    <div class="fd-actions">

                        <button type="button" data-home class="fd-btn fd-secondary">

                            Kembali

                        </button>

                        <button id="loginSubmit" type="submit" class="fd-btn fd-primary" disabled>

                            <i class="bi bi-box-arrow-in-right"></i>
                            Masuk

                        </button>

                    </div>

                    <button id="forgotPlayerPin" type="button" class="fd-text-button">

                        Lupa PIN pemain?

                    </button>

                </form>

            </div>

        </section>


        <!-- ==========================================
         04. AKUN BERHASIL DIBUAT
    =========================================== -->

        <section id="accountSuccess" class="fd-screen" hidden>

            <div class="fd-card fd-small-card fd-account-success">

                <div class="fd-success-icon">

                    <i class="bi bi-person-check-fill"></i>

                </div>

                <div class="fd-heading">

                    <span class="fd-label">
                        PENDAFTARAN BERHASIL
                    </span>

                    <h2>Selamat Datang!</h2>

                    <p>
                        Akun Sahabat Satwa berhasil dibuat.
                    </p>

                </div>

                <div class="fd-player-code-card">

                    <span>Kode Pemain Kamu</span>

                    <strong id="newPlayerCode"></strong>

                    <button id="copyNewPlayerCode" type="button" class="fd-btn fd-secondary">

                        <i class="bi bi-copy"></i>
                        Salin Kode

                    </button>

                </div>

                <div class="fd-notice">

                    Kamu dapat masuk kembali menggunakan
                    nama lengkap atau kode pemain beserta PIN.

                    Simpan kode pemain sebagai cadangan.
                    Jangan membagikan PIN kepada orang lain.

                </div>

                <div class="fd-actions">

                    <button id="accountContinue" type="button" class="fd-btn fd-primary">

                        Lanjutkan

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </div>

            </div>

        </section>


        <!-- ==========================================
         05. VIDEO TUTORIAL
    =========================================== -->

        <section id="tutorial" class="fd-screen" hidden>

            <div class="fd-card">

                <div class="fd-heading">

                    <span class="fd-label">
                        CARA BERMAIN
                    </span>

                    <h2>Yuk, Pelajari Cara Bermain!</h2>

                    <p>
                        Pahami aturan sebelum
                        memulai petualangan.
                    </p>

                </div>

                <div id="tutorialVideo" class="fd-video">
                </div>

                <div class="fd-guide-grid">

                    <article class="fd-guide">

                        <i class="bi bi-arrows"></i>

                        <h3>1. Gerakkan Karakter</h3>

                        <p>
                            Geser jari pada layar HP
                            atau gerakkan pointer
                            menggunakan touchpad laptop.
                        </p>

                    </article>

                    <article class="fd-guide">

                        <img src="{{ asset('assets/food-drop/obstacles/ikan-kecil.png') }}" alt="Ikan">

                        <h3>2. Tangkap Makanan</h3>

                        <p>
                            Tangkap makanan yang sesuai
                            dengan karakter.
                            Setiap makanan memberikan
                            10 skor.
                        </p>

                    </article>

                    <article class="fd-guide">

                        <img src="{{ asset('assets/food-drop/obstacles/botol-plastik.png') }}" alt="Botol plastik">

                        <h3>3. Hindari Sampah</h3>

                        <p>
                            Hindari sampah dan makanan
                            yang tidak sesuai.
                            Nyawa akan berkurang
                            jika tertangkap.
                        </p>

                    </article>

                    <article class="fd-guide">

                        <img src="{{ asset('assets/food-drop/ui/koin.png') }}" alt="Koin">

                        <h3>4. Kumpulkan Koin</h3>

                        <p>
                            Setiap koin emas memberikan
                            5 koin virtual.
                            Gunakan untuk membeli
                            karakter baru.
                        </p>

                    </article>

                    <article class="fd-guide">

                        <img src="{{ asset('assets/food-drop/ui/hati.png') }}" alt="Nyawa">

                        <h3>5. Jaga Nyawa</h3>

                        <p>
                            Kamu memiliki tiga nyawa.
                            Jika nyawa habis,
                            ulangi misi.
                        </p>

                    </article>

                    <article class="fd-guide">

                        <i class="bi bi-question-circle-fill"></i>

                        <h3>6. Jawab Pertanyaan</h3>

                        <p>
                            Jawab pertanyaan tentang
                            ekosistem.
                            Jawaban benar memberikan
                            20 skor.
                        </p>

                    </article>

                </div>

                <div class="fd-actions">

                    <button id="tutorialBack" class="fd-btn fd-secondary">

                        Kembali

                    </button>

                    <button id="tutorialContinue" class="fd-btn fd-primary">

                        Saya Sudah Mengerti

                    </button>

                </div>

            </div>

        </section>


        <!-- ==========================================
         06. PILIH DAN TOKO KARAKTER
    =========================================== -->

        <section id="characters" class="fd-screen" hidden>

            <div class="fd-card">

                <div class="fd-heading">

                    <span class="fd-label">
                        KARAKTER
                    </span>

                    <h2 id="characterTitle">
                        Pilih Karaktermu
                    </h2>

                    <p id="characterSubtitle"></p>

                </div>

                <div id="characterGrid" class="fd-character-grid">
                </div>

                <div class="fd-actions">

                    <button data-home class="fd-btn fd-secondary">

                        Kembali

                    </button>

                    <button id="characterTopUpButton" type="button" class="fd-btn fd-secondary" disabled>

                        <i class="bi bi-plus-circle"></i>
                        Tambah Koin

                    </button>

                    <button id="openShop" class="fd-btn fd-primary">

                        Toko Karakter

                    </button>

                </div>

            </div>

        </section>


        <!-- ==========================================
         07. DETAIL KARAKTER
    =========================================== -->

        <section id="detail" class="fd-screen" hidden>

            <div class="fd-card fd-detail">

                <div class="fd-detail-art">

                    <img id="detailImage" alt="Karakter">

                </div>

                <div>

                    <span class="fd-label">
                        KENALI KARAKTER
                    </span>

                    <h2 id="detailName"></h2>

                    <p id="detailDescription"></p>

                    <div id="detailStatus" class="fd-notice">
                    </div>

                    <div id="detailPrice" class="fd-price">
                    </div>

                    <p>

                        <strong>Habitat:</strong>

                        <span id="detailHabitat"></span>

                    </p>

                    <h3 class="fd-good">
                        Makanan yang Harus Ditangkap
                    </h3>

                    <div id="detailFood" class="fd-object-grid">
                    </div>

                    <h3 class="fd-danger">
                        Benda yang Harus Dihindari
                    </h3>

                    <div id="detailDanger" class="fd-object-grid">
                    </div>

                    <div class="fd-actions">

                        <button id="detailBack" class="fd-btn fd-secondary">

                            Kembali

                        </button>

                        <button id="detailTopUpButton" type="button" class="fd-btn fd-secondary" disabled>

                            <i class="bi bi-wallet2"></i>
                            Tambah Koin

                        </button>

                        <button id="detailPlay" class="fd-btn fd-primary">

                            Lanjutkan

                        </button>

                    </div>

                </div>

            </div>

        </section>


        <!-- ==========================================
         08. PENGARAHAN MISI
    =========================================== -->

        <section id="mission" class="fd-screen" hidden>

            <div class="fd-card">

                <div class="fd-heading">

                    <span id="missionLabel" class="fd-label">
                    </span>

                    <h2 id="missionTitle"></h2>

                    <p id="missionDescription"></p>

                </div>

                <div id="missionVideo" class="fd-video">
                </div>

                <div class="fd-target-grid">

                    <article class="fd-guide">

                        <i class="bi bi-bullseye"></i>

                        <h3>Target Makanan</h3>

                        <strong id="targetFood" class="fd-number">
                        </strong>

                    </article>

                    <article class="fd-guide">

                        <i class="bi bi-question-circle"></i>

                        <h3>Target Pertanyaan</h3>

                        <strong id="targetQuiz" class="fd-number">
                        </strong>

                    </article>

                    <article class="fd-guide">

                        <img src="{{ asset('assets/food-drop/ui/hati.png') }}" alt="Nyawa">

                        <h3>Nyawa</h3>

                        <strong class="fd-number">3</strong>

                    </article>

                </div>

                <h3 class="fd-good">
                    Tangkap makanan berikut:
                </h3>

                <div id="missionFood" class="fd-object-grid">
                </div>

                <div class="fd-notice">

                    Hindari sampah dan makanan
                    yang tidak sesuai dengan
                    karakter pilihanmu.

                </div>

                <div class="fd-actions">

                    <button id="missionBack" class="fd-btn fd-secondary">

                        Kembali

                    </button>

                    <button id="playMission" class="fd-btn fd-primary">

                        Mulai Misi

                    </button>

                </div>

            </div>

        </section>


        <!-- ==========================================
         09. AREA GAMEPLAY
    =========================================== -->

        <section id="game" class="fd-screen" hidden>

            <div class="fd-game-shell">

                <div class="fd-hud">

                    <button id="pauseButton" class="fd-icon-btn" aria-label="Jeda">

                        <img src="{{ asset('assets/food-drop/ui/pause.png') }}" alt="Pause">

                    </button>

                    <div class="fd-stat">

                        <small>Misi</small>

                        <strong id="hudMission">1</strong>

                    </div>

                    <div class="fd-stat">

                        <small>Skor</small>

                        <strong id="hudScore">0</strong>

                    </div>

                    <div id="hudLives" class="fd-lives" aria-label="Sisa nyawa">
                    </div>

                    <div class="fd-stat">

                        <small>Koin Misi</small>

                        <strong id="hudCoins">0</strong>

                    </div>

                </div>

                <div class="fd-progress">

                    <div class="fd-progress-text">

                        <span id="foodProgress"></span>

                        <span id="quizProgress"></span>

                    </div>

                    <div class="fd-progress-track">

                        <div id="progressFill"></div>

                    </div>

                </div>

                <div id="gameArea" class="fd-game-area" tabindex="0" aria-label="Area permainan">

                    <div id="fallingObjects"></div>

                    <div id="gameMessage" class="fd-game-message">
                    </div>

                    <img id="gameCharacter" class="fd-game-character" alt="Karakter pemain">

                </div>

                <div class="fd-controls">

                    <button id="moveLeft" class="fd-control-btn" aria-label="Gerak kiri">

                        <img src="{{ asset('assets/food-drop/ui/panah-kiri.png') }}" alt="Kiri">

                    </button>

                    <p>

                        Geser karakter ke kiri dan kanan
                        untuk menangkap makanan.

                    </p>

                    <button id="moveRight" class="fd-control-btn" aria-label="Gerak kanan">

                        <img src="{{ asset('assets/food-drop/ui/panah-kanan.png') }}" alt="Kanan">

                    </button>

                </div>

            </div>

        </section>


        <!-- ==========================================
         10. HASIL MISI DAN HASIL AKHIR
    =========================================== -->

        <section id="result" class="fd-screen" hidden>

            <div class="fd-card fd-small-card fd-result">

                <span id="resultLabel" class="fd-label">
                </span>

                <h2 id="resultTitle"></h2>

                <img id="resultMedal" class="fd-medal" alt="Medali">

                <div id="resultStars" class="fd-stars">
                </div>

                <div id="resultStats" class="fd-result-stats">
                </div>

                <p id="resultFact" class="fd-notice">
                </p>

                <div class="fd-actions">

                    <button data-home class="fd-btn fd-secondary">

                        Menu Utama

                    </button>

                    <button id="resultNext" class="fd-btn fd-primary">

                        Lanjutkan

                    </button>

                </div>

            </div>

        </section>


        <!-- ==========================================
         11. HALAMAN TOP UP KOIN
    =========================================== -->

        <section id="topup" class="fd-screen" hidden>

            <div class="fd-card fd-topup-card">

                <!-- JUDUL HALAMAN -->

                <div class="fd-heading">

                    <span class="fd-label">
                        TOKO KOIN
                    </span>

                    <h2>Top Up Koin</h2>

                    <p>
                        Tambahkan koin untuk membuka
                        karakter satwa favoritmu.
                    </p>

                </div>


                <!-- SALDO KOIN -->

                <div class="fd-topup-balance">

                    <img src="{{ asset('assets/food-drop/ui/koin.png') }}" alt="Koin">

                    <div>

                        <span>Saldo Koin Saat Ini</span>

                        <strong id="topUpBalance">
                            0 Koin
                        </strong>

                    </div>

                    <button id="openPaymentHistory" type="button" class="fd-btn fd-secondary">

                        <i class="bi bi-clock-history"></i>

                        Riwayat

                    </button>

                </div>


                <!-- PILIH PAKET KOIN -->

                <div class="fd-topup-heading">

                    <h3>Pilih Paket Koin</h3>

                    <p>
                        Pilih jumlah koin yang kamu inginkan.
                    </p>

                </div>

                <div id="coinPackageLoading" class="fd-loading" hidden>

                    <span class="spinner-border spinner-border-sm" aria-hidden="true">
                    </span>

                    Memuat paket koin...

                </div>

                <div id="coinPackageGrid" class="fd-coin-package-grid">

                    <!-- Paket koin dimuat melalui API -->

                </div>

                <p id="coinPackageError" class="fd-form-error" role="alert" hidden>
                </p>


                <!-- RINGKASAN PEMBELIAN -->

                <div class="fd-checkout-summary">

                    <h3>Ringkasan Pembelian</h3>

                    <div class="fd-summary-row">

                        <span>Paket Koin</span>

                        <strong id="selectedPackageName">
                            Belum dipilih
                        </strong>

                    </div>

                    <div class="fd-summary-row">

                        <span>Jumlah Koin</span>

                        <strong id="selectedPackageCoins">
                            0 Koin
                        </strong>

                    </div>

                    <div class="fd-summary-row">

                        <span>Bonus Koin</span>

                        <strong id="selectedPackageBonus">
                            0 Koin
                        </strong>

                    </div>

                    <div class="fd-summary-row">

                        <span>Metode Pembayaran</span>

                        <strong id="selectedPaymentMethod">
                            Belum dipilih
                        </strong>

                    </div>

                    <div class="fd-summary-row fd-summary-total">

                        <span>Total Pembayaran</span>

                        <strong id="selectedPackagePrice">
                            Rp0
                        </strong>

                    </div>

                </div>


                <!-- METODE PEMBAYARAN -->

                <div class="fd-payment-methods">

                    <h3>Metode Pembayaran</h3>

                    <p>
                        Pilih metode pembayaran yang kamu inginkan.
                    </p>

                    <div id="paymentMethodGrid" class="fd-payment-method-grid" role="group"
                        aria-label="Pilihan metode pembayaran">


                        <!-- QRIS -->

                        <button type="button" id="paymentMethodQris" class="fd-payment-method"
                            data-payment-method="qris" aria-pressed="false">

                            <span class="fd-method-check">

                                <i class="bi bi-check-circle-fill"></i>

                            </span>

                            <i class="bi bi-qr-code fd-method-icon"></i>

                            <strong>QRIS</strong>

                            <small>Scan QR Code</small>

                        </button>


                        <!-- E-WALLET -->

                        <button type="button" id="paymentMethodEwallet" class="fd-payment-method"
                            data-payment-method="ewallet" aria-pressed="false">

                            <span class="fd-method-check">

                                <i class="bi bi-check-circle-fill"></i>

                            </span>

                            <i class="bi bi-wallet2 fd-method-icon"></i>

                            <strong>E-Wallet</strong>

                            <small>Dompet Digital</small>

                        </button>


                        <!-- TRANSFER BANK -->

                        <button type="button" id="paymentMethodBank" class="fd-payment-method"
                            data-payment-method="bank_transfer" aria-pressed="false">

                            <span class="fd-method-check">

                                <i class="bi bi-check-circle-fill"></i>

                            </span>

                            <i class="bi bi-bank fd-method-icon"></i>

                            <strong>Transfer Bank</strong>

                            <small>Virtual Account</small>

                        </button>

                    </div>

                    <input type="hidden" id="paymentMethodValue" value="">

                </div>


                <!-- PERSETUJUAN PEMBAYARAN -->

                <div class="fd-payment-consent fd-payment-consent-compact">

                    <label for="paymentConsent">

                        <input id="paymentConsent" type="checkbox">

                        <span>
                            Saya memahami bahwa transaksi ini
                            tidak menggunakan uang asli.
                        </span>

                    </label>

                </div>


                <!-- PESAN ERROR -->

                <p id="checkoutError" class="fd-form-error" role="alert" hidden>
                </p>


                <!-- TOMBOL PEMBAYARAN -->

                <div class="fd-actions">

                    <button id="topUpBack" type="button" class="fd-btn fd-secondary">

                        Kembali

                    </button>

                    <button id="checkoutButton" type="button" class="fd-btn fd-primary" disabled>

                        <i class="bi bi-credit-card"></i>

                        Lanjutkan Pembayaran

                    </button>

                </div>


                <!-- KEAMANAN PEMBAYARAN -->

                <div class="fd-payment-security">

                    <i class="bi bi-shield-lock-fill"></i>

                    Pembayaran melalui Midtrans Sandbox.

                </div>


                <!-- BANTUAN PENGEMBANG -->

                <div class="fd-support-footer">

                    <p>
                        Mengalami kendala pembelian koin?
                    </p>

                    <button id="topUpSupport" type="button" class="fd-btn fd-whatsapp-btn">

                        <i class="bi bi-whatsapp"></i>

                        Hubungi Pengembang

                    </button>

                </div>

            </div>

        </section>

        <!-- ==========================================
         12. STATUS PEMBAYARAN
    =========================================== -->

        <section id="paymentStatus" class="fd-screen" hidden>

            <div class="fd-card fd-small-card fd-payment-status-card">

                <div id="paymentStatusIcon" class="fd-payment-status-icon pending">

                    <i class="bi bi-hourglass-split"></i>

                </div>

                <div class="fd-heading">

                    <span id="paymentStatusLabel" class="fd-label">

                        STATUS PEMBAYARAN

                    </span>

                    <h2 id="paymentStatusTitle">

                        Menunggu Pembayaran

                    </h2>

                    <p id="paymentStatusDescription">

                        Selesaikan pembayaran melalui
                        metode yang telah kamu pilih.

                    </p>

                </div>

                <div class="fd-payment-detail">

                    <div class="fd-summary-row">

                        <span>ID Transaksi</span>

                        <strong id="paymentOrderId">
                            -
                        </strong>

                    </div>

                    <div class="fd-summary-row">

                        <span>Paket Koin</span>

                        <strong id="paymentPackage">
                            -
                        </strong>

                    </div>

                    <div class="fd-summary-row">

                        <span>Total Pembayaran</span>

                        <strong id="paymentAmount">
                            Rp0
                        </strong>

                    </div>

                    <div class="fd-summary-row">

                        <span>Status</span>

                        <strong id="paymentStatusText" class="fd-status-badge pending">

                            Menunggu

                        </strong>

                    </div>

                </div>

                <div id="paymentPendingNotice" class="fd-notice">

                    Jika pembayaran sudah selesai,
                    klik Periksa Pembayaran untuk
                    memperbarui status transaksi.

                </div>

                <div id="paymentSuccessNotice" class="fd-payment-success-notice" hidden>

                    <i class="bi bi-check-circle-fill"></i>

                    <h3>Pembayaran Berhasil!</h3>

                    <p>

                        Koin telah ditambahkan
                        ke akun pemain.

                    </p>

                    <div class="fd-payment-new-balance">

                        <img src="{{ asset('assets/food-drop/ui/koin.png') }}" alt="Koin">

                        <strong id="paymentNewBalance">
                            0 Koin
                        </strong>

                    </div>

                </div>

                <div id="paymentFailedNotice" class="fd-payment-failed-notice" hidden>

                    <i class="bi bi-exclamation-circle-fill"></i>

                    <p>

                        Pembayaran belum berhasil.
                        Saldo koin belum bertambah.

                    </p>

                </div>

                <p id="paymentStatusError" class="fd-form-error" role="alert" hidden>
                </p>

                <div class="fd-payment-status-actions">

                    <button id="checkPaymentButton" type="button" class="fd-btn fd-primary">

                        <i class="bi bi-arrow-repeat"></i>
                        Periksa Pembayaran

                    </button>

                    <button id="resumePaymentButton" type="button" class="fd-btn fd-secondary">

                        <i class="bi bi-credit-card"></i>
                        Lanjutkan Pembayaran

                    </button>

                    <a id="downloadReceiptButton" class="fd-btn fd-primary" hidden>

                        <i class="bi bi-file-earmark-pdf-fill"></i>
                        Unduh Slip Pembayaran

                    </a>

                    <button id="retryPaymentButton" type="button" class="fd-btn fd-secondary" hidden>

                        <i class="bi bi-arrow-clockwise"></i>
                        Coba Lagi

                    </button>

                    <button id="paymentHistoryButton" type="button" class="fd-btn fd-secondary">

                        <i class="bi bi-clock-history"></i>
                        Riwayat Transaksi

                    </button>

                    <button id="paymentSupportButton" type="button" class="fd-btn fd-whatsapp-btn">

                        <i class="bi bi-whatsapp"></i>
                        Hubungi Pengembang

                    </button>

                    <button data-home type="button" class="fd-btn fd-secondary">

                        <i class="bi bi-house-door"></i>
                        Menu Utama

                    </button>

                </div>

            </div>

        </section>


        <!-- ==========================================
         13. RIWAYAT TRANSAKSI
    =========================================== -->

        <section id="paymentHistory" class="fd-screen" hidden>

            <div class="fd-card fd-history-card">

                <div class="fd-heading">

                    <span class="fd-label">
                        RIWAYAT PEMBELIAN
                    </span>

                    <h2>Riwayat Transaksi</h2>

                    <p>

                        Lihat seluruh pembelian koin
                        dan bukti pembayaranmu.

                    </p>

                </div>

                <div class="fd-history-toolbar">

                    <div class="fd-history-filter">

                        <label for="transactionFilter">
                            Status Transaksi
                        </label>

                        <select id="transactionFilter">

                            <option value="all">
                                Semua Transaksi
                            </option>

                            <option value="paid">
                                Berhasil
                            </option>

                            <option value="pending">
                                Menunggu Pembayaran
                            </option>

                            <option value="failed">
                                Gagal
                            </option>

                        </select>

                    </div>

                    <button id="refreshHistory" type="button" class="fd-btn fd-secondary">

                        <i class="bi bi-arrow-clockwise"></i>
                        Perbarui

                    </button>

                </div>

                <div id="historyLoading" class="fd-loading" hidden>

                    <span class="spinner-border spinner-border-sm" aria-hidden="true">
                    </span>

                    Memuat riwayat transaksi...

                </div>

                <div id="transactionHistoryList" class="fd-transaction-list">

                    <!-- Riwayat transaksi diambil melalui API -->

                </div>

                <div id="historyEmpty" class="fd-empty-state" hidden>

                    <i class="bi bi-receipt"></i>

                    <h3>Belum Ada Transaksi</h3>

                    <p>

                        Riwayat pembelian koin
                        akan muncul di sini.

                    </p>

                </div>

                <p id="historyError" class="fd-form-error" role="alert" hidden>
                </p>

                <div id="historyPagination" class="fd-history-pagination" hidden>

                    <button id="historyPrevious" type="button" class="fd-btn fd-secondary">

                        <i class="bi bi-chevron-left"></i>

                    </button>

                    <span id="historyPageLabel">
                        Halaman 1
                    </span>

                    <button id="historyNext" type="button" class="fd-btn fd-secondary">

                        <i class="bi bi-chevron-right"></i>

                    </button>

                </div>

                <div class="fd-actions">

                    <button id="historyBack" type="button" class="fd-btn fd-secondary">

                        <i class="bi bi-arrow-left"></i>
                        Kembali

                    </button>

                    <button id="historyTopUpButton" type="button" class="fd-btn fd-primary">

                        <i class="bi bi-plus-circle"></i>
                        Top Up Koin

                    </button>

                </div>

            </div>

        </section>


        <!-- ==========================================
         14. MODAL UNIVERSAL
    =========================================== -->

        <div id="gameModal" class="fd-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle" hidden>

            <div class="fd-modal-card">

                <h2 id="modalTitle"></h2>

                <div id="modalContent"></div>

                <div id="modalActions" class="fd-actions">
                </div>

            </div>

        </div>


        <!-- ==========================================
         15. NOTIFIKASI
    =========================================== -->

        <div id="foodDropToast" class="fd-toast" role="status" aria-live="polite" hidden>

            <i id="foodDropToastIcon" class="bi bi-check-circle-fill">
            </i>

            <span id="foodDropToastMessage"></span>

            <button id="closeFoodDropToast" type="button" aria-label="Tutup notifikasi">

                <i class="bi bi-x-lg"></i>

            </button>

        </div>


        <!-- ==========================================
         16. LOADING OVERLAY
    =========================================== -->

        <div id="foodDropLoading" class="fd-loading-overlay" role="status" aria-live="polite" hidden>

            <div class="fd-loading-card">

                <div class="spinner-border" aria-hidden="true">
                </div>

                <h3 id="foodDropLoadingTitle">

                    Mohon Tunggu

                </h3>

                <p id="foodDropLoadingText">

                    Sedang memproses permintaan...

                </p>

            </div>

        </div>

    </main>


    <!-- ==========================================
     17. KONFIGURASI GAME DAN API
=========================================== -->

    <script>

        window.FOOD_DROP_CONFIG =
        {{ Illuminate\Support\Js::from($foodDropConfig) }};

    </script>


    <!-- ==========================================
     18. MIDTRANS SNAP SANDBOX
=========================================== -->

    @if($midtransReady)

        <script src="{{ $midtransSnapUrl }}" data-client-key="{{ $midtransClientKey }}">
        </script>

    @endif


    <!-- ==========================================
     19. BOOTSTRAP
=========================================== -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>


    <!-- ==========================================
     20. JAVASCRIPT GAME
=========================================== -->

    <script src="{{ asset('js/game-food-drop.js') }}" defer>
    </script>

    <!-- ==========================================
     TOGGLE KONFIRMASI PIN
=========================================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const confirmationInput = document.getElementById(
                'playerPinConfirmation'
            );

            const confirmationToggle = document.getElementById(
                'toggleConfirmationPin'
            );

            if (!confirmationInput || !confirmationToggle) {
                return;
            }

            confirmationToggle.addEventListener('click', function () {

                const isHidden = confirmationInput.type === 'password';

                confirmationInput.type = isHidden
                    ? 'text'
                    : 'password';

                const icon = confirmationToggle.querySelector('i');

                if (icon) {
                    icon.classList.toggle('bi-eye', !isHidden);
                    icon.classList.toggle('bi-eye-slash', isHidden);
                }

                confirmationToggle.setAttribute(
                    'aria-label',
                    isHidden
                        ? 'Sembunyikan konfirmasi PIN'
                        : 'Tampilkan konfirmasi PIN'
                );

            });

        });
    </script>

</body>

</html>