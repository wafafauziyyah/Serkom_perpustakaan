<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk MENGHAPUS kolom.
     */
    public function up(): void
    {
        Schema::table('denda', function (Blueprint $table) {
            // Menghapus kolom jumlah_denda dan tanggal_denda
            $table->dropColumn(['jumlah_denda', 'tanggal_denda']);
        });
    }

    /**
     * Batalkan migrasi (Mengembalikan kolom jika di-rollback).
     */
    public function down(): void
    {
        Schema::table('denda', function (Blueprint $table) {
            $table->decimal('jumlah_denda', 10, 2)->nullable();
            $table->date('tanggal_denda');
        });
    }
};
