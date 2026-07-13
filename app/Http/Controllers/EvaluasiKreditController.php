<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EvaluasiKredit;
use App\Models\Anggota;
use Illuminate\Support\Facades\DB;

class EvaluasiKreditController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | NORMALISASI ANGKA
    |--------------------------------------------------------------------------
    */

    private function normalizeNumber($value)
    {
        if ($value === null || $value === '') {
            return 0;
        }

        // Jika memang numeric normal
        if (is_numeric($value)) {
            return (float) $value;
        }

        // Hapus semua selain angka
        return (float) preg_replace('/[^0-9]/', '', $value);
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG SKOR
    |--------------------------------------------------------------------------
    */

    private function hitungSkor(Request $request)
    {
        $skor = 0;

        // KARAKTER
        if ($request->etos_kerja == 'Baik') {
            $skor += 20;
        }

        if ($request->tanggung_jawab == 'Baik') {
            $skor += 20;
        }

        // USAHA
        if ($this->normalizeNumber($request->volume_usaha) > 0) {
            $skor += 15;
        }

        if ($this->normalizeNumber($request->modal_sendiri) > 0) {
            $skor += 10;
        }

        if ($this->normalizeNumber($request->laba_bulanan) > 0) {
            $skor += 15;
        }

        // JAMINAN
        if ($this->normalizeNumber($request->nilai_taksiran) > 0) {
            $skor += 20;
        }

        return $skor;
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS EVALUASI
    |--------------------------------------------------------------------------
    */

    private function hitungStatus($skor)
    {
        return match (true) {

            $skor >= 80 => 'DITERIMA',

            $skor >= 60 => 'DIPERTIMBANGKAN',

            default => 'DITOLAK',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $data = EvaluasiKredit::with('anggota')
            ->latest()
            ->get();

        return view('evaluasi.index', compact('data'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $anggota = Anggota::orderBy('nama')->get();

        return view('evaluasi.create', compact('anggota'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'anggota_id' => 'required|exists:anggota,id',

        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | HITUNG NILAI EVALUASI
            |--------------------------------------------------------------------------
            */

            $pendapatan =
                $this->normalizeNumber($request->laba_bulanan);

            $pengeluaran =
                $this->normalizeNumber($request->modal_pinjaman)
                +
                $this->normalizeNumber($request->pajak);

            $sisaPendapatan =
                $pendapatan - $pengeluaran;

            if ($sisaPendapatan < 0) {
                $sisaPendapatan = 0;
            }

            /*
            |--------------------------------------------------------------------------
            | SKOR & STATUS
            |--------------------------------------------------------------------------
            */

            $skor = $this->hitungSkor($request);

            $status = $this->hitungStatus($skor);

            /*
            |--------------------------------------------------------------------------
            | SIMPAN
            |--------------------------------------------------------------------------
            */

            EvaluasiKredit::create([

                'anggota_id' => $validated['anggota_id'],

                /*
                |--------------------------------------------------------------------------
                | KARAKTER
                |--------------------------------------------------------------------------
                */

                'etos_kerja' => $request->etos_kerja,
                'umur' => $this->normalizeNumber($request->umur),
                'lingkungan' => $request->lingkungan,
                'kebiasaan' => $request->kebiasaan,
                'keluarga' => $request->keluarga,
                'data_bank' => $request->data_bank,
                'keharmonisan' => $request->keharmonisan,
                'tanggung_jawab' => $request->tanggung_jawab,
                'ktp_sim' => $request->ktp_sim,
                'karakter_kesimpulan' => $request->karakter_kesimpulan,

                /*
                |--------------------------------------------------------------------------
                | KAPITAL
                |--------------------------------------------------------------------------
                */

                'usaha' => $request->usaha,
                'volume_usaha' => $this->normalizeNumber($request->volume_usaha),
                'modal_dimiliki' => $this->normalizeNumber($request->modal_dimiliki),
                'modal_sendiri' => $this->normalizeNumber($request->modal_sendiri),
                'modal_pinjaman' => $this->normalizeNumber($request->modal_pinjaman),
                'lama_usaha' => $request->lama_usaha,
                'sarana' => $request->sarana,
                'kapital_kesimpulan' => $request->kapital_kesimpulan,

                /*
                |--------------------------------------------------------------------------
                | KAPASITAS
                |--------------------------------------------------------------------------
                */

                'kemampuan_usaha' => $request->kemampuan_usaha,
                'segmen_pasar' => $request->segmen_pasar,
                'prospek_usaha' => $request->prospek_usaha,
                'usaha_lain' => $request->usaha_lain,
                'laba_bulanan' => $this->normalizeNumber($request->laba_bulanan),
                'harta' => $this->normalizeNumber($request->harta),
                'keterangan_harta' => $request->keterangan_harta,
                'kapasitas_kesimpulan' => $request->kapasitas_kesimpulan,

                /*
                |--------------------------------------------------------------------------
                | KONDISI
                |--------------------------------------------------------------------------
                */

                'kondisi_usaha' => $request->kondisi_usaha,
                'kondisi_persaingan' => $request->kondisi_persaingan,
                'kondisi_pemasaran' => $request->kondisi_pemasaran,
                'kondisi_produksi' => $request->kondisi_produksi,
                'kondisi_kesimpulan' => $request->kondisi_kesimpulan,

                /*
                |--------------------------------------------------------------------------
                | KOLATERAL
                |--------------------------------------------------------------------------
                */

                'jenis_agunan' => $request->jenis_agunan,
                'status_kepemilikan' => $request->status_kepemilikan,
                'posisi_agunan' => $request->posisi_agunan,
                'asal_agunan' => $request->asal_agunan,
                'nilai_taksiran' => $this->normalizeNumber($request->nilai_taksiran),
                'prospek_penjualan' => $request->prospek_penjualan,
                'pajak' => $this->normalizeNumber($request->pajak),
                'keterangan_pajak' => $request->keterangan_pajak,
                'kolateral_kesimpulan' => $request->kolateral_kesimpulan,

                /*
                |--------------------------------------------------------------------------
                | HASIL AKHIR
                |--------------------------------------------------------------------------
                */

                'pendapatan' => $pendapatan,
                'pengeluaran' => $pengeluaran,
                'sisa_pendapatan' => $sisaPendapatan,
                'skor' => $skor,
                'status' => $status,
            ]);

            DB::commit();

            return redirect()
                ->route('evaluasi-kredit.index')
                ->with(
                    'success',
                    'Evaluasi kredit berhasil disimpan'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Terjadi kesalahan : ' . $e->getMessage()
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $evaluasi = EvaluasiKredit::with('anggota')
            ->findOrFail($id);

        return view('evaluasi.show', compact('evaluasi'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $evaluasi = EvaluasiKredit::findOrFail($id);

        $anggota = Anggota::orderBy('nama')->get();

        return view('evaluasi.edit', compact(
            'evaluasi',
            'anggota'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $evaluasi = EvaluasiKredit::findOrFail($id);

        $validated = $request->validate([

            'anggota_id' => 'required|exists:anggota,id',

        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | HITUNG ULANG
            |--------------------------------------------------------------------------
            */

            $pendapatan =
                $this->normalizeNumber($request->laba_bulanan);

            $pengeluaran =
                $this->normalizeNumber($request->modal_pinjaman)
                +
                $this->normalizeNumber($request->pajak);

            $sisaPendapatan =
                $pendapatan - $pengeluaran;

            if ($sisaPendapatan < 0) {
                $sisaPendapatan = 0;
            }

            $skor = $this->hitungSkor($request);

            $status = $this->hitungStatus($skor);

            /*
            |--------------------------------------------------------------------------
            | UPDATE
            |--------------------------------------------------------------------------
            */

            $evaluasi->update([

                'anggota_id' => $validated['anggota_id'],

                'etos_kerja' => $request->etos_kerja,
                'umur' => $this->normalizeNumber($request->umur),
                'lingkungan' => $request->lingkungan,
                'kebiasaan' => $request->kebiasaan,
                'keluarga' => $request->keluarga,
                'data_bank' => $request->data_bank,
                'keharmonisan' => $request->keharmonisan,
                'tanggung_jawab' => $request->tanggung_jawab,
                'ktp_sim' => $request->ktp_sim,
                'karakter_kesimpulan' => $request->karakter_kesimpulan,

                'usaha' => $request->usaha,
                'volume_usaha' => $this->normalizeNumber($request->volume_usaha),
                'modal_dimiliki' => $this->normalizeNumber($request->modal_dimiliki),
                'modal_sendiri' => $this->normalizeNumber($request->modal_sendiri),
                'modal_pinjaman' => $this->normalizeNumber($request->modal_pinjaman),
                'lama_usaha' => $request->lama_usaha,
                'sarana' => $request->sarana,
                'kapital_kesimpulan' => $request->kapital_kesimpulan,

                'kemampuan_usaha' => $request->kemampuan_usaha,
                'segmen_pasar' => $request->segmen_pasar,
                'prospek_usaha' => $request->prospek_usaha,
                'usaha_lain' => $request->usaha_lain,
                'laba_bulanan' => $this->normalizeNumber($request->laba_bulanan),
                'harta' => $this->normalizeNumber($request->harta),
                'keterangan_harta' => $request->keterangan_harta,
                'kapasitas_kesimpulan' => $request->kapasitas_kesimpulan,

                'kondisi_usaha' => $request->kondisi_usaha,
                'kondisi_persaingan' => $request->kondisi_persaingan,
                'kondisi_pemasaran' => $request->kondisi_pemasaran,
                'kondisi_produksi' => $request->kondisi_produksi,
                'kondisi_kesimpulan' => $request->kondisi_kesimpulan,

                'jenis_agunan' => $request->jenis_agunan,
                'status_kepemilikan' => $request->status_kepemilikan,
                'posisi_agunan' => $request->posisi_agunan,
                'asal_agunan' => $request->asal_agunan,
                'nilai_taksiran' => $this->normalizeNumber($request->nilai_taksiran),
                'prospek_penjualan' => $request->prospek_penjualan,
                'pajak' => $this->normalizeNumber($request->pajak),
                'keterangan_pajak' => $request->keterangan_pajak,
                'kolateral_kesimpulan' => $request->kolateral_kesimpulan,

                'pendapatan' => $pendapatan,
                'pengeluaran' => $pengeluaran,
                'sisa_pendapatan' => $sisaPendapatan,
                'skor' => $skor,
                'status' => $status,
            ]);

            DB::commit();

            return redirect()
                ->route('evaluasi-kredit.edit', $evaluasi->id)
                ->with(
                    'success',
                    'Evaluasi berhasil diupdate'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Terjadi kesalahan : ' . $e->getMessage()
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $evaluasi = EvaluasiKredit::findOrFail($id);

        $evaluasi->delete();

        return redirect()
            ->route('evaluasi-kredit.index')
            ->with(
                'success',
                'Evaluasi berhasil dihapus'
            );
    }
}