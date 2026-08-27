<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pengembalian', function (Blueprint $table) {
            $table->unsignedInteger('id_peminjaman')->nullable()->after('id_pengembalian');
            $table->foreign('id_peminjaman')
                  ->references('id_peminjaman')
                  ->on('peminjaman')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('pengembalian', function (Blueprint $table) {
            $table->dropForeign(['id_peminjaman']);
            $table->dropColumn('id_peminjaman');
        });
    }
};