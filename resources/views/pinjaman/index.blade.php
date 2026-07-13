@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

        <div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold mb-4">

                <div class="w-2 h-2 rounded-full bg-blue-600"></div>

                Loan Management

            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight">

                Data Pinjaman

            </h1>

            <p class="text-gray-500 mt-3 text-sm md:text-base">

                Kelola seluruh data pinjaman anggota koperasi simpan pinjam
                dengan tampilan modern dan ringkas.

            </p>

        </div>

        <!-- BUTTON -->
        <a href="{{ route('pinjaman.create') }}"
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

            Tambah Pinjaman

        </a>

    </div>

    <!-- SUCCESS / ERROR -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl shadow-sm">
            {{ session('error') }}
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
                        Daftar Pinjaman
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        <span x-show="!normalizedQuery">Total: {{ $data->count() }} pinjaman</span>
                        <span x-show="normalizedQuery" x-cloak>
                            Menampilkan <span x-text="visibleCount"></span> dari {{ $data->count() }} pinjaman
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0-6C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z" />
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-gray-700">
                    Belum Ada Pinjaman
                </h3>
                <p class="text-gray-500 mt-2 text-sm">
                    Data pinjaman anggota akan muncul di sini
                </p>

            </div>

        @else

            <x-anggota-list-search-empty />

            <div x-ref="listContainer" x-show="!noResults">

            <!-- DESKTOP TABLE -->
            <div class="hidden lg:block overflow-x-auto">

                <table class="min-w-full text-sm">

                    <thead class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white uppercase text-xs tracking-wide">
                        <tr>
                            <th class="px-6 py-4 text-left w-12">No</th>
                            <th class="px-6 py-4 text-left">Anggota</th>
                            <th class="px-6 py-4 text-left">PIC</th>
                            <th class="px-6 py-4 text-left">Pinjaman</th>
                            <th class="px-6 py-4 text-left">Program</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-center w-56">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($data as $index => $item)

                            <tr class="hover:bg-blue-50/50 transition-all duration-200 align-top"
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
                                <td class="px-6 py-5">

                                    <div class="font-bold text-gray-900">
                                        {{ $item->anggota->nama ?? '-' }}
                                    </div>

                                    <div class="text-xs text-gray-500 mt-0.5">
                                        {{ $item->anggota->no_anggota ?? '-' }}
                                    </div>

                                </td>

                                <!-- PIC -->
                                <td class="px-6 py-5">

                                    @if($item->pegawai)
                                        <div class="text-sm font-medium text-gray-700">
                                            {{ $item->pegawai->nama }}
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif

                                </td>

                                <!-- PINJAMAN -->
                                <td class="px-6 py-5">

                                    <div class="font-bold text-blue-700 text-lg">
                                        Rp {{ number_format($item->jumlah_pinjaman ?? $item->jumlah ?? 0, 0, ',', '.') }}
                                    </div>

                                    @if($item->jumlah_diterima)
                                        <div class="text-xs text-green-600 mt-0.5">
                                            Diterima: Rp {{ number_format($item->jumlah_diterima, 0, ',', '.') }}
                                        </div>
                                    @endif

                                </td>

                                <!-- PROGRAM -->
                                <td class="px-6 py-5">

                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold">
                                        {{ $item->program ?? 0 }} Bulan
                                    </span>

                                </td>

                                <!-- STATUS -->
                                <td class="px-6 py-5 text-center">

                                    @if($item->is_lunas ?? false)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                            LUNAS
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                            BERJALAN
                                        </span>
                                    @endif

                                </td>

                                <!-- AKSI -->
                                <td class="px-6 py-5">

                                    <div class="flex flex-wrap gap-2 justify-center">

                                        <!-- DETAIL -->
                                        <a href="{{ route('pinjaman.show', $item->id) }}"
                                           class="px-3 py-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-xs font-semibold transition">
                                            Detail
                                        </a>

                                        <!-- HISTORY -->
                                        @if(Route::has('pinjaman.history'))
                                            <a href="{{ route('pinjaman.history', $item->id) }}"
                                               class="px-3 py-1.5 rounded-xl bg-blue-100 hover:bg-blue-200 text-blue-700 text-xs font-semibold transition">
                                                History
                                            </a>
                                        @endif

                                        <!-- EDIT -->
                                        <a href="{{ route('pinjaman.edit', $item->id) }}"
                                           class="px-3 py-1.5 rounded-xl bg-yellow-100 hover:bg-yellow-200 text-yellow-700 text-xs font-semibold transition">
                                            Edit
                                        </a>

                                        <!-- DELETE -->
                                        <form action="{{ route('pinjaman.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data pinjaman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-xl bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold transition">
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

            <!-- MOBILE CARDS -->
            <div class="lg:hidden divide-y divide-gray-100">

                @foreach($data as $item)

                    <div class="p-5 space-y-4"
                         data-search-item
                         data-search-key="{{ $item->id }}"
                         data-search-nama="{{ $item->anggota->nama ?? '' }}"
                         data-search-no="{{ $item->anggota->no_anggota ?? '' }}"
                         x-show="isItemVisible($el)">

                        <div class="flex justify-between items-start">

                            <div>
                                <div class="font-bold text-gray-900">
                                    {{ $item->anggota->nama ?? '-' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $item->anggota->no_anggota ?? '-' }}
                                </div>
                            </div>

                            <div>
                                @if($item->is_lunas ?? false)
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                        LUNAS
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                        BERJALAN
                                    </span>
                                @endif
                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm">

                            <div>
                                <div class="text-xs text-gray-500">PIC</div>
                                <div class="font-medium">{{ $item->pegawai->nama ?? '-' }}</div>
                            </div>

                            <div>
                                <div class="text-xs text-gray-500">Program</div>
                                <div class="font-semibold">{{ $item->program ?? 0 }} Bulan</div>
                            </div>

                            <div class="col-span-2">
                                <div class="text-xs text-gray-500">Jumlah Pinjaman</div>
                                <div class="font-bold text-blue-700 text-lg">
                                    Rp {{ number_format($item->jumlah_pinjaman ?? $item->jumlah ?? 0, 0, ',', '.') }}
                                </div>
                            </div>

                        </div>

                        <div class="flex flex-wrap gap-2 pt-2">

                            <a href="{{ route('pinjaman.show', $item->id) }}"
                               class="flex-1 text-center px-4 py-2 rounded-2xl bg-emerald-100 text-emerald-700 text-sm font-semibold">
                                Detail
                            </a>

                            @if(Route::has('pinjaman.history'))
                                <a href="{{ route('pinjaman.history', $item->id) }}"
                                   class="flex-1 text-center px-4 py-2 rounded-2xl bg-blue-100 text-blue-700 text-sm font-semibold">
                                    History
                                </a>
                            @endif

                            <a href="{{ route('pinjaman.edit', $item->id) }}"
                               class="flex-1 text-center px-4 py-2 rounded-2xl bg-yellow-100 text-yellow-700 text-sm font-semibold">
                                Edit
                            </a>

                            <form action="{{ route('pinjaman.destroy', $item->id) }}"
                                  method="POST"
                                  class="flex-1"
                                  onsubmit="return confirm('Yakin ingin menghapus data pinjaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full px-4 py-2 rounded-2xl bg-red-100 text-red-700 text-sm font-semibold">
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