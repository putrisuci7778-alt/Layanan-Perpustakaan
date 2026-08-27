<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Peminjam extends Model
{
    protected $table = 'peminjaman';
    protected $fillable = [
        'no_pinjam', 'id_anggota', 'nama_anggota', 'id_buku', 
        'judul_buku', 'jumlah', 'tanggal_pinjam', 'tenggat', 'status_pinjam'
    ];

    // Relasi ke Pengembalian berdasarkan no_pinjam
    public function buku()
    {
    return $this->belongsTo(Buku::class);
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'no_pinjam', 'no_pinjam');
    }

    // Relasi ke Denda berdasarkan no_pinjam
    public function denda()
    {
        return $this->hasOne(Denda::class, 'no_pinjam', 'no_pinjam');
    }
}