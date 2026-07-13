@extends('layouts.app')

@section('title', 'Pengajuan Kredit')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

        <div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold mb-4">

                <div class="w-2 h-2 rounded-full bg-blue-600"></div>

                Credit Management

            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight">

                Pengajuan Kredit

            </h1>

            <p class="text-gray-500 mt-3 text-sm md:text-base">

                Kelola seluruh pengajuan kredit anggota koperasi
                dengan tampilan modern, profesional, dan responsif.

            </p>

        </div>

        <!-- BUTTON -->
        <a href="{{ route('pengajuan-kredit.create') }}"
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

            Tambah Pengajuan

        </a>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))

        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl shadow-sm">

            {{ session('success') }}

        </div>

    @endif

    <!-- TABLE CARD -->
    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden"
         x-data="anggotaListSearch({{ $data->count() }})">

        <!-- TOP -->
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                <div>

                    <h2 class="text-lg font-bold text-gray-900">
                        Data Pengajuan Kredit
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        <span x-show="!normalizedQuery">Data pengajuan kredit anggota koperasi</span>
                        <span x-show="normalizedQuery" x-cloak>
                            Menampilkan <span x-text="visibleCount"></span> dari {{ $data->count() }} pengajuan
                        </span>
                    </p>

                </div>

                <x-anggota-list-search-input placeholder="Cari nama atau no anggota..." />

            </div>

        </div>

        @if($data->isEmpty())

            <!-- EMPTY -->
            <div class="p-14 text-center">

                <div class="w-24 h-24 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-5">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-12 w-12 text-gray-400"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M9 17v-2a4 4 0 014-4h4"/>

                    </svg>

                </div>

                <h3 class="text-xl font-bold text-gray-700">

                    Belum Ada Pengajuan

                </h3>

                <p class="text-gray-500 mt-2 text-sm">

                    Data pengajuan kredit anggota akan muncul di sini

                </p>

            </div>

        @else

            <x-anggota-list-search-empty />

            <div x-ref="listContainer" x-show="!noResults">

            <!-- DESKTOP TABLE -->
            <div class="hidden lg:block overflow-x-auto">

                <table class="min-w-full text-sm">

                    <!-- HEAD -->
                    <thead class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white uppercase text-xs tracking-wide">

                        <tr>

                            <th class="px-6 py-5 text-left w-12">
                                No
                            </th>

                            <th class="px-6 py-5 text-left">
                                Anggota
                            </th>

                            <th class="px-6 py-5 text-left">
                                Operasional
                            </th>

                            <th class="px-6 py-5 text-center w-48">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <!-- BODY -->
                    <tbody class="divide-y divide-gray-100">

                        @foreach($data as $i => $item)

                            <tr class="hover:bg-blue-50/50 transition-all duration-200 align-top"
                                data-search-item
                                data-search-key="{{ $item->id }}"
                                data-search-nama="{{ $item->anggota->nama ?? '' }}"
                                data-search-no="{{ $item->anggota->no_anggota ?? '' }}"
                                x-show="isItemVisible($el)">

                                <!-- NO -->
                                <td class="px-6 py-5 font-semibold text-gray-700">
                                    {{ $i + 1 }}
                                </td>

                                <!-- ANGGOTA + JUMLAH PENGAJUAN -->
                                <td class="px-6 py-5">

                                    <div class="font-bold text-gray-900 text-base">
                                        {{ $item->anggota->nama ?? '-' }}
                                    </div>

                                    <div class="text-xs text-gray-500 mt-0.5">
                                        No Anggota: {{ $item->anggota->no_anggota ?? '-' }}
                                    </div>

                                    <div class="mt-3">
                                        <div class="font-bold text-blue-700 text-lg">
                                            Rp {{ number_format($item->jumlah_pengajuan ?? 0, 0, ',', '.') }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            {{ $item->terbilang ?? '-' }}
                                        </div>
                                        <div class="mt-2">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold">
                                                {{ $item->jangka_waktu ?? 0 }} Bulan
                                            </span>
                                        </div>
                                    </div>

                                </td>

                                <!-- OPERASIONAL -->
                                <td class="px-6 py-5 min-w-[220px]">

                                    <div class="space-y-3">

                                        <div>
                                            <div class="text-xs text-gray-500">Jumlah Karyawan</div>
                                            <div class="font-semibold text-gray-800 mt-0.5">
                                                {{ $item->jumlah_karyawan ?? 0 }} Orang
                                            </div>
                                        </div>

                                        <div>
                                            <div class="text-xs text-gray-500">Wilayah Usaha</div>
                                            <div class="text-sm font-medium text-gray-700 mt-0.5">
                                                {{ $item->wilayah_usaha ?? '-' }}
                                            </div>
                                        </div>

                                        <div class="pt-1">
                                            @php
                                                $status = $item->status ?? 'proses';
                                            @endphp

                                            @if($status == 'disetujui')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                                    Disetujui
                                                </span>
                                            @elseif($status == 'ditolak')
                                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                                    Proses
                                                </span>
                                            @endif
                                        </div>

                                    </div>

                                </td>

                                <!-- AKSI -->
                                <td class="px-6 py-5">
                                    <div class="flex flex-col gap-2">

                                        <!-- DETAIL -->
                                        <a href="{{ route('pengajuan-kredit.show', $item->id) }}"
                                           class="px-4 py-2 rounded-xl bg-emerald-100 text-emerald-700 hover:bg-emerald-200 text-sm font-semibold transition text-center">
                                            Detail
                                        </a>

                                        <!-- EDIT -->
                                        <a href="{{ route('pengajuan-kredit.edit', $item->id) }}"
                                           class="px-4 py-2 rounded-xl bg-blue-100 text-blue-700 hover:bg-blue-200 text-sm font-semibold transition text-center">
                                            Edit
                                        </a>

                                        <!-- DELETE -->
                                        <form action="{{ route('pengajuan-kredit.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="w-full px-4 py-2 rounded-xl bg-red-100 text-red-700 hover:bg-red-200 text-sm font-semibold transition">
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

            <!-- MOBILE CARD (Simplified) -->
            <div class="lg:hidden divide-y divide-gray-100">

                @foreach($data as $item)

                    @php
                        $status = $item->status ?? 'proses';
                    @endphp

                    <div class="p-5 space-y-4"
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
                                <p class="text-sm text-gray-500 mt-0.5">
                                    {{ $item->anggota->no_anggota ?? '-' }}
                                </p>
                            </div>

                            @if($status == 'disetujui')
                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold self-start">
                                    Disetujui
                                </span>
                            @elseif($status == 'ditolak')
                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold self-start">
                                    Ditolak
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold self-start">
                                    Proses
                                </span>
                            @endif

                        </div>

                        <!-- JUMLAH & JANGKA -->
                        <div class="bg-blue-50 rounded-2xl p-4">
                            <div class="text-sm text-gray-500">Jumlah Pengajuan</div>
                            <div class="text-2xl font-bold text-blue-700 mt-1">
                                Rp {{ number_format($item->jumlah_pengajuan ?? 0,0,',','.') }}
                            </div>
                            <div class="flex items-center justify-between mt-2 text-xs">
                                <div class="text-gray-500">{{ $item->terbilang ?? '-' }}</div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700 font-bold">
                                    {{ $item->jangka_waktu ?? 0 }} Bulan
                                </span>
                            </div>
                        </div>

                        <!-- OPERASIONAL -->
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-500 text-xs">Jumlah Karyawan</p>
                                <p class="font-semibold text-gray-800 mt-0.5">{{ $item->jumlah_karyawan ?? 0 }} Orang</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs">Wilayah Usaha</p>
                                <p class="font-medium text-gray-700 mt-0.5">{{ $item->wilayah_usaha ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- ACTION -->
                        <div class="flex gap-3 pt-1">
                            <a href="{{ route('pengajuan-kredit.show', $item->id) }}"
                               class="flex-1 text-center px-4 py-3 rounded-2xl bg-emerald-100 text-emerald-700 font-semibold text-sm">
                                Detail
                            </a>

                            <a href="{{ route('pengajuan-kredit.edit', $item->id) }}"
                               class="flex-1 text-center px-4 py-3 rounded-2xl bg-blue-100 text-blue-700 font-semibold text-sm">
                                Edit
                            </a>

                            <form action="{{ route('pengajuan-kredit.destroy', $item->id) }}"
                                  method="POST"
                                  class="flex-1"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full px-4 py-3 rounded-2xl bg-red-100 text-red-700 font-semibold text-sm">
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