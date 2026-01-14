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
        Schema::create('pinjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users','id')->cascadeOnDelete();
            $table->foreignId('books_id')->constrained('books','id')->cascadeOnDelete();
            $table->dateTime('tanggal_pinjaman');
            $table->dateTime('tanggal_pengembalian')->nullable();
            $table->enum('status',['dipinjam', 'kembali', 'telat']);
            $table->double('jumlah_denda')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinjamen');
    }
};
