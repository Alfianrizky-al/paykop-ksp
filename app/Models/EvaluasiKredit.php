<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluasiKredit extends Model
{
    protected $table = 'evaluasi_kredit';

    protected $fillable = [
        'anggota_id',

        // KARAKTER
        'etos_kerja',
        'umur',
        'lingkungan',
        'kebiasaan',
        'keluarga',
        'data_bank',
        'keharmonisan',
        'tanggung_jawab',
        'ktp_sim',
        'karakter_kesimpulan',

        // KAPITAL
        'usaha',
        'volume_usaha',
        'modal_dimiliki',
        'modal_sendiri',
        'modal_pinjaman',
        'lama_usaha',
        'sarana',
        'kapital_kesimpulan',

        // KAPASITAS
        'kemampuan_usaha',
        'segmen_pasar',
        'prospek_usaha',
        'usaha_lain',
        'laba_bulanan',
        'harta',
        'keterangan_harta',
        'kapasitas_kesimpulan',

        // KONDISI
        'kondisi_usaha',
        'kondisi_persaingan',
        'kondisi_pemasaran',
        'kondisi_produksi',
        'kondisi_kesimpulan',

        // KOLATERAL
        'jenis_agunan',
        'status_kepemilikan',
        'posisi_agunan',
        'asal_agunan',
        'nilai_taksiran',
        'prospek_penjualan',
        'pajak',
        'keterangan_pajak',
        'kolateral_kesimpulan',

        'pendapatan',
        'pengeluaran',
        'sisa_pendapatan',
        'skor',
        'status',
    ];

    // 🔥 CASTING (WAJIB UNTUK ANGKA)
    protected $casts = [
        'umur' => 'integer',

        'volume_usaha' => 'decimal:2',
        'modal_dimiliki' => 'decimal:2',
        'modal_sendiri' => 'decimal:2',
        'modal_pinjaman' => 'decimal:2',
        'laba_bulanan' => 'decimal:2',
        'harta' => 'decimal:2',
        'nilai_taksiran' => 'decimal:2',
        'pajak' => 'decimal:2',
        'pendapatan' => 'decimal:2',
        'pengeluaran' => 'decimal:2',
        'sisa_pendapatan' => 'decimal:2',
        'skor' => 'integer',
    ];

    // ================= RELASI =================
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    // ================= ACCESSOR =================

    // 🔹 FORMAT USAHA + VOLUME (SESUAI FORMAT KOPERASI)
    public function getUsahaVolumeAttribute()
    {
        $usaha = $this->usaha ?? '-';

        $volume = $this->volume_usaha > 0
            ? 'Rp ' . number_format($this->volume_usaha, 0, ',', '.')
            : 'Tidak ada';

        return "Usaha {$usaha} Volume {$volume}";
    }

    // 🔹 FORMAT RUPIAH GENERIC
    public function formatRupiah($value)
    {
        return $value > 0
            ? 'Rp ' . number_format($value, 0, ',', '.')
            : '0';
    }

    // 🔹 ACCESSOR KHUSUS
    public function getVolumeFormattedAttribute()
    {
        return $this->formatRupiah($this->volume_usaha);
    }

    public function getLabaFormattedAttribute()
    {
        return $this->formatRupiah($this->laba_bulanan);
    }

    public function getModalFormattedAttribute()
    {
        return $this->formatRupiah($this->modal_dimiliki);
    }
}