<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = [
        'nik',
        'nama',
        'jabatan',
        'golongan',
        'gaji_pokok',
        'status'
    ];

    protected $casts = [
        'gaji_pokok' => 'decimal:2'
    ];

    // ================= RELASI =================

    public function anggota()
    {
        return $this->hasMany(Anggota::class, 'pegawai_id');
    }

    public function performa()
    {
        return $this->hasMany(Performa::class);
    }

    public function payroll()
    {
        return $this->hasMany(Payroll::class);
    }

    public function pinjaman()
    {
        return $this->hasMany(Pinjaman::class, 'pegawai_id');
    }

    // ================= ACCESSOR =================

    public function getNamaJabatanAttribute()
    {
        return $this->jabatan ?? '-'; // ✅ langsung dari kolom
    }

    public function getGajiFormattedAttribute()
    {
        return number_format($this->gaji_pokok ?? 0, 0, ',', '.');
    }

    public function getStatusLabelAttribute()
    {
        return $this->status === 'aktif'
            ? 'AKTIF'
            : 'NONAKTIF';
    }
}