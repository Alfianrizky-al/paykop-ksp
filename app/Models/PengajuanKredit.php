<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanKredit extends Model
{
    protected $table = 'pengajuan_kredit';

    protected $fillable = [
        'anggota_id',
        'jumlah_pengajuan',
        'terbilang',
        'tujuan_usaha',
        'prospek_usaha',
        'modal',
        'sumber_modal',
        'jumlah_karyawan',
        'wilayah_usaha',
        'uang_tunai',
        'keuntungan_bulanan',
        'jangka_waktu',
        'pinjaman_ke'
    ];

    // ================= RELASI =================

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}