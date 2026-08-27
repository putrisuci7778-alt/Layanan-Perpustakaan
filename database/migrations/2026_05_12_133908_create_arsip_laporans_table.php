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
        Schema::create('arsip_laporans', function (Blueprint $table) {
        $table->increments('id_arsip_laporans');
        $table->string('jenis_laporan'); // peminjaman, pengembalian, denda, dll
        $table->string('periode_bulan')->nullable();
        $table->string('periode_tahun')->nullable();

        // $table->longText('data_json'); // snapshot data laporan
        $table->string('status')->default('Disetujui');

        $table->timestamp('tanggal_disetujui')->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsip_laporans');
    }
};
