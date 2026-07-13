<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeputusanKredit extends Model
{
    protected $table = 'keputusan_kredit';

    protected $fillable = [
        'anggota_id',
        'kelayakan',
        'kemampuan_bayar',
        'besar_pinjaman',
        'tanggal_realisasi',
        'jumlah_realisasi',
        'angsuran',
        'jangka_waktu',
        'catatan'
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}