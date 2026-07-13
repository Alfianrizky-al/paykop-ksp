@extends('layouts.app')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Keputusan Kredit
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola data keputusan persetujuan kredit anggota koperasi
            </p>

        </div>

        <!-- BUTTON -->
        <a href="{{ route('keputusan-kredit.create') }}"
            class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-2xl shadow-lg transition duration-300">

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

            Tambah Keputusan

        </a>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))

        <div
            class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl shadow-sm">

            {{ session('success') }}

        </div>

    @endif

    <!-- ERROR -->
    @if(session('error'))

        <div
            class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl shadow-sm">

            {{ session('error') }}

        </div>

    @endif

    <!-- CARD -->
    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden"
         x-data="anggotaListSearch({{ $data->count() }})">

        <!-- TOP BAR -->
        <div class="p-5 border-b bg-gray-50">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>

                    <h2 class="text-lg font-bold text-gray-800">
                        Data Keputusan Kredit
                    </h2>

                    <p class="text-sm text-gray-500">
                        <span x-show="!normalizedQuery">Total Data: {{ $data->count() }}</span>
                        <span x-show="normalizedQuery" x-cloak>
                            Menampilkan <span x-text="visibleCount"></span> dari {{ $data->count() }} keputusan
                        </span>
                    </p>

                </div>

                <x-anggota-list-search-input placeholder="Cari nama atau no anggota..." />

            </div>

        </div>

        @if($data->isEmpty())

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
                    Belum Ada Data Keputusan
                </h3>

                <p class="text-gray-500 mt-2">
                    Data keputusan kredit anggota akan tampil di sini
                </p>

            </div>

        @else

            <x-anggota-list-search-empty />

            <div x-ref="listContainer" x-show="!noResults">

            <!-- TABLE -->
            <div class="overflow-x-auto">

                <table class="min-w-full text-sm">

                    <!-- HEAD -->
                    <thead
                        class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white uppercase text-xs">

                        <tr>

                            <th class="px-3 py-3 md:px-6 md:py-4 text-left">
                                No
                            </th>

                            <th class="px-3 py-3 md:px-6 md:py-4 text-left">
                                Anggota
                            </th>

                            <th class="hidden md:table-cell px-6 py-4 text-left">
                                Kelayakan
                            </th>

                            <th class="hidden md:table-cell px-6 py-4 text-left">
                                Besar Pinjaman
                            </th>

                            <th class="px-3 py-3 md:px-6 md:py-4 text-left">
                                Angsuran
                            </th>

                            <th class="px-3 py-3 md:px-6 md:py-4 text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <!-- BODY -->
                    <tbody class="divide-y divide-gray-100 bg-white">

                        @foreach($data as $i => $item)

                            <tr class="hover:bg-blue-50 transition duration-200"
                                data-search-item
                                data-search-key="{{ $item->id }}"
                                data-search-nama="{{ $item->anggota->nama ?? '' }}"
                                data-search-no="{{ $item->anggota->no_anggota ?? '' }}"
                                x-show="isItemVisible($el)">

                                <!-- NO -->
                                <td class="px-3 py-3 md:px-6 md:py-4 font-semibold text-gray-700 whitespace-nowrap">

                                    {{ $i + 1 }}

                                </td>

                                <!-- ANGGOTA -->
                                <td class="px-3 py-3 md:px-6 md:py-4">

                                    <div class="font-semibold text-gray-800 whitespace-nowrap">

                                        <span class="md:hidden">

                                            {{ $item->anggota->no_anggota ?? '-' }}

                                        </span>

                                        <span class="hidden md:inline">

                                            {{ $item->anggota->nama ?? '-' }}

                                        </span>

                                    </div>

                                    <div class="hidden md:block text-xs text-gray-400 mt-1">

                                        {{ $item->anggota->no_anggota ?? '-' }}

                                    </div>

                                </td>

                                <!-- KELAYAKAN -->
                                <td class="hidden md:table-cell px-6 py-4">

                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $item->kelayakan == 'layak'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-red-100 text-red-700' }}">

                                        {{ strtoupper($item->kelayakan) }}

                                    </span>

                                </td>

                                <!-- PINJAMAN -->
                                <td class="hidden md:table-cell px-6 py-4">

                                    <span class="font-bold text-blue-700">

                                        Rp {{ number_format($item->besar_pinjaman, 0, ',', '.') }}

                                    </span>

                                </td>

                                <!-- ANGSURAN -->
                                <td class="px-3 py-3 md:px-6 md:py-4 whitespace-nowrap">

                                    <span class="font-semibold text-green-700">

                                        Rp {{ number_format($item->angsuran, 0, ',', '.') }}

                                    </span>

                                </td>

                                <!-- AKSI -->
                                <td class="px-3 py-3 md:px-6 md:py-4">

                                    <div class="flex flex-col md:flex-row items-stretch md:items-center justify-center gap-1 md:gap-2">

                                        <!-- DETAIL -->
                                        <a href="{{ route('keputusan-kredit.show', $item->id) }}"
                                            class="px-3 py-1.5 md:px-4 md:py-2 bg-blue-600 md:bg-gray-100 hover:bg-blue-700 md:hover:bg-gray-200 text-white md:text-gray-700 rounded-xl text-xs md:text-sm font-semibold transition text-center">

                                            Detail

                                        </a>

                                        <!-- EDIT (DESKTOP ONLY) -->
                                        <a href="{{ route('keputusan-kredit.edit', $item->id) }}"
                                            class="hidden md:inline-block px-4 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-xl text-sm font-semibold transition">

                                            Edit

                                        </a>

                                        <!-- DELETE (DESKTOP ONLY) -->
                                        <form action="{{ route('keputusan-kredit.destroy', $item->id) }}"
                                            method="POST"
                                            class="hidden md:block"
                                            onsubmit="return confirm('Yakin ingin menghapus keputusan kredit ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-xl text-sm font-semibold transition">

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

</div>

@endsection