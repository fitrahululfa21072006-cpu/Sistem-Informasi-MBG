
<?php

namespace App\Http\Controllers;

use App\Models\Penerima;
use App\Models\Sekolah;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola data penerima manfaat MBG.
 *
 * Menangani proses menampilkan, menambahkan, melihat,
 * mengubah, dan menghapus data penerima.
 */
class PenerimaController extends Controller
{
    /**
     * Menampilkan daftar penerima beserta statistik,
     * pencarian, filter status, dan pagination.
     */
    public function index(Request $request)
    {
        // Menghitung seluruh data penerima.
        $totalPenerima = Penerima::count();

        // Menghitung penerima dengan status aktif.
        $totalAktif = Penerima::where('status', 'Aktif')->count();

        // Menghitung penerima dengan status tidak aktif.
        $totalTidakAktif = Penerima::where('status', 'Tidak Aktif')->count();

        // Mengambil data penerima beserta relasi sekolah.
        $query = Penerima::with('sekolah');

        // Melakukan pencarian berdasarkan nama atau NISN.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_penerima', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        // Menyaring data berdasarkan status penerima.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Menampilkan data dengan pagination 10 data per halaman.
        $penerimas = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Mengirim data penerima dan statistik ke halaman index.
        return view('penerima.index', compact(
            'penerimas',
            'totalPenerima',
            'totalAktif',
            'totalTidakAktif'
        ));
    }

    /**
     * Menampilkan formulir untuk menambahkan penerima baru.
     */
    public function create()
    {
        // Mengambil daftar sekolah berdasarkan nama sekolah.
        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();

        return view('penerima.create', compact('sekolahs'));
    }

    /**
     * Menyimpan data penerima baru ke database.
     */
    public function store(Request $request)
    {
        // Memvalidasi data yang dikirim melalui formulir.
        $data = $request->validate([
            'sekolah_id' => 'required|exists:sekolahs,id',
            'nama_penerima' => 'required|string|max:255',
            'nisn' => 'nullable|string|max:255',
            'kelas' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'nullable|date',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        // Membuat data penerima baru.
        Penerima::create($data);

        // Kembali ke halaman daftar dengan pesan berhasil.
        return redirect()->route('penerima.index')
            ->with('success', 'Data penerima berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail data penerima tertentu.
     */
    public function show(Penerima $penerima)
    {
        // Memuat informasi sekolah yang berhubungan dengan penerima.
        $penerima->load('sekolah');

        return view('penerima.show', compact('penerima'));
    }

    /**
     * Menampilkan formulir untuk mengubah data penerima.
     */
    public function edit(Penerima $penerima)
    {
        // Mengambil daftar sekolah untuk pilihan pada formulir.
        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();

        return view('penerima.edit', compact('penerima', 'sekolahs'));
    }

    /**
     * Memperbarui data penerima yang sudah tersimpan.
     */
    public function update(Request $request, Penerima $penerima)
    {
        // Memvalidasi perubahan data penerima.
        $data = $request->validate([
            'sekolah_id' => 'required|exists:sekolahs,id',
            'nama_penerima' => 'required|string|max:255',
            'nisn' => 'nullable|string|max:255',
            'kelas' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'nullable|date',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        // Memperbarui data penerima di database.
        $penerima->update($data);

        // Kembali ke halaman daftar dengan pesan berhasil.
        return redirect()->route('penerima.index')
            ->with('success', 'Data penerima berhasil diperbarui.');
    }

    /**
     * Menghapus data penerima dari database.
     */
    public function destroy(Penerima $penerima)
    {
        // Menghapus data penerima yang dipilih.
        $penerima->delete();

        // Kembali ke halaman daftar dengan pesan berhasil.
        return redirect()->route('penerima.index')
            ->with('success', 'Data penerima berhasil dihapus.');
    }
}
