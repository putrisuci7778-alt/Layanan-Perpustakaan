<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('denda', function (Blueprint $table) {
            $table->increments('id_denda');
            $table->string('no_pinjam');
            $table->string('nama_anggota');
            $table->string('judul_buku');
            $table->date('tenggat');
            $table->date('tanggal_kembali');
            $table->integer('total_denda');
            $table->integer('jumlah_bayar')->default(0);
            $table->integer('kembalian')->default(0);
            $table->string('status')->default('Belum Lunas');
            $table->date('tanggal_bayar')->nullable(); // Kolom untuk tanggal catat/pembayaran
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('denda');
    }
};