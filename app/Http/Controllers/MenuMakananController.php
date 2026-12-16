
<?php

namespace App\Http\Controllers;

use App\Models\MenuMakanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Controller untuk mengelola data menu makanan dalam sistem MBG.
 *
 * Menangani proses menampilkan, menambahkan, melihat,
 * mengubah, dan menghapus data menu makanan.
 */
class MenuMakananController extends Controller
{
    /**
     * Menampilkan daftar menu makanan dengan pagination.
     */
    public function index()
    {
        // Mengambil data menu makanan terbaru, 10 data per halaman.
        $menuMakanans = MenuMakanan::latest()->paginate(10);

        return view('menu-makanan.index', compact('menuMakanans'));
    }

    /**
     * Menampilkan formulir untuk menambahkan menu makanan baru.
     */
    public function create()
    {
        return view('menu-makanan.create');
    }

    /**
     * Menyimpan data menu makanan baru ke database.
     */
    public function store(Request $request)
    {
        // Memvalidasi data menu makanan yang dikirim.
        $data = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'komposisi' => 'nullable|string',
            'kalori' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'tanggal_menu' => 'nullable|date',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        // Menyimpan gambar ke penyimpanan publik jika tersedia.
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('menu-makanan', 'public');
        }

        // Membuat data menu makanan baru.
        MenuMakanan::create($data);

        // Kembali ke halaman daftar dengan pesan berhasil.
        return redirect()->route('menu-makanan.index')
            ->with('success', 'Menu makanan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail menu makanan yang dipilih.
     */
    public function show(MenuMakanan $menuMakanan)
    {
        return view('menu-makanan.show', compact('menuMakanan'));
    }

    /**
     * Menampilkan formulir untuk mengubah data menu makanan.
     */
    public function edit(MenuMakanan $menuMakanan)
    {
        return view('menu-makanan.edit', compact('menuMakanan'));
    }

    /**
     * Memperbarui data menu makanan yang sudah tersimpan.
     */
    public function update(Request $request, MenuMakanan $menuMakanan)
    {
        // Memvalidasi perubahan data menu makanan.
        $data = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'komposisi' => 'nullable|string',
            'kalori' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'tanggal_menu' => 'nullable|date',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        // Mengganti gambar lama jika pengguna mengunggah gambar baru.
        if ($request->hasFile('gambar')) {
            if ($menuMakanan->gambar) {
                Storage::disk('public')->delete($menuMakanan->gambar);
            }

            // Menyimpan gambar baru ke penyimpanan publik.
            $data['gambar'] = $request->file('gambar')->store('menu-makanan', 'public');
        }

        // Memperbarui data menu makanan di database.
        $menuMakanan->update($data);

        // Kembali ke halaman daftar dengan pesan berhasil.
        return redirect()->route('menu-makanan.index')
            ->with('success', 'Menu makanan berhasil diperbarui.');
    }

    /**
     * Menghapus data menu makanan beserta gambar yang tersimpan.
     */
    public function destroy(MenuMakanan $menuMakanan)
    {
        // Menghapus file gambar dari penyimpanan publik jika tersedia.
        if ($menuMakanan->gambar) {
            Storage::disk('public')->delete($menuMakanan->gambar);
        }

        // Menghapus data menu makanan dari database.
        $menuMakanan->delete();

        // Kembali ke halaman daftar dengan pesan berhasil.
        return redirect()->route('menu-makanan.index')
            ->with('success', 'Menu makanan berhasil dihapus.');
    }
}
