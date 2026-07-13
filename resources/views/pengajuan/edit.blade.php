@extends('layouts.app')

@section('title', 'Edit Pengajuan Kredit')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-yellow-500 to-orange-600 flex items-center justify-center shadow-lg">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-7 h-7 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M11 5h2m-1-1v2m-7 8l8-8 4 4-8 8H5v-4z" />

                    </svg>

                </div>

                <div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                        Edit Pengajuan Kredit
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Update dan sinkronisasi data pengajuan kredit anggota
                    </p>

                </div>

            </div>

        </div>

        <!-- BACK -->
        <a href="{{ route('pengajuan-kredit.index') }}"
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

    <!-- ERROR -->
    @if ($errors->any())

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
                        Terjadi kesalahan input
                    </h3>

                    <ul class="space-y-1 text-sm text-red-600 list-disc pl-5">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif

    <!-- FORM -->
    <form method="POST"
          action="{{ route('pengajuan-kredit.update', $pengajuan->id) }}"
          class="space-y-6">

        @csrf
        @method('PUT')

        <!-- DATA ANGGOTA -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-indigo-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Data Anggota
                </h2>

            </div>

            <div class="p-6">

                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    Pilih Anggota
                </label>

                <select name="anggota_id"
                        class="w-full rounded-2xl border border-gray-200 px-4 py-3 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    <option value="">
                        -- Pilih Anggota --
                    </option>

                    @foreach($anggota as $a)

                        <option value="{{ $a->id }}"
                            {{ old('anggota_id', $pengajuan->anggota_id) == $a->id ? 'selected' : '' }}>

                            {{ $a->nama }} - {{ $a->no_anggota }}

                        </option>

                    @endforeach

                </select>

                @error('anggota_id')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>

        </div>

        <!-- PENGAJUAN DANA -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-green-50 to-emerald-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Pengajuan Dana
                </h2>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- JUMLAH -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Jumlah Pengajuan
                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <span class="text-sm font-semibold text-gray-500">
                                Rp
                            </span>

                        </div>

                        <input type="number"
                               name="jumlah_pengajuan"
                               value="{{ old('jumlah_pengajuan', $pengajuan->jumlah_pengajuan) }}"
                               class="w-full rounded-2xl border border-gray-200 pl-12 pr-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500">

                    </div>

                    @error('jumlah_pengajuan')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- TERBILANG -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Terbilang
                    </label>

                    <textarea name="terbilang"
                              rows="3"
                              class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('terbilang', $pengajuan->terbilang) }}</textarea>

                </div>

            </div>

        </div>

        <!-- DATA USAHA -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-purple-50 to-fuchsia-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Data Usaha
                </h2>

            </div>

            <div class="p-6 space-y-5">

                <!-- TUJUAN -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Tujuan Usaha
                    </label>

                    <input type="text"
                           name="tujuan_usaha"
                           value="{{ old('tujuan_usaha', $pengajuan->tujuan_usaha) }}"
                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                </div>

                <!-- PROSPEK -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Prospek Usaha
                    </label>

                    <textarea name="prospek_usaha"
                              rows="4"
                              class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500">{{ old('prospek_usaha', $pengajuan->prospek_usaha) }}</textarea>

                </div>

            </div>

        </div>

        <!-- MODAL -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-cyan-50 to-sky-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Modal & Keuangan
                </h2>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- MODAL -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Modal Tersedia
                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <span class="text-sm font-semibold text-gray-500">
                                Rp
                            </span>

                        </div>

                        <input type="number"
                               name="modal"
                               value="{{ old('modal', $pengajuan->modal) }}"
                               class="w-full rounded-2xl border border-gray-200 pl-12 pr-4 py-3 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">

                    </div>

                </div>

                <!-- SUMBER MODAL -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Sumber Modal
                    </label>

                    <input type="text"
                           name="sumber_modal"
                           value="{{ old('sumber_modal', $pengajuan->sumber_modal) }}"
                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">

                </div>

                <!-- UANG TUNAI -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Uang Tunai
                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <span class="text-sm font-semibold text-gray-500">
                                Rp
                            </span>

                        </div>

                        <input type="number"
                               name="uang_tunai"
                               value="{{ old('uang_tunai', $pengajuan->uang_tunai) }}"
                               class="w-full rounded-2xl border border-gray-200 pl-12 pr-4 py-3 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">

                    </div>

                </div>

                <!-- KEUNTUNGAN -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Keuntungan Bulanan
                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <span class="text-sm font-semibold text-gray-500">
                                Rp
                            </span>

                        </div>

                        <input type="number"
                               name="keuntungan_bulanan"
                               value="{{ old('keuntungan_bulanan', $pengajuan->keuntungan_bulanan) }}"
                               class="w-full rounded-2xl border border-gray-200 pl-12 pr-4 py-3 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">

                    </div>

                </div>

            </div>

        </div>

        <!-- OPERASIONAL -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-pink-50 to-rose-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Operasional
                </h2>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- JUMLAH KARYAWAN -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Jumlah Karyawan
                    </label>

                    <input type="number"
                           name="jumlah_karyawan"
                           value="{{ old('jumlah_karyawan', $pengajuan->jumlah_karyawan) }}"
                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-pink-500 focus:border-pink-500">

                </div>

                <!-- WILAYAH USAHA -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Wilayah Usaha
                    </label>

                    <input type="text"
                           name="wilayah_usaha"
                           value="{{ old('wilayah_usaha', $pengajuan->wilayah_usaha) }}"
                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-pink-500 focus:border-pink-500">

                </div>

            </div>

        </div>

        <!-- ANGSURAN -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-orange-50 to-amber-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Angsuran
                </h2>

            </div>

            <div class="p-6">

                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    Jangka Waktu (bulan)
                </label>

                <input type="number"
                       name="jangka_waktu"
                       value="{{ old('jangka_waktu', $pengajuan->jangka_waktu) }}"
                       class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">

            </div>

        </div>

        <!-- ACTION -->
        <div class="flex flex-col sm:flex-row justify-end gap-3 pt-2">

            <a href="{{ route('pengajuan-kredit.index') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-semibold transition">

                Batal

            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-green-600 to-emerald-700 hover:from-green-700 hover:to-emerald-800 text-white font-semibold shadow-lg transition duration-300">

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

                Update Pengajuan

            </button>

        </div>

    </form>

</div>

@endsection