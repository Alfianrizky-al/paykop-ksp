@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                History Angsuran
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Detail riwayat pembayaran pinjaman anggota koperasi
            </p>

        </div>

        <!-- BUTTON -->
        <a href="{{ route('pinjaman.index') }}"
            class="inline-flex items-center gap-2 px-5 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-2xl shadow-sm transition duration-300 hover:scale-[1.02]">

            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 19l-7-7 7-7" />

            </svg>

            Kembali

        </a>

    </div>

    <!-- INFO PINJAMAN -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <!-- NO REKENING -->
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-5 hover:shadow-xl transition">

            <div class="text-sm text-gray-500">
                No Rekening
            </div>

            <div class="text-lg font-bold text-gray-800 mt-2 break-all">

                {{ $pinjaman->no_rekening ?? '-' }}

            </div>

        </div>

        <!-- TANGGAL DROPING -->
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-5 hover:shadow-xl transition">

            <div class="text-sm text-gray-500">
                Tanggal Dropping
            </div>

            <div class="text-lg font-bold text-blue-700 mt-2">

                {{ $pinjaman->tanggal_droping ?? '-' }}

            </div>

        </div>

        <!-- JATUH TEMPO -->
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-5 hover:shadow-xl transition">

            <div class="text-sm text-gray-500">
                Jatuh Tempo
            </div>

            <div class="text-lg font-bold text-red-600 mt-2">

                {{ $pinjaman->tanggal_jatuh_tempo ?? '-' }}

            </div>

        </div>

        <!-- STATUS -->
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-5 hover:shadow-xl transition">

            <div class="text-sm text-gray-500">
                Status Pinjaman
            </div>

            <div class="mt-3">

                <span
                    class="px-4 py-2 rounded-full text-xs font-semibold shadow-sm
                    {{ ($pinjaman->is_lunas ?? false)
                        ? 'bg-green-100 text-green-700'
                        : 'bg-yellow-100 text-yellow-700' }}">

                    {{ ($pinjaman->is_lunas ?? false) ? 'LUNAS' : 'BERJALAN' }}

                </span>

            </div>

        </div>

    </div>

    <!-- DETAIL -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- DATA PINJAMAN -->
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6">

            <h2 class="text-lg font-bold text-gray-800 mb-5">
                Data Pinjaman
            </h2>

            <div class="space-y-4 text-sm">

                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Nama Anggota
                    </span>

                    <span class="font-semibold text-gray-800 text-right">

                        {{ $pinjaman->anggota->nama ?? '-' }}

                    </span>

                </div>

                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        PIC
                    </span>

                    <span class="font-semibold text-gray-800 text-right">

                        {{ $pinjaman->pegawai->nama ?? '-' }}

                    </span>

                </div>

                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Plafon Pinjaman
                    </span>

                    <span class="font-bold text-blue-700 text-right">

                        Rp {{ number_format($pinjaman->jumlah_pinjaman ?? 0, 0, ',', '.') }}

                    </span>

                </div>

                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Jumlah Diterima
                    </span>

                    <span class="font-bold text-green-700 text-right">

                        Rp {{ number_format($pinjaman->jumlah_diterima ?? 0, 0, ',', '.') }}

                    </span>

                </div>

                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Program
                    </span>

                    <span class="font-semibold text-gray-800 text-right">

                        {{ $pinjaman->program ?? 0 }} Bulan

                    </span>

                </div>

            </div>

        </div>

        <!-- TUNGGAKAN -->
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6">

            <h2 class="text-lg font-bold text-gray-800 mb-5">
                Informasi Tunggakan
            </h2>

            <div class="space-y-4 text-sm">

                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Sisa Pinjaman
                    </span>

                    <span class="font-bold text-red-600 text-right">

                        Rp {{ number_format($pinjaman->sisa_aktual ?? 0, 0, ',', '.') }}

                    </span>

                </div>

                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Tunggakan Pokok
                    </span>

                    <span class="font-semibold text-orange-600 text-right">

                        Rp {{ number_format($pinjaman->tunggakan_pokok ?? 0, 0, ',', '.') }}

                    </span>

                </div>

                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Tunggakan Jasa
                    </span>

                    <span class="font-semibold text-yellow-600 text-right">

                        Rp {{ number_format($pinjaman->tunggakan_jasa ?? 0, 0, ',', '.') }}

                    </span>

                </div>

                <!-- PROGRESS -->
                <div class="pt-3">

                    <div class="flex justify-between text-xs text-gray-500 mb-2">

                        <span>
                            Progress Pembayaran
                        </span>

                        <span>
                            {{ $pinjaman->progress ?? 0 }}%
                        </span>

                    </div>

                    <div
                        class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">

                        <div
                            class="bg-gradient-to-r from-blue-500 to-indigo-600 h-3 rounded-full transition-all duration-700"
                            style="width: {{ $pinjaman->progress ?? 0 }}%">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- HISTORY TABLE -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">

        <!-- TITLE -->
        <div class="p-5 border-b bg-gradient-to-r from-blue-50 to-indigo-50">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                <div>

                    <h2 class="text-lg font-bold text-gray-800">
                        History Pembayaran Angsuran
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Riwayat pembayaran pokok, jasa, dan denda
                    </p>

                </div>

                @php

                    $totalPokok = $pinjaman->angsuran->sum('pokok');

                    $totalJasa = $pinjaman->angsuran->sum('jasa');

                    $totalDenda = $pinjaman->angsuran->sum('denda');

                    $grandTotal = $totalPokok + $totalJasa + $totalDenda;

                @endphp

                <div class="bg-white shadow-sm border border-blue-100 rounded-2xl px-5 py-3">

                    <div class="text-xs text-gray-500 uppercase tracking-wide">
                        Total Pembayaran
                    </div>

                    <div class="text-xl font-bold text-emerald-700 mt-1">

                        Rp {{ number_format($grandTotal, 0, ',', '.') }}

                    </div>

                </div>

            </div>

        </div>

        @if($pinjaman->angsuran->isEmpty())

            <!-- EMPTY -->
            <div class="p-14 text-center">

                <div
                    class="w-24 h-24 rounded-full bg-gray-100 mx-auto flex items-center justify-center mb-4">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-12 w-12 text-gray-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 17v-2a4 4 0 014-4h4" />

                    </svg>

                </div>

                <h3 class="text-lg font-semibold text-gray-700">
                    Belum Ada History Angsuran
                </h3>

                <p class="text-gray-500 mt-2">
                    Data pembayaran angsuran akan muncul di sini
                </p>

            </div>

        @else

            <!-- MOBILE CARD -->
            <div class="block lg:hidden p-4 space-y-4 bg-gray-50">

                @foreach($pinjaman->angsuran as $a)

                    @php

                        $pokok = (float) ($a->pokok ?? 0);

                        $jasa = (float) ($a->jasa ?? 0);

                        $denda = (float) ($a->denda ?? 0);

                        $total = $pokok + $jasa + $denda;

                    @endphp

                    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-5">

                        <div class="flex items-start justify-between gap-3 mb-4">

                            <div>

                                <div class="text-xs text-gray-500">
                                    Angsuran Ke
                                </div>

                                <div class="text-xl font-bold text-gray-800">
                                    {{ $a->angsuran_ke }}
                                </div>

                            </div>

                            <span
                                class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $a->status == 'sudah'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-yellow-100 text-yellow-700' }}">

                                {{ strtoupper($a->status) }}

                            </span>

                        </div>

                        <div class="space-y-3 text-sm">

                            <div class="flex justify-between gap-4">

                                <span class="text-gray-500">
                                    Jatuh Tempo
                                </span>

                                <span class="font-medium text-gray-800 text-right">
                                    {{ $a->tanggal_jatuh_tempo ?? '-' }}
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-gray-500">
                                    Tanggal Bayar
                                </span>

                                <span class="font-medium text-gray-800 text-right">
                                    {{ $a->tanggal_bayar ?? '-' }}
                                </span>

                            </div>

                            <div class="border-t pt-3 space-y-2">

                                <div class="flex justify-between">

                                    <span class="text-gray-500">
                                        Pokok
                                    </span>

                                    <span class="font-semibold text-blue-700">

                                        Rp {{ number_format($pokok, 0, ',', '.') }}

                                    </span>

                                </div>

                                <div class="flex justify-between">

                                    <span class="text-gray-500">
                                        Jasa
                                    </span>

                                    <span class="font-semibold text-yellow-600">

                                        Rp {{ number_format($jasa, 0, ',', '.') }}

                                    </span>

                                </div>

                                <div class="flex justify-between">

                                    <span class="text-gray-500">
                                        Denda
                                    </span>

                                    <span class="font-semibold text-red-600">

                                        Rp {{ number_format($denda, 0, ',', '.') }}

                                    </span>

                                </div>

                                <div class="flex justify-between border-t pt-3">

                                    <span class="font-semibold text-gray-700">
                                        Total Bayar
                                    </span>

                                    <span class="text-lg font-bold text-emerald-700">

                                        Rp {{ number_format($total, 0, ',', '.') }}

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            <!-- DESKTOP TABLE -->
            <div class="hidden lg:block overflow-x-auto">

                <table class="min-w-full text-sm">

                    <!-- HEAD -->
                    <thead
                        class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white uppercase text-xs">

                        <tr>

                            <th class="px-6 py-4 text-left">
                                Angsuran Ke
                            </th>

                            <th class="px-6 py-4 text-left">
                                Jatuh Tempo
                            </th>

                            <th class="px-6 py-4 text-left">
                                Tanggal Bayar
                            </th>

                            <th class="px-6 py-4 text-left">
                                Pokok
                            </th>

                            <th class="px-6 py-4 text-left">
                                Jasa
                            </th>

                            <th class="px-6 py-4 text-left">
                                Denda
                            </th>

                            <th class="px-6 py-4 text-left">
                                Total
                            </th>

                            <th class="px-6 py-4 text-center">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <!-- BODY -->
                    <tbody class="divide-y divide-gray-100 bg-white">

                        @foreach($pinjaman->angsuran as $a)

                            @php

                                $pokok = (float) ($a->pokok ?? 0);

                                $jasa = (float) ($a->jasa ?? 0);

                                $denda = (float) ($a->denda ?? 0);

                                $total = $pokok + $jasa + $denda;

                            @endphp

                            <tr class="hover:bg-blue-50 transition duration-300">

                                <!-- ANGSURAN -->
                                <td class="px-6 py-5 font-semibold text-gray-700">

                                    {{ $a->angsuran_ke }}

                                </td>

                                <!-- JATUH TEMPO -->
                                <td class="px-6 py-5 text-gray-700">

                                    {{ $a->tanggal_jatuh_tempo ?? '-' }}

                                </td>

                                <!-- BAYAR -->
                                <td class="px-6 py-5 text-gray-700">

                                    {{ $a->tanggal_bayar ?? '-' }}

                                </td>

                                <!-- POKOK -->
                                <td class="px-6 py-5">

                                    <span class="font-semibold text-blue-700">

                                        Rp {{ number_format($pokok, 0, ',', '.') }}

                                    </span>

                                </td>

                                <!-- JASA -->
                                <td class="px-6 py-5">

                                    <span class="font-semibold text-yellow-600">

                                        Rp {{ number_format($jasa, 0, ',', '.') }}

                                    </span>

                                </td>

                                <!-- DENDA -->
                                <td class="px-6 py-5">

                                    @if($denda > 0)

                                        <div class="flex flex-col">

                                            <span class="font-bold text-red-600">

                                                Rp {{ number_format($denda, 0, ',', '.') }}

                                            </span>

                                            <span class="text-xs text-red-400">
                                                Telat Bayar
                                            </span>

                                        </div>

                                    @else

                                        <span class="font-medium text-gray-400">
                                            Rp 0
                                        </span>

                                    @endif

                                </td>

                                <!-- TOTAL -->
                                <td class="px-6 py-5">

                                    <div class="flex flex-col">

                                        <span class="font-bold text-emerald-700 text-base">

                                            Rp {{ number_format($total, 0, ',', '.') }}

                                        </span>

                                        <span class="text-xs text-gray-400">
                                            Pokok + Jasa + Denda ( Jika Ada Denda )
                                        </span>

                                    </div>

                                </td>

                                <!-- STATUS -->
                                <td class="px-6 py-5 text-center">

                                    <span
                                        class="px-4 py-2 rounded-full text-xs font-semibold shadow-sm
                                        {{ $a->status == 'sudah'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-yellow-100 text-yellow-700' }}">

                                        {{ strtoupper($a->status) }}

                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

</div>

@endsection