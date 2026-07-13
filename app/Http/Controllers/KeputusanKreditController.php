<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KeputusanKredit;
use App\Models\Anggota;

class KeputusanKreditController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $data = KeputusanKredit::with('anggota')
                    ->latest()
                    ->get();

        return view('keputusan.index', compact('data'));
    }

    // ================= CREATE =================
    public function create()
    {
        $anggota = Anggota::orderBy('nama')->get();

        return view('keputusan.create', compact('anggota'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $validated = $request->validate([

            'anggota_id'        => 'required|exists:anggota,id',

            'kelayakan'         => 'required|string',

            'kemampuan_bayar'   => 'required|numeric|min:0',

            'besar_pinjaman'    => 'required|numeric|min:0',

            'tanggal_realisasi' => 'required|date',

            'jumlah_realisasi'  => 'required|numeric|min:0',

            'angsuran'          => 'required|numeric|min:0',

            'jangka_waktu'      => 'required|integer|min:1',

            'catatan'           => 'nullable|string',

        ]);

        KeputusanKredit::create($validated);

        return redirect()
            ->route('keputusan-kredit.index')
            ->with(
                'success',
                'Keputusan kredit berhasil disimpan'
            );
    }

    // ================= SHOW =================
    public function show($id)
    {
        $data = KeputusanKredit::with('anggota')
                    ->findOrFail($id);

        return view('keputusan.show', compact('data'));
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $data = KeputusanKredit::with('anggota')
                    ->findOrFail($id);

        $anggota = Anggota::orderBy('nama')->get();

        return view('keputusan.edit', compact(
            'data',
            'anggota'
        ));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $data = KeputusanKredit::findOrFail($id);

        $validated = $request->validate([

            'anggota_id'        => 'required|exists:anggota,id',

            'kelayakan'         => 'required|string',

            'kemampuan_bayar'   => 'required|numeric|min:0',

            'besar_pinjaman'    => 'required|numeric|min:0',

            'tanggal_realisasi' => 'required|date',

            'jumlah_realisasi'  => 'required|numeric|min:0',

            'angsuran'          => 'required|numeric|min:0',

            'jangka_waktu'      => 'required|integer|min:1',

            'catatan'           => 'nullable|string',

        ]);

        $data->update($validated);

        return redirect()
            ->route('keputusan-kredit.index')
            ->with(
                'success',
                'Keputusan kredit berhasil diupdate'
            );
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $data = KeputusanKredit::findOrFail($id);

        $data->delete();

        return redirect()
            ->route('keputusan-kredit.index')
            ->with(
                'success',
                'Keputusan kredit berhasil dihapus'
            );
    }
}