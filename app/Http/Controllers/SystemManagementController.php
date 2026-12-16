
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Controller untuk mengelola halaman Manajemen Sistem MBG.
 *
 * Menampilkan daftar modul aplikasi, menyediakan pencarian,
 * filter kategori, dan informasi statistik modul.
 */
class SystemManagementController extends Controller
{
    /**
     * Menampilkan halaman manajemen sistem.
     *
     * @param Request $request Data pencarian dan filter dari pengguna.
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Daftar modul yang tersedia dalam sistem informasi MBG.
        $modules = [
            ['nama' => 'Data Sekolah', 'deskripsi' => 'Mengelola informasi sekolah penerima MBG.', 'kategori' => 'Data Master', 'icon' => 'bi-building', 'url' => 'sekolah.index'],
            ['nama' => 'Data Penerima', 'deskripsi' => 'Mengelola data siswa penerima manfaat MBG.', 'kategori' => 'Data Master', 'icon' => 'bi-people', 'url' => 'penerima.index'],
            ['nama' => 'Menu Makanan', 'deskripsi' => 'Mengelola daftar menu makanan bergizi.', 'kategori' => 'Operasional', 'icon' => 'bi-egg-fried', 'url' => 'menu-makanan.index'],
            ['nama' => 'Jadwal Distribusi', 'deskripsi' => 'Mengatur jadwal distribusi makanan.', 'kategori' => 'Operasional', 'icon' => 'bi-calendar-check', 'url' => 'jadwal-distribusi.index'],
            ['nama' => 'Penyaluran', 'deskripsi' => 'Memantau proses penyaluran MBG.', 'kategori' => 'Operasional', 'icon' => 'bi-truck', 'url' => 'penyaluran.index'],
            ['nama' => 'Laporan', 'deskripsi' => 'Melihat dan mencetak laporan MBG.', 'kategori' => 'Laporan', 'icon' => 'bi-file-earmark-bar-graph', 'url' => 'laporan.index'],
        ];

        // Mengambil kata kunci pencarian dari parameter URL.
        $search = trim((string) $request->query('search', ''));

        // Mengambil kategori yang dipilih pengguna.
        $kategori = $request->query('kategori', '');

        // Menyaring daftar modul berdasarkan nama dan kategori.
        $filteredModules = collect($modules)->filter(function ($module) use ($search, $kategori) {
            $matchSearch = $search === '' || str_contains(strtolower($module['nama']), strtolower($search));
            $matchKategori = $kategori === '' || $module['kategori'] === $kategori;

            return $matchSearch && $matchKategori;
        });

        // Menghitung seluruh jumlah modul yang tersedia.
        $totalModul = count($modules);

        // Menghitung jumlah modul aktif.
        $totalAktif = count($modules);

        // Menghitung jumlah kategori modul yang berbeda.
        $totalKategori = collect($modules)->pluck('kategori')->unique()->count();

        // Mengirim data modul dan statistik ke halaman manajemen sistem.
        return view('system-management.index', compact(
            'filteredModules', 'totalModul', 'totalAktif', 'totalKategori'
        ));
    }
}
