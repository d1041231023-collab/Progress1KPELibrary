<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tamu', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('instansi')->nullable();
            $table->string('keperluan');
            $table->integer('jumlah_tamu')->default(1);
            $table->datetime('tgl_kunjungan');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tamu');
    }
};
