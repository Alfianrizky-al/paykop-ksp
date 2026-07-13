@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center">

        <div>

            <h1 class="text-2xl font-bold">
                Detail Gaji
            </h1>

            <p class="text-gray-500 text-sm">
                Detail penggajian pegawai
            </p>

        </div>

        <a href="{{ route('gaji.index') }}"
           class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 text-sm">

            ← Kembali

        </a>

    </div>

    <!-- CARD -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <!-- HEADER DATA -->
        <div class="bg-blue-600 px-6 py-5 text-white">

            <h2 class="text-xl font-bold">

                {{ $gaji->pegawai->nama ?? '-' }}

            </h2>

            <p class="text-blue-100 text-sm mt-1">

                Periode:
                {{ $gaji->periode_formatted ?? $gaji->periode_bulan }}

            </p>

        </div>

        <!-- BODY -->
        <div class="p-6 space-y-6">

            <!-- INFORMASI -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="space-y-4">

                    <div>
                        <p class="text-sm text-gray-500">
                            Nama Pegawai
                        </p>

                        <p class="font-semibold">
                            {{ $gaji->pegawai->nama ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Jabatan
                        </p>

                        <p class="font-semibold">
                            {{ $gaji->pegawai->jabatan ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Golongan
                        </p>

                        <p class="font-semibold">
                            {{ $gaji->pegawai->golongan ?? '-' }}
                        </p>
                    </div>

                </div>

                <div class="space-y-4">

                    <div>
                        <p class="text-sm text-gray-500">
                            Periode
                        </p>

                        <p class="font-semibold">
                            {{ $gaji->periode_formatted ?? $gaji->periode_bulan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Status
                        </p>

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded text-xs font-semibold">

                            SUDAH DIPROSES

                        </span>
                    </div>

                </div>

            </div>

            <!-- RINCIAN GAJI -->
            <div class="border rounded-xl overflow-hidden">

                <div class="bg-gray-100 px-5 py-3 font-semibold">

                    Rincian Penggajian

                </div>

                <div class="divide-y">

                    <!-- GAJI POKOK -->
                    <div class="flex justify-between px-5 py-4">

                        <span>
                            Gaji Pokok
                        </span>

                        <strong>
                            Rp {{ number_format($gaji->gaji_pokok ?? 0,0,',','.') }}
                        </strong>

                    </div>

                    <!-- TUNJANGAN -->
                    <div class="flex justify-between px-5 py-4">

                        <span>
                            Tunjangan Kinerja
                        </span>

                        <strong class="text-blue-600">
                            Rp {{ number_format($gaji->tunjangan_kinerja ?? 0,0,',','.') }}
                        </strong>

                    </div>

                    <!-- TABITA -->
                    <div class="flex justify-between px-5 py-4">

                        <span>
                            Tabita
                        </span>

                        <strong class="text-red-600">
                            Rp {{ number_format($gaji->tabita ?? 0,0,',','.') }}
                        </strong>

                    </div>

                    <!-- PIUTANG -->
                    <div class="flex justify-between px-5 py-4">

                        <span>
                            Piutang
                        </span>

                        <strong class="text-red-600">
                            Rp {{ number_format($gaji->piutang ?? 0,0,',','.') }}
                        </strong>

                    </div>

                    <!-- MAKAN -->
                    <div class="flex justify-between px-5 py-4">

                        <span>
                            Makan
                        </span>

                        <strong class="text-red-600">
                            Rp {{ number_format($gaji->makan ?? 0,0,',','.') }}
                        </strong>

                    </div>

                    <!-- LAIN -->
                    <div class="flex justify-between px-5 py-4">

                        <span>
                            Lain-lain
                        </span>

                        <strong class="text-red-600">
                            Rp {{ number_format($gaji->lain_lain ?? 0,0,',','.') }}
                        </strong>

                    </div>

                    <!-- TOTAL -->
                    <div class="flex justify-between px-5 py-5 bg-green-50">

                        <span class="font-bold text-lg">
                            Gaji Bersih
                        </span>

                        <strong class="text-2xl text-green-600">

                            Rp {{ number_format($gaji->gaji_bersih ?? 0,0,',','.') }}

                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection