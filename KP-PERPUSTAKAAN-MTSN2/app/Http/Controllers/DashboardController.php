<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Tamu;

class DashboardController extends Controller {
    public function index() {
        $totalBuku      = Buku::count();
        $totalAnggota   = Anggota::where('status', 'aktif')->count();
        $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();
        $tamuHariIni    = Tamu::whereDate('tgl_kunjungan', today())->sum('jumlah_tamu');
        $peminjamanTerbaru = Peminjaman::with(['anggota', 'buku'])->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalBuku', 'totalAnggota', 'peminjamanAktif', 'tamuHariIni', 'peminjamanTerbaru'
        ));
    }
}
