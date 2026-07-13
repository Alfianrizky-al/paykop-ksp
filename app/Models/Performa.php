<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Performa extends Model
{
    protected $table = 'performa';

    protected $fillable = [
        'pegawai_id',
        'periode_bulan',
        'jumlah_anggota'
    ];

    protected $casts = [
        // 🔥 gunakan string agar konsisten dengan input <input type="month">
        'periode_bulan'  => 'string',
        'jumlah_anggota' => 'integer'
    ];

    // ================= RELASI =================
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    // ================= SCOPE =================
    public function scopeByPeriode($query, $pegawaiId, $periode)
    {
        return $query->where('pegawai_id', $pegawaiId)
                     ->where('periode_bulan', $periode);
    }

    // ================= ACCESSOR =================
    public function getPeriodeFormattedAttribute()
    {
        if (!$this->periode_bulan) {
            return '-';
        }

        try {
            [$tahun, $bulan] = explode('-', $this->periode_bulan);
        } catch (\Exception $e) {
            return $this->periode_bulan;
        }

        $namaBulan = [
            '01'=>'Januari','02'=>'Februari','03'=>'Maret',
            '04'=>'April','05'=>'Mei','06'=>'Juni',
            '07'=>'Juli','08'=>'Agustus','09'=>'September',
            '10'=>'Oktober','11'=>'November','12'=>'Desember'
        ];

        return ($namaBulan[$bulan] ?? '-') . ' ' . $tahun;
    }

    // ================= HELPER =================
    public function getIsZeroAttribute()
    {
        return $this->jumlah_anggota === 0;
    }

    public function getTotalAnggotaFormattedAttribute()
    {
        return number_format($this->jumlah_anggota ?? 0, 0, ',', '.');
    }
}