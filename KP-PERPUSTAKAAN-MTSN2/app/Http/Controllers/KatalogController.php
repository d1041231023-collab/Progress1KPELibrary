<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller {
    public function index(Request $request) {
        $query = Buku::with('kategori');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('judul', 'like', "%$s%")
                  ->orWhere('pengarang', 'like', "%$s%");
            });
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }
        $buku     = $query->paginate(12)->withQueryString();
        $kategori = Kategori::all();
        return view('katalog', compact('buku', 'kategori'));
    }
}
