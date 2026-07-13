<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\PengajuanKredit;
use App\Models\Anggota;

class PengajuanKreditController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $data = PengajuanKredit::with('anggota')
            ->latest()
            ->get();

        return view('pengajuan.index', compact('data'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $anggota = Anggota::orderBy('nama')
            ->get();

        return view('pengajuan.create', compact('anggota'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'anggota_id'        => 'required|exists:anggota,id',

            'jumlah_pengajuan'  => 'required|numeric|min:0',

            'jangka_waktu'      => 'required|integer|min:1',
        ]);

        PengajuanKredit::create([

            // RELASI
            'anggota_id'         => $validated['anggota_id'],

            // DATA PENGAJUAN
            'jumlah_pengajuan'   => $validated['jumlah_pengajuan'],

            'terbilang'          => $request->terbilang,

            // USAHA
            'tujuan_usaha'       => $request->tujuan_usaha,

            'prospek_usaha'      => $request->prospek_usaha,

            // KEUANGAN
            'modal'              => $request->modal,

            'sumber_modal'       => $request->sumber_modal,

            'jumlah_karyawan'    => $request->jumlah_karyawan,

            'wilayah_usaha'      => $request->wilayah_usaha,

            'uang_tunai'         => $request->uang_tunai,

            'keuntungan_bulanan' => $request->keuntungan_bulanan,

            // ANGSURAN
            'jangka_waktu'       => $validated['jangka_waktu'],
        ]);

        return redirect()
            ->route('pengajuan-kredit.index')
            ->with(
                'success',
                'Pengajuan kredit berhasil ditambahkan'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $pengajuan = PengajuanKredit::with('anggota')
            ->findOrFail($id);

        return view('pengajuan.show', compact('pengajuan'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $pengajuan = PengajuanKredit::findOrFail($id);

        $anggota = Anggota::orderBy('nama')
            ->get();

        return view('pengajuan.edit', compact(
            'pengajuan',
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
        $pengajuan = PengajuanKredit::findOrFail($id);

        $validated = $request->validate([

            'anggota_id'        => 'required|exists:anggota,id',

            'jumlah_pengajuan'  => 'required|numeric|min:0',

            'jangka_waktu'      => 'required|integer|min:1',
        ]);

        $pengajuan->update([

            // RELASI
            'anggota_id'         => $validated['anggota_id'],

            // DATA PENGAJUAN
            'jumlah_pengajuan'   => $validated['jumlah_pengajuan'],

            'terbilang'          => $request->terbilang,

            // USAHA
            'tujuan_usaha'       => $request->tujuan_usaha,

            'prospek_usaha'      => $request->prospek_usaha,

            // KEUANGAN
            'modal'              => $request->modal,

            'sumber_modal'       => $request->sumber_modal,

            'jumlah_karyawan'    => $request->jumlah_karyawan,

            'wilayah_usaha'      => $request->wilayah_usaha,

            'uang_tunai'         => $request->uang_tunai,

            'keuntungan_bulanan' => $request->keuntungan_bulanan,

            // ANGSURAN
            'jangka_waktu'       => $validated['jangka_waktu'],
        ]);

        return redirect()
            ->route('pengajuan-kredit.index')
            ->with(
                'success',
                'Pengajuan kredit berhasil diperbarui'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $pengajuan = PengajuanKredit::findOrFail($id);

        $pengajuan->delete();

        return redirect()
            ->route('pengajuan-kredit.index')
            ->with(
                'success',
                'Pengajuan kredit berhasil dihapus'
            );
    }
}