<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    protected $table = 'gaji';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        // ================= RELASI =================
        'pegawai_id',

        // ================= PERIODE =================
        'periode_bulan',

        // ================= PENDAPATAN =================
        'gaji_pokok',

        'tunjangan_kinerja',

        // ================= POTONGAN =================
        'tabita',

        'piutang',

        'makan',

        'lain_lain',

        'total_potongan',

        // ================= FINAL =================
        'gaji_bersih',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTING
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        // ================= STRING =================
        'periode_bulan' => 'string',

        // ================= DECIMAL =================
        'gaji_pokok' => 'float',

        'tabita' => 'float',

        'tunjangan_kinerja' => 'float',

        'piutang' => 'float',

        'makan' => 'float',

        'lain_lain' => 'float',

        'total_potongan' => 'float',

        'gaji_bersih' => 'float',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // ================= PEGAWAI =================
    public function pegawai()
    {
        return $this->belongsTo(
            Pegawai::class,
            'pegawai_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPE
    |--------------------------------------------------------------------------
    */

    // ================= FILTER PERIODE =================
    public function scopeByPeriode(
        $query,
        $pegawaiId,
        $periode
    ) {
        return $query
            ->where('pegawai_id', $pegawaiId)
            ->where('periode_bulan', $periode);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR FORMAT PERIODE
    |--------------------------------------------------------------------------
    */

    // ================= FORMAT BULAN =================
    public function getPeriodeFormattedAttribute()
    {
        if (!$this->periode_bulan) {
            return '-';
        }

        try {

            $periode = substr(
                $this->periode_bulan,
                0,
                7
            );

            [$tahun, $bulan] = explode('-', $periode);

        } catch (\Exception $e) {

            return $this->periode_bulan;
        }

        $namaBulan = [

            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',

            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        return ($namaBulan[$bulan] ?? '-') . ' ' . $tahun;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER TOTAL
    |--------------------------------------------------------------------------
    */

    // ================= TOTAL PENDAPATAN =================
    public function getTotalPendapatanAttribute()
    {
        return
            (float) ($this->gaji_pokok ?? 0)
            +
            (float) ($this->tunjangan_kinerja ?? 0);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER TUNJANGAN
    |--------------------------------------------------------------------------
    */

    // ================= ADA TUNJANGAN =================
    public function getHasTunjanganAttribute()
    {
        return (float) ($this->tunjangan_kinerja ?? 0) > 0;
    }

    // ================= TANPA TUNJANGAN =================
    public function getTanpaTunjanganAttribute()
    {
        return (float) ($this->tunjangan_kinerja ?? 0) <= 0;
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT RUPIAH
    |--------------------------------------------------------------------------
    */

    // ================= HELPER FORMAT =================
    private function rupiah($value)
    {
        return 'Rp ' . number_format(
            (float) ($value ?? 0),
            0,
            ',',
            '.'
        );
    }

    // ================= GAJI POKOK =================
    public function getGajiPokokFormattedAttribute()
    {
        return $this->rupiah($this->gaji_pokok);
    }

    // ================= TUNJANGAN =================
    public function getTunjanganFormattedAttribute()
    {
        return $this->rupiah($this->tunjangan_kinerja);
    }

    // ================= TABITA =================
    public function getTabitaFormattedAttribute()
    {
        return $this->rupiah($this->tabita);
    }

    // ================= PIUTANG =================
    public function getPiutangFormattedAttribute()
    {
        return $this->rupiah($this->piutang);
    }

    // ================= MAKAN =================
    public function getMakanFormattedAttribute()
    {
        return $this->rupiah($this->makan);
    }

    // ================= LAIN LAIN =================
    public function getLainLainFormattedAttribute()
    {
        return $this->rupiah($this->lain_lain);
    }

    // ================= TOTAL POTONGAN =================
    public function getTotalPotonganFormattedAttribute()
    {
        return $this->rupiah($this->total_potongan);
    }

    // ================= GAJI BERSIH =================
    public function getGajiBersihFormattedAttribute()
    {
        return $this->rupiah($this->gaji_bersih);
    }

    // ================= TOTAL PENDAPATAN =================
    public function getTotalPendapatanFormattedAttribute()
    {
        return $this->rupiah(
            $this->total_pendapatan
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    // ================= STATUS GAJI =================
    public function getStatusGajiAttribute()
    {
        if ((float) ($this->gaji_bersih ?? 0) <= 0) {
            return 'Tidak Valid';
        }

        return 'Valid';
    }

    // ================= STATUS TUNJANGAN =================
    public function getStatusTunjanganAttribute()
    {
        if ($this->has_tunjangan) {
            return 'Ada Tunjangan';
        }

        return 'Tanpa Tunjangan';
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER PAYROLL
    |--------------------------------------------------------------------------
    */

    // ================= TOTAL POTONGAN ASLI =================
    public function getTotalPotonganAsliAttribute()
    {
        return
            (float) ($this->tabita ?? 0)
            +
            (float) ($this->piutang ?? 0)
            +
            (float) ($this->makan ?? 0)
            +
            (float) ($this->lain_lain ?? 0);
    }

    // ================= SLIP GAJI READY =================
    public function getSlipReadyAttribute()
    {
        return (float) ($this->gaji_bersih ?? 0) > 0;
    }
}