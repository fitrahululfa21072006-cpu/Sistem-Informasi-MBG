<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galeri Dokumentasi | Dashboard MBG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mbg-layout.css') }}">

    <style>
        :root {
            --blue: #80BDF0;
            --dark: #397DB5;
            --light: #EAF5FF;
            --border: #D5E8F8;
            --text: #315D80;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #EAF5FF, #FFFFFF) !important;
            color: var(--text);
            font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        /* BANNER - SAMA DENGAN DATA SEKOLAH */
        .top-header {
            background: linear-gradient(120deg, #397DB5, #80BDF0, #B9DCFA) !important;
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

        .header-content {
            position: relative;
            z-index: 2;
        }

        .header-icon {
            width: 48px;
            height: 48px;
            display: inline-grid;
            place-items: center;
            border-radius: 15px;
            background: rgba(255,255,255,.2);
            margin-right: 10px;
            font-size: 23px;
        }

        .top-header .btn-light {
            background: white !important;
            color: var(--dark) !important;
            border: 0;
        }

        /* KONTEN - UKURAN SAMA DENGAN DATA SEKOLAH */
        .main-content {
            margin-top: -45px;
            position: relative;
            z-index: 2;
        }

        /* PANEL */
        .content-card {
            background: rgba(255,255,255,.97) !important;
            border: 1px solid var(--border) !important;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(57,125,181,.09);
        }

        .section-line {
            width: 55px;
            height: 4px;
            background: var(--blue);
            border-radius: 5px;
        }

        .section-title {
            color: var(--dark);
            font-weight: 800;
        }

        /* FORM */
        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #425D76;
        }

        .form-control,
        .form-select {
            border-radius: 11px;
            padding: 11px 13px;
            border: 1px solid var(--border) !important;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--blue) !important;
            box-shadow: 0 0 0 .2rem rgba(128,189,240,.25) !important;
        }

        .upload-help {
            color: #8298AC;
            font-size: 11px;
            margin-top: 7px;
        }

        /* TOMBOL */
        .btn-emerald,
        .btn-blue {
            background: var(--blue) !important;
            color: white !important;
            border: 1px solid var(--blue) !important;
            border-radius: 11px;
            padding: 10px 18px;
            font-weight: 700;
            font-size: 13px;
            transition: .2s;
        }

        .btn-emerald:hover,
        .btn-blue:hover {
            background: var(--dark) !important;
            border-color: var(--dark) !important;
            color: white !important;
        }

        .btn-outline-secondary {
            border-radius: 11px;
        }

        /* ALERT */
        .alert {
            border-radius: 13px;
            font-size: 13px;
        }

        .alert-success {
            background: var(--light) !important;
            color: var(--dark) !important;
            border: 1px solid var(--border) !important;
        }

        /* PENCARIAN */
        .search-box {
            background: #F7FBFF;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px;
        }

        .input-group-text {
            background: white !important;
            border-color: var(--border) !important;
            color: var(--dark) !important;
        }

        /* KARTU GALERI */
        .gallery-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 7px 22px rgba(57,125,181,.07);
            transition: .25s;
        }

        .gallery-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 13px 30px rgba(57,125,181,.14);
        }

        .media-wrapper {
            height: 220px;
            width: 100%;
            position: relative;
            overflow: hidden;
            background: var(--light);
        }

        .media-wrapper img,
        .media-wrapper video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .media-wrapper video {
            background: #172B3B;
        }

        .media-label {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            background: rgba(57,125,181,.93);
            color: white;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
        }

        .gallery-info {
            padding: 18px;
        }

        .gallery-info h5 {
            color: var(--dark);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .category-badge {
            display: inline-block;
            background: var(--light);
            color: var(--dark);
            border-radius: 8px;
            padding: 7px 11px;
            font-size: 10px;
            font-weight: 800;
        }

        .info-line {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #71869A;
            font-size: 12px;
            margin-top: 12px;
        }

        .info-line i {
            color: var(--dark);
            font-size: 14px;
        }

        .description {
            color: #637B91;
            font-size: 12px;
            line-height: 1.8;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #E8F1F9;
            overflow-wrap: anywhere;
        }

        .delete-area {
            border-top: 1px solid #E8F1F9;
            padding-top: 14px;
            margin-top: 15px;
        }

        .btn-delete {
            border: 1px solid #F1BFC8;
            background: #FFF0F2;
            color: #D9536B;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-delete:hover {
            background: #D9536B;
            color: white;
        }

        /* KOSONG */
        .empty-state {
            background: white;
            border: 1px dashed #B9D7EF;
            border-radius: 17px;
            padding: 55px 20px;
            color: #7898B5;
        }

        .empty-state i {
            font-size: 48px;
            color: var(--blue);
        }

        /* PAGINATION */
        .pagination {
            justify-content: center;
        }

        .page-link {
            color: var(--dark) !important;
            border-color: var(--border) !important;
            border-radius: 8px !important;
            margin: 0 3px;
        }

        .page-item.active .page-link {
            background: var(--blue) !important;
            border-color: var(--blue) !important;
            color: white !important;
        }

        .page-link:hover {
            background: var(--light) !important;
        }

        /* FOOTER */
        .gallery-footer {
            color: #7898B5;
            font-size: 12px;
            text-align: center;
            margin-top: 30px;
        }

        /* RESPONSIVE */
        @media(max-width: 576px) {
            .top-header {
                padding: 25px 0 65px;
            }

            .top-header h2 {
                font-size: 22px;
            }

            .media-wrapper {
                height: 210px;
            }
        }
    </style>
</head>

<body>

@include('layouts.admin-shell')

<!-- BANNER -->
<header class="top-header">
    <div class="container header-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <div class="small text-white-50 mb-2">
                    SISTEM MANAJEMEN PROGRAM MBG
                </div>

                <h2 class="fw-bold mb-2">
                    <span class="header-icon">
                        <i class="bi bi-images"></i>
                    </span>
                    Galeri Dokumentasi
                </h2>

                <p class="mb-0 text-white-50">
                    Pusat penyimpanan foto dan video kegiatan Makan Bergizi Gratis.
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

<!-- KONTEN UTAMA -->
<main class="container main-content pb-5">

    <!-- PESAN BERHASIL -->
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- PESAN ERROR -->
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>
                <i class="bi bi-exclamation-circle me-2"></i>
                Terjadi kesalahan:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM TAMBAH DOKUMENTASI -->
    @auth
    <section class="content-card p-3 p-md-4 mb-4">

        <div class="section-line mb-3"></div>

        <h5 class="section-title mb-1">
            <i class="bi bi-cloud-arrow-up me-2"></i>
            Tambah Dokumentasi
        </h5>

        <p class="text-muted small mb-4">
            Lengkapi informasi untuk menambahkan dokumentasi kegiatan.
        </p>

        <form action="{{ route('dokumentasi.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Judul Dokumentasi</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul') }}"
                           placeholder="Contoh: Siswa Menikmati Makan Bergizi Gratis"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sekolah</label>
                    <select name="sekolah_id" class="form-select">
                        <option value="">Pilih Sekolah</option>

                        @foreach($sekolahs as $sekolah)
                            <option value="{{ $sekolah->id }}"
                                @selected(old('sekolah_id') == $sekolah->id)>
                                {{ $sekolah->nama_sekolah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">Pilih Kategori</option>

                        @foreach([
                            'Persiapan Makanan',
                            'Proses Memasak',
                            'Pengemasan',
                            'Distribusi',
                            'Penerimaan Makanan',
                            'Makan Bersama',
                            'Pemeriksaan Kualitas',
                            'Monitoring dan Evaluasi'
                        ] as $kategori)
                            <option value="{{ $kategori }}"
                                @selected(old('kategori') == $kategori)>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Kegiatan</label>
                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal') }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Foto / Video Dokumentasi</label>
                    <input type="file"
                           name="media[]"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp,video/mp4"
                           multiple
                           required>

                    <div class="upload-help">
                        <i class="bi bi-info-circle me-1"></i>
                        Bisa memilih beberapa foto sekaligus atau video MP4.
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"
                              placeholder="Tuliskan keterangan kegiatan dokumentasi...">{{ old('keterangan') }}</textarea>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-emerald">
                        <i class="bi bi-save me-2"></i>
                        Simpan Dokumentasi
                    </button>
                </div>

            </div>
        </form>
    </section>
    @endauth

    <!-- DAFTAR DOKUMENTASI -->
    <section class="content-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="section-line mb-3"></div>

                <h5 class="section-title mb-1">
                    <i class="bi bi-camera-fill me-2"></i>
                    Dokumentasi Kegiatan
                </h5>

                <p class="text-muted small mb-0">
                    Kumpulan foto dan video kegiatan program MBG.
                </p>
            </div>

            <span class="badge rounded-pill text-bg-light p-2">
                <i class="bi bi-collection me-1"></i>
                {{ $dokumentasis->total() }} Dokumentasi
            </span>
        </div>

        <!-- PENCARIAN DAN FILTER -->
        <form method="GET"
              action="{{ route('dokumentasi.index') }}"
              class="search-box mb-4">

            <div class="row g-2">

                <div class="col-lg-6">
                    <div class="input-group">
                        <span class="input-group-text border-end-0">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               name="cari"
                               class="form-control border-start-0"
                               placeholder="Cari judul atau dokumentasi..."
                               value="{{ request('cari') }}">
                    </div>
                </div>

                <div class="col-lg-4">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>

                        @foreach([
                            'Persiapan Makanan',
                            'Proses Memasak',
                            'Pengemasan',
                            'Distribusi',
                            'Penerimaan Makanan',
                            'Makan Bersama',
                            'Pemeriksaan Kualitas',
                            'Monitoring dan Evaluasi'
                        ] as $kategori)
                            <option value="{{ $kategori }}"
                                @selected(request('kategori') == $kategori)>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2">
                    <button type="submit" class="btn btn-emerald w-100">
                        <i class="bi bi-funnel me-1"></i>
                        Cari
                    </button>
                </div>

            </div>
        </form>

        <!-- KARTU DOKUMENTASI -->
        <div class="row g-3">

            @forelse($dokumentasis as $item)

                @php
                    $ekstensi = strtolower(
                        pathinfo($item->gambar ?? '', PATHINFO_EXTENSION)
                    );

                    $urlMedia = $item->gambar
                        ? asset('storage/' . ltrim($item->gambar, '/'))
                        : null;

                    $isVideo = $ekstensi === 'mp4';
                @endphp

                <div class="col-12 col-sm-6 col-lg-4">

                    <article class="gallery-card">

                        <div class="media-wrapper">

                            @if($urlMedia && $isVideo)

                                <span class="media-label">
                                    <i class="bi bi-play-circle me-1"></i>
                                    VIDEO
                                </span>

                                <video controls preload="metadata">
                                    <source src="{{ $urlMedia }}" type="video/mp4">
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>

                            @elseif($urlMedia)

                                <span class="media-label">
                                    <i class="bi bi-image me-1"></i>
                                    FOTO
                                </span>

                                <a href="{{ $urlMedia }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    <img src="{{ $urlMedia }}"
                                         alt="{{ $item->judul }}"
                                         loading="lazy">
                                </a>

                            @else

                                <div class="d-flex flex-column justify-content-center align-items-center h-100 text-muted">
                                    <i class="bi bi-image fs-1"></i>
                                    <small>File tidak tersedia</small>
                                </div>

                            @endif

                        </div>

                        <div class="gallery-info">

                            <h5>{{ $item->judul }}</h5>

                            <span class="category-badge">
                                <i class="bi bi-tag-fill me-1"></i>
                                {{ $item->kategori ?: 'Tanpa kategori' }}
                            </span>

                            <div class="info-line">
                                <i class="bi bi-building"></i>
                                <span>
                                    {{ $item->sekolah?->nama_sekolah ?? 'Sekolah tidak dipilih' }}
                                </span>
                            </div>

                            <div class="info-line">
                                <i class="bi bi-calendar-event"></i>
                                <span>
                                    @if($item->tanggal)
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                    @else
                                        Tanggal tidak tersedia
                                    @endif
                                </span>
                            </div>

                            @if($item->keterangan)
                                <div class="description">
                                    {{ $item->keterangan }}
                                </div>
                            @endif

                            @auth
                                <div class="delete-area">

                                    <form action="{{ route('dokumentasi.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus dokumentasi ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-delete w-100">
                                            <i class="bi bi-trash3 me-1"></i>
                                            Hapus Dokumentasi
                                        </button>

                                    </form>

                                </div>
                            @endauth

                        </div>
                    </article>

                </div>

            @empty

                <div class="col-12">
                    <div class="empty-state text-center">
                        <i class="bi bi-images"></i>

                        <h5 class="fw-bold mt-3">
                            Belum Ada Dokumentasi
                        </h5>

                        <p class="small mb-0">
                            Foto dan video kegiatan MBG akan ditampilkan di sini.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">

            <small class="text-muted">
                Halaman {{ $dokumentasis->currentPage() }}
                dari {{ $dokumentasis->lastPage() }}
            </small>

            {{ $dokumentasis->appends(request()->query())->links('pagination::bootstrap-5') }}

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="gallery-footer">
        <div class="section-line mx-auto mb-3"></div>
        Sistem Informasi Manajemen Program Makan Bergizi Gratis
        <br>
        © {{ date('Y') }} Dashboard MBG
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
