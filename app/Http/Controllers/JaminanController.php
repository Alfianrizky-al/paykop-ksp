<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jaminan;
use App\Models\Anggota;

class JaminanController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $data = Jaminan::with('anggota')
            ->latest()
            ->get();

        return view('jaminan.index', compact('data'));
    }

    // ================= CREATE =================
    public function create()
    {
        $anggota = Anggota::all();

        return view('jaminan.create', compact('anggota'));
    }

    // ================= STORE (MULTI JAMINAN) =================
    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'nama' => 'required|array',
            'nama.*' => 'required|string|max:255',
            'nilai_taksiran' => 'required|array',
            'nilai_taksiran.*' => 'required|numeric|min:0',
        ]);

        foreach ($request->nama as $i => $nama) {
            Jaminan::create([
                'anggota_id' => $request->anggota_id,
                'nama' => $nama,
                'nilai_taksiran' => $request->nilai_taksiran[$i],
            ]);
        }

        return redirect()->route('jaminan.index')
            ->with('success', 'Jaminan berhasil ditambahkan');
    }

    // ================= SHOW =================
    public function show($id)
    {
        $jaminan = Jaminan::with('anggota')->findOrFail($id);

        return view('jaminan.show', compact('jaminan'));
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $jaminan = Jaminan::findOrFail($id);
        $anggota = Anggota::all();

        return view('jaminan.edit', compact('jaminan', 'anggota'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $jaminan = Jaminan::findOrFail($id);

        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'nama' => 'required|string|max:255',
            'nilai_taksiran' => 'required|numeric|min:0',
        ]);

        $jaminan->update($validated);

        return redirect()->route('jaminan.index')
            ->with('success', 'Jaminan berhasil diupdate');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $jaminan = Jaminan::findOrFail($id);
        $jaminan->delete();

        return redirect()->route('jaminan.index')
            ->with('success', 'Jaminan berhasil dihapus');
    }
}