@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

        <!-- TITLE -->
        <div>

            <div class="flex items-center gap-3">

                <div
                    class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow-lg">

                    <svg class="w-6 h-6 text-white"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />

                    </svg>

                </div>

                <div>

                    <h1 class="text-2xl md:text-3xl font-black text-gray-900 tracking-tight">

                        Data Gaji Pegawai

                    </h1>

                    <p class="text-sm text-gray-500 mt-1">

                        Monitoring dan manajemen penggajian pegawai koperasi

                    </p>

                </div>

            </div>

        </div>

        <!-- BUTTON -->
        <div>

            <a href="{{ route('gaji.create') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 font-semibold text-sm w-full sm:w-auto">

                <svg class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 4v16m8-8H4" />

                </svg>

                <span>Input Gaji</span>

            </a>

        </div>

    </div>

    <!-- ALERT -->
    @if(session('success'))

        <div
            class="flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 shadow-sm">

            <svg class="w-5 h-5 text-green-600 mt-0.5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 13l4 4L19 7" />

            </svg>

            <div class="text-sm font-medium text-green-700">

                {{ session('success') }}

            </div>

        </div>

    @endif

    @if(session('error'))

        <div
            class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 shadow-sm">

            <svg class="w-5 h-5 text-red-600 mt-0.5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6 18L18 6M6 6l12 12" />

            </svg>

            <div class="text-sm font-medium text-red-700">

                {{ session('error') }}

            </div>

        </div>

    @endif

    <!-- EMPTY -->
    @if($data->isEmpty())

        <div
            class="bg-white border border-gray-200 rounded-3xl shadow-sm p-10 md:p-16 text-center">

            <div
                class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center mb-6">

                <svg class="w-12 h-12 text-blue-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.5"
                        d="M17 9V7a5 5 0 00-10 0v2m-2 0h14l1 11H4L5 9z" />

                </svg>

            </div>

            <h3 class="text-2xl font-bold text-gray-800">

                Belum Ada Data Gaji

            </h3>

            <p class="text-gray-500 mt-3 max-w-md mx-auto leading-relaxed">

                Silahkan lakukan input penggajian pegawai untuk mulai
                mengelola payroll koperasi.

            </p>

            <div class="mt-8">

                <a href="{{ route('gaji.create') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-semibold transition-all shadow-lg">

                    <svg class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 4v16m8-8H4" />

                    </svg>

                    Input Gaji

                </a>

            </div>

        </div>

    @else

    <!-- TABLE CARD -->
    <div
        class="bg-white border border-gray-200 rounded-3xl shadow-sm overflow-hidden">

        <!-- TOP BAR -->
        <div
            class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50">

            <div
                class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                <div>

                    <h2 class="text-lg font-bold text-gray-900">

                        Riwayat Penggajian

                    </h2>

                    <p class="text-sm text-gray-500 mt-1">

                        Total data:
                        {{ $data->count() }} penggajian

                    </p>

                </div>

                <div
                    class="flex items-center gap-2 text-sm text-gray-500">

                    <div
                        class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse">
                    </div>

                    Data realtime aktif

                </div>

            </div>

        </div>

        <!-- MOBILE CARD -->
        <div class="block lg:hidden divide-y divide-gray-100">

            @foreach($data as $index => $item)

            @php

                $potongan =
                    ($item->tabita ?? 0)
                    +
                    ($item->piutang ?? 0)
                    +
                    ($item->makan ?? 0)
                    +
                    ($item->lain_lain ?? 0);

            @endphp

            <div class="p-5 space-y-4 hover:bg-gray-50 transition">

                <!-- TOP -->
                <div class="flex justify-between items-start gap-3">

                    <div>

                        <h3 class="font-bold text-gray-900 text-base">

                            {{ $item->pegawai->nama ?? '-' }}

                        </h3>

                        <p class="text-xs text-gray-500 mt-1">

                            NIK:
                            {{ $item->pegawai->nik ?? '-' }}

                        </p>

                    </div>

                    <span
                        class="px-3 py-1 rounded-xl bg-blue-100 text-blue-700 text-xs font-bold whitespace-nowrap">

                        {{ $item->periode_formatted ?? $item->periode_bulan }}

                    </span>

                </div>

                <!-- DETAIL -->
                <div class="grid grid-cols-2 gap-4 text-sm">

                    <div>

                        <p class="text-gray-500 text-xs mb-1">

                            Gaji Pokok

                        </p>

                        <p class="font-semibold text-gray-800">

                            Rp {{ number_format($item->gaji_pokok ?? 0,0,',','.') }}

                        </p>

                    </div>

                    <div>

                        <p class="text-gray-500 text-xs mb-1">

                            Tunjangan

                        </p>

                        <p class="font-semibold text-blue-600">

                            Rp {{ number_format($item->tunjangan_kinerja ?? 0,0,',','.') }}

                        </p>

                    </div>

                    <div>

                        <p class="text-gray-500 text-xs mb-1">

                            Potongan

                        </p>

                        <p class="font-semibold text-red-600">

                            Rp {{ number_format($potongan,0,',','.') }}

                        </p>

                    </div>

                    <div>

                        <p class="text-gray-500 text-xs mb-1">

                            Gaji Bersih

                        </p>

                        <p class="font-bold text-green-600">

                            Rp {{ number_format($item->gaji_bersih ?? 0,0,',','.') }}

                        </p>

                    </div>

                </div>

                <!-- ACTION -->
                <div class="grid grid-cols-3 gap-2 pt-2">

                    <!-- DETAIL -->
                    <a href="{{ route('gaji.show', $item->id) }}"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold text-sm transition">

                        Detail

                    </a>

                    <!-- SLIP -->
                    <a href="{{ route('gaji.slip', $item->id) }}"
                        target="_blank"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-100 font-semibold text-sm transition">

                        Slip

                    </a>

                    <!-- DELETE -->
                    <form action="{{ route('gaji.destroy', $item->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus data gaji ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="w-full inline-flex items-center justify-center px-4 py-2 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 font-semibold text-sm transition">

                            Hapus

                        </button>

                    </form>

                </div>

            </div>

            @endforeach

        </div>

        <!-- DESKTOP TABLE -->
        <div class="hidden lg:block overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead
                    class="bg-gradient-to-r from-slate-100 to-gray-100 text-gray-700 uppercase text-xs tracking-wider">

                    <tr>

                        <th class="px-6 py-4 text-left font-bold">No</th>
                        <th class="px-6 py-4 text-left font-bold">Pegawai</th>
                        <th class="px-6 py-4 text-left font-bold">Periode</th>
                        <th class="px-6 py-4 text-left font-bold">Gaji Pokok</th>
                        <th class="px-6 py-4 text-left font-bold">Tunjangan</th>
                        <th class="px-6 py-4 text-left font-bold">Potongan</th>
                        <th class="px-6 py-4 text-left font-bold">Gaji Bersih</th>
                        <th class="px-6 py-4 text-center font-bold">Aksi</th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @foreach($data as $index => $item)

                    @php

                        $potongan =
                            ($item->tabita ?? 0)
                            +
                            ($item->piutang ?? 0)
                            +
                            ($item->makan ?? 0)
                            +
                            ($item->lain_lain ?? 0);

                    @endphp

                    <tr
                        class="hover:bg-blue-50/40 transition-all duration-200">

                        <td class="px-6 py-5 text-gray-700 font-medium">

                            {{ $index + 1 }}

                        </td>

                        <td class="px-6 py-5">

                            <div class="flex items-center gap-3">

                                <div
                                    class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold shadow-md">

                                    {{ strtoupper(substr($item->pegawai->nama ?? 'P', 0, 1)) }}

                                </div>

                                <div>

                                    <div
                                        class="font-bold text-gray-900">

                                        {{ $item->pegawai->nama ?? '-' }}

                                    </div>

                                    <div
                                        class="text-xs text-gray-500 mt-1">

                                        NIK:
                                        {{ $item->pegawai->nik ?? '-' }}

                                    </div>

                                </div>

                            </div>

                        </td>

                        <td class="px-6 py-5">

                            <span
                                class="inline-flex items-center px-3 py-1.5 rounded-xl bg-blue-100 text-blue-700 text-xs font-bold">

                                {{ $item->periode_formatted ?? $item->periode_bulan }}

                            </span>

                        </td>

                        <td class="px-6 py-5 font-semibold text-gray-800 whitespace-nowrap">

                            Rp {{ number_format($item->gaji_pokok ?? 0,0,',','.') }}

                        </td>

                        <td class="px-6 py-5 whitespace-nowrap">

                            <span class="font-bold text-blue-600">

                                Rp {{ number_format($item->tunjangan_kinerja ?? 0,0,',','.') }}

                            </span>

                        </td>

                        <td class="px-6 py-5 whitespace-nowrap">

                            <span class="font-bold text-red-600">

                                Rp {{ number_format($potongan,0,',','.') }}

                            </span>

                        </td>

                        <td class="px-6 py-5 whitespace-nowrap">

                            <span
                                class="inline-flex items-center px-3 py-2 rounded-xl bg-green-50 text-green-700 font-black">

                                Rp {{ number_format($item->gaji_bersih ?? 0,0,',','.') }}

                            </span>

                        </td>

                        <!-- ACTION -->
                        <td class="px-6 py-5">

                            <div
                                class="flex items-center justify-center gap-2">

                                <!-- DETAIL -->
                                <a href="{{ route('gaji.show', $item->id) }}"
                                    class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold text-sm transition-all">

                                    Detail

                                </a>

                                <!-- SLIP -->
                                <a href="{{ route('gaji.slip', $item->id) }}"
                                    target="_blank"
                                    class="inline-flex items-center px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-100 font-semibold text-sm transition-all">

                                    Slip

                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('gaji.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data gaji ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex items-center px-4 py-2 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 font-semibold text-sm transition-all">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    @endif

</div>

@endsection