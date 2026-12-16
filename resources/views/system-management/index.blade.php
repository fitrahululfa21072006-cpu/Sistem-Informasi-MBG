
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pusat Manajemen MBG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mbg-layout.css') }}">

    <style>
        :root {
            --blue: #80BDF0;
            --blue-dark: #397DB5;
            --blue-deep: #28699F;
            --blue-soft: #B9DCFA;
            --blue-bg: #EAF5FF;
            --blue-border: #D5E8F8;
            --white: #FFFFFF;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #EAF5FF, #FFFFFF);
            color: #24435F;
            font-family: system-ui, sans-serif;
            min-height: 100vh;
        }

        /* HEADER UTAMA - SAMA SEPERTI DATA SEKOLAH */
        .top-header {
            width: 100%;
            position: relative;
            overflow: hidden;
            color: white;
            background: linear-gradient(
                120deg,
                #397DB5,
                #80BDF0,
                #B9DCFA
            );
            padding: 35px 0 75px;
            border-radius: 0 0 30px 30px;
            box-shadow: 0 10px 25px rgba(57, 125, 181, .12);
        }

        .top-header::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 35px solid rgba(255,255,255,.10);
            border-radius: 50%;
            right: -70px;
            top: -130px;
        }

        .top-header .container {
            position: relative;
            z-index: 1;
        }

        .header-label {
            font-size: 12px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            opacity: .85;
        }

        /* KONTEN UTAMA */
        .main-content {
            margin-top: -45px;
            position: relative;
            z-index: 2;
            padding-bottom: 20px;
        }

        /* KARTU STATISTIK */
        .stat-card,
        .content-card,
        .module-card {
            background: #FFFFFF;
            border: 1px solid var(--blue-border);
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(57, 125, 181, .07);
        }

        .stat-card {
            padding: 22px;
            height: 100%;
            transition: .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(57, 125, 181, .12);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: var(--blue-bg);
            color: var(--blue-dark);
            font-size: 21px;
        }

        .stat-card small {
            color: #71869A;
        }

        .stat-card h2 {
            color: var(--blue-dark);
            font-weight: 800;
            margin: 8px 0 0;
        }

        /* PANEL DAFTAR MODUL */
        .content-card {
            padding: 25px;
        }

        .blue-line {
            height: 4px;
            width: 100%;
            background: linear-gradient(
                90deg,
                var(--blue-dark),
                var(--blue-soft)
            );
            border-radius: 10px;
            margin-bottom: 22px;
        }

        /* KARTU MODUL */
        .module-card {
            padding: 22px;
            height: 100%;
            transition: all .2s ease;
        }

        .module-card:hover {
            transform: translateY(-4px);
            border-color: var(--blue);
            box-shadow: 0 14px 30px rgba(57, 125, 181, .14);
        }

        .module-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--blue-bg);
            color: var(--blue-dark);
            font-size: 23px;
        }

        .module-card h3 {
            color: #24435F;
        }

        .module-card p {
            min-height: 42px;
        }

        /* TOMBOL */
        .btn-blue {
            background: var(--blue-dark);
            color: #FFFFFF;
            border: 1px solid var(--blue-dark);
            transition: .2s;
        }

        .btn-blue:hover {
            background: var(--blue-deep);
            border-color: var(--blue-deep);
            color: #FFFFFF;
        }

        .btn-light {
            color: var(--blue-dark);
            border: 1px solid rgba(255,255,255,.7);
        }

        .btn-light:hover {
            background: #EAF5FF;
            color: var(--blue-deep);
        }

        /* FORM PENCARIAN */
        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 11px 14px;
            border: 1px solid var(--blue-border);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 .2rem rgba(128, 189, 240, .2);
        }

        /* BADGE */
        .badge-blue {
            background: var(--blue-bg);
            color: var(--blue-dark);
            border: 1px solid var(--blue-border);
            font-weight: 600;
            padding: 7px 12px;
        }

        /* FOOTER */
        footer {
            color: #71869A;
        }

        @media(max-width: 600px) {
            .top-header {
                padding: 28px 0 65px;
            }

            .main-content {
                margin-top: -35px;
            }

            .content-card {
                padding: 17px;
            }

            .stat-card {
                padding: 17px;
            }

            .module-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

@include('layouts.admin-shell')

{{-- HEADER --}}
<header class="top-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="header-label">
                    Sistem Informasi Makan Bergizi Gratis
                </span>

                <h1 class="h2 fw-bold mt-2 mb-2">
                    Pusat Manajemen MBG
                </h1>

                <p class="mb-0 opacity-75">
                    Kelola seluruh data dan kegiatan program dalam satu tempat.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-light rounded-pill px-4">
                <i class="bi bi-house me-1"></i>
                Beranda
            </a>
        </div>
    </div>
</header>

<main class="container main-content">

    {{-- STATISTIK --}}
    <section class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-grid"></i>
                    </div>

                    <div>
                        <small>Total Modul</small>
                        <h2>{{ $totalModul }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <div>
                        <small>Modul Aktif</small>
                        <h2>{{ $totalAktif }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-collection"></i>
                    </div>

                    <div>
                        <small>Kategori</small>
                        <h2>{{ $totalKategori }}</h2>
                    </div>
                </div>
            </div>
        </div>

    </section>

    {{-- DAFTAR MODUL --}}
    <section class="content-card">

        <div class="blue-line"></div>

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">
                    Daftar Modul Pengelolaan
                </h2>

                <p class="text-secondary mb-0">
                    Pilih fitur yang ingin dibuka atau dikelola.
                </p>
            </div>

            <span class="badge rounded-pill badge-blue">
                {{ $totalModul }} Modul
            </span>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <form method="GET"
              action="{{ route('system-management.index') }}"
              class="row g-2 mb-4">

            <div class="col-md-8">
                <input
                    type="search"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama modul..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <select
                    name="kategori"
                    class="form-select"
                    onchange="this.form.submit()">

                    <option value="">Semua Kategori</option>

                    @foreach(['Data Master', 'Operasional', 'Laporan'] as $itemKategori)
                        <option value="{{ $itemKategori }}"
                            @selected(request('kategori') === $itemKategori)>
                            {{ $itemKategori }}
                        </option>
                    @endforeach

                </select>
            </div>
        </form>

        {{-- KARTU MODUL --}}
        <div class="row g-3">

            @forelse($filteredModules as $module)

                <div class="col-sm-6 col-lg-4">

                    <article class="module-card">

                        <div class="module-icon mb-3">
                            <i class="bi {{ $module['icon'] }}"></i>
                        </div>

                        <span class="badge rounded-pill badge-blue mb-2">
                            {{ $module['kategori'] }}
                        </span>

                        <h3 class="h5 fw-bold mt-2">
                            {{ $module['nama'] }}
                        </h3>

                        <p class="text-secondary small mb-3">
                            {{ $module['deskripsi'] }}
                        </p>

                        <a href="{{ route($module['url']) }}"
                           class="btn btn-blue rounded-pill px-4">

                            Buka Fitur
                            <i class="bi bi-arrow-right ms-1"></i>

                        </a>

                    </article>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <i class="bi bi-search fs-1 text-secondary"></i>

                    <h5 class="mt-3 fw-bold">
                        Modul Tidak Ditemukan
                    </h5>

                    <p class="text-secondary mb-0">
                        Coba gunakan kata kunci atau kategori lainnya.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

    {{-- FOOTER --}}
    <footer class="text-center small py-4">
        © {{ date('Y') }} MBG Indonesia · Sistem Informasi Manajemen
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```