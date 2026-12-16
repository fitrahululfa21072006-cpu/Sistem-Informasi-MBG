
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan MBG | Dashboard MBG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mbg-layout.css') }}">

    <style>
        :root {
            --emerald: #80BDF0;
            --dark: #397DB5;
            --gold: #80BDF0;
            --light: #EAF5FF;

            --mbg-primary: #80BDF0;
            --mbg-primary-dark: #397DB5;
            --mbg-primary-light: #B9DCFA;
            --mbg-background: #EAF5FF;
            --mbg-white: #FFFFFF;
            --mbg-border: #D5E8F8;
        }

        /* LATAR BELAKANG */
        body {
            background: linear-gradient(135deg, #EAF5FF, #FFFFFF) !important;
            color: #315D80;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        /* BANNER - UKURAN SAMA DENGAN DATA SEKOLAH */
        .top-header {
            background: linear-gradient(
                120deg,
                #397DB5,
                #80BDF0,
                #B9DCFA
            ) !important;
            color: white !important;
            padding: 35px 0 75px;
            border-radius: 0 0 30px 30px;
            position: relative;
            overflow: hidden;
        }

        .top-header h2,
        .top-header p,
        .top-header .small {
            color: white !important;
        }

        .top-header::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            right: -80px;
            top: -130px;
            border: 45px solid rgba(255,255,255,.12);
            border-radius: 50%;
        }

        /* KONTEN UTAMA - POSISI SAMA */
        .main-content {
            margin-top: -45px;
            position: relative;
            z-index: 2;
        }

        /* KARTU */
        .stat-card,
        .content-card {
            background: rgba(255,255,255,.97) !important;
            border: 1px solid #D5E8F8 !important;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(57,125,181,.09);
        }

        .stat-card {
            padding: 23px;
            height: 100%;
            transition: .25s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(57,125,181,.16);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            font-size: 22px;
            background: #EAF5FF !important;
            color: #397DB5 !important;
        }

        .gold-icon {
            background: #B9DCFA !important;
            color: #397DB5 !important;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            color: #397DB5 !important;
        }

        .stat-label {
            color: #71869A;
            font-size: 13px;
            font-weight: 600;
        }

        /* GARIS AKSEN */
        .gold-line {
            width: 55px;
            height: 4px;
            background: #80BDF0 !important;
            border-radius: 5px;
        }

        /* FORM FILTER */
        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #425D76;
        }

        .form-control,
        .form-select {
            border-radius: 11px;
            padding: 11px 13px;
            border-color: #D5E8F8 !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #80BDF0 !important;
            box-shadow: 0 0 0 .2rem rgba(128,189,240,.25) !important;
        }

        /* TOMBOL */
        .btn-emerald {
            background: #80BDF0 !important;
            color: white !important;
            border: 1px solid #80BDF0 !important;
            border-radius: 11px;
            padding: 10px 18px;
            transition: .2s;
        }

        .btn-emerald:hover {
            background: #397DB5 !important;
            border-color: #397DB5 !important;
            color: white !important;
        }

        .btn-outline-blue {
            border: 1px solid #80BDF0 !important;
            color: #397DB5 !important;
            border-radius: 11px;
            padding: 10px 18px;
        }

        .btn-outline-blue:hover {
            background: #80BDF0 !important;
            color: white !important;
        }

        .top-header .btn-light {
            background: white !important;
            color: #397DB5 !important;
            border: 0;
        }

        .top-header .btn-light:hover {
            background: #EAF5FF !important;
        }

        /* REKAP STATUS */
        .status-card {
            border-left: 5px solid #80BDF0 !important;
        }

        .status-card.warning {
            border-left-color: #F0B94D !important;
        }

        .status-card.success {
            border-left-color: #397DB5 !important;
        }

        .status-card.danger {
            border-left-color: #E57373 !important;
        }

        .status-process {
            background: #FFF4D6 !important;
            color: #9A6A00 !important;
        }

        .status-done {
            background: #EAF5FF !important;
            color: #397DB5 !important;
        }

        .status-pending {
            background: #FFE4E8 !important;
            color: #D9536B !important;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* TABEL */
        .table {
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table thead th {
            background: #EAF5FF !important;
            color: #397DB5 !important;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 16px 12px;
            white-space: nowrap;
            border-color: #D5E8F8 !important;
        }

        .table tbody td {
            padding: 16px 12px;
            border-color: #EAF5FF !important;
            vertical-align: middle;
            font-size: 13px;
        }

        .table-hover tbody tr:hover {
            background: #F2F8FE !important;
        }

        /* BADGE DATA */
        .badge-data {
            background: #EAF5FF !important;
            color: #397DB5 !important;
            padding: 7px 10px;
            border-radius: 7px;
        }

        /* PAGINATION */
        .pagination {
            margin-bottom: 0;
        }

        .page-item.active .page-link {
            background: #80BDF0 !important;
            border-color: #80BDF0 !important;
            color: white !important;
        }

        .page-link {
            color: #397DB5 !important;
            border-color: #D5E8F8 !important;
            border-radius: 8px !important;
            margin: 0 3px;
        }

        .page-link:hover {
            background: #EAF5FF !important;
        }

        /* ALERT */
        .alert-success {
            background: #EAF5FF !important;
            color: #397DB5 !important;
            border: 1px solid #B9DCFA !important;
        }

        /* FOOTER */
        footer {
            color: #7898B5 !important;
        }

        /* RESPONSIVE */
        @media(max-width: 576px) {
            .top-header {
                padding-top: 25px;
            }

            .stat-number {
                font-size: 22px;
            }
        }

        /* CETAK LAPORAN */
        @media print {
            @page {
                size: landscape;
                margin: 12mm;
            }

            body {
                background: white !important;
                color: black !important;
            }

            .no-print,
            .admin-sidebar,
            .sidebar,
            .topbar,
            .navbar {
                display: none !important;
            }

            .top-header {
                background: white !important;
                color: black !important;
                border: 1px solid #ccc;
                box-shadow: none !important;
                padding: 15px !important;
            }

            .top-header h2,
            .top-header p,
            .top-header .small {
                color: black !important;
            }

            .main-content {
                margin-top: 15px !important;
            }

            .stat-card,
            .content-card {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
                break-inside: avoid;
            }

            .table thead th {
                background: #EAF5FF !important;
                color: black !important;
            }

            .stat-number {
                color: black !important;
            }

            .table {
                font-size: 10px;
            }

            .table td,
            .table th {
                padding: 7px !important;
            }

            .pagination {
                display: none !important;
            }
        }
    </style>
</head>

<body>

@include('layouts.admin-shell')

<!-- BANNER -->
<header class="top-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <div class="small text-white-50 mb-2">
                    SISTEM MANAJEMEN PROGRAM MBG
                </div>

                <h2 class="fw-bold mb-2">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>
                    Laporan Penyaluran MBG
                </h2>

                <p class="mb-0 text-white-50">
                    Rekapitulasi dan pemantauan data penyaluran makanan bergizi.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-light rounded-pill px-4 no-print">
                <i class="bi bi-house-door me-2"></i>
                Beranda
            </a>

        </div>
    </div>
</header>

<!-- KONTEN UTAMA -->
<main class="container main-content pb-5">

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- STATISTIK UTAMA -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-clipboard-data"></i>
                    </div>
                    <span class="small text-muted">Terdaftar</span>
                </div>

                <div class="stat-number">
                    {{ number_format($totalData) }}
                </div>

                <div class="small text-muted">Total Data Penyaluran</div>
            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon gold-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <span class="small text-muted">Porsi</span>
                </div>

                <div class="stat-number">
                    {{ number_format($totalPorsi) }}
                </div>

                <div class="small text-muted">Total Porsi Disalurkan</div>
            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <span class="small text-muted">Selesai</span>
                </div>

                <div class="stat-number">
                    {{ number_format($selesai) }}
                </div>

                <div class="small text-muted">Penyaluran Selesai</div>
            </div>
        </div>

    </div>

    <!-- FILTER DAN REKAP -->
    <section class="content-card p-3 p-md-4 mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="gold-line mb-3"></div>
                <h5 class="fw-bold mb-1" style="color:#397DB5">
                    Filter Laporan
                </h5>
                <p class="text-muted small mb-0">
                    Pilih tanggal dan status untuk melihat laporan penyaluran.
                </p>
            </div>
        </div>

        <form method="GET" action="{{ route('laporan.index') }}" class="row g-2 mb-4 no-print">

            <div class="col-lg-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date"
                       name="tanggal_mulai"
                       class="form-control"
                       value="{{ request('tanggal_mulai') }}">
            </div>

            <div class="col-lg-3">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date"
                       name="tanggal_selesai"
                       class="form-control"
                       value="{{ request('tanggal_selesai') }}">
            </div>

            <div class="col-lg-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>

                    @foreach(['Dalam Proses', 'Selesai', 'Tertunda'] as $status)
                        <option value="{{ $status }}"
                            @selected(request('status') == $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-emerald flex-grow-1">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>

                <a href="{{ route('laporan.index') }}"
                   class="btn btn-outline-blue"
                   title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>

        </form>

        <div class="gold-line mb-3"></div>

        <h5 class="fw-bold mb-3" style="color:#397DB5">
            <i class="bi bi-bar-chart-line me-2"></i>
            Rekapitulasi Status Penyaluran
        </h5>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="stat-card status-card warning">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label">Dalam Proses</span>
                        <div class="stat-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                    </div>

                    <div class="stat-number" style="color:#D69B24 !important">
                        {{ number_format($dalamProses) }}
                    </div>

                    <small class="text-muted">
                        Penyaluran sedang berlangsung
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card status-card success">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label">Selesai</span>
                        <div class="stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>

                    <div class="stat-number">
                        {{ number_format($selesai) }}
                    </div>

                    <small class="text-muted">
                        Penyaluran telah selesai
                    </small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card status-card danger">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="stat-label">Tertunda</span>
                        <div class="stat-icon">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                    </div>

                    <div class="stat-number" style="color:#D9536B !important">
                        {{ number_format($tertunda) }}
                    </div>

                    <small class="text-muted">
                        Penyaluran belum terlaksana
                    </small>
                </div>
            </div>

        </div>
    </section>

    <!-- TABEL LAPORAN -->
    <section class="content-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="gold-line mb-3"></div>
                <h5 class="fw-bold mb-1" style="color:#397DB5">
                    Daftar Laporan Penyaluran MBG
                </h5>
                <p class="text-muted small mb-0">
                    Rekap data sekolah, menu, jumlah porsi, dan status penyaluran.
                </p>
            </div>

            <button onclick="window.print()" class="btn btn-emerald no-print">
                <i class="bi bi-printer me-1"></i>
                Cetak Laporan
            </button>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <span class="small text-muted">
                Menampilkan {{ $penyalurans->count() }} dari {{ $penyalurans->total() }} data
            </span>

            <span class="badge rounded-pill badge-data">
                <i class="bi bi-database me-1"></i>
                Data Penyaluran
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Sekolah</th>
                        <th>Menu Makanan</th>
                        <th>Tanggal</th>
                        <th>Jumlah Porsi</th>
                        <th>Petugas</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penyalurans as $item)
                        <tr>
                            <td class="text-muted">
                                {{ $loop->iteration + ($penyalurans->currentPage() - 1) * $penyalurans->perPage() }}
                            </td>

                            <td>
                                <span class="fw-bold" style="color:#397DB5">
                                    <i class="bi bi-building me-1"></i>
                                    {{ $item->jadwalDistribusi->sekolah->nama_sekolah ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $item->jadwalDistribusi->menuMakanan->nama_menu ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_penyaluran ? $item->tanggal_penyaluran->format('d-m-Y') : '-' }}
                            </td>

                            <td>
                                <span class="fw-bold" style="color:#397DB5">
                                    {{ number_format($item->jumlah_disalurkan) }}
                                </span>
                                <small class="text-muted">porsi</small>
                            </td>

                            <td>
                                {{ $item->petugas ?? '-' }}
                            </td>

                            <td>
                                @if($item->status == 'Selesai')
                                    <span class="status-badge status-done">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Selesai
                                    </span>
                                @elseif($item->status == 'Dalam Proses')
                                    <span class="status-badge status-process">
                                        <i class="bi bi-clock me-1"></i>
                                        Dalam Proses
                                    </span>
                                @else
                                    <span class="status-badge status-pending">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        Tertunda
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-3" style="color:#80BDF0"></i>
                                <h6 class="fw-bold" style="color:#397DB5">
                                    Data Penyaluran Belum Ditemukan
                                </h6>
                                <p class="small text-muted mb-0">
                                    Tidak ada data yang sesuai dengan filter.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 no-print">
            <small class="text-muted">
                Halaman {{ $penyalurans->currentPage() }}
                dari {{ $penyalurans->lastPage() }}
            </small>

            {{ $penyalurans->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>

    </section>

    <footer class="text-center text-muted small mt-4">
        <div class="gold-line mx-auto mb-3"></div>
        Sistem Informasi Manajemen Program Makan Bergizi Gratis
        <br>© {{ date('Y') }} Dashboard MBG
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
