<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipLaporanDetail extends Model
{
    protected $primaryKey = 'id_arsip_laporan_details';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $table = 'arsip_laporan_details';

    protected $fillable = [
        'arsip_laporan_id',
        'no_pinjam',
        'nama_anggota',
        'judul_buku',
        'jumlah',
        'tanggal_pinjam',
        'tenggat',
        'status_pinjam',

        // ✅ Tambah untuk pengembalian
        'tanggal_kembali',
        'kondisi',

        // ✅ Tambah untuk denda
        'total_denda',
        'status_denda',
        'tanggal_bayar',
    ];

    public function arsip()
{
    return $this->belongsTo(
        ArsipLaporan::class,
        'arsip_laporan_id',
        'id_arsip_laporans'
    );
}
}