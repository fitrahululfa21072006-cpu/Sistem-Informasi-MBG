
@extends('layouts.app')

@section('title', 'Dashboard Admin | MBG')
@section('page-title', 'Dashboard Admin')

@section('content')

<style>
    :root {
        --mbg-blue: #80BDF0;
        --mbg-dark: #397DB5;
        --mbg-deep: #28699F;
        --mbg-soft: #B9DCFA;
        --mbg-light: #EAF5FF;
        --mbg-border: #D5E8F8;
        --mbg-text: #315D80;
        --mbg-muted: #71869A;
    }

    .dashboard-page {
        color: var(--mbg-text);
    }

    /* BANNER */
    .dashboard-hero {
        background: linear-gradient(
            120deg,
            #28699F,
            #397DB5,
            #80BDF0
        );
        color: white;
        border-radius: 20px;
        padding: 35px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(57,125,181,.15);
    }

    .dashboard-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: -65px;
        top: -110px;
        border: 35px solid rgba(255,255,255,.13);
        border-radius: 50%;
    }

    .dashboard-hero h2,
    .dashboard-hero p {
        color: white;
    }

    .hero-badge {
        background: rgba(255,255,255,.22);
        color: white;
        padding: 7px 13px;
        font-size: 11px;
        letter-spacing: .5px;
    }

    .hero-icon {
        font-size: 64px;
        opacity: .8;
        color: white;
        position: relative;
        z-index: 1;
    }

    /* KARTU STATISTIK */
    .dashboard-stat,
    .dashboard-card {
        background: rgba(255,255,255,.98);
        border: 1px solid var(--mbg-border);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(57,125,181,.07);
        height: 100%;
        transition: .25s;
    }

    .dashboard-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(57,125,181,.15);
    }

    .dashboard-stat .card-body {
        padding: 20px;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: var(--mbg-light);
        color: var(--mbg-dark);
        font-size: 23px;
    }

    .stat-label {
        color: var(--mbg-muted);
        font-size: 13px;
    }

    .stat-value {
        color: var(--mbg-dark);
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 0;
    }

    /* JUDUL KARTU */
    .dashboard-card .card-body {
        padding: 22px;
    }

    .dashboard-title {
        color: var(--mbg-text);
        font-weight: 750;
    }

    .dashboard-line {
        width: 55px;
        height: 4px;
        background: var(--mbg-blue);
        border-radius: 5px;
    }

    /* RINGKASAN */
    .summary-box {
        background: var(--mbg-light);
        border: 1px solid var(--mbg-border);
        border-radius: 12px;
        padding: 15px;
        height: 100%;
    }

    .summary-box small {
        color: var(--mbg-muted);
    }

    .summary-number {
        color: var(--mbg-dark);
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 0;
    }

    .summary-box.completed {
        background: #DDF1FF;
        border-color: #B9DCFA;
    }

    .summary-box.completed .summary-number {
        color: #28699F;
    }

    .summary-box.process {
        background: #FFF6DF;
        border-color: #F5DFA8;
    }

    .summary-box.process .summary-number {
        color: #A87919;
    }

    .summary-box.pending {
        background: #FDEBED;
        border-color: #F6C9CF;
    }

    .summary-box.pending .summary-number {
        color: #C64D5B;
    }

    /* TOMBOL */
    .btn-mbg-blue {
        background: var(--mbg-blue);
        border: 1px solid var(--mbg-blue);
        color: white;
        border-radius: 9px;
    }

    .btn-mbg-blue:hover {
        background: var(--mbg-dark);
        border-color: var(--mbg-dark);
        color: white;
    }

    .btn-outline-mbg {
        background: white;
        color: var(--mbg-dark);
        border: 1px solid var(--mbg-blue);
        border-radius: 9px;
    }

    .btn-outline-mbg:hover {
        background: var(--mbg-light);
        border-color: var(--mbg-dark);
        color: var(--mbg-deep);
    }

    /* AKSES CEPAT */
    .quick-link {
        display: block;
        width: 100%;
        text-align: left;
        padding: 11px 13px;
        border-radius: 9px;
        text-decoration: none;
        transition: .2s;
    }

    .quick-link.primary {
        background: var(--mbg-blue);
        color: white;
        border: 1px solid var(--mbg-blue);
    }

    .quick-link.primary:hover {
        background: var(--mbg-dark);
        color: white;
    }

    .quick-link.secondary {
        background: white;
        color: var(--mbg-dark);
        border: 1px solid var(--mbg-blue);
    }

    .quick-link.secondary:hover {
        background: var(--mbg-light);
        color: var(--mbg-deep);
    }

    .chart-container {
        position: relative;
        width: 100%;
        min-height: 260px;
    }

    /* RESPONSIVE */
    @media(max-width: 576px) {
        .dashboard-hero {
            padding: 23px;
        }

        .hero-icon {
            font-size: 45px;
        }

        .dashboard-stat .card-body {
            padding: 15px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            font-size: 20px;
        }

        .stat-value {
            font-size: 21px;
        }
    }
</style>

<div class="container-fluid px-0 dashboard-page">

    {{-- BANNER SELAMAT DATANG --}}
    <div class="dashboard-hero mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <span class="badge rounded-pill hero-badge mb-3">
                    PANEL ADMINISTRATOR
                </span>

                <h2 class="fw-bold mb-2">
                    Selamat Datang,
                    {{ auth()->user()->name ?? 'Administrator' }}!
                </h2>

                <p class="mb-0 opacity-75">
                    Kelola data dan kegiatan Program Makan Bergizi Gratis melalui panel ini.
                </p>
            </div>

            <i class="bi bi-heart-pulse hero-icon"></i>

        </div>
    </div>

    {{-- STATISTIK UTAMA --}}
    <div class="mb-3">
        <h5 class="dashboard-title fw-bold">
            <i class="bi bi-grid-1x2-fill me-2"></i>
            Ringkasan Data Program
        </h5>
        <p class="text-muted small">
            Informasi jumlah data yang tercatat dalam sistem MBG.
        </p>
    </div>

    <div class="row g-3 mb-4">

        @foreach([
            ['Total Sekolah', $totalSekolah, 'bi-buildings'],
            ['Penerima Manfaat', $totalPenerima, 'bi-people'],
            ['Menu Makanan', $totalMenu, 'bi-egg-fried'],
            ['Jadwal Distribusi', $totalJadwal, 'bi-calendar-check'],
            ['Total Penyaluran', $totalPenyaluran, 'bi-truck'],
            ['Penyaluran Selesai', $penyaluranSelesai, 'bi-check-circle'],
            ['Dalam Proses', $penyaluranDalamProses, 'bi-clock'],
            ['Tertunda', $penyaluranTertunda, 'bi-exclamation-circle']
        ] as $stat)

            <div class="col-6 col-xl-3">
                <div class="card dashboard-stat border-0">
                    <div class="card-body d-flex align-items-center gap-3">

                        <div class="stat-icon">
                            <i class="bi {{ $stat[2] }}"></i>
                        </div>

                        <div>
                            <small class="stat-label">
                                {{ $stat[0] }}
                            </small>

                            <h3 class="stat-value">
                                {{ number_format($stat[1]) }}
                            </h3>
                        </div>

                    </div>
                </div>
            </div>

        @endforeach

    </div>

    {{-- RINGKASAN DAN AKSES CEPAT --}}
    <div class="row g-3 mb-4">

        {{-- RINGKASAN PENYALURAN --}}
        <div class="col-lg-7">
            <div class="card dashboard-card border-0">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                        <div>
                            <div class="dashboard-line mb-2"></div>
                            <h5 class="dashboard-title mb-0">
                                Ringkasan Penyaluran
                            </h5>
                        </div>

                        <a href="{{ route('laporan.index') }}"
                           class="btn btn-sm btn-outline-mbg">
                            <i class="bi bi-file-earmark-bar-graph me-1"></i>
                            Lihat Laporan
                        </a>

                    </div>

                    <div class="row g-3">

                        <div class="col-6">
                            <div class="summary-box">
                                <small>Total porsi tersalurkan</small>
                                <h3 class="summary-number">
                                    {{ number_format($totalPorsi) }}
                                </h3>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="summary-box completed">
                                <small>Penyaluran selesai</small>
                                <h3 class="summary-number">
                                    {{ number_format($penyaluranSelesai) }}
                                </h3>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="summary-box process">
                                <small>Dalam proses</small>
                                <h3 class="summary-number">
                                    {{ number_format($penyaluranDalamProses) }}
                                </h3>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="summary-box pending">
                                <small>Tertunda</small>
                                <h3 class="summary-number">
                                    {{ number_format($penyaluranTertunda) }}
                                </h3>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- AKSES CEPAT --}}
        <div class="col-lg-5">
            <div class="card dashboard-card border-0">
                <div class="card-body">

                    <div class="dashboard-line mb-2"></div>

                    <h5 class="dashboard-title mb-3">
                        Akses Cepat
                    </h5>

                    <div class="d-grid gap-2">

                        <a class="quick-link primary"
                           href="{{ route('sekolah.index') }}">
                            <i class="bi bi-buildings me-2"></i>
                            Kelola Data Sekolah
                        </a>

                        <a class="quick-link secondary"
                           href="{{ route('penerima.index') }}">
                            <i class="bi bi-people me-2"></i>
                            Kelola Penerima MBG
                        </a>

                        <a class="quick-link secondary"
                           href="{{ route('menu-makanan.index') }}">
                            <i class="bi bi-egg-fried me-2"></i>
                            Kelola Menu Makanan
                        </a>

                        <a class="quick-link secondary"
                           href="{{ route('jadwal-distribusi.index') }}">
                            <i class="bi bi-calendar-check me-2"></i>
                            Jadwal Distribusi
                        </a>

                        <a class="quick-link secondary"
                           href="{{ route('penyaluran.index') }}">
                            <i class="bi bi-truck me-2"></i>
                            Data Penyaluran
                        </a>

                        <a class="quick-link secondary"
                           href="{{ route('dokumentasi.index') }}">
                            <i class="bi bi-images me-2"></i>
                            Galeri Dokumentasi
                        </a>

                        <a class="quick-link secondary"
                           href="{{ route('system-management.index') }}">
                            <i class="bi bi-sliders me-2"></i>
                            Manajemen Sistem
                        </a>

                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- GRAFIK STATISTIK --}}
    <div class="row g-3 mb-4">

        {{-- GRAFIK DATA PROGRAM --}}
        <div class="col-lg-7">
            <div class="card dashboard-card border-0">
                <div class="card-body">

                    <div class="dashboard-line mb-2"></div>

                    <h5 class="dashboard-title">
                        Statistik Data Program
                    </h5>

                    <p class="text-muted small">
                        Perbandingan jumlah data yang tercatat dalam sistem.
                    </p>

                    <div class="chart-container">
                        <canvas id="statistikProgram"></canvas>
                    </div>

                </div>
            </div>
        </div>

        {{-- GRAFIK STATUS PENYALURAN --}}
        <div class="col-lg-5">
            <div class="card dashboard-card border-0">
                <div class="card-body">

                    <div class="dashboard-line mb-2"></div>

                    <h5 class="dashboard-title">
                        Status Penyaluran MBG
                    </h5>

                    <p class="text-muted small">
                        Perbandingan status kegiatan penyaluran.
                    </p>

                    <div class="chart-container">
                        <canvas id="grafikStatus"></canvas>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // GRAFIK STATISTIK PROGRAM
    const statistikCanvas = document.getElementById('statistikProgram');

    if (statistikCanvas && typeof Chart !== 'undefined') {

        new Chart(statistikCanvas, {
            type: 'bar',

            data: {
                labels: [
                    'Sekolah',
                    'Penerima',
                    'Menu Makanan',
                    'Jadwal Distribusi',
                    'Penyaluran'
                ],

                datasets: [{
                    label: 'Jumlah Data',

                    data: [
                        {{ $totalSekolah }},
                        {{ $totalPenerima }},
                        {{ $totalMenu }},
                        {{ $totalJadwal }},
                        {{ $totalPenyaluran }}
                    ],

                    backgroundColor: [
                        '#80BDF0',
                        '#397DB5',
                        '#B9DCFA',
                        '#28699F',
                        '#9ACFF0'
                    ],

                    borderRadius: 8,
                    borderSkipped: false
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

    }

    // GRAFIK STATUS PENYALURAN
    const statusCanvas = document.getElementById('grafikStatus');

    if (statusCanvas && typeof Chart !== 'undefined') {

        new Chart(statusCanvas, {
            type: 'doughnut',

            data: {
                labels: [
                    'Selesai',
                    'Dalam Proses',
                    'Tertunda'
                ],

                datasets: [{
                    data: [
                        {{ $penyaluranSelesai }},
                        {{ $penyaluranDalamProses }},
                        {{ $penyaluranTertunda }}
                    ],

                    backgroundColor: [
                        '#397DB5',
                        '#E6B957',
                        '#E47783'
                    ],

                    borderColor: '#FFFFFF',
                    borderWidth: 3,
                    hoverOffset: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

    }

});
</script>

@endsection
