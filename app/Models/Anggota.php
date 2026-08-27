<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    //
    protected $primaryKey = 'id_anggota';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $table = 'anggota';
    protected $fillable = [
    'id_user',
    'nama_anggota',
    'nis',
    'jenis_kelamin',
    'kelas',
    'umur',
    'no_telepon'
];

 public function user()
    {
       return $this->belongsTo(
            User::class,
            'id_user',   // FK di anggota
            'id_user'    // PK di users
        );
    }
}
