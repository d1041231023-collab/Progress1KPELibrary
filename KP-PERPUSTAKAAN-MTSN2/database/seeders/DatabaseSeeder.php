<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Buku;
use App\Models\Anggota;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Admin user
        User::create([
            'name'     => 'Admin Perpustakaan',
            'email'    => 'admin@mtsn2ptk.sch.id',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // User anggota sample
        $userAnggota = User::create([
            'name'     => 'Ahmad Fauzan',
            'email'    => 'ahmad@mtsn2ptk.sch.id',
            'password' => Hash::make('anggota123'),
            'role'     => 'anggota',
        ]);

        // Kategori
        $kategori = [
            ['nama' => 'Fiksi',       'deskripsi' => 'Buku cerita fiksi dan novel'],
            ['nama' => 'Sains',       'deskripsi' => 'Buku ilmu pengetahuan alam'],
            ['nama' => 'Sejarah',     'deskripsi' => 'Buku sejarah dan sosial budaya'],
            ['nama' => 'Agama Islam', 'deskripsi' => 'Buku pelajaran dan referensi agama Islam'],
            ['nama' => 'Matematika',  'deskripsi' => 'Buku pelajaran matematika'],
            ['nama' => 'Bahasa',      'deskripsi' => 'Buku bahasa Indonesia dan Inggris'],
        ];
        foreach ($kategori as $k) Kategori::create($k);

        // Sample buku
        $buku = [
            ['kategori_id'=>1,'judul'=>'Laskar Pelangi',      'pengarang'=>'Andrea Hirata',      'penerbit'=>'Bentang Pustaka', 'tahun'=>2005,'stok'=>3,'lokasi_rak'=>'A-01','seri_buku'=>'LP-001'],
            ['kategori_id'=>1,'judul'=>'Bumi Manusia',        'pengarang'=>'Pramoedya Ananta',   'penerbit'=>'Lentera Dipantara','tahun'=>1980,'stok'=>2,'lokasi_rak'=>'A-02','seri_buku'=>'BM-001'],
            ['kategori_id'=>2,'judul'=>'Fisika SMP Kelas VII','pengarang'=>'Marthen Kanginan',   'penerbit'=>'Erlangga',         'tahun'=>2020,'stok'=>5,'lokasi_rak'=>'B-01','seri_buku'=>'FS-001'],
            ['kategori_id'=>3,'judul'=>'Sejarah Indonesia',   'pengarang'=>'Sartono Kartodirdjo','penerbit'=>'Gramedia',         'tahun'=>2014,'stok'=>4,'lokasi_rak'=>'C-01','seri_buku'=>'SI-001'],
            ['kategori_id'=>4,'judul'=>'Fiqih Ibadah',        'pengarang'=>'Wahbah Az-Zuhaili',  'penerbit'=>'Gema Insani',      'tahun'=>2018,'stok'=>3,'lokasi_rak'=>'D-01','seri_buku'=>'FI-001'],
            ['kategori_id'=>5,'judul'=>'Matematika SMP VII',  'pengarang'=>'M. Cholik Adinawan', 'penerbit'=>'Erlangga',         'tahun'=>2021,'stok'=>6,'lokasi_rak'=>'E-01','seri_buku'=>'MT-001'],
        ];
        foreach ($buku as $b) Buku::create($b);

        // Anggota terhubung ke user
        Anggota::create([
            'user_id'  => $userAnggota->id,
            'nis_nip'  => '12345678',
            'nama'     => 'Ahmad Fauzan',
            'jenis'    => 'siswa',
            'kelas'    => 'VII A',
            'telepon'  => '081234567890',
            'status'   => 'aktif',
        ]);
        Anggota::create(['nis_nip'=>'12345679','nama'=>'Siti Rahmawati','jenis'=>'siswa','kelas'=>'VIII B','telepon'=>'081234567891','status'=>'aktif']);
        Anggota::create(['nis_nip'=>'198801001','nama'=>'Budi Santoso',  'jenis'=>'guru', 'kelas'=>null,    'telepon'=>'081234567892','status'=>'aktif']);
    }
}
