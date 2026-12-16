
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Penyaluran MBG | Dashboard MBG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mbg-layout.css') }}">

    <style>
        :root {
            --blue: #80BDF0;
            --blue-dark: #397DB5;
            --blue-light: #B9DCFA;
            --background: #EAF5FF;
            --border: #D5E8F8;
            --white: #FFFFFF;
        }

        body {
            background: linear-gradient(135deg, #EAF5FF, #F8FCFF) !important;
            color: #315D80;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        /* BANNER */
        .top-header {
            background: linear-gradient(120deg, #397DB5, #80BDF0, #B9DCFA);
            color: white;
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

        .top-header .small {
            opacity: .9;
        }

        .main-content {
            margin-top: -45px;
            position: relative;
            z-index: 2;
        }

        /* KARTU */
        .stat-card,
        .content-card {
            background: white !important;
            border: 1px solid var(--border) !important;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(57,125,181,.09);
        }

        .stat-card {
            padding: 23px;
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            font-size: 22px;
            background: var(--background);
            color: var(--blue-dark);
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: var(--blue-dark);
        }

        .stat-label {
            color: #7898B5;
            font-size: 13px;
        }

        /* JUDUL */
        .section-heading {
            color: var(--blue-dark);
            font-weight: 800;
        }

        .blue-line {
            width: 55px;
            height: 4px;
            background: var(--blue);
            border-radius: 5px;
        }

        /* TOMBOL */
        .btn-blue {
            background: var(--blue) !important;
            border: 1px solid var(--blue) !important;
            color: white !important;
            border-radius: 10px;
            padding: 10px 18px;
        }

        .btn-blue:hover {
            background: var(--blue-dark) !important;
            border-color: var(--blue-dark) !important;
            color: white !important;
        }

        .btn-outline-blue {
            color: var(--blue-dark) !important;
            border: 1px solid var(--blue) !important;
            background: white !important;
            border-radius: 10px;
        }

        .btn-outline-blue:hover {
            background: var(--background) !important;
        }

        /* FILTER */
        .form-label {
            color: var(--blue-dark);
            font-size: 13px;
        }

        .form-select {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 11px 13px;
            color: #315D80;
        }

        .form-select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 .2rem rgba(128,189,240,.2);
        }

        /* TABEL */
        .table {
            margin-bottom: 0;
            border-color: #EAF5FF !important;
        }

        .table thead th {
            background: var(--background) !important;
            color: var(--blue-dark) !important;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 16px 12px;
            white-space: nowrap;
            border-color: var(--border) !important;
        }

        .table tbody td {
            padding: 15px 12px;
            vertical-align: middle;
            font-size: 13px;
            border-color: #EAF5FF !important;
        }

        .table-hover tbody tr:hover {
            background: #F2F8FE !important;
        }

        .school-name {
            font-weight: 700;
            color: var(--blue-dark);
        }

        /* STATUS */
        .status-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-selesai {
            background: #DDF1FF;
            color: #397DB5;
        }

        .status-proses {
            background: #B9DCFA;
            color: #285E91;
        }

        .status-tertunda {
            background: #FFE4E8;
            color: #C34D65;
        }

        .status-lain {
            background: #EDF2F7;
            color: #64748B;
        }

        /* AKSI */
        .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 9px;
            transition: .2s;
        }

        .action-detail {
            background: #DDF1FF;
            color: #397DB5;
        }

        .action-edit {
            background: #B9DCFA;
            color: #397DB5;
        }

        .action-delete {
            background: #FFE4E8;
            color: #D9536B;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            opacity: .85;
        }

        /* ALERT */
        .alert-success {
            background: var(--background) !important;
            color: var(--blue-dark) !important;
            border: 1px solid var(--border) !important;
        }

        /* PAGINATION */
        .page-item.active .page-link {
            background: var(--blue) !important;
            border-color: var(--blue) !important;
            color: white !important;
        }

        .page-link {
            color: var(--blue-dark) !important;
            border-color: var(--border) !important;
        }

        .page-link:hover {
            background: var(--background) !important;
        }

        /* FOOTER */
        footer {
            color: #7898B5 !important;
        }

        @media(max-width: 576px) {
            .top-header {
                padding-top: 25px;
            }

            .main-content {
                padding-left: 12px;
                padding-right: 12px;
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
                <div class="small mb-2">SISTEM MANAJEMEN PROGRAM MBG</div>

                <h2 class="fw-bold mb-2">
                    <i class="bi bi-truck me-2"></i>
                    Penyaluran MBG
                </h2>

                <p class="mb-0">
                    Pusat pengelolaan dan pemantauan penyaluran makanan ke sekolah.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-light rounded-pill px-4">
                <i class="bi bi-house-door me-2"></i>
                Beranda
            </a>

        </div>

    </div>
</header>

<main class="container main-content pb-5">

    <!-- NOTIFIKASI BERHASIL -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm"
             role="alert">

            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- NOTIFIKASI ERROR -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-4">

            <strong>Terjadi kesalahan!</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- KARTU STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-4 col-12">
            <div class="stat-card">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-truck"></i>
                    </div>

                    <span class="small text-muted">Terdaftar</span>
                </div>

                <div class="stat-number">
                    {{ $penyalurans->total() }}
                </div>

                <div class="stat-label">
                    Total Data Penyaluran
                </div>

            </div>
        </div>

        <div class="col-md-4 col-12">
            <div class="stat-card">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <span class="small text-muted">Selesai</span>
                </div>

                <div class="stat-number">
                    {{ $penyalurans->getCollection()->where('status', 'Selesai')->count() }}
                </div>

                <div class="stat-label">
                    Penyaluran Selesai pada Halaman Ini
                </div>

            </div>
        </div>

        <div class="col-md-4 col-12">
            <div class="stat-card">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <span class="small text-muted">Dalam Proses</span>
                </div>

                <div class="stat-number">
                    {{ $penyalurans->getCollection()->where('status', 'Dalam Proses')->count() }}
                </div>

                <div class="stat-label">
                    Penyaluran pada Halaman Ini
                </div>

            </div>
        </div>

    </div>

    <!-- FILTER STATUS -->
    <section class="content-card p-3 p-md-4 mb-4">

        <div class="blue-line mb-3"></div>

        <h5 class="section-heading mb-1">
            <i class="bi bi-funnel me-2"></i>
            Filter Penyaluran
        </h5>

        <p class="text-muted small mb-4">
            Cari data berdasarkan status penyaluran makanan.
        </p>

        <form action="{{ route('penyaluran.index') }}" method="GET">

            <div class="row align-items-end g-3">

                <div class="col-md-8">
                    <label class="form-label fw-bold">
                        Status Penyaluran
                    </label>

                    <select name="status" class="form-select">

                        <option value="">Semua Status</option>

                        <option value="Dalam Proses"
                            {{ ($status ?? '') == 'Dalam Proses' ? 'selected' : '' }}>
                            Dalam Proses
                        </option>

                        <option value="Selesai"
                            {{ ($status ?? '') == 'Selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>

                        <option value="Tertunda"
                            {{ ($status ?? '') == 'Tertunda' ? 'selected' : '' }}>
                            Tertunda
                        </option>

                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">

                    <button type="submit" class="btn btn-blue flex-grow-1">
                        <i class="bi bi-funnel me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('penyaluran.index') }}"
                       class="btn btn-outline-blue">
                        <i class="bi bi-arrow-clockwise"></i>
                        Reset
                    </a>

                </div>

            </div>

        </form>

    </section>

    <!-- DAFTAR PENYALURAN -->
    <section class="content-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <div class="blue-line mb-3"></div>

                <h5 class="section-heading mb-1">
                    Daftar Penyaluran Makan Bergizi Gratis
                </h5>

                <p class="text-muted small mb-0">
                    Kelola informasi sekolah, menu, tanggal, jumlah porsi, dan petugas.
                </p>
            </div>

            <a href="{{ route('penyaluran.create') }}" class="btn btn-blue">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Penyaluran
            </a>

        </div>

        <!-- INFORMASI DATA -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <small class="text-muted">
                Menampilkan {{ $penyalurans->count() }}
                dari {{ $penyalurans->total() }} data penyaluran.
            </small>

            <span class="badge rounded-pill"
                  style="background:#EAF5FF;color:#397DB5;">
                <i class="bi bi-database me-1"></i>
                Data Penyaluran
            </span>

        </div>

        <!-- TABEL -->
        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Sekolah</th>
                        <th>Menu Makanan</th>
                        <th>Tanggal</th>
                        <th>Jumlah Porsi</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($penyalurans as $item)

                        <tr>

                            <td>
                                {{ $penyalurans->firstItem() + $loop->index }}
                            </td>

                            <td class="school-name">
                                {{ $item->jadwalDistribusi->sekolah->nama_sekolah ?? '-' }}
                            </td>

                            <td>
                                {{ $item->jadwalDistribusi->menuMakanan->nama_menu ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_penyaluran ? $item->tanggal_penyaluran->format('d-m-Y') : '-' }}
                            </td>

                            <td>
                                <strong style="color:#397DB5;">
                                    {{ number_format($item->jumlah_disalurkan) }}
                                </strong>
                                <small class="text-muted">porsi</small>
                            </td>

                            <td>
                                {{ $item->petugas ?? '-' }}
                            </td>

                            <td>

                                @if($item->status == 'Selesai')

                                    <span class="status-badge status-selesai">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Selesai
                                    </span>

                                @elseif($item->status == 'Dalam Proses')

                                    <span class="status-badge status-proses">
                                        <i class="bi bi-clock me-1"></i>
                                        Dalam Proses
                                    </span>

                                @elseif($item->status == 'Tertunda')

                                    <span class="status-badge status-tertunda">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        Tertunda
                                    </span>

                                @else

                                    <span class="status-badge status-lain">
                                        {{ $item->status }}
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="d-flex justify-content-center gap-1">

                                    <!-- DETAIL -->
                                    <a href="{{ route('penyaluran.show', $item->id) }}"
                                       class="action-btn action-detail"
                                       title="Detail">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <!-- EDIT -->
                                    <a href="{{ route('penyaluran.edit', $item->id) }}"
                                       class="action-btn action-edit"
                                       title="Edit">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <!-- HAPUS -->
                                    <form
                                        action="{{ route('penyaluran.destroy', $item->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data penyaluran ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn action-delete"
                                                title="Hapus">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">

                                <i class="bi bi-truck fs-1 d-block mb-3"
                                   style="color:#80BDF0;"></i>

                                <h6 class="fw-bold" style="color:#397DB5;">
                                    Belum Ada Data Penyaluran
                                </h6>

                                <p class="text-muted small">
                                    Belum ada data penyaluran dengan status yang dipilih.
                                </p>

                                <a href="{{ route('penyaluran.create') }}"
                                   class="btn btn-blue btn-sm">

                                    <i class="bi bi-plus-circle me-1"></i>
                                    Tambah Penyaluran

                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">

            <small class="text-muted">
                Halaman {{ $penyalurans->currentPage() }}
                dari {{ $penyalurans->lastPage() }}
            </small>

            {{ $penyalurans->appends(request()->query())->links('pagination::bootstrap-5') }}

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="text-center small mt-4">

        <div class="blue-line mx-auto mb-3"></div>

        Sistem Informasi Manajemen Program Makan Bergizi Gratis
        <br>

        &copy; {{ date('Y') }} Dashboard MBG

    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
