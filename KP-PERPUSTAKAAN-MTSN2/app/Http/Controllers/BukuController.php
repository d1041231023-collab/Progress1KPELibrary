<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller {
    public function index() {
        $buku = Buku::with('kategori')->latest()->paginate(10);
        return view('buku.index', compact('buku'));
    }
    public function create() {
        $kategori = Kategori::all();
        return view('buku.create', compact('kategori'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'judul'       => 'required|string|max:255',
            'pengarang'   => 'required|string|max:255',
            'isbn'        => 'nullable|string|unique:buku,isbn',
            'penerbit'    => 'nullable|string',
            'tahun'       => 'nullable|integer|min:1900|max:'.date('Y'),
            'stok'        => 'required|integer|min:0',
            'sampul'      => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('sampul')) {
            $data['sampul'] = $request->file('sampul')->store('sampul', 'public');
        }
        Buku::create($data);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }
    public function edit(Buku $buku) {
        $kategori = Kategori::all();
        return view('buku.edit', compact('buku', 'kategori'));
    }
    public function update(Request $request, Buku $buku) {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'judul'       => 'required|string|max:255',
            'pengarang'   => 'required|string|max:255',
            'isbn'        => 'nullable|string|unique:buku,isbn,'.$buku->id,
            'penerbit'    => 'nullable|string',
            'tahun'       => 'nullable|integer|min:1900|max:'.date('Y'),
            'stok'        => 'required|integer|min:0',
            'sampul'      => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('sampul')) {
            $data['sampul'] = $request->file('sampul')->store('sampul', 'public');
        }
        $buku->update($data);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }
    public function destroy(Buku $buku) {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}
