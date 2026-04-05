<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model {
    protected $table = 'buku';
    protected $fillable = ['kategori_id', 'judul', 'pengarang', 'isbn', 'penerbit', 'tahun', 'stok', 'sampul'];

    public function kategori() {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
    public function bukuDigital() {
        return $this->hasOne(BukuDigital::class, 'buku_id');
    }
    public function peminjaman() {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }
}
