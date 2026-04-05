<?php
namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller {
    public function index() {
        $peminjaman = Peminjaman::with(['anggota', 'buku'])->latest()->paginate(10);
        return view('peminjaman.index', compact('peminjaman'));
    }
    public function create() {
        $anggota = Anggota::where('status', 'aktif')->get();
        $buku    = Buku::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('anggota', 'buku'));
    }
    public function store(Request $request) {
        $request->validate([
            'anggota_id'  => 'required|exists:anggota,id',
            'buku_id'     => 'required|exists:buku,id',
            'tgl_pinjam'  => 'required|date',
            'tgl_kembali' => 'required|date|after:tgl_pinjam',
        ]);
        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok < 1) {
            return back()->withErrors(['buku_id' => 'Stok buku habis.']);
        }
        Peminjaman::create($request->all());
        $buku->decrement('stok');
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat.');
    }
    public function destroy(Peminjaman $peminjaman) {
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman dihapus.');
    }
}
