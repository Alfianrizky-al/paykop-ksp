@extends('layouts.app')

@section('title', 'Detail Pengajuan Kredit')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div class="flex items-center gap-4">

            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-7 h-7 text-white"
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
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                    Detail Pengajuan Kredit
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi lengkap pengajuan kredit anggota koperasi
                </p>
            </div>

        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- EDIT -->
            <a href="{{ route('pengajuan-kredit.edit', $pengajuan->id) }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-yellow-100 hover:bg-yellow-200 text-yellow-700 font-semibold transition">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5h2m-1-1v2m-7 8l8-8 4 4-8 8H5v-4z" />
                </svg>
                Edit
            </a>

            <!-- KEMBALI -->
            <a href="{{ route('pengajuan-kredit.index') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-semibold transition">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

    </div>

    <!-- ANGGOTA HEADER CARD -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-indigo-50 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>
                <div class="text-sm text-blue-600 font-semibold">Anggota</div>
                <h2 class="text-2xl font-bold text-gray-900 mt-1">
                    {{ $pengajuan->anggota->nama ?? '-' }}
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    No Anggota: {{ $pengajuan->anggota->no_anggota ?? '-' }}
                </p>
            </div>

            <div>
                @php
                    $status = $pengajuan->status ?? 'proses';
                @endphp

                @if($status == 'disetujui')
                    <span class="inline-flex items-center px-5 py-2 rounded-2xl bg-green-100 text-green-700 text-sm font-bold">
                        DISETUJUI
                    </span>
                @elseif($status == 'ditolak')
                    <span class="inline-flex items-center px-5 py-2 rounded-2xl bg-red-100 text-red-700 text-sm font-bold">
                        DITOLAK
                    </span>
                @else
                    <span class="inline-flex items-center px-5 py-2 rounded-2xl bg-yellow-100 text-yellow-700 text-sm font-bold">
                        PROSES
                    </span>
                @endif
            </div>

        </div>

    </div>

    <!-- PENGAJUAN DANA -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-green-50 to-emerald-50">
            <h2 class="text-lg font-bold text-gray-800">Pengajuan Dana</h2>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Jumlah Pengajuan</div>
                <div class="text-3xl font-bold text-blue-700">
                    Rp {{ number_format($pengajuan->jumlah_pengajuan ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div>
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Terbilang</div>
                <div class="text-gray-800 leading-relaxed">
                    {{ $pengajuan->terbilang ?? '-' }}
                </div>
            </div>

        </div>

    </div>

    <!-- DATA USAHA -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-purple-50 to-fuchsia-50">
            <h2 class="text-lg font-bold text-gray-800">Data Usaha</h2>
        </div>

        <div class="p-6 space-y-6">

            <div>
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Tujuan Usaha</div>
                <div class="font-semibold text-gray-800 text-lg">
                    {{ $pengajuan->tujuan_usaha ?? '-' }}
                </div>
            </div>

            <div>
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Prospek Usaha</div>
                <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $pengajuan->prospek_usaha ?? '-' }}
                </div>
            </div>

        </div>

    </div>

    <!-- MODAL & KEUANGAN -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-cyan-50 to-sky-50">
            <h2 class="text-lg font-bold text-gray-800">Modal & Keuangan</h2>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Modal Tersedia</div>
                <div class="font-bold text-gray-800 text-xl">
                    Rp {{ number_format($pengajuan->modal ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-5">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Sumber Modal</div>
                <div class="font-semibold text-gray-800">
                    {{ $pengajuan->sumber_modal ?? '-' }}
                </div>
            </div>

            <div class="bg-green-50 rounded-2xl p-5">
                <div class="text-xs uppercase tracking-wide text-green-600 mb-1">Uang Tunai</div>
                <div class="font-bold text-green-700 text-xl">
                    Rp {{ number_format($pengajuan->uang_tunai ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-blue-50 rounded-2xl p-5">
                <div class="text-xs uppercase tracking-wide text-blue-600 mb-1">Keuntungan Bulanan</div>
                <div class="font-bold text-blue-700 text-xl">
                    Rp {{ number_format($pengajuan->keuntungan_bulanan ?? 0, 0, ',', '.') }}
                </div>
            </div>

        </div>

    </div>

    <!-- OPERASIONAL -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-pink-50 to-rose-50">
            <h2 class="text-lg font-bold text-gray-800">Operasional</h2>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Jumlah Karyawan</div>
                <div class="font-semibold text-gray-800 text-xl">
                    {{ $pengajuan->jumlah_karyawan ?? 0 }} <span class="text-base font-normal text-gray-500">Orang</span>
                </div>
            </div>

            <div>
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Wilayah Usaha</div>
                <div class="font-semibold text-gray-800">
                    {{ $pengajuan->wilayah_usaha ?? '-' }}
                </div>
            </div>

        </div>

    </div>

    <!-- ANGSURAN / JANGKA WAKTU -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-orange-50 to-amber-50">
            <h2 class="text-lg font-bold text-gray-800">Angsuran</h2>
        </div>

        <div class="p-6">
            <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Jangka Waktu</div>
            <div class="font-bold text-gray-800 text-3xl">
                {{ $pengajuan->jangka_waktu ?? 0 }} <span class="text-xl font-semibold">Bulan</span>
            </div>
        </div>

    </div>

    <!-- BOTTOM ACTIONS -->
    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-2">
        <a href="{{ route('pengajuan-kredit.index') }}"
           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-semibold transition">
            Kembali ke Daftar
        </a>

        <a href="{{ route('pengajuan-kredit.edit', $pengajuan->id) }}"
           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-yellow-500 to-orange-600 text-white font-semibold shadow transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m-7 8l8-8 4 4-8 8H5v-4z" />
            </svg>
            Edit Pengajuan
        </a>
    </div>

</div>

@endsection