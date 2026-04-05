<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('buku_digital', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buku_id')->constrained('buku')->onDelete('cascade');
            $table->string('path_file');
            $table->string('jenis_file')->default('pdf');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('buku_digital');
    }
};
