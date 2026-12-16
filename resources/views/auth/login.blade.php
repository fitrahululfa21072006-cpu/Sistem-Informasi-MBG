
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Dashboard MBG</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">

    <style>
        :root {
            --blue: #80BDF0;
            --blue-dark: #397DB5;
            --blue-deep: #28699F;
            --blue-soft: #B9DCFA;
            --blue-light: #EAF5FF;
            --blue-border: #D5E8F8;
            --text: #315D80;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            overflow-x: hidden;
            background:
                radial-gradient(circle at 10% 15%, #D5EAFE 0, transparent 30%),
                radial-gradient(circle at 90% 85%, #B9DCFA 0, transparent 30%),
                linear-gradient(135deg, #EAF5FF, #FFFFFF);
        }

        /* DEKORASI BACKGROUND */
        .background-circle {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .circle-one {
            width: 350px;
            height: 350px;
            top: -150px;
            left: -100px;
            border: 45px solid rgba(128,189,240,.15);
        }

        .circle-two {
            width: 280px;
            height: 280px;
            right: -100px;
            bottom: -100px;
            border: 35px solid rgba(57,125,181,.10);
        }

        /* KOTAK LOGIN */
        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 610px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 30px;
            background: white;
            box-shadow: 0 30px 80px rgba(43,91,133,.20);
        }

        /* PANEL KIRI */
        .welcome-panel {
            padding: 48px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                145deg,
                #28699F,
                #397DB5,
                #80BDF0
            );
        }

        .welcome-panel::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            right: -160px;
            top: -100px;
            border: 45px solid rgba(255,255,255,.12);
            border-radius: 50%;
        }

        .welcome-panel::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            left: -130px;
            bottom: -120px;
            border: 35px solid rgba(255,255,255,.10);
            border-radius: 50%;
        }

        .brand,
        .welcome-content,
        .welcome-footer {
            position: relative;
            z-index: 1;
        }

        /* LOGO DAN IDENTITAS */
        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 67px;
            height: 67px;
            padding: 5px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            background: white;
            border: 2px solid rgba(255,255,255,.7);
            border-radius: 17px;
            box-shadow: 0 7px 20px rgba(0,0,0,.12);
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand h3 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: .5px;
            color: white;
            margin-bottom: 3px;
        }

        .brand p {
            font-size: 10px;
            color: rgba(255,255,255,.85);
            margin: 0;
        }

        /* TEKS SAMBUTAN */
        .welcome-content {
            margin-top: 30px;
            max-width: 430px;
        }

        .welcome-label {
            display: inline-block;
            padding: 7px 13px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 30px;
            background: rgba(255,255,255,.15);
            color: white;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .welcome-content h1 {
            font-size: 36px;
            line-height: 1.35;
            font-weight: 800;
            margin-bottom: 18px;
            color: white;
        }

        .welcome-content h1 span {
            color: #EAF5FF;
        }

        .welcome-content p {
            color: rgba(255,255,255,.88);
            line-height: 1.9;
            font-size: 13px;
            max-width: 400px;
        }

        .welcome-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            border-radius: 9px;
            background: rgba(255,255,255,.13);
            color: white;
            font-size: 10px;
        }

        .welcome-footer {
            color: rgba(255,255,255,.78);
            font-size: 10px;
            margin-top: 35px;
        }

        /* PANEL FORM */
        .form-panel {
            padding: 60px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #FFFFFF;
        }

        .form-heading {
            margin-bottom: 32px;
        }

        .form-heading .heading-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            margin-bottom: 18px;
            border-radius: 14px;
            background: var(--blue-light);
            color: var(--blue-dark);
            font-size: 22px;
        }

        .form-panel h2 {
            font-size: 29px;
            color: var(--blue-deep);
            font-weight: 800;
        }

        .subtitle {
            margin-top: 8px;
            color: #8295A7;
            font-size: 12px;
        }

        /* INPUT */
        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
        }

        .input-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 15px;
            height: 54px;
            border: 1px solid var(--blue-border);
            border-radius: 13px;
            background: #F8FBFF;
            transition: .25s;
        }

        .input-box:focus-within {
            border-color: var(--blue);
            background: white;
            box-shadow: 0 0 0 4px rgba(128,189,240,.16);
        }

        .input-box > i {
            color: var(--blue-dark);
            font-size: 17px;
        }

        .input-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #315D80;
            font-size: 12px;
        }

        .input-box input::placeholder {
            color: #A5B7C7;
        }

        .password-toggle {
            border: none;
            background: transparent;
            color: #7898B5;
            cursor: pointer;
            font-size: 17px;
        }

        /* INGAT SAYA */
        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 3px 0 25px;
            font-size: 11px;
            color: #71869A;
            cursor: pointer;
        }

        .remember input {
            accent-color: var(--blue-dark);
            width: 15px;
            height: 15px;
        }

        /* TOMBOL LOGIN */
        .login-button {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 13px;
            color: white;
            background: linear-gradient(
                120deg,
                #397DB5,
                #28699F
            );
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .4px;
            cursor: pointer;
            box-shadow: 0 9px 22px rgba(57,125,181,.23);
            transition: .25s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            background: linear-gradient(120deg, #28699F, #1F5888);
            box-shadow: 0 12px 25px rgba(57,125,181,.3);
        }

        .login-button i {
            margin-right: 7px;
        }

        /* PESAN ERROR */
        .error-message {
            padding: 13px 15px;
            margin-bottom: 20px;
            border: 1px solid #F5C6CB;
            border-radius: 11px;
            color: #A52A3A;
            background: #FFF1F2;
            font-size: 11px;
        }

        /* CATATAN KEAMANAN */
        .security-note {
            margin-top: 25px;
            text-align: center;
            font-size: 10px;
            color: #91A5B7;
        }

        .security-note i {
            color: var(--blue-dark);
            margin-right: 5px;
        }

        /* RESPONSIVE */
        @media(max-width: 800px) {
            body {
                padding: 20px;
            }

            .login-wrapper {
                max-width: 500px;
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .welcome-panel {
                padding: 30px;
            }

            .welcome-content {
                margin-top: 35px;
            }

            .welcome-content h1 {
                font-size: 28px;
            }

            .welcome-footer {
                margin-top: 30px;
            }

            .form-panel {
                padding: 40px 30px;
            }
        }

        @media(max-width: 400px) {
            .welcome-panel {
                padding: 25px 20px;
            }

            .form-panel {
                padding: 35px 22px;
            }

            .brand h3 {
                font-size: 18px;
            }

            .brand-logo {
                width: 57px;
                height: 57px;
            }

            .form-panel h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="background-circle circle-one"></div>
<div class="background-circle circle-two"></div>

<div class="login-wrapper">

    {{-- PANEL KIRI --}}
    <div class="welcome-panel">

        <div class="brand">

            <div class="brand-logo">
                <img src="{{ asset('images/logo-bgn..jpg') }}"
                     alt="Logo Badan Gizi Nasional">
            </div>

            <div>
                <h3>MBG SYSTEM</h3>
                <p>Manajemen Program Makan Bergizi Gratis</p>
            </div>

        </div>

        <div class="welcome-content">

            <span class="welcome-label">
                SISTEM INFORMASI MBG
            </span>

            <h1>
                Membangun Generasi
                <span>Sehat</span> dan Cerdas.
            </h1>

            <p>
                Sistem informasi pengelolaan program Makan Bergizi Gratis
                untuk mendukung pengelolaan data, distribusi, dan pelaporan
                secara terintegrasi.
            </p>

            <div class="welcome-features">

                <div class="feature-item">
                    <i class="bi bi-shield-check"></i>
                    Sistem Terintegrasi
                </div>

                <div class="feature-item">
                    <i class="bi bi-graph-up-arrow"></i>
                    Pengelolaan Data
                </div>

                <div class="feature-item">
                    <i class="bi bi-truck"></i>
                    Distribusi MBG
                </div>

            </div>

        </div>

        <div class="welcome-footer">
            © {{ date('Y') }} Dashboard MBG. All Rights Reserved.
        </div>

    </div>

    {{-- PANEL KANAN --}}
    <div class="form-panel">

        <div class="form-heading">

            <div class="heading-icon">
                <i class="bi bi-person-lock"></i>
            </div>

            <h2>Selamat Datang!</h2>

            <p class="subtitle">
                Silakan masuk ke akun pengelola MBG Anda.
            </p>

        </div>

        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="error-message">
                <i class="bi bi-exclamation-circle-fill me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        {{-- FORM LOGIN --}}
        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">

                <label for="email">
                    Email Pengguna
                </label>

                <div class="input-box">
                    <i class="bi bi-envelope"></i>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

            </div>

            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <div class="input-box">
                    <i class="bi bi-lock"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button type="button"
                            class="password-toggle"
                            onclick="togglePassword()"
                            aria-label="Tampilkan password">
                        <i class="bi bi-eye" id="passwordIcon"></i>
                    </button>

                </div>

            </div>

            <label class="remember">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                >
                Ingat saya
            </label>

            <button type="submit" class="login-button">
                <i class="bi bi-box-arrow-in-right"></i>
                MASUK KE DASHBOARD
            </button>

        </form>

        <div class="security-note">
            <i class="bi bi-shield-lock-fill"></i>
            Sistem keamanan akses Dashboard MBG
        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('passwordIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>
```