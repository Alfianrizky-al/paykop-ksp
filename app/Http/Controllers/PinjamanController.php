<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\Pinjaman;
use App\Models\Anggota;
use App\Models\Pegawai;
use App\Models\Angsuran;

class PinjamanController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $data = Pinjaman::with([
            'anggota',
            'pegawai'
        ])
        ->latest()
        ->get();

        return view('pinjaman.index', compact('data'));
    }

    // ================= CREATE =================
    public function create()
    {
        $anggota = Anggota::orderBy('nama')->get();

        $pegawai = Pegawai::orderBy('nama')->get();

        return view('pinjaman.create', compact(
            'anggota',
            'pegawai'
        ));
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        $anggota = Anggota::orderBy('nama')->get();

        $pegawai = Pegawai::orderBy('nama')->get();

        return view('pinjaman.edit', compact(
            'pinjaman',
            'anggota',
            'pegawai'
        ));
    }

    // ================= AKAD =================
    public function akad(Pinjaman $pinjaman)
    {
        $pinjaman->load([
            'anggota',
            'pegawai'
        ]);

        return view('pinjaman.akad', compact('pinjaman'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([

            'anggota_id' => 'required|exists:anggota,id',

            'pegawai_id' => 'required|exists:pegawai,id',

            'jumlah_pinjaman' => 'required|numeric|min:1',

            'program' => 'required|in:10,20',

            'jasa_persen' => 'required|numeric|min:0',

            // PROVISI
            'provisi_persen' => 'nullable|numeric|min:0',

            'simpanan_pokok' => 'nullable|numeric|min:0',

            'simpanan_wajib' => 'nullable|numeric|min:0',

            'simpanan_khusus' => 'nullable|numeric|min:0',

            'tanggal_droping' => 'nullable|date',

            'no_rekening' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {

            // ================= NILAI =================
            $jumlah =
                (float) $request->jumlah_pinjaman;

            $program =
                (int) $request->program;

            $jasaPersen =
                (float) $request->jasa_persen;

            // ================= PROVISI =================
            $provisiPersen =
                (float) ($request->provisi_persen ?? 0);

            $provisi =
                $jumlah * ($provisiPersen / 100);

            // ================= SIMPANAN =================
            $simpananPokok =
                (float) ($request->simpanan_pokok ?? 0);

            $simpananWajib =
                (float) ($request->simpanan_wajib ?? 0);

            $simpananKhusus =
                (float) ($request->simpanan_khusus ?? 0);

            // ================= HITUNG =================

            // POKOK / BULAN
            $angsuranPokok =
                $jumlah / $program;

            // JASA / BULAN
            $angsuranJasa =
                $jumlah * ($jasaPersen / 100);

            // TOTAL / BULAN
            $totalAngsuran =
                $angsuranPokok +
                $angsuranJasa;

            // TOTAL POTONGAN
            $totalPotongan =
                $provisi +
                $simpananPokok +
                $simpananWajib +
                $simpananKhusus;

            // JUMLAH DITERIMA
            $jumlahDiterima =
                $jumlah -
                $totalPotongan;

            if ($jumlahDiterima < 0) {
                $jumlahDiterima = 0;
            }

            // ================= TANGGAL =================
            $tanggalDropping =
                $request->tanggal_droping
                ? Carbon::parse($request->tanggal_droping)
                : now();

            // ================= SIMPAN PINJAMAN =================
            $pinjaman = Pinjaman::create([

                // RELASI
                'anggota_id' => $request->anggota_id,

                'pegawai_id' => $request->pegawai_id,

                // DB ASLI
                'jumlah' => $jumlah,

                'jumlah_pinjaman' => $jumlah,

                'status' => 'berjalan',

                'tanggal' => now(),

                // PROGRAM
                'program' => $program,

                'jasa_persen' => $jasaPersen,

                // PROVISI
                'provisi_persen' => $provisiPersen,

                'provisi' => $provisi,

                // ANGSURAN
                'angsuran_pokok' => $angsuranPokok,

                'angsuran_jasa' => $angsuranJasa,

                'total_angsuran' => $totalAngsuran,

                // SIMPANAN
                'simpanan_pokok' => $simpananPokok,

                'simpanan_wajib' => $simpananWajib,

                'simpanan_khusus' => $simpananKhusus,

                // FINAL
                'jumlah_diterima' => $jumlahDiterima,

                'sisa_pinjaman' => $jumlah,

                'bulan_berjalan' => 0,

                // OPTIONAL
                'no_rekening' => $request->no_rekening,

                // TANGGAL
                'tanggal_droping' => $tanggalDropping,

                'tanggal_jatuh_tempo' =>
                    $tanggalDropping
                        ->copy()
                        ->addMonths($program),
            ]);

            // ================= GENERATE ANGSURAN =================
            for ($i = 1; $i <= $program; $i++) {

                $jatuhTempo =
                    $tanggalDropping
                        ->copy()
                        ->addMonths($i);

                Angsuran::create([

                    'pinjaman_id' => $pinjaman->id,

                    'angsuran_ke' => $i,

                    'pokok' => $angsuranPokok,

                    'jasa' => $angsuranJasa,

                    'total_bayar' => $totalAngsuran,

                    'tanggal_jatuh_tempo' => $jatuhTempo,

                    'denda' => 0,

                    'status' => 'belum',
                ]);
            }

            DB::commit();

            return redirect()
                ->route('pinjaman.index')
                ->with('success', 'Pinjaman berhasil dibuat');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withErrors([
                    'error' => 'Terjadi kesalahan saat membuat pinjaman'
                ])
                ->withInput();
        }
    }

    // ================= SHOW =================
    public function show(Pinjaman $pinjaman)
    {
        $pinjaman->load([
            'anggota',
            'pegawai',
            'angsuran'
        ]);

        return view('pinjaman.show', compact('pinjaman'));
    }

    // ================= HISTORY =================
    public function history(Pinjaman $pinjaman)
    {
        $pinjaman->load('angsuran');

        return view('pinjaman.history', compact('pinjaman'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $pinjaman = Pinjaman::with('angsuran')->findOrFail($id);

        $request->validate([

            'anggota_id' => 'required|exists:anggota,id',

            'pegawai_id' => 'required|exists:pegawai,id',

            'jumlah_pinjaman' => 'required|numeric|min:1',

            'program' => 'required|in:10,20',

            'jasa_persen' => 'required|numeric|min:0',

            'provisi_persen' => 'nullable|numeric|min:0',

            'simpanan_pokok' => 'nullable|numeric|min:0',

            'simpanan_wajib' => 'nullable|numeric|min:0',

            'simpanan_khusus' => 'nullable|numeric|min:0',

            'tanggal_droping' => 'nullable|date',

            'no_rekening' => 'nullable|string|max:255',

            'status' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {

            $jumlah = (float) $request->jumlah_pinjaman;
            $program = (int) $request->program;
            $jasaPersen = (float) $request->jasa_persen;

            $provisiPersen = (float) ($request->provisi_persen ?? 0);
            $provisi = $jumlah * ($provisiPersen / 100);

            $simpananPokok = (float) ($request->simpanan_pokok ?? 0);
            $simpananWajib = (float) ($request->simpanan_wajib ?? 0);
            $simpananKhusus = (float) ($request->simpanan_khusus ?? 0);

            $angsuranPokok = $jumlah / $program;
            $angsuranJasa = $jumlah * ($jasaPersen / 100);
            $totalAngsuran = $angsuranPokok + $angsuranJasa;

            $totalPotongan = $provisi + $simpananPokok + $simpananWajib + $simpananKhusus;

            $jumlahDiterima = $jumlah - $totalPotongan;

            if ($jumlahDiterima < 0) {
                $jumlahDiterima = 0;
            }

            $tanggalDropping = $request->tanggal_droping
                ? Carbon::parse($request->tanggal_droping)
                : ($pinjaman->tanggal_droping ?? $pinjaman->tanggal ?? now());

            $totalPokokTerbayar = (float) $pinjaman->angsuran
                ->where('status', 'sudah')
                ->sum('pokok');

            $sisaPokok = max(0, $jumlah - $totalPokokTerbayar);

            $pinjaman->update([

                'anggota_id' => $request->anggota_id,

                'pegawai_id' => $request->pegawai_id,

                'jumlah' => $jumlah,

                'jumlah_pinjaman' => $jumlah,

                'program' => $program,

                'jasa_persen' => $jasaPersen,

                'provisi_persen' => $provisiPersen,

                'provisi' => $provisi,

                'angsuran_pokok' => $angsuranPokok,

                'angsuran_jasa' => $angsuranJasa,

                'total_angsuran' => $totalAngsuran,

                'simpanan_pokok' => $simpananPokok,

                'simpanan_wajib' => $simpananWajib,

                'simpanan_khusus' => $simpananKhusus,

                'jumlah_diterima' => $jumlahDiterima,

                'sisa_pinjaman' => $sisaPokok,

                'no_rekening' => $request->no_rekening,

                'tanggal_droping' => $tanggalDropping,

                'tanggal_jatuh_tempo' => $tanggalDropping
                    ->copy()
                    ->addMonths($program),

                'status' => $request->status ?? $pinjaman->status ?? 'berjalan',
            ]);

            // Sinkronkan nominal angsuran yang belum dibayar
            $angsuranBelum = $pinjaman->angsuran()
                ->belumBayar()
                ->orderBy('angsuran_ke')
                ->get();

            foreach ($angsuranBelum as $angsuran) {

                $angsuran->update([

            // Nominal baru
            'pokok' => $angsuranPokok,

            'jasa' => $angsuranJasa,

            'total_bayar' => $totalAngsuran,

            // Jatuh tempo baru mengikuti tanggal dropping
            'tanggal_jatuh_tempo' => $tanggalDropping
            ->copy()
            ->addMonths($angsuran->angsuran_ke),

    ]);
}


            DB::commit();

            return redirect()
                ->route('pinjaman.show', $pinjaman->id)
                ->with('success', 'Pinjaman berhasil diupdate');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withErrors([
                    'error' => 'Terjadi kesalahan saat memperbarui pinjaman: ' . $e->getMessage(),
                ])
                ->withInput();
        }
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        DB::transaction(function () use ($pinjaman) {

            // HAPUS ANGSURAN
            $pinjaman->angsuran()->delete();

            // HAPUS PINJAMAN
            $pinjaman->delete();
        });

        return redirect()
            ->route('pinjaman.index')
            ->with('success', 'Pinjaman berhasil dihapus');
    }
}