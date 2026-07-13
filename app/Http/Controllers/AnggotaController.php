<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Anggota;
use App\Models\Pegawai;
use App\Models\Simpanan;

class AnggotaController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $data = Anggota::with([
            'pegawai',
            'pinjaman',
            'simpanan'
        ])
        ->latest()
        ->get();

        return view('anggota.index', compact('data'));
    }

    // ================= CREATE =================
    public function create()
    {
        $pegawai = Pegawai::orderBy('nama')->get();
        return view('anggota.create', compact('pegawai'));
    }

    // ================= STORE =================
public function store(Request $request)
{
    $validated = $request->validate([
        'no_anggota'    => 'required|unique:anggota,no_anggota',
        'nama'          => 'required|string|max:255',
        'nama_ibu'      => 'nullable|string|max:255',
        'tempat_lahir'  => 'nullable|string|max:100',
        'tanggal_lahir' => 'nullable|date',
        'no_ktp'        => 'nullable|string|max:50',
        'alamat'        => 'nullable|string',
        'kecamatan'     => 'nullable|string',
        'kabupaten'     => 'nullable|string',
        'pekerjaan'     => 'nullable|string',
        'bidang_usaha'  => 'nullable|string',
        'resort'        => 'nullable|string',
        'no_rekening'   => 'nullable|string',
        'pegawai_id'    => 'required|exists:pegawai,id',

        // SIMPANAN
        'simpanan_pokok'  => 'required|numeric|min:0',
        'simpanan_wajib'  => 'required|numeric|min:0',
        'simpanan_khusus' => 'required|numeric|min:0',
    ]);

    DB::transaction(function () use ($request, $validated) {

        // ===== SIMPAN ANGGOTA =====
        $anggota = Anggota::create([
            'no_anggota'    => $validated['no_anggota'],
            'nama'          => $validated['nama'],
            'nama_ibu'      => $validated['nama_ibu'] ?? null,
            'tempat_lahir'  => $validated['tempat_lahir'] ?? null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'no_ktp'        => $validated['no_ktp'] ?? null,
            'alamat'        => $validated['alamat'] ?? null,
            'kecamatan'     => $validated['kecamatan'] ?? null,
            'kabupaten'     => $validated['kabupaten'] ?? null,
            'pekerjaan'     => $validated['pekerjaan'] ?? null,
            'bidang_usaha'  => $validated['bidang_usaha'] ?? null,
            'resort'        => $validated['resort'] ?? null,
            'no_rekening'   => $validated['no_rekening'] ?? null,
            'pegawai_id'    => $validated['pegawai_id'],
        ]);

        // ===== UPLOAD DOKUMEN =====
        if ($request->hasFile('dokumen')) {
            $files = [];

            foreach ($request->file('dokumen') as $file) {
                $files[] = $file->store('dokumen', 'public');
            }

            $anggota->update([
                'dokumen' => json_encode($files)
            ]);
        }

        // ===== SIMPANAN (FIX FINAL - 3 ROW) =====
        Simpanan::create([
            'anggota_id' => $anggota->id,
            'jenis'      => 'pokok',
            'nominal'    => $validated['simpanan_pokok'],
            'tanggal'    => now(),
        ]);

        Simpanan::create([
            'anggota_id' => $anggota->id,
            'jenis'      => 'wajib',
            'nominal'    => $validated['simpanan_wajib'],
            'tanggal'    => now(),
        ]);

        Simpanan::create([
            'anggota_id' => $anggota->id,
            'jenis'      => 'khusus',
            'nominal'    => $validated['simpanan_khusus'],
            'tanggal'    => now(),
        ]);
    });

    return redirect()
        ->route('anggota.index')
        ->with('success', 'Anggota & simpanan berhasil disimpan');
}

    // ================= EDIT =================
    public function edit(int $id)
    {
        $anggota = Anggota::findOrFail($id);
        $pegawai = Pegawai::orderBy('nama')->get();

        return view('anggota.edit', compact('anggota', 'pegawai'));
    }

    // ================= UPDATE =================
public function update(Request $request, int $id)
{
    $anggota = Anggota::findOrFail($id);

    $validated = $request->validate([

        'no_anggota'    => 'required|unique:anggota,no_anggota,' . $id,
        'nama'          => 'required|string|max:255',
        'nama_ibu'      => 'nullable|string|max:255',
        'tempat_lahir'  => 'nullable|string|max:100',
        'tanggal_lahir' => 'nullable|date',
        'no_ktp'        => 'nullable|string|max:50',
        'alamat'        => 'nullable|string',
        'kecamatan'     => 'nullable|string',
        'kabupaten'     => 'nullable|string',
        'pekerjaan'     => 'nullable|string',
        'bidang_usaha'  => 'nullable|string',
        'resort'        => 'nullable|string',
        'no_rekening'   => 'nullable|string',

        'pegawai_id'    => 'required|exists:pegawai,id',

        // SIMPANAN
        'simpanan_pokok'  => 'required|numeric|min:0',
        'simpanan_wajib'  => 'required|numeric|min:0',
        'simpanan_khusus' => 'required|numeric|min:0',

    ]);

    DB::transaction(function () use ($request, $anggota, $validated) {

        /*
        |--------------------------------------------------------------------------
        | UPDATE DATA ANGGOTA
        |--------------------------------------------------------------------------
        */

        $anggota->update([

            'no_anggota'    => $validated['no_anggota'],
            'nama'          => $validated['nama'],
            'nama_ibu'      => $validated['nama_ibu'] ?? null,
            'tempat_lahir'  => $validated['tempat_lahir'] ?? null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'no_ktp'        => $validated['no_ktp'] ?? null,
            'alamat'        => $validated['alamat'] ?? null,
            'kecamatan'     => $validated['kecamatan'] ?? null,
            'kabupaten'     => $validated['kabupaten'] ?? null,
            'pekerjaan'     => $validated['pekerjaan'] ?? null,
            'bidang_usaha'  => $validated['bidang_usaha'] ?? null,
            'resort'        => $validated['resort'] ?? null,
            'no_rekening'   => $validated['no_rekening'] ?? null,
            'pegawai_id'    => $validated['pegawai_id'],

        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE DOKUMEN
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('dokumen')) {

            $files = [];

            foreach ($request->file('dokumen') as $file) {

                $files[] = $file->store('dokumen', 'public');
            }

            $anggota->update([
                'dokumen' => json_encode($files)
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE SIMPANAN
        |--------------------------------------------------------------------------
        */

        Simpanan::updateOrCreate(
            [
                'anggota_id' => $anggota->id,
                'jenis'      => 'pokok',
            ],
            [
                'nominal'    => $validated['simpanan_pokok'],
                'tanggal'    => now(),
            ]
        );

        Simpanan::updateOrCreate(
            [
                'anggota_id' => $anggota->id,
                'jenis'      => 'wajib',
            ],
            [
                'nominal'    => $validated['simpanan_wajib'],
                'tanggal'    => now(),
            ]
        );

        Simpanan::updateOrCreate(
            [
                'anggota_id' => $anggota->id,
                'jenis'      => 'khusus',
            ],
            [
                'nominal'    => $validated['simpanan_khusus'],
                'tanggal'    => now(),
            ]
        );

    });

    return redirect()
        ->route('anggota.index')
        ->with('success', 'Data anggota berhasil diupdate');
}

    // ================= SHOW =================
    public function show(int $id)
    {
        $anggota = Anggota::with([
            'pegawai',
            'pinjaman.pegawai',
            'pinjaman.angsuran',
            'simpanan'
        ])->findOrFail($id);

        return view('anggota.show', compact('anggota'));
    }

    // ================= DELETE =================
    public function destroy(int $id)
    {
        $anggota = Anggota::with([
            'pinjaman.angsuran',
            'simpanan',
        ])->findOrFail($id);

        DB::transaction(function () use ($anggota) {

            // PINJAMAN
            foreach ($anggota->pinjaman as $pinjaman) {
                $pinjaman->angsuran()->delete();
                $pinjaman->delete();
            }

            // SIMPANAN
            if ($anggota->simpanan) {
                $anggota->simpanan()->delete();
            }

            // ANGGOTA
            $anggota->delete();
        });

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus');
    }
}