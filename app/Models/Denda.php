<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_denda';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $table = 'denda';
    protected $fillable = [
        'id_peminjaman',
        'no_pinjam',
        'nama_anggota',
        'judul_buku',
        'tenggat',
        'tanggal_kembali',
        'total_denda',
        'jumlah_bayar',
        'kembalian',
        'status',
        'tanggal_bayar', // Field baru ditambahkan di sini
        'status_laporan'

    ];

    public function peminjaman()
{
    return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
}
}