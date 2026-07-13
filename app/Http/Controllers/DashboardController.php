<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// MODELS
use App\Models\Anggota;
use App\Models\Pegawai;
use App\Models\Pinjaman;
use App\Models\Angsuran;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) ($request->bulan ?? now()->month);
        $tahun = (int) ($request->tahun ?? now()->year);

        /*
        |--------------------------------------------------------------------------
        | OPSI FILTER KABUPATEN / KECAMATAN
        |--------------------------------------------------------------------------
        */

        $kabupatenOptions = Anggota::query()
            ->whereNotNull('kabupaten')
            ->where('kabupaten', '!=', '')
            ->distinct()
            ->orderBy('kabupaten')
            ->pluck('kabupaten');

        $kecamatanByKab = Anggota::query()
            ->whereNotNull('kabupaten')
            ->where('kabupaten', '!=', '')
            ->whereNotNull('kecamatan')
            ->where('kecamatan', '!=', '')
            ->get(['kabupaten', 'kecamatan'])
            ->groupBy('kabupaten')
            ->map(function ($items) {
                return $items
                    ->pluck('kecamatan')
                    ->unique()
                    ->sort()
                    ->values()
                    ->all();
            })
            ->all();

        $allKecamatanOptions = Anggota::query()
            ->whereNotNull('kecamatan')
            ->where('kecamatan', '!=', '')
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan');

        /*
        |--------------------------------------------------------------------------
        | SEARCH ANGGOTA
        |--------------------------------------------------------------------------
        */

        $anggotaSearch = collect();

        $hasAnggotaFilter = $request->filled('search')
            || $request->filled('kabupaten')
            || $request->filled('kecamatan');

        if ($hasAnggotaFilter) {

            $anggotaQuery = Anggota::with([
                'pinjaman.angsuran',
            ]);

            if ($request->filled('search')) {
                $anggotaQuery->where(
                    'nama',
                    'like',
                    '%' . $request->search . '%'
                );
            }

            if ($request->filled('kabupaten')) {
                $anggotaQuery->where(
                    'kabupaten',
                    $request->kabupaten
                );
            }

            if ($request->filled('kecamatan')) {
                $anggotaQuery->where(
                    'kecamatan',
                    $request->kecamatan
                );
            }

            $anggotaSearch = $anggotaQuery
                ->orderBy('nama')
                ->get()
                ->map(function ($anggota) {

                    $pinjaman = $anggota->pinjaman
                        ->sortByDesc('id')
                        ->first();

                    $jumlahPinjaman = 0;
                    $sisaAngsuran   = 0;
                    $status         = 'Tidak Ada Pinjaman';

                    if ($pinjaman) {

                        $jumlahPinjaman =
                            (float) ($pinjaman->jumlah_pinjaman ?? 0);

                        $sisaAngsuran =
                            (float) ($pinjaman->bakidebet ?? 0);

                        $status =
                            $pinjaman->is_lunas
                                ? 'Lunas'
                                : 'Berjalan';
                    }

                    return [

                        'id' => $anggota->id,

                        'nama' => $anggota->nama,

                        'alamat' => $anggota->alamat,

                        'kabupaten' => $anggota->kabupaten,

                        'kecamatan' => $anggota->kecamatan,

                        'pinjaman' => $jumlahPinjaman,

                        'sisa_angsuran' => $sisaAngsuran,

                        'status' => $status,

                    ];
                });
        }

        /*
        |--------------------------------------------------------------------------
        | SUMMARY UTAMA
        |--------------------------------------------------------------------------
        */

        $summary = [

            'totalAnggota' => Anggota::count(),

            'totalPegawai' => Pegawai::count(),

            'pinjamanAktif' => Pinjaman::where(
                'status',
                'berjalan'
            )->count(),

            'pinjamanLunas' => Pinjaman::where(
                'status',
                'lunas'
            )->count(),

            'angsuranMasuk' => (float)
                Angsuran::where('status', 'sudah')
                    ->whereMonth(
                        'tanggal_bayar',
                        $bulan
                    )
                    ->whereYear(
                        'tanggal_bayar',
                        $tahun
                    )
                    ->sum('total_bayar'),

            'tunggakan' => (float)
                Angsuran::where('status', 'belum')
                    ->sum('total_bayar'),
        ];

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN PINJAMAN
        |--------------------------------------------------------------------------
        */

        $pinjamanCollection =
            Pinjaman::with('angsuran')->get();

        $totalPinjaman =
            $pinjamanCollection->count();

        $pinjamanLunasFix =
            $pinjamanCollection
                ->filter(function ($pinjaman) {
                    return $pinjaman->is_lunas;
                })
                ->count();

        $pinjamanAktifFix =
            $pinjamanCollection
                ->filter(function ($pinjaman) {
                    return ! $pinjaman->is_lunas;
                })
                ->count();

        $sisaPinjaman =
            $pinjamanCollection
                ->sum(function ($pinjaman) {
                    return $pinjaman->bakidebet;
                });

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN ANGSURAN
        |--------------------------------------------------------------------------
        */

        $angsuranLunas =
            Angsuran::where(
                'status',
                'sudah'
            )->count();

        $angsuranBelum =
            Angsuran::where(
                'status',
                'belum'
            )->count();

        $totalDenda =
            (float) Angsuran::sum('denda');

        /*
        |--------------------------------------------------------------------------
        | GRAFIK PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        $grafik = Angsuran::selectRaw(
                '
                MONTH(tanggal_bayar) as bulan,
                SUM(total_bayar) as total
                '
            )
            ->whereYear(
                'tanggal_bayar',
                $tahun
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->map(function ($g) {

                return [

                    'bulan' => (int) $g->bulan,

                    'total' => (float) $g->total,

                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | KINERJA PEGAWAI
        |--------------------------------------------------------------------------
        */

        $pegawai = Pinjaman::with('pegawai')
            ->selectRaw(
                '
                pegawai_id,
                COUNT(*) as total
                '
            )
            ->groupBy('pegawai_id')
            ->get()
            ->map(function ($p) {

                return [

                    'nama' =>
                        optional(
                            $p->pegawai
                        )->nama ?? '-',

                    'total' =>
                        (int) $p->total,

                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('dashboard.index', [

            'summary' => $summary,

            'grafik' => $grafik,

            'pegawai' => $pegawai,

            /*
            |--------------------------------------------------------------------------
            | SEARCH ANGGOTA
            |--------------------------------------------------------------------------
            */

            'anggotaSearch' => $anggotaSearch,

            'kabupatenOptions' => $kabupatenOptions,

            'kecamatanByKab' => $kecamatanByKab,

            'allKecamatanOptions' => $allKecamatanOptions,

            /*
            |--------------------------------------------------------------------------
            | CARD PINJAMAN
            |--------------------------------------------------------------------------
            */

            'totalPinjaman' => $totalPinjaman,

            'pinjamanLunasFix' => $pinjamanLunasFix,

            'pinjamanAktifFix' => $pinjamanAktifFix,

            'sisaPinjaman' => $sisaPinjaman,

            /*
            |--------------------------------------------------------------------------
            | CARD ANGSURAN
            |--------------------------------------------------------------------------
            */

            'angsuranLunas' => $angsuranLunas,

            'angsuranBelum' => $angsuranBelum,

            'totalDenda' => $totalDenda,

            /*
            |--------------------------------------------------------------------------
            | FILTER
            |--------------------------------------------------------------------------
            */

            'filter' => [

                'bulan' => $bulan,

                'tahun' => $tahun,

            ],

        ]);
    }
}