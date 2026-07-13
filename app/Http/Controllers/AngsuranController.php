<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

use App\Models\Angsuran;
use App\Models\Pinjaman;

class AngsuranController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;
        $kategori = $request->get('kategori', 'semua');
        $search = $request->search;

        $baseQuery = Angsuran::query();
        $this->applyPeriodeFilter($baseQuery, $request, $tanggalAwal, $tanggalAkhir);

        $counts = [
            'semua' => (clone $baseQuery)->count(),
            'lunas' => (clone $baseQuery)->where('status', 'sudah')->count(),
            'berjalan' => (clone $baseQuery)->where('status', 'belum')->count(),
            'denda' => (clone $baseQuery)->where(function ($query) {
                $this->applyDendaFilter($query);
            })->count(),
        ];

        $query = Angsuran::with([
            'pinjaman.anggota',
            'pinjaman.pegawai',
        ]);

        if ($search) {
        $query->whereHas('pinjaman.anggota', function ($q) use ($search) {

        $q->where('nama', 'like', '%' . $search . '%')
          ->orWhere('no_anggota', 'like', '%' . $search . '%');

        });
    }

        $this->applyPeriodeFilter($query, $request, $tanggalAwal, $tanggalAkhir);
        $this->applyKategoriFilter($query, $kategori);

        $data = $query
            ->orderBy('tanggal_jatuh_tempo')
            ->orderBy('angsuran_ke')
            ->get()
            ->map(function ($item) {
                $item->telat_hari = $this->hitungTelatHari($item);

                return $item;
            });

        return view('angsuran.index', compact(
            'data',
            'tanggalAwal',
            'tanggalAkhir',
            'kategori',
            'counts',
            'search'
        ));
    }

    private function applyPeriodeFilter($query, Request $request, ?string $tanggalAwal, ?string $tanggalAkhir): void
    {
        if ($tanggalAwal || $tanggalAkhir) {

            if ($tanggalAwal && $tanggalAkhir) {

                $awal = Carbon::parse($tanggalAwal)->startOfDay();
                $akhir = Carbon::parse($tanggalAkhir)->endOfDay();

                if ($awal->gt($akhir)) {
                    [$awal, $akhir] = [$akhir, $awal];
                }

                $query->whereBetween('tanggal_jatuh_tempo', [$awal, $akhir]);

            } elseif ($tanggalAwal) {

                $query->whereDate(
                    'tanggal_jatuh_tempo',
                    '>=',
                    Carbon::parse($tanggalAwal)
                );

            } else {

                $query->whereDate(
                    'tanggal_jatuh_tempo',
                    '<=',
                    Carbon::parse($tanggalAkhir)
                );
            }

        } elseif ($request->periode) {

            $query->whereRaw(
                "DATE_FORMAT(tanggal_jatuh_tempo, '%Y-%m') = ?",
                [$request->periode]
            );
        }
    }

    private function applyKategoriFilter($query, string $kategori): void
    {
        match ($kategori) {
            'lunas' => $query->where('status', 'sudah'),
            'berjalan' => $query->where('status', 'belum'),
            'denda' => $query->where(function ($subQuery) {
                $this->applyDendaFilter($subQuery);
            }),
            default => null,
        };
    }

    private function applyDendaFilter($query): void
    {
        $query->where('denda', '>', 0)
            ->orWhere(function ($subQuery) {
                $subQuery->where('status', 'belum')
                    ->whereDate('tanggal_jatuh_tempo', '<', now())
                    ->whereRaw('DATEDIFF(?, tanggal_jatuh_tempo) >= 8', [now()->toDateString()]);
            });
    }

    private function hitungTelatHari(Angsuran $item): int
    {
        if (! is_null($item->hari_telat)) {
            return (int) $item->hari_telat;
        }

        $today = Carbon::now();

        if (
            $item->status == 'belum'
            && $item->tanggal_jatuh_tempo
            && $today->gt($item->tanggal_jatuh_tempo)
        ) {
            return $item->tanggal_jatuh_tempo->diffInDays($today);
        }

        return 0;
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN PERIODE
    |--------------------------------------------------------------------------
    */

    public function periode(Request $request)
    {
        $periode = $request->periode
            ?? now()->format('Y-m');

        $data = Angsuran::with([
            'pinjaman.anggota',
            'pinjaman.pegawai'
        ])
        ->whereRaw(
            "DATE_FORMAT(tanggal_jatuh_tempo, '%Y-%m') = ?",
            [$periode]
        )
        ->orderBy('tanggal_jatuh_tempo')
        ->orderBy('angsuran_ke')
        ->get()
        ->map(function ($item) {

            $today = Carbon::now();

            $telatHari = 0;

            if (
                $item->status == 'belum'
                &&
                $item->tanggal_jatuh_tempo
                &&
                $today->gt($item->tanggal_jatuh_tempo)
            ) {

                $telatHari = $item->tanggal_jatuh_tempo
                    ->diffInDays($today);
            }

            $item->telat_hari = $telatHari;

            return $item;
        });

        return view('angsuran.periode', compact(
            'data',
            'periode'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM BAYAR
    |--------------------------------------------------------------------------
    */

    public function create($id = null)
    {
        /*
        |--------------------------------------------------------------------------
        | SUPPORT RESOURCE ROUTE
        |--------------------------------------------------------------------------
        |
        | /angsuran/create
        | /angsuran/create?id=1
        | /angsuran/1/edit-style
        |
        */

        $id = $id ?? request('id');

        $angsuran = null;

        // ================= DETAIL ANGSURAN =================
        if ($id) {

            $angsuran = Angsuran::with([
                'pinjaman.anggota',
                'pinjaman.pegawai'
            ])->findOrFail($id);
        }

        // ================= LIST UNTUK DROPDOWN =================
        $listAngsuran = Angsuran::with([
                'pinjaman.anggota',
                'pinjaman.pegawai'
            ])
            ->where('status', 'belum')
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        return view('angsuran.create', compact(
            'angsuran',
            'listAngsuran'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES BAYAR
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
{
    $request->validate([

        'id' => 'required|exists:angsuran,id',

        'tanggal_bayar' => 'nullable|date',

        'metode_pembayaran' => 'required|in:Tunai,Transfer',

        'nomor_referensi' => 'nullable|string|max:100',

        'bukti_transfer' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',

        'denda_manual' => 'nullable|numeric|min:0',

        'pelunasan_dipercepat' => 'nullable',

    ]);

    DB::beginTransaction();

    try {

        $angsuran = Angsuran::with([
            'pinjaman',
            'pinjaman.angsuran'
        ])
        ->lockForUpdate()
        ->findOrFail($request->id);

        $pinjaman = $angsuran->pinjaman;

        /*
        |--------------------------------------------------------------------------
        | CEK SUDAH DIBAYAR
        |--------------------------------------------------------------------------
        */

        if ($angsuran->status === 'sudah') {

            DB::rollBack();

            return back()->with(
                'error',
                'Angsuran sudah dibayar.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FLAG PELUNASAN
        |--------------------------------------------------------------------------
        */

        $pelunasanDipercepat =
            $request->boolean('pelunasan_dipercepat');

        /*
        |--------------------------------------------------------------------------
        | TANGGAL BAYAR
        |--------------------------------------------------------------------------
        */

        $tanggalBayar = $request->filled('tanggal_bayar')
            ? Carbon::parse($request->tanggal_bayar)
            : now();

        /*
        |--------------------------------------------------------------------------
        | HARI TELAT
        |--------------------------------------------------------------------------
        */

        $hariTelat = 0;

        if (
            $angsuran->tanggal_jatuh_tempo &&
            $tanggalBayar->gt($angsuran->tanggal_jatuh_tempo)
        ) {

            $hariTelat = $angsuran
                ->tanggal_jatuh_tempo
                ->diffInDays($tanggalBayar);

        }

        /*
        |--------------------------------------------------------------------------
        | HITUNG DENDA
        |--------------------------------------------------------------------------
        */

        if ($request->filled('denda_manual')) {

            $denda = (float) $request->denda_manual;

        } else {

            $denda = $hariTelat >= 8
                ? 15000
                : 0;

        }

        /*
        |--------------------------------------------------------------------------
        | BUKTI TRANSFER
        |--------------------------------------------------------------------------
        */

        $buktiTransfer = $angsuran->bukti_transfer;

        if ($request->metode_pembayaran === 'Transfer') {

            if ($request->hasFile('bukti_transfer')) {

                if (
                    $angsuran->bukti_transfer &&
                    Storage::disk('public')->exists($angsuran->bukti_transfer)
                ) {

                    Storage::disk('public')
                        ->delete($angsuran->bukti_transfer);

                }

                $buktiTransfer = $request
                    ->file('bukti_transfer')
                    ->store('bukti-transfer', 'public');

            }

        } else {

            /*
            |--------------------------------------------------------------------------
            | JIKA TUNAI
            |--------------------------------------------------------------------------
            */

            if (
                $angsuran->bukti_transfer &&
                Storage::disk('public')->exists($angsuran->bukti_transfer)
            ) {

                Storage::disk('public')
                    ->delete($angsuran->bukti_transfer);

            }

            $buktiTransfer = null;

        }


           /*
            |--------------------------------------------------------------------------
            | UPDATE ANGSURAN
            |--------------------------------------------------------------------------
            */

            $angsuran->update([

                'tanggal_bayar'       => $tanggalBayar,

                'hari_telat'          => $hariTelat,

                'status'              => 'sudah',

                'denda'               => $denda,

            /*
            |--------------------------------------------------------------------------
            | PEMBAYARAN
            |--------------------------------------------------------------------------
            */

                'metode_pembayaran'   => $request->metode_pembayaran,

                'nomor_referensi'     => $request->filled('nomor_referensi')
                                ? $request->nomor_referensi
                                : null,

                'bukti_transfer'      => $buktiTransfer,

                ]);

            /*
            |--------------------------------------------------------------------------
            | UPDATE BULAN BERJALAN
            |--------------------------------------------------------------------------
            */

$pinjaman->increment('bulan_berjalan');

/*
|--------------------------------------------------------------------------
| REFRESH RELASI
|--------------------------------------------------------------------------
*/

$pinjaman->refresh();

$pinjaman->load('angsuran');

/*
|--------------------------------------------------------------------------
| HITUNG TOTAL POKOK TERBAYAR
|--------------------------------------------------------------------------
*/

$totalPokokPinjaman = (float) $pinjaman->jumlah_pinjaman;

$totalPokokTerbayar = (float)
    $pinjaman->angsuran()
        ->where('status', 'sudah')
        ->sum('pokok');

$sisaPokok = max(
    0,
    $totalPokokPinjaman - $totalPokokTerbayar
);

/*
|--------------------------------------------------------------------------
| UPDATE SISA PINJAMAN
|--------------------------------------------------------------------------
*/

$pinjaman->update([

    'sisa_pinjaman' => $sisaPokok,

    'status' => $sisaPokok <= 0
                    ? 'lunas'
                    : 'berjalan',

]);
/*
|--------------------------------------------------------------------------
| CEK PELUNASAN
|--------------------------------------------------------------------------
*/

if (
    $pelunasanDipercepat ||
    $sisaPokok <= 0
) {

    /*
    |--------------------------------------------------------------------------
    | LUNASKAN SELURUH SISA ANGSURAN
    |--------------------------------------------------------------------------
    */

    $pinjaman->angsuran()
        ->belumBayar()
        ->update([

            'jasa' => 0,

            'total_bayar' => DB::raw('pokok'),

            'status' => 'sudah',

            'tanggal_bayar' => $tanggalBayar,

            'hari_telat' => 0,

            'denda' => 0,

            'metode_pembayaran' => $request->metode_pembayaran,

            'nomor_referensi' => $request->filled('nomor_referensi')
                ? $request->nomor_referensi
                : null,

            'bukti_transfer' => $buktiTransfer,

        ]);

    $pinjaman->update([

        'status' => 'lunas',

        'bulan_berjalan' => $pinjaman->program,

        'sisa_pinjaman' => 0,

    ]);

}

/*
|--------------------------------------------------------------------------
| COMMIT
|--------------------------------------------------------------------------
*/

DB::commit();

return redirect()
    ->route('angsuran.index')
    ->with(
        'success',
        'Pembayaran angsuran berhasil disimpan.'
    );

} catch (\Exception $e) {

    DB::rollBack();

    /*
    |--------------------------------------------------------------------------
    | HAPUS FILE JIKA GAGAL
    |--------------------------------------------------------------------------
    */

    if (
        isset($buktiTransfer) &&
        $buktiTransfer &&
        Storage::disk('public')->exists($buktiTransfer)
    ) {
        Storage::disk('public')->delete($buktiTransfer);
    }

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
    | DETAIL
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $angsuran = Angsuran::with([

            'pinjaman.anggota',

            'pinjaman.pegawai'

        ])->findOrFail($id);

        return view('angsuran.show', compact('angsuran'));
    }
}