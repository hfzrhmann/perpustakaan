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
        Schema::create('borrows', function (Blueprint $table) {
            $table->id();
            $table->string('officer_id')->nullable();
            $table->foreign('officer_id')->references('id')->on('officers');
            $table->string('member_id');
            $table->foreign('member_id')->references('id')->on('members');
            $table->string('book_id');
            $table->foreign('book_id')->references('id')->on('books');
            $table->date('peminjaman')->nullable();
            $table->date('pengembalian')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrows');
    }
};
