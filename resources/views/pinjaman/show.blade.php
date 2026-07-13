@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div class="flex items-center gap-4">

            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-7 h-7 text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2m0 0c1.657 0 3 .895 3 2s-1.343 2-3 2m0-8V6m0 2v8m9-4a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                    Kartu Pinjaman
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Detail lengkap pinjaman anggota dan riwayat angsuran
                </p>
            </div>

        </div>

        <div class="flex flex-wrap gap-3">

            <!-- HISTORY -->
            @if(Route::has('pinjaman.history'))
                <a href="{{ route('pinjaman.history', $pinjaman->id) }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-blue-100 hover:bg-blue-200 text-blue-700 font-semibold transition">
                    History
                </a>
            @endif

            <!-- CETAK AKAD -->
            @if(Route::has('pinjaman.akad'))
                <a href="{{ route('pinjaman.akad', $pinjaman->id) }}"
                   target="_blank"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 text-white font-semibold shadow transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H3a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z" />
                    </svg>
                    Cetak Akad
                </a>
            @endif

            <!-- EDIT -->
            <a href="{{ route('pinjaman.edit', $pinjaman->id) }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-yellow-100 hover:bg-yellow-200 text-yellow-700 font-semibold transition">
                Edit
            </a>

            <!-- KEMBALI -->
            <a href="{{ route('pinjaman.index') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-semibold transition">
                Kembali
            </a>

        </div>

    </div>

    @if(session('success'))

        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-2xl">

            {{ session('success') }}

        </div>

    @endif

    <!-- DATA ANGGOTA -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-white flex justify-between items-center">

            <div>
                <h2 class="font-bold text-lg text-gray-800">Data Anggota</h2>
            </div>

            <span class="px-4 py-1.5 rounded-2xl bg-blue-100 text-blue-700 text-xs font-bold">
                {{ $pinjaman->anggota->no_anggota ?? '-' }}
            </span>

        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 text-sm">

            <div>
                <div class="text-xs text-gray-500">Nama Anggota</div>
                <div class="font-bold text-gray-800 mt-0.5">{{ $pinjaman->anggota->nama ?? '-' }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-500">Pekerjaan</div>
                <div class="font-semibold text-gray-700 mt-0.5">{{ $pinjaman->anggota->pekerjaan ?? '-' }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-500">No KTP</div>
                <div class="font-semibold text-gray-700 mt-0.5">{{ $pinjaman->anggota->no_ktp ?? '-' }}</div>
            </div>

            <div class="md:col-span-2 xl:col-span-3">
                <div class="text-xs text-gray-500">Alamat</div>
                <div class="font-semibold text-gray-700 mt-0.5">{{ $pinjaman->anggota->alamat ?? '-' }}</div>
            </div>

        </div>

    </div>

    <!-- DATA PINJAMAN LENGKAP -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-emerald-50 to-green-50 flex justify-between items-center">

            <div>
                <h2 class="font-bold text-lg text-gray-800">Data Pinjaman</h2>
            </div>

            <span class="px-4 py-1.5 rounded-2xl text-xs font-bold
                {{ ($pinjaman->status ?? '') == 'lunas' || ($pinjaman->is_lunas ?? false)
                    ? 'bg-green-100 text-green-700'
                    : 'bg-yellow-100 text-yellow-700' }}">
                {{ strtoupper($pinjaman->status ?? ($pinjaman->is_lunas ? 'LUNAS' : 'BERJALAN')) }}
            </span>

        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

            <!-- Jumlah Pinjaman -->
            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs text-gray-500">Jumlah Pinjaman</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">
                    Rp {{ number_format($pinjaman->jumlah_pinjaman ?? $pinjaman->jumlah ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <!-- Program -->
            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs text-gray-500">Program</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">
                    {{ $pinjaman->program ?? 0 }} <span class="text-base font-medium">Bulan</span>
                </div>
            </div>

            <!-- Jasa -->
            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs text-gray-500">Jasa</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">
                    {{ $pinjaman->jasa_persen ?? 0 }}%
                </div>
            </div>

            <!-- Angsuran / Bulan -->
            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs text-gray-500">Angsuran / Bulan</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">
                    Rp {{ number_format($pinjaman->total_angsuran ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <!-- Jumlah Diterima -->
            <div class="bg-green-50 rounded-2xl p-5 border border-green-100">
                <div class="text-xs text-green-600">Jumlah Diterima</div>
                <div class="text-2xl font-bold text-green-700 mt-1">
                    Rp {{ number_format($pinjaman->jumlah_diterima ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <!-- Provisi -->
            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs text-gray-500">Provisi</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">
                    {{ $pinjaman->provisi_persen ?? 0 }}% <span class="text-sm font-normal text-gray-500">(Rp {{ number_format($pinjaman->provisi ?? 0, 0, ',', '.') }})</span>
                </div>
            </div>

            <!-- Tanggal Droping -->
            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs text-gray-500">Tanggal Droping</div>
                <div class="font-semibold text-gray-800 mt-1">
                    {{ optional($pinjaman->tanggal_droping)->format('d-m-Y') ?? optional($pinjaman->tanggal)->format('d-m-Y') ?? '-' }}
                </div>
            </div>

            <!-- Jatuh Tempo Akhir -->
            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs text-gray-500">Jatuh Tempo Akhir</div>
                <div class="font-semibold text-gray-800 mt-1">
                    {{ optional($pinjaman->tanggal_jatuh_tempo)->format('d-m-Y') ?? '-' }}
                </div>
            </div>

            <!-- No Rekening -->
            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs text-gray-500">No Rekening</div>
                <div class="font-semibold text-gray-800 mt-1">
                    {{ $pinjaman->no_rekening ?? '-' }}
                </div>
            </div>

            <!-- PIC -->
            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs text-gray-500">PIC / Pegawai</div>
                <div class="font-semibold text-gray-800 mt-1">
                    {{ $pinjaman->pegawai->nama ?? '-' }}
                </div>
            </div>

        </div>

        <!-- SIMPANAN POTONGAN -->
        <div class="px-6 pb-6">
            <div class="text-sm font-semibold text-gray-700 mb-3">Potongan Simpanan</div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">

                <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4">
                    <div class="text-emerald-600 text-xs">Simpanan Pokok</div>
                    <div class="font-bold text-emerald-700 mt-1">
                        Rp {{ number_format($pinjaman->simpanan_pokok ?? 0, 0, ',', '.') }}
                    </div>
                </div>

                <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4">
                    <div class="text-emerald-600 text-xs">Simpanan Wajib</div>
                    <div class="font-bold text-emerald-700 mt-1">
                        Rp {{ number_format($pinjaman->simpanan_wajib ?? 0, 0, ',', '.') }}
                    </div>
                </div>

                <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4">
                    <div class="text-emerald-600 text-xs">Simpanan Khusus</div>
                    <div class="font-bold text-emerald-700 mt-1">
                        Rp {{ number_format($pinjaman->simpanan_khusus ?? 0, 0, ',', '.') }}
                    </div>
                </div>

                <div class="bg-emerald-100 border border-emerald-200 rounded-2xl p-4">
                    <div class="text-emerald-700 text-xs font-semibold">Total Potongan</div>
                    <div class="font-bold text-emerald-800 text-lg mt-1">
                        Rp {{ number_format(($pinjaman->provisi ?? 0) + ($pinjaman->total_simpanan ?? 0), 0, ',', '.') }}
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- POSISI PINJAMAN -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-rose-50 to-orange-50">
            <h2 class="font-bold text-lg text-gray-800">Posisi Pinjaman Saat Ini</h2>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

            <div class="bg-red-50 rounded-2xl p-5 border border-red-100">
                <div class="text-red-600 text-xs">Sisa Pinjaman (Baki Debet)</div>
                <div class="font-bold text-red-700 text-2xl mt-1">
                    Rp {{ number_format($pinjaman->sisa_aktual ?? $pinjaman->bakidebet ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-yellow-50 rounded-2xl p-5 border border-yellow-100">
                <div class="text-yellow-600 text-xs">Tunggakan Pokok</div>
                <div class="font-bold text-yellow-700 text-2xl mt-1">
                    Rp {{ number_format($pinjaman->tunggakan_pokok ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-orange-50 rounded-2xl p-5 border border-orange-100">
                <div class="text-orange-600 text-xs">Tunggakan Jasa</div>
                <div class="font-bold text-orange-700 text-2xl mt-1">
                    Rp {{ number_format($pinjaman->tunggakan_jasa ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-green-50 rounded-2xl p-5 border border-green-100">
                <div class="text-green-600 text-xs">Total Terbayar</div>
                <div class="font-bold text-green-700 text-2xl mt-1">
                    Rp {{ number_format($pinjaman->total_terbayar ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-blue-50 rounded-2xl p-5 border border-blue-100">
                <div class="text-blue-600 text-xs">Progress</div>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="font-bold text-blue-700 text-2xl">{{ $pinjaman->progress ?? 0 }}</span>
                    <span class="text-blue-600">%</span>
                </div>
                <div class="w-full bg-blue-200 h-2 rounded-full mt-2">
                    <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $pinjaman->progress ?? 0 }}%"></div>
                </div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                <div class="text-gray-500 text-xs">Bulan Berjalan</div>
                <div class="font-bold text-gray-800 text-2xl mt-1">
                    {{ $pinjaman->bulan_berjalan ?? 0 }} / {{ $pinjaman->program ?? 0 }}
                </div>
            </div>

        </div>

    </div>

    <!-- TABEL ANGSURAN -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b flex items-center justify-between bg-gradient-to-r from-gray-50 to-white">
            <div>
                <h2 class="font-bold text-lg text-gray-800">Tabel Angsuran</h2>
                <p class="text-xs text-gray-500">Riwayat pembayaran angsuran</p>
            </div>
            <div class="text-sm font-semibold text-gray-600">
                {{ $pinjaman->angsuran->count() ?? 0 }} Angsuran
            </div>
        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Jatuh Tempo</th>
                        <th class="px-4 py-3 text-left">Tanggal Bayar</th>
                        <th class="px-4 py-3 text-left">Pokok</th>
                        <th class="px-4 py-3 text-left">Jasa</th>
                        <th class="px-4 py-3 text-left">Denda</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Metode</th>
                        <th class="px-4 py-3 text-left">Referensi</th>
                        <th class="px-4 py-3 text-left">Bukti</th>
                        <th class="px-4 py-3 text-left">Telat</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($pinjaman->angsuran as $a)

                        @php
                            $telat = $a->status == 'belum' && $a->tanggal_jatuh_tempo && now()->gt($a->tanggal_jatuh_tempo);
                            $telatHari = $telat ? now()->diffInDays($a->tanggal_jatuh_tempo) : 0;
                        @endphp

                        <tr class="hover:bg-gray-50 {{ $telat ? 'bg-red-50' : '' }}">

                            <td class="px-4 py-3 font-medium">{{ $a->angsuran_ke }}</td>
                            <td class="px-4 py-3">{{ optional($a->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
                            <td class="px-4 py-3">{{ optional($a->tanggal_bayar)->format('d-m-Y') ?? '-' }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($a->pokok ?? 0, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($a->jasa ?? 0, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-red-600 font-semibold">Rp {{ number_format($a->denda ?? 0, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 font-semibold text-gray-800">Rp {{ number_format($a->total_bayar ?? 0, 0, ',', '.') }}</td>
                            <!-- ================================================= -->
                        <!-- METODE PEMBAYARAN -->
                        <!-- ================================================= -->

                        <td class="px-4 py-3">

                            @if($a->metode_pembayaran=='Transfer')

                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full
                                         bg-blue-100 text-blue-700 text-xs font-semibold">

                                    Transfer

                                </span>

    @elseif($a->metode_pembayaran=='Tunai')

        <span
            class="inline-flex items-center px-3 py-1 rounded-full
                   bg-green-100 text-green-700 text-xs font-semibold">

            Tunai

        </span>

    @else

        <span class="text-gray-400">

            -

        </span>

    @endif

</td>

<!-- ================================================= -->
<!-- REFERENSI -->
<!-- ================================================= -->

<td class="px-4 py-3">

    {{ $a->nomor_referensi ?: '-' }}

</td>

<!-- ================================================= -->
<!-- BUKTI -->
<!-- ================================================= -->

<td class="px-4 py-3">

    @if($a->bukti_transfer)

        @php

            $ext = strtolower(
                pathinfo(
                    $a->bukti_transfer,
                    PATHINFO_EXTENSION
                )
            );

        @endphp

        <a
            href="{{ asset('storage/'.$a->bukti_transfer) }}"
            target="_blank"
            class="inline-flex items-center gap-2
                   text-blue-600 hover:text-blue-800
                   font-semibold">

            @if(in_array($ext,['jpg','jpeg','png','webp']))

                🖼

            @else

                📄

            @endif

            Lihat

        </a>

    @else

        <span class="text-gray-400">

            -

        </span>

    @endif

</td>

                            <td class="px-4 py-3">
                                @if($a->status == 'belum')
                                    @if($telatHari >= 8)
                                        <span class="text-red-600 font-semibold">{{ $telatHari }} Hari</span>
                                    @elseif($telatHari > 0)
                                        <span class="text-yellow-600 font-medium">{{ $telatHari }} Hari</span>
                                    @else
                                        -
                                    @endif
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $a->status == 'sudah' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ strtoupper($a->status) }}
                                </span>
                            </td>

                            <td class="px-4 py-3">
                                @if($a->status == 'belum')
                                    <form method="POST" action="{{ url('/angsuran') }}" onsubmit="return confirm('Bayar angsuran ini?')">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $a->id }}">
                                        <button type="submit" class="text-blue-600 hover:text-blue-800 hover:underline text-xs font-semibold">
                                            Bayar
                                        </button>
                                    </form>
                                @else
                                    <span class="text-green-600 font-semibold text-xs">✔ Lunas</span>
                                @endif
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="13" class="px-4 py-10 text-center text-gray-500">
                                Belum ada data angsuran
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection