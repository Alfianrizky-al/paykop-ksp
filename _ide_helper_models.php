<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $no_anggota
 * @property string $nama
 * @property string|null $no_ktp
 * @property string|null $alamat
 * @property string|null $pekerjaan
 * @property int|null $jumlah_keluarga
 * @property array<array-key, mixed>|null $dokumen
 * @property int $pegawai_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $nama_ibu
 * @property string|null $tempat_lahir
 * @property \Illuminate\Support\Carbon|null $tanggal_lahir
 * @property string|null $kecamatan
 * @property string|null $kabupaten
 * @property string|null $bidang_usaha
 * @property string|null $resort
 * @property string|null $no_rekening
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pinjaman> $pinjaman
 * @property-read int|null $pinjaman_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereBidangUsaha($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereDokumen($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereJumlahKeluarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereKabupaten($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereKecamatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereNamaIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereNoAnggota($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereNoKtp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereNoRekening($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota wherePegawaiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota wherePekerjaan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereResort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Anggota whereUpdatedAt($value)
 */
	class Anggota extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $pinjaman_id
 * @property int $angsuran_ke
 * @property numeric $pokok
 * @property numeric $jasa
 * @property numeric $total_bayar
 * @property \Illuminate\Support\Carbon|null $tanggal_bayar
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $is_lunas
 * @property-read mixed $status_label
 * @property-read mixed $total_format
 * @property-read \App\Models\Pinjaman $pinjaman
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran whereAngsuranKe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran whereJasa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran wherePinjamanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran wherePokok($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran whereTanggalBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran whereTotalBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Angsuran whereUpdatedAt($value)
 */
	class Angsuran extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $anggota_id
 * @property string|null $etos_kerja
 * @property int|null $umur
 * @property string|null $lingkungan
 * @property string|null $kebiasaan
 * @property string|null $keluarga
 * @property string|null $data_bank
 * @property string|null $keharmonisan
 * @property string|null $tanggung_jawab
 * @property string|null $karakter_kesimpulan
 * @property string|null $usaha
 * @property numeric|null $volume_usaha
 * @property numeric|null $modal_dimiliki
 * @property numeric|null $modal_sendiri
 * @property numeric|null $modal_pinjaman
 * @property string|null $lama_usaha
 * @property string|null $sarana
 * @property string|null $kapital_kesimpulan
 * @property string|null $kemampuan_usaha
 * @property string|null $segmen_pasar
 * @property string|null $prospek_usaha
 * @property string|null $usaha_lain
 * @property numeric|null $laba_bulanan
 * @property string|null $harta
 * @property string|null $kapasitas_kesimpulan
 * @property string|null $kondisi_usaha
 * @property string|null $kondisi_persaingan
 * @property string|null $kondisi_pemasaran
 * @property string|null $kondisi_produksi
 * @property string|null $kondisi_kesimpulan
 * @property string|null $jenis_agunan
 * @property string|null $status_kepemilikan
 * @property string|null $posisi_agunan
 * @property string|null $asal_agunan
 * @property numeric|null $nilai_taksiran
 * @property string|null $prospek_penjualan
 * @property string|null $pajak
 * @property string|null $kolateral_kesimpulan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Anggota $anggota
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereAnggotaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereAsalAgunan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereDataBank($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereEtosKerja($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereHarta($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereJenisAgunan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKapasitasKesimpulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKapitalKesimpulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKarakterKesimpulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKebiasaan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKeharmonisan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKeluarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKemampuanUsaha($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKolateralKesimpulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKondisiKesimpulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKondisiPemasaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKondisiPersaingan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKondisiProduksi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereKondisiUsaha($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereLabaBulanan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereLamaUsaha($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereLingkungan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereModalDimiliki($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereModalPinjaman($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereModalSendiri($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereNilaiTaksiran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit wherePajak($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit wherePosisiAgunan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereProspekPenjualan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereProspekUsaha($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereSarana($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereSegmenPasar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereStatusKepemilikan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereTanggungJawab($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereUmur($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereUsaha($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereUsahaLain($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EvaluasiKredit whereVolumeUsaha($value)
 */
	class EvaluasiKredit extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $pegawai_id
 * @property string $periode_bulan
 * @property numeric $gaji_pokok
 * @property numeric $tabita
 * @property numeric $tunjangan_kinerja
 * @property numeric $piutang
 * @property numeric $makan
 * @property numeric $lain_lain
 * @property numeric $total_potongan
 * @property numeric $gaji_bersih
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Pegawai $pegawai
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji whereGajiBersih($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji whereGajiPokok($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji whereLainLain($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji whereMakan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji wherePegawaiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji wherePeriodeBulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji wherePiutang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji whereTabita($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji whereTotalPotongan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji whereTunjanganKinerja($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gaji whereUpdatedAt($value)
 */
	class Gaji extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property int $target_anggota
 * @property numeric $target_pinjaman
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pegawai> $pegawai
 * @property-read int|null $pegawai_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jabatan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jabatan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jabatan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jabatan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jabatan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jabatan whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jabatan whereTargetAnggota($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jabatan whereTargetPinjaman($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jabatan whereUpdatedAt($value)
 */
	class Jabatan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $anggota_id
 * @property string $nama
 * @property numeric $nilai_taksiran
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Anggota $anggota
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jaminan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jaminan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jaminan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jaminan whereAnggotaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jaminan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jaminan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jaminan whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jaminan whereNilaiTaksiran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Jaminan whereUpdatedAt($value)
 */
	class Jaminan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $anggota_id
 * @property string $kelayakan
 * @property numeric|null $kemampuan_bayar
 * @property numeric|null $besar_pinjaman
 * @property string|null $tanggal_realisasi
 * @property numeric|null $jumlah_realisasi
 * @property numeric|null $angsuran
 * @property int|null $jangka_waktu
 * @property string|null $catatan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Anggota $anggota
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereAnggotaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereAngsuran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereBesarPinjaman($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereJangkaWaktu($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereJumlahRealisasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereKelayakan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereKemampuanBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereTanggalRealisasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KeputusanKredit whereUpdatedAt($value)
 */
	class KeputusanKredit extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $pegawai_id
 * @property string $bulan
 * @property numeric $gaji_pokok
 * @property numeric $prestasi
 * @property numeric $potongan
 * @property numeric $total_gaji
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Pegawai $pegawai
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll whereBulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll whereGajiPokok($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll wherePegawaiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll wherePotongan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll wherePrestasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll whereTotalGaji($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payroll whereUpdatedAt($value)
 */
	class Payroll extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property string $nik
 * @property int $jabatan_id
 * @property numeric $gaji_pokok
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Anggota> $anggota
 * @property-read int|null $anggota_count
 * @property-read \App\Models\Jabatan $jabatan
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Payroll> $payroll
 * @property-read int|null $payroll_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Performa> $performa
 * @property-read int|null $performa_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pinjaman> $pinjaman
 * @property-read int|null $pinjaman_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai whereGajiPokok($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai whereJabatanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai whereNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pegawai whereUpdatedAt($value)
 */
	class Pegawai extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $anggota_id
 * @property numeric $jumlah_pengajuan
 * @property string|null $terbilang
 * @property string|null $tujuan_usaha
 * @property string|null $prospek_usaha
 * @property numeric|null $modal
 * @property string|null $sumber_modal
 * @property int|null $jumlah_karyawan
 * @property string|null $wilayah_usaha
 * @property numeric|null $uang_tunai
 * @property numeric|null $keuntungan_bulanan
 * @property int|null $jangka_waktu
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Anggota $anggota
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereAnggotaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereJangkaWaktu($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereJumlahKaryawan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereJumlahPengajuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereKeuntunganBulanan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereModal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereProspekUsaha($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereSumberModal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereTerbilang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereTujuanUsaha($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereUangTunai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanKredit whereWilayahUsaha($value)
 */
	class PengajuanKredit extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $pegawai_id
 * @property string $bulan
 * @property int $total_anggota
 * @property numeric $total_pinjaman
 * @property float $achievement
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Pegawai $pegawai
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa whereAchievement($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa whereBulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa wherePegawaiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa whereTotalAnggota($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa whereTotalPinjaman($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Performa whereUpdatedAt($value)
 */
	class Performa extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $anggota_id
 * @property int $pegawai_id
 * @property numeric $jumlah
 * @property string $status
 * @property string $tanggal
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $no_rekening
 * @property string|null $tanggal_droping
 * @property string|null $tanggal_jatuh_tempo
 * @property-read \App\Models\Anggota $anggota
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Angsuran> $angsuran
 * @property-read int|null $angsuran_count
 * @property-read mixed $bakidebet
 * @property-read mixed $is_lunas
 * @property-read mixed $jasa_terbayar
 * @property-read mixed $jumlah_angsuran_belum
 * @property-read mixed $jumlah_angsuran_terbayar
 * @property-read mixed $pokok_terbayar
 * @property-read mixed $progress
 * @property-read mixed $sisa_aktual
 * @property-read mixed $total_terbayar
 * @property-read mixed $tunggakan_jasa
 * @property-read mixed $tunggakan_pokok
 * @property-read \App\Models\Pegawai $pegawai
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman whereAnggotaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman whereNoRekening($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman wherePegawaiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman whereTanggal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman whereTanggalDroping($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman whereTanggalJatuhTempo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pinjaman whereUpdatedAt($value)
 */
	class Pinjaman extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

