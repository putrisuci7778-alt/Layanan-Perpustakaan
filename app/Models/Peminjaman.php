<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pengembalian;
use App\Models\Denda;

class Peminjaman extends Model
{
    protected $primaryKey = 'id_peminjaman';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $table = 'peminjaman';

    protected $fillable = [
        'no_pinjam',
        'id_anggota',
        'nama_anggota',
        'id_buku',
        'judul_buku',
        'jenis_peminjaman',
        'status_pengajuan',
        'jumlah',
        'tanggal_pinjam',
        'tenggat',
        'status_pinjam',
        'status_laporan'
        
    ];

    public function pengembalian()
{
    return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id_peminjaman');
}

    public function denda()
{
    return $this->hasOne(Denda::class, 'id_peminjaman', 'id_peminjaman');
}

public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }
}