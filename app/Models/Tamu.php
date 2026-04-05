<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model {
    protected $table = 'tamu';
    protected $fillable = ['nama', 'instansi', 'keperluan', 'jumlah_tamu', 'tgl_kunjungan'];
    protected $casts = ['tgl_kunjungan' => 'datetime'];
}
