<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jaminan extends Model
{
    protected $table = 'jaminan';

    protected $fillable = [
        'anggota_id',
        'nama',
        'nilai_taksiran'
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}