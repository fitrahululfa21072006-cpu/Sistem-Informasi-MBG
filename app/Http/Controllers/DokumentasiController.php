
<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Controller untuk mengelola dokumentasi kegiatan Program MBG.
 *
 * Menangani penampilan, penyimpanan, pembaruan,
 * dan penghapusan dokumentasi berupa gambar maupun video.
 */
class DokumentasiController extends Controller
{
    /**
     * Menampilkan daftar dokumentasi dengan pencarian,
     * filter kategori, dan pagination.
     */
    public function index(Request $request)
    {
        // Mengambil dokumentasi beserta data sekolah terbaru.
        $query = Dokumentasi::with('sekolah')->latest();

        // Mencari dokumentasi berdasarkan judul.
        if ($request->filled('cari')) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        // Menyaring dokumentasi berdasarkan kategori.
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Menampilkan 12 dokumentasi pada setiap halaman.
        $dokumentasis = $query->paginate(12)->withQueryString();

        // Mengambil daftar sekolah untuk kebutuhan formulir.
        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();

        // Mengirim data dokumentasi dan sekolah ke halaman index.
        return view('dokumentasi.index', compact(
            'dokumentasis',
            'sekolahs'
        ));
    }

    /**
     * Menyimpan beberapa file dokumentasi sekaligus.
     *
     * File yang diterima berupa gambar atau video.
     */
    public function store(Request $request)
    {
        // Memvalidasi informasi dokumentasi dan file yang diunggah.
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'sekolah_id' => 'nullable|exists:sekolahs,id',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'media' => 'required|array|min:1|max:10',
            'media.*' => 'required|file|mimes:jpg,jpeg,png,webp,mp4|max:51200',
            'keterangan' => 'nullable|string',
        ]);

        // Menghapus data media dari array sebelum penyimpanan database.
        unset($validated['media']);

        // Mengambil seluruh file yang diunggah.
        $files = $request->file('media');

        // Menyimpan setiap file ke folder dokumentasi.
        foreach ($files as $file) {
            $path = $file->store('dokumentasi', 'public');

            // Membuat data dokumentasi untuk setiap file.
            Dokumentasi::create(array_merge($validated, [
                'gambar' => $path,
            ]));
        }

        // Kembali ke halaman dokumentasi dengan pesan berhasil.
        return redirect()->route('dokumentasi.index')
            ->with('success', count($files) . ' file dokumentasi berhasil ditambahkan.');
    }

    /**
     * Memperbarui informasi dan file dokumentasi.
     */
    public function update(Request $request, Dokumentasi $dokumentasi)
    {
        // Memvalidasi data dokumentasi yang akan diperbarui.
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'sekolah_id' => 'nullable|exists:sekolahs,id',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'gambar' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4|max:51200',
            'keterangan' => 'nullable|string',
        ]);

        // Mengganti file lama jika terdapat unggahan file baru.
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($dokumentasi->gambar);

            // Menyimpan file baru ke folder dokumentasi.
            $validated['gambar'] = $request->file('gambar')
                ->store('dokumentasi', 'public');
        }

        // Memperbarui data dokumentasi di database.
        $dokumentasi->update($validated);

        // Kembali ke halaman dokumentasi dengan pesan berhasil.
        return redirect()->route('dokumentasi.index')
            ->with('success', 'Dokumentasi berhasil diperbarui.');
    }

    /**
     * Menghapus data dokumentasi beserta file yang tersimpan.
     */
    public function destroy(Dokumentasi $dokumentasi)
    {
        // Menghapus file dari penyimpanan publik.
        Storage::disk('public')->delete($dokumentasi->gambar);

        // Menghapus data dokumentasi dari database.
        $dokumentasi->delete();

        // Kembali ke halaman dokumentasi dengan pesan berhasil.
        return redirect()->route('dokumentasi.index')
            ->with('success', 'Dokumentasi berhasil dihapus.');
    }
}
