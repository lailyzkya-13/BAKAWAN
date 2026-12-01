
{{-- GLOBAL RESPONSIVE CSS --}}
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

<header class="main-header">
    <nav class="navbar navbar-expand-lg navbar-bakawan">

        <div class="container-fluid header-container">

            <!-- LOGO -->
            <a
                class="navbar-brand logo-area"
                href="{{ route('beranda') }}"
            >
                <img
                    src="{{ asset('images/logo-bakawan.png') }}"
                    alt="Logo BAKAWAN"
                    class="logo-bakawan"
                >
            </a>

            <!-- TOMBOL MENU MOBILE -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarBakawan"
                aria-controls="navbarBakawan"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENU NAVIGASI -->
            <div
                class="collapse navbar-collapse"
                id="navbarBakawan"
            >

                <ul class="navbar-nav nav-menu">

                    <!-- BERANDA -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}"
                            href="{{ route('beranda') }}"
                        >
                            Beranda
                        </a>
                    </li>

                    <!-- MATERI -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('materi*') ? 'active' : '' }}"
                            href="{{ route('materi.siswa') }}"
                        >
                            Materi
                        </a>
                    </li>

                    <!-- AKTIVITAS -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('aktivitas*') ? 'active' : '' }}"
                            href="{{ route('aktivitas') }}"
                        >
                            Aktivitas
                        </a>
                    </li>

                    <!-- EVALUASI -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('evaluasi*') ? 'active' : '' }}"
                            href="{{ route('evaluasi') }}"
                        >
                            Evaluasi
                        </a>
                    </li>

                    <!-- TENTANG -->
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}"
                            href="{{ route('tentang') }}"
                        >
                            Tentang
                        </a>
                    </li>

                </ul>

                <!-- LOGIN GURU -->
                <div class="login-area">
                    <a
                        href="{{ route('login.guru') }}"
                        class="btn-login"
                    >
                        Login Guru
                    </a>
                </div>

            </div>

        </div>

    </nav>
</header>

{{-- BOOTSTRAP JAVASCRIPT OTOMATIS UNTUK MENU MOBILE --}}
@once
    <script>
        window.addEventListener('load', function () {

            // Muat Bootstrap hanya jika belum tersedia
            if (typeof window.bootstrap?.Collapse === 'undefined') {

                const script = document.createElement('script');

                script.src =
                    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js';

                document.body.appendChild(script);

            }

        });
    </script>
@endonce
