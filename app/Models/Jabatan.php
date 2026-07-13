<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';

    protected $fillable = [
        'nama',
        'target_anggota',
        'target_pinjaman'
    ];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class);
    }
}