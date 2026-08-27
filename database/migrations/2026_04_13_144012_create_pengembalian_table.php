<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->increments('id_pengembalian');
            $table->string('no_pinjam');
            $table->string('nama_anggota');
            $table->unsignedInteger('id_buku');
            $table->string('judul_buku');
            $table->integer('jumlah'); // Kolom yang tadi menyebabkan error jika kosong
            $table->date('tanggal_pinjam');
            $table->date('tenggat');
            $table->date('tanggal_kembali');
            $table->string('kondisi');
            $table->integer('denda');
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};