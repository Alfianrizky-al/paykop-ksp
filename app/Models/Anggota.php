<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota';

    protected $fillable = [
        // DATA UTAMA
        'no_anggota',
        'nama',
        'no_ktp',
        'alamat',
        'pekerjaan',
        'jumlah_keluarga',

        // DATA TAMBAHAN
        'nama_ibu',
        'tempat_lahir',
        'tanggal_lahir',
        'kecamatan',
        'kabupaten',
        'bidang_usaha',
        'resort',
        'no_rekening',

        // RELASI
        'pegawai_id',

        // FILE
        'dokumen',
    ];

    protected $casts = [
        'dokumen'        => 'array',
        'tanggal_lahir'  => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // 🔹 Pegawai (PIC)
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    // 🔹 Pinjaman
    public function pinjaman()
    {
        return $this->hasMany(Pinjaman::class, 'anggota_id');
    }

    // 🔥 FIX UTAMA: MULTI ROW SIMPANAN
    public function simpanan()
    {
        return $this->hasMany(Simpanan::class, 'anggota_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR
    |--------------------------------------------------------------------------
    */

    // 🔹 Umur otomatis
    public function getUmurAttribute()
    {
        return $this->tanggal_lahir
            ? $this->tanggal_lahir->age
            : null;
    }

    // 🔥 TOTAL SIMPANAN
    public function getTotalSimpananAttribute()
    {
        return $this->simpanan->sum('nominal');
    }

    // 🔥 PER JENIS
    public function getSimpananPokokAttribute()
    {
        return $this->simpanan
            ->where('jenis', 'pokok')
            ->sum('nominal');
    }

    public function getSimpananWajibAttribute()
    {
        return $this->simpanan
            ->where('jenis', 'wajib')
            ->sum('nominal');
    }

    public function getSimpananKhususAttribute()
    {
        return $this->simpanan
            ->where('jenis', 'khusus')
            ->sum('nominal');
    }

    // 🔥 FORMAT RUPIAH (OPSIONAL)
    public function getTotalSimpananFormattedAttribute()
    {
        return number_format($this->total_simpanan, 0, ',', '.');
    }
}