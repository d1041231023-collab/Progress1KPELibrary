<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori')->onDelete('cascade');
            $table->string('judul');
            $table->string('pengarang');
            $table->string('isbn')->nullable()->unique();
            $table->string('penerbit')->nullable();
            $table->integer('tahun')->nullable();
            $table->integer('stok')->default(1);
            $table->string('sampul')->nullable();
            $table->string('lokasi_rak')->nullable();
            $table->string('seri_buku')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('buku');
    }
};
