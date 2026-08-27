<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
  public function up(): void
{
    Schema::create('buku', function (Blueprint $table) { // Nama tabel jadi 'buku'
        $table->increments('id_buku');
        $table->string('judul');
        $table->string('pengarang');
        $table->string('penerbit');
        $table->string('isbn');
        $table->text('deskripsi')->nullable();
        $table->string('kategori');
        $table->integer('jumlah');
        $table->timestamps();
    });
}
};
