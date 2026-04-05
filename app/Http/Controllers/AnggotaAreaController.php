<?php
namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnggotaAreaController extends Controller {

    private function getAnggota() {
        return Anggota::where('user_id', Auth::id())->first();
    }

    public function home() {
        $anggota         = $this->getAnggota();
        $peminjamanAktif = 0;
        $totalPinjam     = 0;
        $riwayat         = collect();

        if ($anggota) {
            $peminjamanAktif = Peminjaman::where('anggota_id', $anggota->id)
                ->where('status', 'dipinjam')->count();
            $totalPinjam     = Peminjaman::where('anggota_id', $anggota->id)->count();
            $riwayat         = Peminjaman::with('buku')
                ->where('anggota_id', $anggota->id)
                ->latest()->take(4)->get();
        }

        return view('anggota-area.home', compact('anggota', 'peminjamanAktif', 'totalPinjam', 'riwayat'));
    }

    public function riwayat() {
        $anggota    = $this->getAnggota();
        $peminjaman = collect();

        if ($anggota) {
            $peminjaman = Peminjaman::with(['buku', 'pengembalian'])
                ->where('anggota_id', $anggota->id)
                ->latest()->paginate(10);
        }

        return view('anggota-area.riwayat', compact('anggota', 'peminjaman'));
    }

    public function profil() {
        $anggota = $this->getAnggota();
        return view('anggota-area.profil', compact('anggota'));
    }
}
