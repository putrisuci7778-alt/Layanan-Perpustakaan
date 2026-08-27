<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // Tambah ke tabel peminjaman
    Schema::table('peminjaman', function (Blueprint $table) {
        $table->string('status_laporan')->default('Belum Diajukan');
    });
    // Tambah ke tabel pengembalian
    Schema::table('pengembalian', function (Blueprint $table) {
        $table->string('status_laporan')->default('Belum Diajukan');
    });
    // Tambah ke tabel denda
    Schema::table('denda', function (Blueprint $table) {
        $table->string('status_laporan')->default('Belum Diajukan');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('all_tables', function (Blueprint $table) {
            //
        });
    }
};
