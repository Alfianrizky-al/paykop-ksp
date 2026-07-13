<?php

namespace App\Http\Controllers;

use App\Models\Gaji;
use App\Models\Pegawai;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| PDF
|--------------------------------------------------------------------------
*/

use Barryvdh\DomPDF\Facade\Pdf;

class GajiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $data = Gaji::with('pegawai')
            ->latest()
            ->get();

        return view('gaji.index', compact('data'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $pegawai = Pegawai::orderBy('nama')->get();

        return view('gaji.create', compact('pegawai'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'pegawai_id'         => 'required|exists:pegawai,id',
            'periode_bulan'      => 'required',
            'gaji_pokok'         => 'required|numeric|min:0',

            'rate_tunjangan'     => 'nullable|numeric|min:0',
            'jumlah_anggota'     => 'nullable|numeric|min:0',

            'tabita_persen'      => 'nullable|numeric|min:0',
            'piutang'            => 'nullable|numeric|min:0',
            'makan'              => 'nullable|numeric|min:0',
            'lain_lain'          => 'nullable|numeric|min:0',

        ]);

        /*
        |--------------------------------------------------------------------------
        | PERHITUNGAN FINAL
        |--------------------------------------------------------------------------
        */

        $gajiPokok = (float) $request->gaji_pokok;

        $rateTunjangan = (float) ($request->rate_tunjangan ?? 0);

        $jumlahAnggota = (float) ($request->jumlah_anggota ?? 0);

        $tabitaPersen = (float) ($request->tabita_persen ?? 0);

        $piutang = (float) ($request->piutang ?? 0);

        $makan = (float) ($request->makan ?? 0);

        $lainLain = (float) ($request->lain_lain ?? 0);

        /*
        |--------------------------------------------------------------------------
        | TUNJANGAN KINERJA
        |--------------------------------------------------------------------------
        */

        $tunjanganKinerja =
            $rateTunjangan * $jumlahAnggota;

        /*
        |--------------------------------------------------------------------------
        | TABITA
        |--------------------------------------------------------------------------
        */

        $tabita =
            $gajiPokok * ($tabitaPersen / 100);

        /*
        |--------------------------------------------------------------------------
        | TOTAL POTONGAN
        |--------------------------------------------------------------------------
        */

        $totalPotongan =
            $tabita +
            $piutang +
            $makan +
            $lainLain;

        /*
        |--------------------------------------------------------------------------
        | GAJI BERSIH
        |--------------------------------------------------------------------------
        */

        $gajiBersih =
            ($gajiPokok + $tunjanganKinerja)
            -
            $totalPotongan;

        if ($gajiBersih < 0) {

            $gajiBersih = 0;
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN DATA
        |--------------------------------------------------------------------------
        */

        Gaji::create([

            'pegawai_id'          => $request->pegawai_id,
            'periode_bulan'       => $request->periode_bulan,

            'gaji_pokok'          => $gajiPokok,

            // TUNJANGAN
            'rate_tunjangan'      => $rateTunjangan,
            'jumlah_anggota'      => $jumlahAnggota,
            'tunjangan_kinerja'   => $tunjanganKinerja,

            // POTONGAN
            'tabita_persen'       => $tabitaPersen,
            'tabita'              => $tabita,

            'piutang'             => $piutang,
            'makan'               => $makan,
            'lain_lain'           => $lainLain,

            // FINAL
            'gaji_bersih'         => $gajiBersih,

        ]);

        return redirect()
            ->route('gaji.index')
            ->with(
                'success',
                'Data gaji berhasil disimpan'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $gaji = Gaji::with('pegawai')
            ->findOrFail($id);

        return view('gaji.show', compact('gaji'));
    }

    /*
    |--------------------------------------------------------------------------
    | SLIP PDF
    |--------------------------------------------------------------------------
    */

    public function slip($id)
    {
        $gaji = Gaji::with('pegawai')
            ->findOrFail($id);

        $pdf = Pdf::loadView(
            'gaji.slip',
            compact('gaji')
        )->setPaper('A4', 'portrait');

        return $pdf->stream(
            'slip-gaji-' .
            str_replace(' ', '-', $gaji->pegawai->nama) .
            '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $gaji = Gaji::findOrFail($id);

        $gaji->delete();

        return redirect()
            ->route('gaji.index')
            ->with(
                'success',
                'Data gaji berhasil dihapus'
            );
    }
}