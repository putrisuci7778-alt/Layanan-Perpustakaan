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
        Schema::create('anggota', function (Blueprint $table) {
    $table->increments('id_anggota');
    $table->string('nis')->nullable();
    $table->string('nama_anggota');
    $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
    $table->string('kelas')->nullable();
    $table->integer('umur')->nullable();
    $table->string('no_telepon')->nullable();

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
