<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $data = Pegawai::latest()->get();

        return view('pegawai.index', compact('data'));
    }

    // ================= CREATE =================
    public function create()
    {
        return view('pegawai.create');
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik'        => 'required|string|max:50|unique:pegawai,nik',
            'nama'       => 'required|string|max:255',
            'jabatan'    => 'required|string|max:100', // ✅ TEXT WAJIB
            'golongan'   => 'nullable|string|max:50',
            'gaji_pokok' => 'required|numeric|min:0',
        ]);

        Pegawai::create([
            'nik'        => $validated['nik'],
            'nama'       => $validated['nama'],
            'jabatan'    => strtoupper(trim($validated['jabatan'])), // 🔥 rapikan
            'golongan'   => $validated['golongan'] ?? null,
            'gaji_pokok' => $validated['gaji_pokok'],
            'status'     => 'aktif',
        ]);

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Pegawai berhasil ditambahkan');
    }

    // ================= EDIT =================
    public function edit(int $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        return view('pegawai.edit', compact('pegawai'));
    }

    // ================= UPDATE =================
    public function update(Request $request, int $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $validated = $request->validate([
            'nik'        => 'required|string|max:50|unique:pegawai,nik,' . $id,
            'nama'       => 'required|string|max:255',
            'jabatan'    => 'required|string|max:100',
            'golongan'   => 'nullable|string|max:50',
            'gaji_pokok' => 'required|numeric|min:0',
        ]);

        $pegawai->update([
            'nik'        => $validated['nik'],
            'nama'       => $validated['nama'],
            'jabatan'    => strtoupper(trim($validated['jabatan'])),
            'golongan'   => $validated['golongan'] ?? null,
            'gaji_pokok' => $validated['gaji_pokok'],
        ]);

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data berhasil diupdate');
    }

    // ================= DELETE =================
    public function destroy(int $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        if ($pegawai->anggota()->exists()) {
            return back()->with('error', 'Pegawai masih digunakan oleh anggota');
        }

        $pegawai->delete();

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data berhasil dihapus');
    }
}