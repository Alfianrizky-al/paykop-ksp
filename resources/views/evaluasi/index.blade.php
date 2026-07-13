@extends('layouts.app')

@section('title', 'Evaluasi Kredit 5C')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

        <div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold mb-4">

                <div class="w-2 h-2 rounded-full bg-blue-600"></div>

                Credit Evaluation System

            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight">

                Evaluasi Kredit 5C

            </h1>

            <p class="text-gray-500 mt-3 text-sm md:text-base">

                Analisa Character, Capacity, Capital,
                Collateral, dan Condition anggota koperasi
                secara profesional dan terintegrasi.

            </p>

        </div>

        <!-- BUTTON -->
        <a href="{{ route('evaluasi-kredit.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 text-white font-semibold shadow-xl hover:scale-[1.02] transition-all duration-300">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 4v16m8-8H4" />

            </svg>

            Tambah Evaluasi

        </a>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))

        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl shadow-sm">

            {{ session('success') }}

        </div>

    @endif

    <!-- ERROR -->
    @if(session('error'))

        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl shadow-sm">

            {{ session('error') }}

        </div>

    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden"
         x-data="anggotaListSearch({{ $data->count() }})">

        <!-- TOP -->
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                <div>

                    <h2 class="text-lg font-bold text-gray-900">
                        Data Evaluasi Kredit
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        <span x-show="!normalizedQuery">Data analisa kredit anggota koperasi</span>
                        <span x-show="normalizedQuery" x-cloak>
                            Menampilkan <span x-text="visibleCount"></span> dari {{ $data->count() }} evaluasi
                        </span>
                    </p>

                </div>

                <x-anggota-list-search-input placeholder="Cari nama atau no anggota..." />

            </div>

        </div>

        @if($data->isEmpty())

            <!-- EMPTY -->
            <div class="p-14 text-center">

                <div class="w-24 h-24 rounded-full bg-gray-100 mx-auto flex items-center justify-center mb-4">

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

                <h3 class="text-xl font-bold text-gray-700">
                    Belum Ada Evaluasi
                </h3>

                <p class="text-gray-500 mt-2 text-sm">
                    Data evaluasi kredit anggota akan tampil di sini
                </p>

            </div>

        @else

            <x-anggota-list-search-empty />

            <div x-ref="listContainer" x-show="!noResults">

            <!-- DESKTOP -->
            <div class="hidden lg:block overflow-x-auto">

                <table class="min-w-full text-sm">

                    <!-- HEAD -->
                   <thead class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white uppercase text-xs tracking-wide">

<tr>

    <th class="px-6 py-5 text-left">
        No
    </th>

    <th class="px-6 py-5 text-left">
        Anggota
    </th>

    <th class="px-6 py-5 text-left">
        Usaha
    </th>

    <th class="px-6 py-5 text-left">
        Agunan
    </th>

    <th class="px-6 py-5 text-center">
        Status
    </th>

    <th class="px-6 py-5 text-center">
        Aksi
    </th>

</tr>

</thead>

                    <!-- BODY -->
                    <tbody class="divide-y divide-gray-100">

@foreach($data as $index => $item)

@php

$statusColor = match($item->status) {

    'DITERIMA' => 'bg-green-100 text-green-700',

    'DIPERTIMBANGKAN' => 'bg-yellow-100 text-yellow-700',

    'DITOLAK' => 'bg-red-100 text-red-700',

    default => 'bg-gray-100 text-gray-700'

};

@endphp

<tr class="hover:bg-blue-50/40 transition-all duration-200"
    data-search-item
    data-search-key="{{ $item->id }}"
    data-search-nama="{{ $item->anggota->nama ?? '' }}"
    data-search-no="{{ $item->anggota->no_anggota ?? '' }}"
    x-show="isItemVisible($el)">

    <!-- NO -->
    <td class="px-6 py-5 font-semibold text-gray-700">

        {{ $index + 1 }}

    </td>

    <!-- ANGGOTA -->
    <td class="px-6 py-5 min-w-[250px]">

        <div class="font-bold text-gray-900">

            {{ $item->anggota->nama ?? '-' }}

        </div>

        <div class="text-xs text-gray-500 mt-1">

            {{ $item->anggota->no_anggota ?? '-' }}

        </div>

        <div class="text-xs text-blue-600 mt-2">

            Umur :
            {{ $item->umur ?? '-' }} Tahun

        </div>

    </td>

    <!-- USAHA -->
    <td class="px-6 py-5 min-w-[220px]">

        <div class="space-y-2">

            <div class="font-semibold text-gray-800">

                {{ $item->usaha ?? '-' }}

            </div>

            <div class="text-xs text-gray-500">

                Lama Usaha :
                {{ $item->lama_usaha ?? '-' }}

            </div>

            <div class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">

                Rp {{ number_format($item->volume_usaha ?? 0,0,',','.') }}

            </div>

        </div>

    </td>

    <!-- AGUNAN -->
    <td class="px-6 py-5 min-w-[220px]">

        <div class="space-y-2">

            <div class="font-semibold text-gray-800">

                {{ $item->jenis_agunan ?? '-' }}

            </div>

            <div class="text-xs text-gray-500">

                {{ $item->status_kepemilikan ?? '-' }}

            </div>

            <div class="inline-flex px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">

                Rp {{ number_format($item->nilai_taksiran ?? 0,0,',','.') }}

            </div>

        </div>

    </td>

    <!-- STATUS -->
    <td class="px-6 py-5 text-center">

        <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold {{ $statusColor }}">

            {{ $item->status ?? 'PROSES' }}

        </span>

    </td>

    <!-- AKSI -->
    <td class="px-6 py-5">

        <div class="flex flex-col gap-2">

            <a href="{{ route('evaluasi-kredit.show', $item->id) }}"
               class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-center text-sm font-semibold">

                Detail

            </a>

            <a href="{{ route('evaluasi-kredit.edit', $item->id) }}"
               class="px-4 py-2 rounded-xl bg-blue-100 hover:bg-blue-200 text-blue-700 text-center text-sm font-semibold">

                Edit

            </a>

            <form action="{{ route('evaluasi-kredit.destroy', $item->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus data evaluasi ini?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="w-full px-4 py-2 rounded-xl bg-red-100 hover:bg-red-200 text-red-700 text-sm font-semibold">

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

            <!-- MOBILE -->
            <div class="lg:hidden divide-y divide-gray-100">

                @foreach($data as $item)

                    @php

                        $statusColor = match($item->status) {

                            'DITERIMA' => 'bg-green-100 text-green-700',

                            'DIPERTIMBANGKAN' => 'bg-yellow-100 text-yellow-700',

                            'DITOLAK' => 'bg-red-100 text-red-700',

                            default => 'bg-gray-100 text-gray-700'
                        };

                    @endphp

                    <div class="p-5 space-y-5"
                         data-search-item
                         data-search-key="{{ $item->id }}"
                         data-search-nama="{{ $item->anggota->nama ?? '' }}"
                         data-search-no="{{ $item->anggota->no_anggota ?? '' }}"
                         x-show="isItemVisible($el)">

                        <!-- TOP -->
                        <div class="flex items-start justify-between gap-3">

                            <div>

                                <h3 class="font-bold text-gray-900 text-lg">

                                    {{ $item->anggota->nama ?? '-' }}

                                </h3>

                                <p class="text-sm text-gray-500 mt-1">

                                    {{ $item->anggota->no_anggota ?? '-' }}

                                </p>

                            </div>

                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusColor }}">

                                {{ $item->status ?? 'PROSES' }}

                            </span>

                        </div>

                        <!-- INFO RINGKAS -->
                        <div class="bg-blue-50 rounded-2xl p-4">

                            <div class="text-sm text-gray-500">Volume Usaha</div>

                            <div class="text-2xl font-bold text-blue-700 mt-1">

                                Rp {{ number_format($item->volume_usaha ?? 0,0,',','.') }}

                            </div>

                            <div class="flex items-center justify-between mt-2 text-xs">

                                <div class="text-gray-500">

                                    {{ $item->usaha ?? '-' }}

                                </div>

                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700 font-bold">

                                    {{ $item->lama_usaha ?? '-' }}

                                </span>

                            </div>

                        </div>

                        <!-- DETAIL -->
                        <div class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm">

                            <div>

                                <p class="text-[11px] uppercase tracking-wide text-gray-500">
                                    Umur
                                </p>

                                <p class="font-semibold text-gray-800 mt-0.5">

                                    {{ $item->umur ?? '-' }} Tahun

                                </p>

                            </div>

                            <div>

                                <p class="text-[11px] uppercase tracking-wide text-gray-500">
                                    Etos Kerja
                                </p>

                                <p class="font-semibold text-gray-800 mt-0.5">

                                    {{ $item->etos_kerja ?? '-' }}

                                </p>

                            </div>

                            <div>

                                <p class="text-[11px] uppercase tracking-wide text-gray-500">
                                    Agunan
                                </p>

                                <p class="font-semibold text-gray-800 mt-0.5">

                                    {{ $item->jenis_agunan ?? '-' }}

                                </p>

                            </div>

                            <div>

                                <p class="text-[11px] uppercase tracking-wide text-gray-500">
                                    Nilai Taksiran
                                </p>

                                <p class="font-bold text-green-700 mt-0.5">

                                    Rp {{ number_format($item->nilai_taksiran ?? 0,0,',','.') }}

                                </p>

                            </div>

                        </div>

                        <!-- ACTION -->
                        <div class="grid grid-cols-3 gap-2 pt-1">

                            <a href="{{ route('evaluasi-kredit.show', $item->id) }}"
                               class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-2xl bg-gray-100 active:bg-gray-200 text-gray-700 text-xs font-semibold transition">

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>

                                Detail

                            </a>

                            <a href="{{ route('evaluasi-kredit.edit', $item->id) }}"
                               class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-2xl bg-blue-100 active:bg-blue-200 text-blue-700 text-xs font-semibold transition">

                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>

                                Edit

                            </a>

                            <form action="{{ route('evaluasi-kredit.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data evaluasi ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="w-full flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-2xl bg-red-100 active:bg-red-200 text-red-700 text-xs font-semibold transition">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.595-1.858L5 7m5 4v6m4-6v6m1-10V9a1 1 0 00-1-1h-4a1 1 0 00-1 1v1M4 7h16" />
                                    </svg>

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

            </div>

        @endif

    </div>

</div>

@endsection