<?php
namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller {
    public function index() {
        $pengembalian = Pengembalian::with(['peminjaman.anggota', 'peminjaman.buku'])->latest()->paginate(10);
        return view('pengembalian.index', compact('pengembalian'));
    }
    public function create() {
        $peminjaman = Peminjaman::with(['anggota', 'buku'])->where('status', 'dipinjam')->get();
        return view('pengembalian.create', compact('peminjaman'));
    }
    public function store(Request $request) {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman,id',
            'tgl_kembali'   => 'required|date',
            'denda'         => 'nullable|integer|min:0',
            'catatan'       => 'nullable|string',
        ]);
        Pengembalian::create($request->all());
        $p = Peminjaman::find($request->peminjaman_id);
        $p->update(['status' => 'dikembalikan']);
        $p->buku->increment('stok');
        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil dicatat.');
    }
}
