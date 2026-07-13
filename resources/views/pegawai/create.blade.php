@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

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
                              d="M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6m10 0H7" />

                    </svg>

                </div>

                <div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                        Tambah Pegawai
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Form input data pegawai koperasi
                    </p>

                </div>

            </div>

        </div>

        <a href="{{ route('pegawai.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold shadow-sm transition duration-300">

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

    <!-- ERROR GLOBAL -->
    @if($errors->any())

        <div class="bg-red-50 border border-red-200 rounded-2xl p-5 shadow-sm">

            <div class="flex items-start gap-4">

                <div class="w-11 h-11 rounded-full bg-red-100 flex items-center justify-center shrink-0">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5 text-red-600"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8v4m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />

                    </svg>

                </div>

                <div>

                    <h3 class="font-semibold text-red-700 mb-2">
                        Terdapat kesalahan pada input data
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

    <!-- FORM CARD -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <!-- TOP -->
        <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 via-white to-white">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5 text-blue-700"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                    </svg>

                </div>

                <div>

                    <h2 class="text-lg font-bold text-gray-800">
                        Form Data Pegawai
                    </h2>

                    <p class="text-sm text-gray-500">
                        Lengkapi seluruh data pegawai dengan benar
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
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- NIK -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">

                        NIK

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
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />

                            </svg>

                        </div>

                        <input type="text"
                               name="nik"
                               value="{{ old('nik') }}"
                               required
                               placeholder="Masukkan NIK pegawai"
                               class="w-full rounded-2xl border border-gray-200 bg-white pl-12 pr-4 py-3 focus:border-blue-500 focus:ring focus:ring-blue-100 transition">

                    </div>

                    @error('nik')

                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <!-- NAMA -->
                <div class="space-y-2">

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
                                      d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                            </svg>

                        </div>

                        <input type="text"
                               name="nama"
                               value="{{ old('nama') }}"
                               required
                               placeholder="Masukkan nama pegawai"
                               class="w-full rounded-2xl border border-gray-200 bg-white pl-12 pr-4 py-3 focus:border-blue-500 focus:ring focus:ring-blue-100 transition">

                    </div>

                    @error('nama')

                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <!-- JABATAN -->
                <div class="space-y-2">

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
                                      d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0-6C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z" />

                            </svg>

                        </div>

                        <input type="text"
                               name="jabatan"
                               value="{{ old('jabatan') }}"
                               placeholder="Contoh: Manager / Staff / SPV"
                               required
                               class="w-full rounded-2xl border border-gray-200 bg-white pl-12 pr-4 py-3 focus:border-blue-500 focus:ring focus:ring-blue-100 transition">

                    </div>

                    @error('jabatan')

                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <!-- GOLONGAN -->
                <div class="space-y-2">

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
                                      d="M7 7h10v10H7z" />

                            </svg>

                        </div>

                        <input type="text"
                               name="golongan"
                               value="{{ old('golongan') }}"
                               placeholder="Contoh: A1 / B1"
                               class="w-full rounded-2xl border border-gray-200 bg-white pl-12 pr-4 py-3 focus:border-blue-500 focus:ring focus:ring-blue-100 transition">

                    </div>

                    @error('golongan')

                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <!-- GAJI -->
                <div class="md:col-span-2 space-y-2">

                    <label class="text-sm font-semibold text-gray-700">

                        Gaji Pokok

                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <span class="text-sm font-semibold text-gray-500">
                                Rp
                            </span>

                        </div>

                        <input type="number"
                               name="gaji_pokok"
                               value="{{ old('gaji_pokok') }}"
                               required
                               min="0"
                               placeholder="Masukkan nominal gaji pokok"
                               class="w-full rounded-2xl border border-gray-200 bg-white pl-12 pr-4 py-3 focus:border-blue-500 focus:ring focus:ring-blue-100 transition">

                    </div>

                    @error('gaji_pokok')

                        <p class="text-red-500 text-sm">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>

            <!-- ACTION -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t">

                <a href="{{ route('pegawai.index') }}"
                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-semibold transition">

                    Batal

                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold shadow-lg transition duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 13l4 4L19 7" />

                    </svg>

                    Simpan Pegawai

                </button>

            </div>

        </form>

    </div>

</div>

@endsection