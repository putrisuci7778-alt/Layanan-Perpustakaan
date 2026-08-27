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
        Schema::table('peminjaman', function (Blueprint $table) {

        $table->enum('jenis_peminjaman', ['Pribadi', 'Kelas'])
              ->default('Pribadi')
              ->after('judul_buku');

        $table->enum('status_pengajuan', ['Menunggu', 'Disetujui', 'Ditolak'])
              ->default('Menunggu')
              ->after('jenis_peminjaman');

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            //
        });
    }
};
