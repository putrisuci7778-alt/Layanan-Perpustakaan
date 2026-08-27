<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_pengembalian';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $table = 'pengembalian';
    protected $fillable = [
        'id_peminjaman',
        'no_pinjam',
        'nama_anggota',
        'id_buku',
        'judul_buku',
        'jumlah',
        'tanggal_pinjam',
        'tenggat',
        'tanggal_kembali',
        'kondisi',
        'denda',
        'status',
        'status_laporan'
    ];

    public function peminjaman()
{
    return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
}
}