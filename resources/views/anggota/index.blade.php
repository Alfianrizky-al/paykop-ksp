@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div class="flex items-center gap-4">

            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow-lg shrink-0">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6 sm:w-7 sm:h-7 text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6m10 0H7" />

                </svg>

            </div>

            <div class="min-w-0">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                    Data Anggota
                </h1>
                <p class="text-sm text-gray-500 mt-0.5 sm:mt-1">
                    Manajemen anggota koperasi simpan pinjam
                </p>
            </div>

        </div>

        <a href="{{ route('anggota.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 active:from-blue-800 active:to-indigo-900 text-white px-5 py-3 rounded-2xl text-sm font-semibold shadow-lg transition duration-200 w-full sm:w-auto">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 4v16m8-8H4" />

            </svg>

            <span>Tambah Anggota</span>

        </a>

    </div>

    <!-- FLASH MESSAGES -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 01-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm font-medium">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div class="text-sm font-medium">{{ session('error') }}</div>
        </div>
    @endif

    <!-- MAIN CARD -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden"
         x-data="anggotaListSearch({{ $data->count() }})">

        <!-- CARD HEADER -->
        <div class="px-5 sm:px-6 py-4 sm:py-5 border-b bg-gradient-to-r from-blue-50 to-white">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div class="min-w-0">
                    <h2 class="text-lg font-bold text-gray-800">
                        Daftar Anggota
                    </h2>
                    <p class="text-sm text-gray-500 mt-0.5">
                        <span x-show="!normalizedQuery">Seluruh data anggota yang terdaftar pada sistem koperasi</span>
                        <span x-show="normalizedQuery" x-cloak>
                            Menampilkan <span x-text="visibleCount"></span> dari {{ $data->count() }} anggota
                        </span>
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full sm:w-auto">
                    <x-anggota-list-search-input />
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 sm:py-2 rounded-2xl bg-blue-100 text-blue-700 text-sm font-semibold self-start sm:self-auto shrink-0">
                        <span class="hidden sm:inline">Total:</span>
                        <span x-text="normalizedQuery ? visibleCount : {{ $data->count() }}"></span> Anggota
                    </div>
                </div>

            </div>

        </div>

        @if($data->isEmpty())

            <!-- EMPTY STATE -->
            <div class="py-16 sm:py-20 px-6 text-center">

                <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-5">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-10 h-10 sm:w-12 sm:h-12 text-gray-400"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6m10 0H7" />

                    </svg>

                </div>

                <h3 class="text-lg font-semibold text-gray-700 mb-2">
                    Tidak ada data anggota
                </h3>

                <p class="text-sm text-gray-500 mb-6 max-w-xs mx-auto">
                    Silakan tambahkan data anggota baru terlebih dahulu
                </p>

                <a href="{{ route('anggota.create') }}"
                   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white px-5 py-3 rounded-2xl text-sm font-semibold transition">

                    + Tambah Anggota

                </a>

            </div>

        @else

            <x-anggota-list-search-empty />

            <div x-ref="listContainer" x-show="!noResults">

            <!-- ================= DESKTOP TABLE (lg and up) ================= -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full text-sm">

                    <thead class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left w-12">No</th>
                            <th class="px-6 py-4 text-left">Anggota</th>
                            <th class="px-6 py-4 text-left">Rekening</th>
                            <th class="px-6 py-4 text-left">PIC</th>
                            <th class="px-6 py-4 text-center w-72">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach($data as $index => $item)
                        <tr class="hover:bg-blue-50/40 transition duration-150 align-middle"
                            data-search-item
                            data-search-key="{{ $item->id }}"
                            data-search-nama="{{ $item->nama ?? '' }}"
                            data-search-no="{{ $item->no_anggota ?? '' }}"
                            x-show="isItemVisible($el)">

                            <!-- NO -->
                            <td class="px-6 py-4">
                                <div class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center font-semibold text-gray-700">
                                    {{ $index + 1 }}
                                </div>
                            </td>

                            <!-- ANGGOTA -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold shadow shrink-0">
                                        {{ strtoupper(substr($item->nama ?? 'A', 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-gray-800 text-[15px] truncate">
                                            {{ $item->nama ?? '-' }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            No Anggota: {{ $item->no_anggota ?? '-' }}
                                        </div>
                                        @if($item->pekerjaan)
                                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-lg bg-gray-100 text-gray-600 text-xs font-medium">
                                                {{ $item->pekerjaan }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- REKENING -->
                            <td class="px-6 py-4">
                                @if($item->no_rekening)
                                    <span class="inline-flex items-center px-4 py-1.5 rounded-2xl bg-emerald-100 text-emerald-700 text-sm font-semibold">
                                        {{ $item->no_rekening }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            <!-- PIC -->
                            <td class="px-6 py-4">
                                @if($item->pegawai)
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-xs shrink-0">
                                            {{ strtoupper(substr($item->pegawai->nama, 0, 1)) }}
                                        </div>
                                        <span class="text-sm font-semibold text-gray-700 truncate max-w-[140px]">
                                            {{ $item->pegawai->nama }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            <!-- AKSI -->
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center justify-center gap-2">

                                    <a href="{{ route('anggota.show', $item->id) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-xs font-semibold transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Detail
                                    </a>

                                    <a href="{{ route('anggota.edit', $item->id) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-700 text-xs font-semibold transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>

                                    <a href="{{ route('pinjaman.create', ['anggota_id' => $item->id]) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-100 hover:bg-indigo-200 text-indigo-700 text-xs font-semibold transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        Pinjaman
                                    </a>

                                    <form action="{{ route('anggota.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data anggota ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.595-1.858L5 7m5 4v6m4-6v6m1-10V9a1 1 0 00-1-1h-4a1 1 0 00-1 1v1M4 7h16" />
                                            </svg>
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

            <!-- ================= MOBILE + TABLET CARDS (below lg) ================= -->
            <div class="lg:hidden divide-y divide-gray-100">

                @foreach($data as $item)
                    <div class="p-4 sm:p-5 space-y-4"
                         data-search-item
                         data-search-key="{{ $item->id }}"
                         data-search-nama="{{ $item->nama ?? '' }}"
                         data-search-no="{{ $item->no_anggota ?? '' }}"
                         x-show="isItemVisible($el)">

                        <!-- Avatar + Name -->
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow shrink-0">
                                {{ strtoupper(substr($item->nama ?? 'A', 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0 pt-0.5">
                                <div class="font-bold text-gray-800 text-[15px] leading-tight">
                                    {{ $item->nama ?? '-' }}
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    No Anggota: {{ $item->no_anggota ?? '-' }}
                                </div>
                                @if($item->pekerjaan)
                                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-lg bg-gray-100 text-gray-600 text-xs font-medium">
                                        {{ $item->pekerjaan }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Info Grid -->
                        <div class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                            <div>
                                <div class="text-[11px] uppercase tracking-wide text-gray-500 mb-0.5">Rekening</div>
                                <div class="font-semibold text-emerald-700">
                                    {{ $item->no_rekening ?? '-' }}
                                </div>
                            </div>
                            <div>
                                <div class="text-[11px] uppercase tracking-wide text-gray-500 mb-0.5">PIC</div>
                                <div class="font-medium text-gray-700">
                                    {{ $item->pegawai->nama ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="grid grid-cols-2 gap-2 pt-1">

                            <a href="{{ route('anggota.show', $item->id) }}"
                               class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-2xl bg-emerald-100 active:bg-emerald-200 text-emerald-700 text-xs font-semibold transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Detail
                            </a>

                            <a href="{{ route('anggota.edit', $item->id) }}"
                               class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-2xl bg-amber-100 active:bg-amber-200 text-amber-700 text-xs font-semibold transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </a>

                            <a href="{{ route('pinjaman.create', ['anggota_id' => $item->id]) }}"
                               class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-2xl bg-indigo-100 active:bg-indigo-200 text-indigo-700 text-xs font-semibold transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Pinjaman
                            </a>

                            <form action="{{ route('anggota.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus data anggota ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-2xl bg-red-100 active:bg-red-200 text-red-700 text-xs font-semibold transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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