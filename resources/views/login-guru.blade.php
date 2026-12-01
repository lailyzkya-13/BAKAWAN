
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Guru | BAKAWAN</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- FONT POPPINS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-guru.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login-guru.css') }}">

</head>

<body class="login-guru-body">

    {{-- HEADER KHUSUS GURU --}}
    @include('components.header-guru')

    <!-- HALAMAN LOGIN -->
    <main class="login-guru-page">

        <div class="login-wrapper">

            <!-- LOGO BAKAWAN TENGAH -->
            <div class="login-brand">

                <img
                    src="{{ asset('images/logo-bakawan.png') }}"
                    alt="Logo BAKAWAN"
                    class="logo-besar"
                >

            </div>

            <!-- CARD LOGIN -->
            <div class="login-card">

                <h2>Login Guru</h2>

                <p>
                    Masuk untuk mengelola pembelajaran BAKAWAN.
                </p>

                <!-- PESAN ERROR -->
                @if ($errors->any())

                    <div class="error-box">
                        {{ $errors->first() }}
                    </div>

                @endif

                <!-- FORM LOGIN -->
                <form
                    method="POST"
                    action="{{ route('login.guru.proses') }}"
                >

                    @csrf

                    <!-- EMAIL -->
                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Masukkan email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >

                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <div class="password-wrapper">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                            >

                                <i
                                    class="bi bi-eye"
                                    id="togglePasswordIcon"
                                ></i>

                            </button>

                        </div>

                    </div>

                    <!-- TOMBOL MASUK -->
                    <button
                        type="submit"
                        class="btn-masuk-guru"
                    >
                        Masuk
                    </button>

                </form>

            </div>

        </div>

    </main>

    <!-- JAVASCRIPT LIHAT PASSWORD -->
    <script>

        const passwordInput =
            document.getElementById('password');

        const togglePassword =
            document.getElementById('togglePassword');

        const togglePasswordIcon =
            document.getElementById('togglePasswordIcon');

        togglePassword.addEventListener('click', function () {

            if (passwordInput.type === 'password') {

                passwordInput.type = 'text';

                togglePasswordIcon.classList.remove('bi-eye');
                togglePasswordIcon.classList.add('bi-eye-slash');

                togglePassword.setAttribute(
                    'aria-label',
                    'Sembunyikan password'
                );

                togglePassword.setAttribute(
                    'aria-pressed',
                    'true'
                );

            } else {

                passwordInput.type = 'password';

                togglePasswordIcon.classList.remove('bi-eye-slash');
                togglePasswordIcon.classList.add('bi-eye');

                togglePassword.setAttribute(
                    'aria-label',
                    'Tampilkan password'
                );

                togglePassword.setAttribute(
                    'aria-pressed',
                    'false'
                );

            }

        });

    </script>

</body>

</html>
