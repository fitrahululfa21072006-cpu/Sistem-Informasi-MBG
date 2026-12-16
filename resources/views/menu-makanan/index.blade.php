
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu Makanan | Dashboard MBG</title>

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
        .top-header p {
            color: white !important;
        }

        .top-header .small {
            color: rgba(255,255,255,.85);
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

        .gold-line {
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

        .btn-light-blue {
            background: var(--background) !important;
            color: var(--blue-dark) !important;
            border: 1px solid var(--border) !important;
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
            padding: 14px 12px;
            vertical-align: middle;
            font-size: 13px;
            border-color: #EAF5FF !important;
        }

        .table-hover tbody tr:hover {
            background: #F2F8FE !important;
        }

        .menu-name {
            font-weight: 700;
            color: var(--blue-dark);
        }

        .menu-image {
            width: 65px;
            height: 55px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--border);
        }

        .no-image {
            width: 65px;
            height: 55px;
            border-radius: 10px;
            background: var(--background);
            color: var(--blue-dark);
            display: inline-flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
        }

        /* STATUS */
        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: var(--background);
            color: var(--blue-dark);
            font-size: 11px;
            font-weight: 700;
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

        /* NOTIFIKASI */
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

        /* TOMBOL LAIN */
        .btn-success,
        .btn-primary {
            background: var(--blue) !important;
            border-color: var(--blue) !important;
            color: white !important;
        }

        .btn-success:hover,
        .btn-primary:hover {
            background: var(--blue-dark) !important;
            border-color: var(--blue-dark) !important;
        }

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
                    <i class="bi bi-egg-fried me-2"></i>
                    Menu Makanan
                </h2>

                <p class="mb-0">
                    Pusat pengelolaan menu makanan Program Makan Bergizi Gratis.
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

    <!-- NOTIFIKASI -->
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

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-md-4 col-12">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-egg-fried"></i>
                    </div>
                    <span class="small text-muted">Terdaftar</span>
                </div>

                <div class="stat-number">
                    {{ $menuMakanans->total() }}
                </div>

                <div class="stat-label">Total Menu Makanan</div>
            </div>
        </div>

        <div class="col-md-4 col-12">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-images"></i>
                    </div>
                    <span class="small text-muted">Dokumentasi</span>
                </div>

                <div class="stat-number">
                    {{ $menuMakanans->getCollection()->whereNotNull('gambar')->count() }}
                </div>

                <div class="stat-label">Menu Bergambar di Halaman Ini</div>
            </div>
        </div>

        <div class="col-md-4 col-12">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon">
                        <i class="bi bi-list-check"></i>
                    </div>
                    <span class="small text-muted">Data</span>
                </div>

                <div class="stat-number">
                    {{ $menuMakanans->count() }}
                </div>

                <div class="stat-label">Menu pada Halaman Ini</div>
            </div>
        </div>

    </div>

    <!-- DAFTAR MENU -->
    <section class="content-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <div class="gold-line mb-3"></div>

                <h5 class="section-heading mb-1">
                    Daftar Menu Makanan
                </h5>

                <p class="text-muted small mb-0">
                    Kelola informasi menu makanan, kategori, kalori, dan harga.
                </p>
            </div>

            <a href="{{ route('menu-makanan.create') }}" class="btn btn-blue">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Menu
            </a>

        </div>

        <!-- INFORMASI JUMLAH DATA -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <small class="text-muted">
                Menampilkan {{ $menuMakanans->count() }}
                dari {{ $menuMakanans->total() }} data menu.
            </small>

            <span class="badge rounded-pill"
                  style="background:#EAF5FF;color:#397DB5;">
                <i class="bi bi-database me-1"></i>
                Data Menu Makanan
            </span>

        </div>

        <!-- TABEL MENU -->
        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Kalori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($menuMakanans as $menu)

                        <tr>

                            <td>
                                {{ $menuMakanans->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if($menu->gambar)
                                    <img
                                        src="{{ asset('storage/'.$menu->gambar) }}"
                                        alt="{{ $menu->nama_menu }}"
                                        class="menu-image"
                                    >
                                @else
                                    <span class="no-image">
                                        <i class="bi bi-image"></i>
                                    </span>
                                @endif
                            </td>

                            <td class="menu-name">
                                {{ $menu->nama_menu }}
                            </td>

                            <td>
                                {{ $menu->kategori ?? '-' }}
                            </td>

                            <td>
                                {{ $menu->kalori }} kkal
                            </td>

                            <td>
                                Rp{{ number_format($menu->harga, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status-badge">
                                    {{ $menu->status }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-1">

                                    <!-- DETAIL -->
                                    <a href="{{ route('menu-makanan.show', $menu->id) }}"
                                       class="action-btn action-detail"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- EDIT -->
                                    <a href="{{ route('menu-makanan.edit', $menu->id) }}"
                                       class="action-btn action-edit"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- HAPUS -->
                                    <form
                                        action="{{ route('menu-makanan.destroy', $menu->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus menu ini?')"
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

                                <i class="bi bi-egg-fried fs-1 d-block mb-3"
                                   style="color:#80BDF0;"></i>

                                <h6 class="fw-bold" style="color:#397DB5;">
                                    Belum Ada Data Menu Makanan
                                </h6>

                                <p class="text-muted small">
                                    Silakan tambahkan menu makanan terlebih dahulu.
                                </p>

                                <a href="{{ route('menu-makanan.create') }}"
                                   class="btn btn-blue btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Tambah Menu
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
                Halaman {{ $menuMakanans->currentPage() }}
                dari {{ $menuMakanans->lastPage() }}
            </small>

            {{ $menuMakanans->links('pagination::bootstrap-5') }}

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="text-center small mt-4">

        <div class="gold-line mx-auto mb-3"></div>

        Sistem Informasi Manajemen Program Makan Bergizi Gratis
        <br>
        &copy; {{ date('Y') }} Dashboard MBG

    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
