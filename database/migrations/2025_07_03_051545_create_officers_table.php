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
        Schema::create('officers', function (Blueprint $table) {
            $table->string('id', 15)->primary();
            $table->string('gambar')->nullable();
            $table->string('nama');
            $table->string('slug');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->foreignId('gender_id');
            $table->char('no_hp');
            $table->string('email');
            $table->text('alamat');
            $table->string('kode_login');
            $table->enum('role', ['petugas', 'kepala perpus'])->default('petugas');
            $table->string('password');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officers');
    }
};
