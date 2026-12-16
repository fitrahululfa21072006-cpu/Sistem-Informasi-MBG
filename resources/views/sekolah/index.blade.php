
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Sekolah | Dashboard MBG</title>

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

/* BANNER DATA SEKOLAH */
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

/* KARTU STATISTIK DAN KONTEN */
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

/* TOMBOL TAMBAH DAN FILTER */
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

/* TOMBOL BOOTSTRAP */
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

/* FORM PENCARIAN */
.form-control,
.form-select {
    border-radius: 11px;
    padding: 11px 13px;
    border-color: #D5E8F8 !important;
}

.input-group-text {
    color: #397DB5 !important;
    border-color: #D5E8F8 !important;
}

.form-control:focus,
.form-select:focus {
    border-color: #80BDF0 !important;
    box-shadow: 0 0 0 .2rem rgba(128,189,240,.25) !important;
}

/* IKON PENCARIAN DAN TEKS HIJAU */
.text-success,
.bi.text-success {
    color: #397DB5 !important;
}

/* LATAR HIJAU BOOTSTRAP */
.bg-success {
    background-color: #80BDF0 !important;
}

/* ALERT BERHASIL */
.alert-success {
    background: #EAF5FF !important;
    color: #397DB5 !important;
    border: 1px solid #B9DCFA !important;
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

/* NAMA SEKOLAH */
.school-name {
    font-weight: 700;
    color: #397DB5 !important;
}

/* BADGE NPSN */
.npsn-badge {
    background: #EAF5FF !important;
    color: #397DB5 !important;
    border-radius: 7px;
    padding: 6px 9px;
    font-size: 12px;
    font-weight: 700;
}

/* JUMLAH SISWA */
.table .fw-bold.text-success {
    color: #397DB5 !important;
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

/* DETAIL */
.action-btn.bg-info-subtle {
    background: #DDF1FF !important;
    color: #397DB5 !important;
}

/* EDIT */
.action-btn.bg-warning-subtle {
    background: #B9DCFA !important;
    color: #397DB5 !important;
}

/* HAPUS */
.action-btn.bg-danger-subtle {
    background: #FFE4E8 !important;
    color: #D9536B !important;
}

.action-btn:hover {
    transform: translateY(-2px);
    opacity: .85;
}

/* DATA KOSONG */
.empty-state {
    padding: 55px 15px !important;
    color: #7898B5 !important;
}

/* GARIS AKSEN */
.gold-line {
    width: 55px;
    height: 4px;
    background: #80BDF0 !important;
    border-radius: 5px;
}

/* BADGE DATA SEKOLAH */
.badge.text-bg-light {
    background: #EAF5FF !important;
    color: #397DB5 !important;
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


<header class="top-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="small text-white-50 mb-2">
                    SISTEM MANAJEMEN PROGRAM MBG
                </div>
                <h2 class="fw-bold mb-2">
                    <i class="bi bi-buildings me-2"></i>Data Sekolah
                </h2>
                <p class="mb-0 text-white-50">
                    Pusat pengelolaan data sekolah penerima program Makan Bergizi Gratis.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-light rounded-pill px-4">
                <i class="bi bi-house-door me-2"></i>Beranda
            </a>
        </div>
    </div>
</header>

<main class="container main-content pb-5">

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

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

    <!-- Statistik -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon"><i class="bi bi-buildings"></i></div>
                    <span class="small text-muted">Terdaftar</span>
                </div>
                <div class="stat-number">{{ number_format($totalSekolah) }}</div>
                <div class="small text-muted">Total Sekolah</div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon gold-icon"><i class="bi bi-people"></i></div>
                    <span class="small text-muted">Penerima</span>
                </div>
                <div class="stat-number">{{ number_format($totalSiswa) }}</div>
                <div class="small text-muted">Total Siswa</div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon"><i class="bi bi-geo-alt"></i></div>
                    <span class="small text-muted">Wilayah</span>
                </div>
                <div class="stat-number">{{ number_format($totalKecamatan) }}</div>
                <div class="small text-muted">Total Kecamatan</div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon gold-icon"><i class="bi bi-map"></i></div>
                    <span class="small text-muted">Wilayah</span>
                </div>
                <div class="stat-number">{{ number_format($totalKabupaten) }}</div>
                <div class="small text-muted">Total Kabupaten</div>
            </div>
        </div>

    </div>

    <!-- Tabel sekolah -->
    <section class="content-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="gold-line mb-3"></div>
                <h5 class="fw-bold mb-1">Daftar Sekolah Penerima MBG</h5>
                <p class="text-muted small mb-0">Kelola dan pantau informasi sekolah.</p>
            </div>

            <a href="{{ route('sekolah.create') }}" class="btn btn-emerald">
                <i class="bi bi-plus-circle me-1"></i> Tambah Sekolah
            </a>
        </div>

        <!-- Pencarian dan filter -->
        <form action="{{ route('sekolah.index') }}" method="GET" class="row g-2 mb-4">

            <div class="col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-success"></i>
                    </span>
                    <input
                        type="text"
                        name="search"
                        class="form-control border-start-0"
                        placeholder="Cari nama sekolah atau NPSN..."
                        value="{{ request('search') }}"
                    >
                </div>
            </div>

            <div class="col-lg-3">
                <select name="kecamatan" class="form-select">
                    <option value="">Semua Kecamatan</option>
                    @foreach($daftarKecamatan as $kecamatan)
                        <option value="{{ $kecamatan }}" @selected(request('kecamatan') == $kecamatan)>
                            {{ $kecamatan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-3">
                <select name="kabupaten" class="form-select">
                    <option value="">Semua Kabupaten</option>
                    @foreach($daftarKabupaten as $kabupaten)
                        <option value="{{ $kabupaten }}" @selected(request('kabupaten') == $kabupaten)>
                            {{ $kabupaten }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-emerald flex-grow-1">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('sekolah.index') }}" class="btn btn-outline-secondary" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>

        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="small text-muted">
                Menampilkan {{ $sekolahs->count() }} dari {{ $sekolahs->total() }} data
            </span>
            <span class="badge rounded-pill text-bg-light">
                <i class="bi bi-database me-1"></i> Data Sekolah
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Sekolah</th>
                        <th>NPSN</th>
                        <th>Kecamatan</th>
                        <th>Kabupaten</th>
                        <th>Jumlah Siswa</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sekolahs as $sekolah)
                        <tr>
                            <td class="text-muted">
                                {{ $sekolahs->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="school-name">
                                    <i class="bi bi-building me-1 text-success"></i>
                                    {{ $sekolah->nama_sekolah }}
                                </div>
                            </td>

                            <td>
                                <span class="npsn-badge">{{ $sekolah->npsn }}</span>
                            </td>

                            <td>{{ $sekolah->kecamatan }}</td>
                            <td>{{ $sekolah->kabupaten }}</td>

                            <td>
                                <span class="fw-bold text-success">
                                    {{ number_format($sekolah->jumlah_siswa) }}
                                </span>
                                <small class="text-muted">siswa</small>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-1">

                                    <a href="{{ route('sekolah.show', $sekolah) }}"
                                       class="action-btn bg-info-subtle text-info"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('sekolah.edit', $sekolah) }}"
                                       class="action-btn bg-warning-subtle text-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('sekolah.destroy', $sekolah) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data sekolah ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn bg-danger-subtle text-danger"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center empty-state">
                                <i class="bi bi-building fs-1 d-block mb-3"></i>
                                <h6 class="fw-bold text-secondary">Data Sekolah Belum Ditemukan</h6>
                                <p class="small mb-3">
                                    Belum ada data yang sesuai dengan pencarian atau filter.
                                </p>
                                <a href="{{ route('sekolah.create') }}" class="btn btn-emerald btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Sekolah
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
            <small class="text-muted">
                Halaman {{ $sekolahs->currentPage() }} dari {{ $sekolahs->lastPage() }}
            </small>

            {{ $sekolahs->links('pagination::bootstrap-5') }}
        </div>

    </section>

    <footer class="text-center text-muted small mt-4">
        <div class="gold-line mx-auto mb-3"></div>
        Sistem Informasi Manajemen Program Makan Bergizi Gratis
        <br>Â© {{ date('Y') }} Dashboard MBG
    </footer>

</main>

</body>
</html>

