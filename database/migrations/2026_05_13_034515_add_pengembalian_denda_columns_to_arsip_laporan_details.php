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
    Schema::table('arsip_laporan_details', function (Blueprint $table) {
        // Untuk pengembalian
        $table->date('tanggal_kembali')->nullable()->after('status_pinjam');
        $table->string('kondisi')->nullable()->after('tanggal_kembali');

        // Untuk denda
        $table->integer('total_denda')->default(0)->after('kondisi');
        $table->string('status_denda')->nullable()->after('total_denda');
        $table->date('tanggal_bayar')->nullable()->after('status_denda');
    });
}

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('arsip_laporan_details', function (Blueprint $table) {
        $table->dropColumn([
            'tanggal_kembali', 'kondisi',
            'total_denda', 'status_denda', 'tanggal_bayar'
        ]);
    });
}
};
