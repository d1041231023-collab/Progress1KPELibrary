<?php
namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller {
    public function index() {
        $tamu = Tamu::latest()->paginate(10);
        return view('tamu.index', compact('tamu'));
    }
    public function create() {
        return view('tamu.create');
    }
    public function store(Request $request) {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'instansi'      => 'nullable|string',
            'keperluan'     => 'required|string',
            'jumlah_tamu'   => 'required|integer|min:1',
            'tgl_kunjungan' => 'required|date',
        ]);
        Tamu::create($request->all());
        return redirect()->route('tamu.index')->with('success', 'Data tamu berhasil dicatat.');
    }
    public function destroy(Tamu $tamu) {
        $tamu->delete();
        return redirect()->route('tamu.index')->with('success', 'Data tamu dihapus.');
    }
}
