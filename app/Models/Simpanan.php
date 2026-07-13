<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Simpanan extends Model
{
    protected $table = 'simpanan';

    protected $fillable = [
        'anggota_id',

        // jenis transaksi
        'jenis', // pokok | wajib | wajib_kredit

        // nominal
        'nominal',

        // keterangan (opsional)
        'keterangan',

        // referensi (opsional: dari pinjaman)
        'pinjaman_id',

        // tanggal transaksi
        'tanggal',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tanggal' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function pinjaman()
    {
        return $this->belongsTo(Pinjaman::class);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    public function getJenisLabelAttribute()
    {
        return match ($this->jenis) {
            'pokok'         => 'Simpanan Pokok',
            'wajib'         => 'Simpanan Wajib',
            'wajib_kredit'  => 'Simpanan Wajib Kredit',
            default         => '-',
        };
    }
}