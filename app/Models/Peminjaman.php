<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model {
    protected $table = 'peminjaman';
    protected $fillable = ['anggota_id', 'buku_id', 'tgl_pinjam', 'tgl_kembali', 'status'];
    protected $casts = ['tgl_pinjam' => 'date', 'tgl_kembali' => 'date'];

    public function anggota() {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }
    public function buku() {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
    public function pengembalian() {
        return $this->hasOne(Pengembalian::class, 'peminjaman_id');
    }
}
