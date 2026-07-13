@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

        <div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold mb-4">

                <div class="w-2 h-2 rounded-full bg-blue-600"></div>

                Employee Management

            </div>

            <div class="flex items-center gap-4">

                <div class="w-16 h-16 rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-600 to-indigo-800 flex items-center justify-center shadow-xl">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-8 h-8 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6m10 0H7"/>

                    </svg>

                </div>

                <div>

                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight">
                        Tambah Pegawai
                    </h1>

                    <p class="text-sm md:text-base text-gray-500 mt-2 leading-relaxed">
                        Tambahkan data pegawai koperasi dengan tampilan modern,
                        profesional, dan responsif.
                    </p>

                </div>

            </div>

        </div>

        <!-- BUTTON BACK -->
        <a href="{{ route('pegawai.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold shadow-sm transition-all duration-300">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M15 19l-7-7 7-7"/>

            </svg>

            Kembali

        </a>

    </div>

    <!-- ERROR -->
    @if($errors->any())

        <div class="bg-red-50 border border-red-200 rounded-3xl p-5 shadow-sm">

            <div class="flex items-start gap-4">

                <div class="w-12 h-12 rounded-2xl bg-red-100 flex items-center justify-center shrink-0">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6 text-red-600"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8v4m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>

                    </svg>

                </div>

                <div>

                    <h3 class="font-bold text-red-700 mb-2">
                        Terdapat kesalahan pada form input
                    </h3>

                    <ul class="space-y-1 text-sm text-red-600 list-disc pl-5">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif

    <!-- MAIN CARD -->
    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">

        <!-- TOP -->
        <div class="px-6 md:px-8 py-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 via-indigo-50 to-white">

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
                              d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>

                    </svg>

                </div>

                <div>

                    <h2 class="text-xl font-bold text-gray-900">
                        Form Data Pegawai
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Lengkapi informasi pegawai secara lengkap dan benar
                    </p>

                </div>

            </div>

        </div>

        <!-- FORM -->
        <form method="POST"
              action="{{ route('pegawai.store') }}"
              class="p-6 md:p-8 space-y-8">

            @csrf

            <!-- GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-7">

                <!-- NIK -->
                <div class="space-y-3">

                    <label class="text-sm font-semibold text-gray-700">

                        NIK Pegawai

                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5 text-gray-400"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                            </svg>

                        </div>

                        <input type="text"
                               name="nik"
                               value="{{ old('nik') }}"
                               required
                               placeholder="Masukkan NIK pegawai"
                               class="w-full rounded-2xl border border-gray-200 bg-gray-50 pl-12 pr-4 py-4 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">

                    </div>

                    @error('nik')

                        <p class="text-sm text-red-500">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <!-- NAMA -->
                <div class="space-y-3">

                    <label class="text-sm font-semibold text-gray-700">

                        Nama Pegawai

                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5 text-gray-400"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>

                            </svg>

                        </div>

                        <input type="text"
                               name="nama"
                               value="{{ old('nama') }}"
                               required
                               placeholder="Masukkan nama lengkap"
                               class="w-full rounded-2xl border border-gray-200 bg-gray-50 pl-12 pr-4 py-4 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">

                    </div>

                    @error('nama')

                        <p class="text-sm text-red-500">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <!-- JABATAN -->
                <div class="space-y-3">

                    <label class="text-sm font-semibold text-gray-700">

                        Jabatan

                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5 text-gray-400"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z"/>

                            </svg>

                        </div>

                        <input type="text"
                               name="jabatan"
                               value="{{ old('jabatan') }}"
                               required
                               placeholder="Contoh: Manager / Staff"
                               class="w-full rounded-2xl border border-gray-200 bg-gray-50 pl-12 pr-4 py-4 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">

                    </div>

                    @error('jabatan')

                        <p class="text-sm text-red-500">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <!-- GOLONGAN -->
                <div class="space-y-3">

                    <label class="text-sm font-semibold text-gray-700">

                        Golongan

                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5 text-gray-400"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M7 7h10v10H7z"/>

                            </svg>

                        </div>

                        <input type="text"
                               name="golongan"
                               value="{{ old('golongan') }}"
                               placeholder="Contoh: A1 / B1"
                               class="w-full rounded-2xl border border-gray-200 bg-gray-50 pl-12 pr-4 py-4 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">

                    </div>

                    @error('golongan')

                        <p class="text-sm text-red-500">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <!-- GAJI -->
                <div class="md:col-span-2 space-y-3">

                    <label class="text-sm font-semibold text-gray-700">

                        Gaji Pokok

                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <span class="text-sm font-bold text-gray-500">
                                Rp
                            </span>

                        </div>

                        <input type="number"
                               name="gaji_pokok"
                               value="{{ old('gaji_pokok') }}"
                               required
                               min="0"
                               placeholder="Masukkan nominal gaji pokok"
                               class="w-full rounded-2xl border border-gray-200 bg-gray-50 pl-14 pr-4 py-4 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">

                    </div>

                    @error('gaji_pokok')

                        <p class="text-sm text-red-500">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>

            <!-- INFO -->
            <div class="rounded-3xl bg-blue-50 border border-blue-100 p-5">

                <div class="flex items-start gap-4">

                    <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center shrink-0">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-6 h-6 text-blue-700"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01"/>

                        </svg>

                    </div>

                    <div>

                        <h3 class="font-semibold text-blue-800">
                            Informasi
                        </h3>

                        <p class="text-sm text-blue-700 mt-1 leading-relaxed">
                            Pastikan seluruh data pegawai sudah benar sebelum disimpan
                            agar sinkron dengan sistem penggajian koperasi.
                        </p>

                    </div>

                </div>

            </div>

            <!-- ACTION -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-2 border-t border-gray-100">

                <a href="{{ route('pegawai.index') }}"
                   class="inline-flex items-center justify-center px-6 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-semibold transition-all duration-300">

                    Batal

                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold shadow-xl transition-all duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 13l4 4L19 7"/>

                    </svg>

                    Simpan Pegawai

                </button>

            </div>

        </form>

    </div>

</div>

@endsection