<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Angsuran extends Model
{
    protected $table = 'angsuran';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | RELASI
        |--------------------------------------------------------------------------
        */

        'pinjaman_id',

        /*
        |--------------------------------------------------------------------------
        | DATA ANGSURAN
        |--------------------------------------------------------------------------
        */

        'angsuran_ke',

        'pokok',
        'jasa',
        'total_bayar',

        /*
        |--------------------------------------------------------------------------
        | TANGGAL
        |--------------------------------------------------------------------------
        */

        'tanggal_jatuh_tempo',
        'tanggal_bayar',

        /*
        |--------------------------------------------------------------------------
        | PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        'metode_pembayaran',

        'nomor_referensi',

        'bukti_transfer',

        /*
        |--------------------------------------------------------------------------
        | DENDA
        |--------------------------------------------------------------------------
        */

        'hari_telat',

        'denda',

        /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTING
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        // DECIMAL
        'pokok' => 'decimal:2',

        'jasa' => 'decimal:2',

        'total_bayar' => 'decimal:2',

        'denda' => 'decimal:2',

        // INTEGER
        'hari_telat' => 'integer',

        // DATE
        'tanggal_jatuh_tempo' => 'date',

        'tanggal_bayar' => 'date',

        // STRING
        'metode_pembayaran' => 'string',

        'nomor_referensi' => 'string',

        'bukti_transfer' => 'string',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // ================= PINJAMAN =================
    public function pinjaman()
    {
        return $this->belongsTo(
            Pinjaman::class,
            'pinjaman_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    // ================= IS LUNAS =================
    public function getIsLunasAttribute()
    {
        return $this->status === 'sudah';
    }

    // ================= LABEL STATUS =================
    public function getStatusLabelAttribute()
    {
        return $this->status === 'sudah'
            ? '✔ Sudah Bayar'
            : '❌ Belum Bayar';
    }

    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    // ================= IS TRANSFER =================
    public function getIsTransferAttribute()
    {
        return $this->metode_pembayaran === 'Transfer';
    }

    // ================= ADA BUKTI =================
    public function getHasBuktiTransferAttribute()
    {
        return !empty($this->bukti_transfer);
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT RUPIAH
    |--------------------------------------------------------------------------
    */

    private function rupiah($value)
    {
        return 'Rp ' . number_format(
            (float) ($value ?? 0),
            0,
            ',',
            '.'
        );
    }

    // ================= FORMAT POKOK =================
    public function getPokokFormattedAttribute()
    {
        return $this->rupiah($this->pokok);
    }

    // ================= FORMAT JASA =================
    public function getJasaFormattedAttribute()
    {
        return $this->rupiah($this->jasa);
    }

    // ================= FORMAT TOTAL =================
    public function getTotalFormattedAttribute()
    {
        return $this->rupiah($this->total_bayar);
    }

    // ================= FORMAT DENDA =================
    public function getDendaFormattedAttribute()
    {
        return $this->rupiah($this->denda);
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIKA KETERLAMBATAN
    |--------------------------------------------------------------------------
    */

    // ================= TELAT HARI =================
    public function getTelatHariAttribute()
    {
        /*
        |--------------------------------------------------------------------------
        | PRIORITAS DATABASE
        |--------------------------------------------------------------------------
        */

        if (!is_null($this->hari_telat)) {

            return (int) $this->hari_telat;
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI TANGGAL
        |--------------------------------------------------------------------------
        */

        if (!$this->tanggal_jatuh_tempo) {
            return 0;
        }

        /*
        |--------------------------------------------------------------------------
        | JIKA SUDAH BAYAR
        |--------------------------------------------------------------------------
        */

        if (
            $this->status === 'sudah'
            && $this->tanggal_bayar
        ) {

            if (
                $this->tanggal_bayar
                    ->lte($this->tanggal_jatuh_tempo)
            ) {
                return 0;
            }

            return $this->tanggal_jatuh_tempo
                ->diffInDays($this->tanggal_bayar);
        }

        /*
        |--------------------------------------------------------------------------
        | JIKA BELUM BAYAR
        |--------------------------------------------------------------------------
        */

        $today = Carbon::now();

        if ($today->lte($this->tanggal_jatuh_tempo)) {
            return 0;
        }

        return $this->tanggal_jatuh_tempo
            ->diffInDays($today);
    }

    // ================= STATUS DENDA =================
    public function getIsDendaAttribute()
    {
        return $this->telat_hari >= 8;
    }

    // ================= LABEL DENDA =================
    public function getStatusDendaAttribute()
    {
        return $this->is_denda
            ? 'Kena Denda'
            : 'Tidak Ada Denda';
    }

    /*
    |--------------------------------------------------------------------------
    | TOTAL PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    // ================= TOTAL + DENDA =================
    public function getTotalBayarFinalAttribute()
    {
        return
            (float) ($this->total_bayar ?? 0)
            +
            (float) ($this->denda ?? 0);
    }

    // ================= FORMAT TOTAL FINAL =================
    public function getTotalBayarFinalFormattedAttribute()
    {
        return $this->rupiah(
            $this->total_bayar_final
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    // ================= SUDAH BAYAR =================
    public function scopeSudahBayar($query)
    {
        return $query->where('status', 'sudah');
    }

    // ================= BELUM BAYAR =================
    public function scopeBelumBayar($query)
    {
        return $query->where('status', 'belum');
    }

    // ================= TERLAMBAT =================
    public function scopeTerlambat($query)
    {
        return $query
            ->where('status', 'belum')
            ->whereDate(
                'tanggal_jatuh_tempo',
                '<',
                now()
            );
    }
}