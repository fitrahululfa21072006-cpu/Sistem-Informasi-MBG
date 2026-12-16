
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Penerima | Dashboard MBG</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS UTAMA WEBSITE MBG -->
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mbg-layout.css') }}">

    <style>
        :root {
            --emerald: #80BDF0;
            --dark: #397DB5;
            --gold: #80BDF0;
            --light: #EAF5FF;
            --border: #D5E8F8;
        }

        body {
            background: linear-gradient(135deg, #EAF5FF, #F8FCFF) !important;
            color: #315D80;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        /* HEADER BANNER */
        .top-header {
            background: linear-gradient(
                120deg,
                #397DB5,
                #80BDF0,
                #B9DCFA
            ) !important;
            color: white;
            padding: 35px 0 75px;
            border-radius: 0 0 30px 30px;
            position: relative;
            overflow: hidden;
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
            pointer-events: none;
        }

        .top-header h2,
        .top-header p {
            color: white !important;
        }

        .top-header .small {
            color: rgba(255,255,255,.8) !important;
        }

        /* KONTEN UTAMA */
        .main-content {
            margin-top: -45px;
            position: relative;
            z-index: 2;
        }

        /* KARTU */
        .stat-card,
        .content-card {
            background: rgba(255,255,255,.97) !important;
            border: 1px solid rgba(213,232,248,.9) !important;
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

        /* IKON STATISTIK */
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

        /* ANGKA STATISTIK */
        .stat-number {
            font-size: 27px;
            font-weight: 800;
            color: #397DB5 !important;
        }

        .stat-label {
            color: #7898B5;
            font-size: 13px;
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

        .top-header .btn-light {
            color: #397DB5 !important;
            background: white !important;
            border: 0;
        }

        /* JUDUL TABEL */
        .section-heading {
            color: #397DB5 !important;
            font-weight: 800;
        }

        .gold-line {
            width: 55px;
            height: 4px;
            background: #80BDF0 !important;
            border-radius: 5px;
        }

        /* PENCARIAN DAN FILTER */
        .filter-label {
            font-size: 12px;
            font-weight: 700;
            color: #397DB5 !important;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            border-radius: 11px;
            padding: 11px 13px;
            border-color: #D5E8F8 !important;
        }

        .input-group-text {
            border-color: #D5E8F8 !important;
            color: #397DB5 !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #80BDF0 !important;
            box-shadow: 0 0 0 .2rem rgba(128,189,240,.25) !important;
        }

        /* TOMBOL FILTER */
        .btn-success,
        .btn-primary {
            background: #80BDF0 !important;
            border-color: #80BDF0 !important;
            color: white !important;
        }

        .btn-success:hover,
        .btn-primary:hover {
            background: #397DB5 !important;
            border-color: #397DB5 !important;
        }

        /* TABEL */
        .table {
            margin-bottom: 0;
            border-color: #EAF5FF !important;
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

        .recipient-name {
            font-weight: 700;
            color: #397DB5 !important;
        }

        /* BADGE STATUS */
        .status-active {
            background: #80BDF0 !important;
            color: white !important;
            padding: 6px 11px;
            font-size: 11px;
        }

        .status-inactive {
            background: #EAF5FF !important;
            color: #397DB5 !important;
            border: 1px solid #B9DCFA;
            padding: 6px 11px;
            font-size: 11px;
        }

        /* TOMBOL AKSI */
        .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            border: 0;
            transition: .2s;
        }

        .action-detail {
            background: #DDF1FF !important;
            color: #397DB5 !important;
        }

        .action-edit {
            background: #B9DCFA !important;
            color: #397DB5 !important;
        }

        .action-delete {
            background: #FFE4E8 !important;
            color: #D9536B !important;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            opacity: .85;
        }

        /* ALERT */
        .alert-success {
            background: #EAF5FF !important;
            color: #397DB5 !important;
            border: 1px solid #B9DCFA !important;
        }

        /* PAGINATION */
        .page-item.active .page-link {
            background: #80BDF0 !important;
            border-color: #80BDF0 !important;
            color: white !important;
        }

        .page-link {
            color: #397DB5 !important;
            border-color: #D5E8F8 !important;
        }

        .page-link:hover {
            background: #EAF5FF !important;
        }

        /* RESET */
        .btn-outline-secondary {
            border-color: #B9DCFA !important;
            color: #397DB5 !important;
        }

        .btn-outline-secondary:hover {
            background: #397DB5 !important;
            color: white !important;
        }

        /* DATA KOSONG */
        .empty-state {
            padding: 55px 15px !important;
            color: #7898B5 !important;
        }

        /* FOOTER */
        footer {
            color: #7898B5 !important;
        }

        @media(max-width: 576px) {
            .top-header {
                padding-top: 25px;
            }

            .stat-number {
                font-size: 22px;
            }

            .main-content {
                padding-left: 12px;
                padding-right: 12px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR DAN HEADER ADMIN -->
@include('layouts.admin-shell')

<!-- BANNER DATA PENERIMA -->
<header class="top-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <div class="small mb-2">
                    SISTEM MANAJEMEN PROGRAM MBG
                </div>

                <h2 class="fw-bold mb-2">
                    <i class="bi bi-people-fill me-2"></i>
                    Data Penerima
                </h2>

                <p class="mb-0">
                    Pusat pengelolaan data penerima manfaat program Makan Bergizi Gratis.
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
        <div class="alert alert-success border-0 shadow-sm rounded-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- NOTIFIKASI ERROR -->
    @if($errors->any())
        <div class="alert alert-danger rounded-4">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <span class="small text-muted">Terdaftar</span>
                </div>

                <div class="stat-number">
                    {{ number_format($totalPenerima) }}
                </div>

                <div class="stat-label">Total Penerima</div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <span class="small text-muted">Aktif</span>
                </div>

                <div class="stat-number">
                    {{ number_format($totalAktif) }}
                </div>

                <div class="stat-label">Penerima Aktif</div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-person-dash-fill"></i>
                    </div>
                    <span class="small text-muted">Tidak Aktif</span>
                </div>

                <div class="stat-number">
                    {{ number_format($totalTidakAktif) }}
                </div>

                <div class="stat-label">Penerima Tidak Aktif</div>
            </div>
        </div>

    </div>

    <!-- TABEL PENERIMA -->
    <section class="content-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <div class="gold-line mb-3"></div>

                <h5 class="section-heading mb-1">
                    Daftar Penerima
                </h5>

                <p class="text-muted small mb-0">
                    Kelola dan pantau informasi penerima manfaat MBG.
                </p>
            </div>

            <a href="{{ route('penerima.create') }}" class="btn btn-emerald">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Penerima
            </a>

        </div>

        <!-- PENCARIAN DAN FILTER -->
        <form action="{{ route('penerima.index') }}"
              method="GET"
              class="row g-2 mb-4">

            <div class="col-lg-6">
                <label class="filter-label">Pencarian</label>

                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        type="text"
                        name="search"
                        class="form-control border-start-0"
                        placeholder="Cari nama atau NISN..."
                        value="{{ request('search') }}"
                    >
                </div>
            </div>

            <div class="col-lg-3">
                <label class="filter-label">Status Penerima</label>

                <select name="status" class="form-select">
                    <option value="">Semua Status</option>

                    <option value="Aktif"
                        {{ request('status') == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="Tidak Aktif"
                        {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <div class="col-lg-3 d-flex align-items-end gap-2">

                <button type="submit" class="btn btn-emerald flex-grow-1">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>

                <a href="{{ route('penerima.index') }}"
                   class="btn btn-outline-secondary"
                   title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>

            </div>

        </form>

        <!-- INFORMASI DATA -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <small class="text-muted">
                Menampilkan {{ $penerimas->count() }}
                dari {{ $penerimas->total() }} data
            </small>

            <span class="badge rounded-pill"
                  style="background:#EAF5FF;color:#397DB5;">
                <i class="bi bi-database me-1"></i>
                Data Penerima
            </span>

        </div>

        <!-- TABEL -->
        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Penerima</th>
                        <th>NISN</th>
                        <th>Sekolah</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($penerimas as $penerima)

                        <tr>

                            <td>
                                {{ $penerimas->firstItem() + $loop->index }}
                            </td>

                            <td class="recipient-name">
                                <i class="bi bi-person-fill me-1"></i>
                                {{ $penerima->nama_penerima }}
                            </td>

                            <td>
                                {{ $penerima->nisn ?? '-' }}
                            </td>

                            <td>
                                {{ $penerima->sekolah->nama_sekolah ?? '-' }}
                            </td>

                            <td>
                                {{ $penerima->kelas }}
                            </td>

                            <td>
                                {{ $penerima->jenis_kelamin }}
                            </td>

                            <td>
                                @if($penerima->status == 'Aktif')
                                    <span class="badge rounded-pill status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge rounded-pill status-inactive">
                                        {{ $penerima->status }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-1">

                                    <!-- DETAIL -->
                                    <a href="{{ route('penerima.show', $penerima) }}"
                                       class="action-btn action-detail"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- EDIT -->
                                    <a href="{{ route('penerima.edit', $penerima) }}"
                                       class="action-btn action-edit"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- HAPUS -->
                                    <form action="{{ route('penerima.destroy', $penerima) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data penerima ini?')">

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
                            <td colspan="8" class="text-center empty-state">

                                <i class="bi bi-people fs-1 d-block mb-3"></i>

                                <h6 class="fw-bold">
                                    Data Penerima Belum Ditemukan
                                </h6>

                                <p class="small mb-3">
                                    Belum ada data yang sesuai dengan pencarian atau filter.
                                </p>

                                <a href="{{ route('penerima.create') }}"
                                   class="btn btn-emerald btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Tambah Penerima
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
                Halaman {{ $penerimas->currentPage() }}
                dari {{ $penerimas->lastPage() }}
            </small>

            {{ $penerimas->links('pagination::bootstrap-5') }}

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="text-center text-muted small mt-4">

        <div class="gold-line mx-auto mb-3"></div>

        Sistem Informasi Manajemen Program Makan Bergizi Gratis
        <br>
        &copy; {{ date('Y') }} Dashboard MBG

    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
