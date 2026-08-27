<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipLaporan extends Model
{
    protected $primaryKey = 'id_arsip_laporans';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $table = 'arsip_laporans'; // 🔥 WAJIB kalau tabel beda nama default

    protected $fillable = [
        'jenis_laporan',
        'periode_bulan',
        'periode_tahun',
        'status',
        'tanggal_disetujui'
    ];

    protected $casts = [
        'data_json' => 'array', // 🔥 biar otomatis jadi array
    ];

    public function detail()
{
    return $this->hasMany(
        ArsipLaporanDetail::class,
        'arsip_laporan_id',
        'id_arsip_laporans'
    );
}
}