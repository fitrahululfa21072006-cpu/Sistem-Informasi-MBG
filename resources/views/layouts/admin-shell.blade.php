
<div class="mbg-sidebar-backdrop" id="mbgSidebarBackdrop" onclick="mbgToggleSidebar(false)"></div>

<aside class="mbg-sidebar" id="mbgSidebar">

    <!-- LOGO DAN IDENTITAS MBG -->
    <a class="mbg-brand" href="{{ route('admin.dashboard') }}">
        <span class="mbg-brand-icon">
            <img src="{{ asset('images/logo-bgn..jpg') }}"
                 alt="Logo Badan Gizi Nasional"
                 style="width:48px;height:48px;object-fit:contain;background:#fff;border-radius:50%;padding:2px;">
        </span>
        <span>
            <strong>MBG ADMIN</strong>
            <small>SISTEM INFORMASI MBG</small>
        </span>
    </a>

    <div class="mbg-side-label">MENU UTAMA</div>

    <!-- MENU SIDEBAR -->
    <nav class="mbg-side-nav">

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('sekolah.index') }}"
           class="{{ request()->routeIs('sekolah.*') ? 'active' : '' }}">
            <i class="bi bi-buildings-fill"></i>
            <span>Data Sekolah</span>
        </a>

        <a href="{{ route('penerima.index') }}"
           class="{{ request()->routeIs('penerima.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Data Penerima</span>
        </a>

        <a href="{{ route('menu-makanan.index') }}"
           class="{{ request()->routeIs('menu-makanan.*') ? 'active' : '' }}">
            <i class="bi bi-egg-fried"></i>
            <span>Menu Makanan</span>
        </a>

        <a href="{{ route('jadwal-distribusi.index') }}"
           class="{{ request()->routeIs('jadwal-distribusi.*') ? 'active' : '' }}">
            <i class="bi bi-calendar2-week-fill"></i>
            <span>Jadwal Distribusi</span>
        </a>

        <a href="{{ route('penyaluran.index') }}"
           class="{{ request()->routeIs('penyaluran.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i>
            <span>Penyaluran MBG</span>
        </a>

        <a href="{{ route('laporan.index') }}"
           class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph-fill"></i>
            <span>Laporan</span>
        </a>

        <a href="{{ route('dokumentasi.index') }}"
           class="{{ request()->routeIs('dokumentasi.*') ? 'active' : '' }}">
            <i class="bi bi-images"></i>
            <span>Galeri Dokumentasi</span>
        </a>

        <a href="{{ route('system-management.index') }}"
           class="{{ request()->routeIs('system-management.*') ? 'active' : '' }}">
            <i class="bi bi-sliders"></i>
            <span>Manajemen Sistem</span>
        </a>

    </nav>

    <!-- BAGIAN BAWAH SIDEBAR -->
    <div class="mbg-sidebar-bottom">

        <a href="{{ route('dashboard') }}" target="_blank">
            <i class="bi bi-globe2"></i>
            <span>Lihat Website Publik</span>
            <i class="bi bi-box-arrow-up-right ms-auto"></i>
        </a>

        @auth
        <div class="mbg-user-mini">
            <span class="mbg-avatar">
                <img src="{{ asset('images/logo-bgn..jpg') }}"
                     alt="Logo MBG"
                     style="width:100%;height:100%;object-fit:contain;border-radius:50%;background:white;padding:2px;">
            </span>

            <span class="flex-grow-1">
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ auth()->user()->role }}</small>
            </span>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="mbg-logout" type="submit">
                <i class="bi bi-box-arrow-right"></i>
                Keluar
            </button>
        </form>
        @else
        <a href="{{ route('login') }}">
            <i class="bi bi-box-arrow-in-right"></i>
            <span>Login Admin</span>
        </a>
        @endauth

    </div>
</aside>

<!-- HEADER ADMIN -->
<header class="mbg-topbar">
    <button class="mbg-menu-toggle"
            type="button"
            onclick="mbgToggleSidebar()"
            aria-label="Buka menu">
        <i class="bi bi-list"></i>
    </button>

    <div>
        <strong>@yield('page-title', 'Pusat Manajemen MBG')</strong>
        <small>Panel Administrasi Makan Bergizi Gratis</small>
    </div>

    <div class="mbg-topbar-right">
        <span class="mbg-status-dot"></span>
        <span>Administrator</span>
    </div>
</header>

<!-- SCRIPT SIDEBAR -->
<script>
function mbgToggleSidebar(force) {
    const sidebar = document.getElementById('mbgSidebar');
    const backdrop = document.getElementById('mbgSidebarBackdrop');

    if (!sidebar || !backdrop) return;

    const open = typeof force === 'boolean'
        ? force
        : !sidebar.classList.contains('is-open');

    sidebar.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-visible', open);
}
</script>

<!-- TEMA BIRU MUDA MBG -->
<style>
:root {
    --mbg-primary: #80BDF0;
    --mbg-primary-dark: #397DB5;
    --mbg-primary-light: #B9DCFA;
    --mbg-background: #EAF5FF;
    --mbg-white: #FFFFFF;
    --mbg-border: #D5E8F8;
    --mbg-text: #315D80;
}

/* DASAR WEBSITE */
body {
    background: var(--mbg-background);
}

/* SIDEBAR */
.mbg-sidebar {
    background: var(--mbg-primary) !important;
    color: var(--mbg-white) !important;
}

.mbg-brand,
.mbg-brand strong,
.mbg-brand small,
.mbg-side-label,
.mbg-side-nav a,
.mbg-sidebar-bottom,
.mbg-sidebar-bottom a,
.mbg-user-mini,
.mbg-user-mini strong,
.mbg-user-mini small {
    color: var(--mbg-white) !important;
}

/* MENU SIDEBAR */
.mbg-side-nav a {
    border-radius: 10px;
    transition: all .2s ease;
}

.mbg-side-nav a:hover {
    background: var(--mbg-primary-light) !important;
    color: var(--mbg-primary-dark) !important;
}

.mbg-side-nav a.active {
    background: var(--mbg-white) !important;
    color: var(--mbg-primary-dark) !important;
}

/* BAGIAN BAWAH SIDEBAR */
.mbg-sidebar-bottom > a:hover {
    background: var(--mbg-primary-light) !important;
    color: var(--mbg-primary-dark) !important;
}

/* PROFIL ADMIN */
.mbg-avatar {
    background: white !important;
}

/* TOMBOL LOGOUT */
.mbg-logout {
    width: 100%;
    background: var(--mbg-primary-dark) !important;
    color: white !important;
    border: 1px solid white !important;
    border-radius: 9px;
    padding: 10px 14px;
    transition: .2s;
}

.mbg-logout:hover {
    background: white !important;
    color: var(--mbg-primary-dark) !important;
}

/* HEADER */
.mbg-topbar {
    background: white !important;
    color: var(--mbg-primary-dark) !important;
    border-bottom: 1px solid var(--mbg-border) !important;
}

.mbg-topbar strong,
.mbg-topbar small,
.mbg-topbar-right {
    color: var(--mbg-primary-dark) !important;
}

.mbg-status-dot {
    background: #80BDF0 !important;
}

.mbg-menu-toggle {
    color: var(--mbg-primary-dark) !important;
}

/* KONTEN */
.mbg-admin-content {
    background: var(--mbg-background);
}

/* TOMBOL BOOTSTRAP */
.btn-success,
.btn-primary {
    background-color: var(--mbg-primary) !important;
    border-color: var(--mbg-primary) !important;
    color: white !important;
}

.btn-success:hover,
.btn-primary:hover {
    background-color: var(--mbg-primary-dark) !important;
    border-color: var(--mbg-primary-dark) !important;
}

/* TEKS DAN LATAR BOOTSTRAP */
.text-success,
.text-primary {
    color: var(--mbg-primary-dark) !important;
}

.bg-success,
.bg-primary {
    background-color: var(--mbg-primary) !important;
    color: white !important;
}

/* BADGE */
.badge.bg-success,
.badge.bg-primary {
    background: var(--mbg-primary) !important;
    color: white !important;
}

/* ALERT */
.alert-success {
    background: var(--mbg-background) !important;
    color: var(--mbg-primary-dark) !important;
    border-color: var(--mbg-border) !important;
}

/* TABEL */
.table thead th {
    background: var(--mbg-background) !important;
    color: var(--mbg-primary-dark) !important;
    border-color: var(--mbg-border) !important;
}

.table {
    border-color: var(--mbg-border);
}

/* KARTU */
.card {
    border-color: var(--mbg-border);
}

/* INPUT FORM */
.form-control:focus,
.form-select:focus {
    border-color: var(--mbg-primary) !important;
    box-shadow: 0 0 0 .2rem rgba(128, 189, 240, .25) !important;
}

/* CHECKBOX */
.form-check-input:checked {
    background-color: var(--mbg-primary-dark) !important;
    border-color: var(--mbg-primary-dark) !important;
}

/* PAGINATION */
.page-item.active .page-link {
    background: var(--mbg-primary) !important;
    border-color: var(--mbg-primary) !important;
    color: white !important;
}

.page-link {
    color: var(--mbg-primary-dark) !important;
}

/* LINK */
a {
    text-decoration: none;
}

/* BACKDROP SIDEBAR MOBILE */
.mbg-sidebar-backdrop.is-visible {
    background: rgba(30, 70, 110, .4) !important;
}

/* TAMPILAN MOBILE */
@media (max-width: 768px) {
    .mbg-topbar {
        width: 100%;
    }

    .mbg-topbar-right {
        font-size: 12px;
    }
}
</style>
