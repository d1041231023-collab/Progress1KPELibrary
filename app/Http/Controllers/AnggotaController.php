<?php
namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller {
    public function index() {
        $anggota = Anggota::latest()->paginate(10);
        return view('anggota.index', compact('anggota'));
    }
    public function create() {
        return view('anggota.create');
    }
    public function store(Request $request) {
        $request->validate([
            'nis_nip'  => 'required|string|unique:anggota,nis_nip',
            'nama'     => 'required|string|max:255',
            'jenis'    => 'required|in:siswa,guru',
            'kelas'    => 'nullable|string',
            'telepon'  => 'nullable|string',
            'status'   => 'required|in:aktif,nonaktif',
        ]);
        Anggota::create($request->all());
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }
    public function edit(Anggota $anggota) {
        return view('anggota.edit', compact('anggota'));
    }
    public function update(Request $request, Anggota $anggota) {
        $request->validate([
            'nis_nip'  => 'required|string|unique:anggota,nis_nip,'.$anggota->id,
            'nama'     => 'required|string|max:255',
            'jenis'    => 'required|in:siswa,guru',
            'kelas'    => 'nullable|string',
            'telepon'  => 'nullable|string',
            'status'   => 'required|in:aktif,nonaktif',
        ]);
        $anggota->update($request->all());
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diperbarui.');
    }
    public function destroy(Anggota $anggota) {
        $anggota->delete();
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
