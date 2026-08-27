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
        Schema::create('arsip_laporan_details', function (Blueprint $table) {
        $table->increments('id_arsip_laporan_details');
        $table->unsignedInteger('arsip_laporan_id');

        $table->string('no_pinjam')->nullable();
        $table->string('nama_anggota');
        $table->string('judul_buku');
        $table->integer('jumlah')->default(1);

        $table->date('tanggal_pinjam')->nullable();
        $table->date('tenggat')->nullable();
        $table->string('status_pinjam')->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsip_laporan_details');
    }
};
