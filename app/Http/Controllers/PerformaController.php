<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Performa;

class PerformaController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
    {
        $query = Performa::with('pegawai');

        // ===== FILTER (dipakai oleh gaji) =====
        if ($request->filled('pegawai_id')) {
            $query->where('pegawai_id', $request->pegawai_id);
        }

        if ($request->filled('periode_bulan')) {
            $query->where('periode_bulan', $request->periode_bulan);
        }

        $data = $query->latest()->get();

        return response()->json($data);
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pegawai_id'     => 'required|exists:pegawai,id',
            'periode_bulan'  => 'required|date_format:Y-m',
            'jumlah_anggota' => 'required|integer|min:0',
        ]);

        // ===== CEK DUPLIKASI =====
        $exists = Performa::where('pegawai_id', $validated['pegawai_id'])
            ->where('periode_bulan', $validated['periode_bulan'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Performa bulan ini sudah ada'
            ], 422);
        }

        // ===== SIMPAN =====
        $data = Performa::create([
            'pegawai_id'     => $validated['pegawai_id'],
            'periode_bulan'  => $validated['periode_bulan'],
            'jumlah_anggota' => (int) $validated['jumlah_anggota'],
        ]);

        return response()->json($data, 201);
    }

    // ================= SHOW =================
    public function show($id)
    {
        $data = Performa::with('pegawai')->findOrFail($id);
        return response()->json($data);
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $performa = Performa::findOrFail($id);

        $validated = $request->validate([
            'jumlah_anggota' => 'required|integer|min:0',
        ]);

        $performa->update([
            'jumlah_anggota' => (int) $validated['jumlah_anggota'],
        ]);

        return response()->json($performa);
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $performa = Performa::find($id);

        if (!$performa) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $performa->delete();

        return response()->json([
            'message' => 'Performa berhasil dihapus'
        ]);
    }
}