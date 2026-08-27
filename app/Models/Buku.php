<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $primaryKey = 'id_buku';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $table = 'buku';
    protected $fillable = [
        'judul', 
        'pengarang', 
        'penerbit', 
        'isbn', 
        'deskripsi', 
        'kategori', 
        'jumlah'
    ];

    // Semua peminjaman buku ini
    public function peminjaman()
{
    return $this->hasMany(Peminjaman::class, 'id_buku', 'id_buku');
}

public function sedangDipinjam()
{
    return $this->hasMany(Peminjaman::class, 'id_buku', 'id_buku')
                ->where('status_pinjam', 'Dipinjam');
}

}