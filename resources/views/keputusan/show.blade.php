@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>

            <div class="flex items-center gap-4">

                <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow-lg">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-8 h-8 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />

                    </svg>

                </div>

                <div>

                    <h1 class="text-3xl font-bold text-gray-800">
                        Detail Keputusan Kredit
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Informasi lengkap keputusan kredit anggota koperasi
                    </p>

                </div>

            </div>

        </div>

        <!-- BUTTON -->
        <div class="flex flex-wrap gap-3">

            <a href="{{ route('keputusan-kredit.edit', $data->id) }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-yellow-100 hover:bg-yellow-200 text-yellow-700 font-semibold transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M11 5h2m-1-1v2m-7 8l8-8 4 4-8 8H5v-4z" />

                </svg>

                Edit

            </a>

            <a href="{{ route('keputusan-kredit.index') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-semibold transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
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

    </div>

    <!-- STATUS -->
    @php

        $statusColor = match(strtolower($data->kelayakan ?? '')) {

            'baik' => 'bg-green-100 text-green-700 border-green-200',

            'cukup' => 'bg-yellow-100 text-yellow-700 border-yellow-200',

            'kurang' => 'bg-red-100 text-red-700 border-red-200',

            default => 'bg-gray-100 text-gray-700 border-gray-200'

        };

    @endphp

    <!-- INFO CARD -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <!-- TOP -->
        <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-white">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                <div>

                    <h2 class="text-xl font-bold text-gray-800">

                        {{ $data->anggota->nama ?? '-' }}

                    </h2>

                    <p class="text-sm text-gray-500 mt-1">

                        No Anggota :
                        {{ $data->anggota->no_anggota ?? '-' }}

                    </p>

                </div>

                <div>

                    <span class="inline-flex items-center px-5 py-2 rounded-2xl border text-sm font-bold {{ $statusColor }}">

                        {{ strtoupper($data->kelayakan ?? 'PROSES') }}

                    </span>

                </div>

            </div>

        </div>

        <!-- CONTENT -->
        <div class="p-6 md:p-8 space-y-8">

            <!-- GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                <!-- KEMAMPUAN -->
                <div class="bg-blue-50 rounded-3xl p-5 border border-blue-100">

                    <p class="text-sm text-blue-600 font-semibold mb-2">
                        Kemampuan Bayar
                    </p>

                    <h3 class="text-2xl font-bold text-blue-800">

                        Rp {{ number_format($data->kemampuan_bayar ?? 0, 0, ',', '.') }}

                    </h3>

                </div>

                <!-- PINJAMAN -->
                <div class="bg-indigo-50 rounded-3xl p-5 border border-indigo-100">

                    <p class="text-sm text-indigo-600 font-semibold mb-2">
                        Besar Pinjaman
                    </p>

                    <h3 class="text-2xl font-bold text-indigo-800">

                        Rp {{ number_format($data->besar_pinjaman ?? 0, 0, ',', '.') }}

                    </h3>

                </div>

                <!-- REALISASI -->
                <div class="bg-green-50 rounded-3xl p-5 border border-green-100">

                    <p class="text-sm text-green-600 font-semibold mb-2">
                        Jumlah Realisasi
                    </p>

                    <h3 class="text-2xl font-bold text-green-800">

                        Rp {{ number_format($data->jumlah_realisasi ?? 0, 0, ',', '.') }}

                    </h3>

                </div>

                <!-- ANGSURAN -->
                <div class="bg-yellow-50 rounded-3xl p-5 border border-yellow-100">

                    <p class="text-sm text-yellow-600 font-semibold mb-2">
                        Angsuran / Bulan
                    </p>

                    <h3 class="text-2xl font-bold text-yellow-800">

                        Rp {{ number_format($data->angsuran ?? 0, 0, ',', '.') }}

                    </h3>

                </div>

                <!-- JANGKA -->
                <div class="bg-purple-50 rounded-3xl p-5 border border-purple-100">

                    <p class="text-sm text-purple-600 font-semibold mb-2">
                        Jangka Waktu
                    </p>

                    <h3 class="text-2xl font-bold text-purple-800">

                        {{ $data->jangka_waktu ?? 0 }} Bulan

                    </h3>

                </div>

                <!-- TANGGAL -->
                <div class="bg-rose-50 rounded-3xl p-5 border border-rose-100">

                    <p class="text-sm text-rose-600 font-semibold mb-2">
                        Tanggal Realisasi
                    </p>

                    <h3 class="text-xl font-bold text-rose-800">

                        {{ \Carbon\Carbon::parse($data->tanggal_realisasi)->translatedFormat('d F Y') }}

                    </h3>

                </div>

            </div>

            <!-- CATATAN -->
            <div class="bg-gray-50 border border-gray-100 rounded-3xl p-6">

                <div class="flex items-center gap-3 mb-4">

                    <div class="w-11 h-11 rounded-2xl bg-gray-200 flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5 text-gray-700"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />

                        </svg>

                    </div>

                    <div>

                        <h3 class="font-bold text-gray-800">
                            Catatan Tambahan
                        </h3>

                        <p class="text-sm text-gray-500">
                            Informasi tambahan keputusan kredit
                        </p>

                    </div>

                </div>

                <div class="text-gray-700 leading-relaxed">

                    {{ $data->catatan ?? 'Tidak ada catatan tambahan.' }}

                </div>

            </div>

        </div>

    </div>

</div>

@endsection