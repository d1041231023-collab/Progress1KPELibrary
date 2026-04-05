<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BukuDigital extends Model {
    protected $table = 'buku_digital';
    protected $fillable = ['buku_id', 'path_file', 'jenis_file'];

    public function buku() {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}
