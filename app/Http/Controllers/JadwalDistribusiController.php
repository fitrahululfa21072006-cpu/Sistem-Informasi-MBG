<?php

namespace App\Http\Controllers;

use App\Models\JadwalDistribusi;
use App\Models\Sekolah;
use App\Models\MenuMakanan;
use Illuminate\Http\Request;

class JadwalDistribusiController extends Controller
{
    // MENAMPILKAN DAFTAR JADWAL DISTRIBUSI
    public function index()
    {
        $jadwals = JadwalDistribusi::with([
            'sekolah',
            'menuMakanan'
        ])->latest()->paginate(10);

        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();

        $menuMakanans = MenuMakanan::orderBy('nama_menu')->get();

        return view('jadwal-distribusi.index', compact(
            'jadwals',
            'sekolahs',
            'menuMakanans'
        ));
    }

    // FORM TAMBAH JADWAL
    public function create()
    {
        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();
        $menuMakanans = MenuMakanan::orderBy('nama_menu')->get();
        $jadwalDistribusi = null;

        return view('jadwal-distribusi.create', compact(
            'sekolahs',
            'menuMakanans',
            'jadwalDistribusi'
        ));
    }

    // SIMPAN JADWAL
    public function store(Request $request)
    {
        $data = $request->validate([
            'sekolah_id' => 'required|exists:sekolahs,id',
            'menu_makanan_id' => 'required|exists:menu_makanans,id',
            'tanggal_distribusi' => 'required|date',
            'jam_distribusi' => 'nullable',
            'jumlah_porsi' => 'required|integer|min:1',
            'status' => 'required|in:Terjadwal,Dalam Proses,Selesai',
            'keterangan' => 'nullable|string',
        ]);

        JadwalDistribusi::create($data);

        return redirect()->route('jadwal-distribusi.index')
            ->with('success', 'Jadwal distribusi berhasil ditambahkan.');
    }

    // DETAIL JADWAL
    public function show(JadwalDistribusi $jadwalDistribusi)
    {
        $jadwalDistribusi->load([
            'sekolah',
            'menuMakanan'
        ]);

        return view('jadwal-distribusi.show', compact(
            'jadwalDistribusi'
        ));
    }

    // FORM EDIT JADWAL
    public function edit(JadwalDistribusi $jadwalDistribusi)
    {
        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();
        $menuMakanans = MenuMakanan::orderBy('nama_menu')->get();

        return view('jadwal-distribusi.edit', compact(
            'sekolahs',
            'menuMakanans',
            'jadwalDistribusi'
        ));
    }

    // UPDATE JADWAL
    public function update(
        Request $request,
        JadwalDistribusi $jadwalDistribusi
    ) {
        $data = $request->validate([
            'sekolah_id' => 'required|exists:sekolahs,id',
            'menu_makanan_id' => 'required|exists:menu_makanans,id',
            'tanggal_distribusi' => 'required|date',
            'jam_distribusi' => 'nullable',
            'jumlah_porsi' => 'required|integer|min:1',
            'status' => 'required|in:Terjadwal,Dalam Proses,Selesai',
            'keterangan' => 'nullable|string',
        ]);

        $jadwalDistribusi->update($data);

        return redirect()->route('jadwal-distribusi.index')
            ->with('success', 'Jadwal distribusi berhasil diperbarui.');
    }

    // HAPUS JADWAL
    public function destroy(JadwalDistribusi $jadwalDistribusi)
    {
        $jadwalDistribusi->delete();

        return redirect()->route('jadwal-distribusi.index')
            ->with('success', 'Jadwal distribusi berhasil dihapus.');
    }
}
