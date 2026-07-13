<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pinjaman extends Model
{
    protected $table = 'pinjaman';

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | RELASI
        |--------------------------------------------------------------------------
        */

        'anggota_id',
        'pegawai_id',

        /*
        |--------------------------------------------------------------------------
        | DATABASE ASLI
        |--------------------------------------------------------------------------
        */

        'jumlah',
        'status',
        'tanggal',

        'no_rekening',

        // SESUAI NAMA KOLOM DATABASE
        'tanggal_droping',

        'tanggal_jatuh_tempo',

        /*
        |--------------------------------------------------------------------------
        | FIELD EXTENDED / FUTURE SYSTEM
        |--------------------------------------------------------------------------
        */

        'jumlah_pinjaman',

        'program',
        'jasa_persen',

        'angsuran_pokok',
        'angsuran_jasa',
        'total_angsuran',

        'simpanan_pokok',
        'simpanan_wajib',
        'simpanan_khusus',

        'jumlah_diterima',

        'provisi_persen',
        'provisi',

        'bulan_berjalan',
        'sisa_pinjaman',
    ];

    protected $casts = [

        /*
        |--------------------------------------------------------------------------
        | NUMERIC
        |--------------------------------------------------------------------------
        */

        'jumlah' => 'decimal:2',

        'jumlah_pinjaman' => 'decimal:2',

        'angsuran_pokok' => 'decimal:2',
        'angsuran_jasa'  => 'decimal:2',
        'total_angsuran' => 'decimal:2',

        'simpanan_pokok'  => 'decimal:2',
        'simpanan_wajib'  => 'decimal:2',
        'simpanan_khusus' => 'decimal:2',

        'jumlah_diterima' => 'decimal:2',
        'sisa_pinjaman'   => 'decimal:2',

        /*
        |--------------------------------------------------------------------------
        | DATE
        |--------------------------------------------------------------------------
        */

        'tanggal' => 'date',

        // SESUAI DATABASE
        'tanggal_droping' => 'date',

        'tanggal_jatuh_tempo' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // ================= ANGGOTA =================
    public function anggota()
    {
        return $this->belongsTo(
            Anggota::class,
            'anggota_id'
        );
    }

    // ================= PEGAWAI =================
    public function pegawai()
    {
        return $this->belongsTo(
            Pegawai::class,
            'pegawai_id'
        );
    }

    // ================= ANGSURAN =================
    public function angsuran()
    {
        return $this->hasMany(
            Angsuran::class,
            'pinjaman_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR KOMPATIBILITAS
    |--------------------------------------------------------------------------
    */

    // supaya sistem lama tetap kompatibel
    public function getJumlahPinjamanAttribute()
    {
        return $this->attributes['jumlah']
            ?? $this->attributes['jumlah_pinjaman']
            ?? 0;
    }

    // kompatibilitas nama dropping
    public function getTanggalDroppingAttribute()
    {
        return $this->tanggal_droping;
    }

    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    public function getPokokTerbayarAttribute()
    {
        return $this->angsuran()
            ->where('status', 'sudah')
            ->sum('pokok');
    }

    public function getJasaTerbayarAttribute()
    {
        return $this->angsuran()
            ->where('status', 'sudah')
            ->sum('jasa');
    }

    public function getTotalTerbayarAttribute()
    {
        return $this->angsuran()
            ->where('status', 'sudah')
            ->sum(DB::raw(
                'pokok + jasa + COALESCE(denda,0)'
            ));
    }

    /*
    |--------------------------------------------------------------------------
    | CORE
    |--------------------------------------------------------------------------
    */

    public function getBakidebetAttribute()
    {
        return max(
            0,
            $this->jumlah_pinjaman - $this->pokok_terbayar
        );
    }

    public function getSisaAktualAttribute()
    {
        return $this->bakidebet;
    }

    public function getProgressAttribute()
    {
        if ($this->jumlah_pinjaman <= 0) {
            return 0;
        }

        return round(
            ($this->pokok_terbayar / $this->jumlah_pinjaman) * 100,
            2
        );
    }

    public function getIsLunasAttribute()
    {
        return $this->bakidebet <= 0;
    }

    /*
    |--------------------------------------------------------------------------
    | TUNGGAKAN
    |--------------------------------------------------------------------------
    */

    public function getTunggakanPokokAttribute()
    {
        return $this->angsuran()
            ->where('status', 'belum')
            ->sum('pokok');
    }

    public function getTunggakanJasaAttribute()
    {
        if ($this->bakidebet <= 0) {
            return 0;
        }

        return $this->angsuran()
            ->where('status', 'belum')
            ->sum('jasa');
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIK
    |--------------------------------------------------------------------------
    */

    public function getJumlahAngsuranTerbayarAttribute()
    {
        return $this->angsuran()
            ->where('status', 'sudah')
            ->count();
    }

    public function getJumlahAngsuranBelumAttribute()
    {
        return $this->angsuran()
            ->where('status', 'belum')
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    public function getTotalSimpananAttribute()
    {
        return ($this->simpanan_pokok ?? 0)
            + ($this->simpanan_wajib ?? 0)
            + ($this->simpanan_khusus ?? 0);
    }
}