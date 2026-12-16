<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Distribusi | Dashboard MBG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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

        /* BANNER */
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

        /* TOMBOL AKSI */
        .action-btn {
            width: 33px;
            height: 33px;
            display: inline-grid;
            place-items: center;
            border-radius: 9px;
            text-decoration: none;
            border: 0;
            transition: .2s;
        }

        .action-btn.bg-info-subtle {
            background: #DDF1FF !important;
            color: #397DB5 !important;
        }

        .action-btn.bg-warning-subtle {
            background: #B9DCFA !important;
            color: #397DB5 !important;
        }

        .action-btn.bg-danger-subtle {
            background: #FFE4E8 !important;
            color: #D9536B !important;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            opacity: .85;
        }

        /* FORM */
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

        .form-label {
            color: #315D80;
            font-weight: 600;
        }

        /* TEKS DAN LATAR */
        .text-success,
        .bi.text-success {
            color: #397DB5 !important;
        }

        .bg-success {
            background-color: #80BDF0 !important;
        }

        /* ALERT */
        .alert-success {
            background: #EAF5FF !important;
            color: #397DB5 !important;
            border: 1px solid #B9DCFA !important;
        }

        /* GARIS AKSEN */
        .gold-line {
            width: 55px;
            height: 4px;
            background: #80BDF0 !important;
            border-radius: 5px;
        }

        /* BADGE */
        .badge.text-bg-light {
            background: #EAF5FF !important;
            color: #397DB5 !important;
        }

        .badge-status {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-selesai {
            background: #DDF1FF;
            color: #28699F;
        }

        .status-proses {
            background: #FFF1D6;
            color: #946200;
        }

        .status-terjadwal {
            background: #EAF5FF;
            color: #397DB5;
        }

        /* TABEL */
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
        }

        .table-hover tbody tr:hover {
            background: #F2F8FE !important;
        }

        .schedule-name {
            font-weight: 700;
            color: #397DB5 !important;
        }

        /* DATA KOSONG */
        .empty-state {
            padding: 55px 15px !important;
            color: #7898B5 !important;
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

        /* FOOTER */
        footer {
            color: #7898B5 !important;
        }

        /* TOMBOL BERANDA */
        .top-header .btn-light {
            background: white !important;
            color: #397DB5 !important;
            border: 0;
        }

        .top-header .btn-light:hover {
            background: #EAF5FF !important;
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
    </style>

    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mbg-layout.css') }}">
</head>

<body>

@include('layouts.admin-shell')

{{-- HEADER JADWAL DISTRIBUSI --}}
<header class="top-header">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <div class="small text-white-50 mb-2">
                    SISTEM MANAJEMEN PROGRAM MBG
                </div>

                <h2 class="fw-bold mb-2">
                    <i class="bi bi-calendar3 me-2"></i>
                    Jadwal Distribusi
                </h2>

                <p class="mb-0 text-white-50">
                    Pusat pengelolaan jadwal penyaluran makanan bergizi ke sekolah.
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

    {{-- PESAN BERHASIL --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN ERROR --}}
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

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-4">
            <div class="stat-card">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-calendar3"></i>
                    </div>

                    <span class="small text-muted">Terdaftar</span>
                </div>

                <div class="stat-number">
                    {{ number_format($jadwals->total()) }}
                </div>

                <div class="small text-muted">
                    Total Jadwal
                </div>

            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="stat-card">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon gold-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <span class="small text-muted">Terlaksana</span>
                </div>

                <div class="stat-number">
                    {{ $jadwals->getCollection()->where('status', 'Selesai')->count() }}
                </div>

                <div class="small text-muted">
                    Jadwal Selesai
                </div>

            </div>
        </div>

        <div class="col-6 col-lg-4">
            <div class="stat-card">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <span class="small text-muted">Berjalan</span>
                </div>

                <div class="stat-number">
                    {{ $jadwals->getCollection()->where('status', 'Dalam Proses')->count() }}
                </div>

                <div class="small text-muted">
                    Dalam Proses
                </div>

            </div>
        </div>

    </div>

    {{-- FORM TAMBAH JADWAL --}}
    @auth
    <section class="content-card p-3 p-md-4 mb-4">

        <div class="gold-line mb-3"></div>

        <div class="d-flex align-items-center gap-2 mb-4">

            <div class="stat-icon">
                <i class="bi bi-plus-circle"></i>
            </div>

            <div>
                <h5 class="fw-bold mb-1">
                    Tambah Jadwal Distribusi
                </h5>

                <p class="text-muted small mb-0">
                    Lengkapi formulir untuk menambahkan jadwal distribusi baru.
                </p>
            </div>

        </div>

        <form action="{{ route('jadwal-distribusi.store') }}"
              method="POST">

            @csrf

            <div class="row g-3">

                {{-- SEKOLAH --}}
                <div class="col-md-6">

                    <label class="form-label">
                        Sekolah
                    </label>

                    <select name="sekolah_id"
                            class="form-select"
                            required>

                        <option value="">
                            Pilih Sekolah
                        </option>

                        @foreach($sekolahs as $sekolah)
                            <option value="{{ $sekolah->id }}"
                                @selected(old('sekolah_id') == $sekolah->id)>
                                {{ $sekolah->nama_sekolah }}
                            </option>
                        @endforeach

                    </select>

                </div>

                {{-- MENU MAKANAN --}}
                <div class="col-md-6">

                    <label class="form-label">
                        Menu Makanan
                    </label>

                    <select name="menu_makanan_id"
                            class="form-select"
                            required>

                        <option value="">
                            Pilih Menu Makanan
                        </option>

                        @foreach($menuMakanans as $menu)
                            <option value="{{ $menu->id }}"
                                @selected(old('menu_makanan_id') == $menu->id)>
                                {{ $menu->nama_menu }}
                            </option>
                        @endforeach

                    </select>

                </div>

                {{-- TANGGAL --}}
                <div class="col-md-4">

                    <label class="form-label">
                        Tanggal Distribusi
                    </label>

                    <input type="date"
                           name="tanggal_distribusi"
                           class="form-control"
                           value="{{ old('tanggal_distribusi') }}"
                           required>

                </div>

                {{-- JAM --}}
                <div class="col-md-4">

                    <label class="form-label">
                        Jam Distribusi
                    </label>

                    <input type="time"
                           name="jam_distribusi"
                           class="form-control"
                           value="{{ old('jam_distribusi') }}">

                </div>

                {{-- JUMLAH PORSI --}}
                <div class="col-md-4">

                    <label class="form-label">
                        Jumlah Porsi
                    </label>

                    <input type="number"
                           name="jumlah_porsi"
                           class="form-control"
                           min="1"
                           value="{{ old('jumlah_porsi') }}"
                           placeholder="Masukkan jumlah porsi"
                           required>

                </div>

                {{-- STATUS --}}
                <div class="col-md-6">

                    <label class="form-label">
                        Status Distribusi
                    </label>

                    <select name="status"
                            class="form-select"
                            required>

                        <option value="Terjadwal"
                            @selected(old('status', 'Terjadwal') == 'Terjadwal')>
                            Terjadwal
                        </option>

                        <option value="Dalam Proses"
                            @selected(old('status') == 'Dalam Proses')>
                            Dalam Proses
                        </option>

                        <option value="Selesai"
                            @selected(old('status') == 'Selesai')>
                            Selesai
                        </option>

                    </select>

                </div>

                {{-- KETERANGAN --}}
                <div class="col-md-6">

                    <label class="form-label">
                        Keterangan
                    </label>

                    <input type="text"
                           name="keterangan"
                           class="form-control"
                           value="{{ old('keterangan') }}"
                           placeholder="Keterangan tambahan">

                </div>

                {{-- TOMBOL SIMPAN --}}
                <div class="col-12 mt-4">

                    <button type="submit" class="btn btn-emerald">
                        <i class="bi bi-plus-circle me-1"></i>
                        Simpan Jadwal
                    </button>

                </div>

            </div>

        </form>

    </section>
    @endauth

    {{-- DAFTAR JADWAL --}}
    <section class="content-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <div class="gold-line mb-3"></div>

                <h5 class="fw-bold mb-1">
                    Daftar Jadwal Distribusi
                </h5>

                <p class="text-muted small mb-0">
                    Kelola dan pantau informasi jadwal penyaluran makanan.
                </p>
            </div>

            <span class="badge rounded-pill text-bg-light">
                <i class="bi bi-calendar-check me-1"></i>
                {{ $jadwals->total() }} Jadwal
            </span>

        </div>

        {{-- INFORMASI DATA --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <span class="small text-muted">
                Menampilkan {{ $jadwals->count() }}
                dari {{ $jadwals->total() }} data
            </span>

            <span class="badge rounded-pill text-bg-light">
                <i class="bi bi-database me-1"></i>
                Data Distribusi
            </span>

        </div>

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Sekolah</th>
                        <th>Menu Makanan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Jumlah Porsi</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($jadwals as $jadwal)

                        <tr>

                            <td class="text-muted">
                                {{ $jadwals->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="schedule-name">
                                    <i class="bi bi-building me-1 text-success"></i>
                                    {{ $jadwal->sekolah?->nama_sekolah ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $jadwal->menuMakanan?->nama_menu ?? '-' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($jadwal->tanggal_distribusi)->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $jadwal->jam_distribusi ?? '-' }}
                            </td>

                            <td>
                                <span class="fw-bold text-success">
                                    {{ number_format($jadwal->jumlah_porsi, 0, ',', '.') }}
                                </span>
                                <small class="text-muted">porsi</small>
                            </td>

                            <td>

                                @if($jadwal->status == 'Selesai')

                                    <span class="badge-status status-selesai">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Selesai
                                    </span>

                                @elseif($jadwal->status == 'Dalam Proses')

                                    <span class="badge-status status-proses">
                                        <i class="bi bi-clock me-1"></i>
                                        Dalam Proses
                                    </span>

                                @else

                                    <span class="badge-status status-terjadwal">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        Terjadwal
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $jadwal->keterangan ?? '-' }}
                            </td>

                            {{-- AKSI --}}
                            <td>

                                <div class="d-flex justify-content-center gap-1">

                                    <a href="{{ route('jadwal-distribusi.edit', $jadwal->id) }}"
                                       class="action-btn bg-warning-subtle"
                                       title="Edit Jadwal">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <form action="{{ route('jadwal-distribusi.destroy', $jadwal->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn bg-danger-subtle"
                                                title="Hapus Jadwal">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center empty-state">

                                <i class="bi bi-calendar-x fs-1 d-block mb-3"></i>

                                <h6 class="fw-bold text-secondary">
                                    Jadwal Distribusi Belum Ditemukan
                                </h6>

                                <p class="small mb-0">
                                    Jadwal distribusi yang ditambahkan akan tampil di sini.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">

            <small class="text-muted">
                Halaman {{ $jadwals->currentPage() }}
                dari {{ $jadwals->lastPage() }}
            </small>

            {{ $jadwals->links('pagination::bootstrap-5') }}

        </div>

    </section>

    {{-- FOOTER --}}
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
```