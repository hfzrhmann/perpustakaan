<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('category_id');
            $table->string('gambar')->nullable();
            $table->char('kode_buku');
            $table->string('judul_buku');
            $table->string('slug');
            $table->integer('stok')->default(0);
            $table->year('tahun_terbit');
            $table->string('pengarang');
            $table->string('kota_penerbit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
