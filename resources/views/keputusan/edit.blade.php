@extends('layouts.app')

@section('title', 'Edit Keputusan Kredit')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-yellow-500 to-orange-600 flex items-center justify-center shadow-lg shadow-orange-200/60">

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
                        Edit Keputusan Kredit
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Update data keputusan kredit anggota koperasi
                    </p>

                </div>

            </div>

        </div>

        <!-- BACK -->
        <a href="{{ route('keputusan-kredit.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 hover:shadow-md text-gray-700 text-sm font-semibold shadow-sm transition duration-300">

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
                        Terdapat kesalahan pada input data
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
          action="{{ route('keputusan-kredit.update', $data->id) }}"
          class="space-y-6">

        @csrf
        @method('PUT')

        <!-- DATA RELASI -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-cyan-50 to-blue-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Data Relasi Anggota
                </h2>

            </div>

            <div class="p-6">

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Pilih Anggota
                </label>

                <select
                    name="anggota_id"
                    class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition">

                    <option value="">
                        -- Pilih Anggota --
                    </option>

                    @foreach($anggota as $a)

                        <option
                            value="{{ $a->id }}"
                            {{
                                old('anggota_id', $data->anggota_id)
                                == $a->id
                                ? 'selected'
                                : ''
                            }}>

                            {{ $a->no_anggota }} - {{ $a->nama }}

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

        <!-- ANALISIS -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-indigo-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Analisis Kelayakan
                </h2>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- KELAYAKAN -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Kelayakan Kredit
                    </label>

                    <select name="kelayakan"
                            class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">

                        <option value="baik"
                            {{ old('kelayakan', $data->kelayakan) == 'baik' ? 'selected' : '' }}>

                            Baik

                        </option>

                        <option value="cukup"
                            {{ old('kelayakan', $data->kelayakan) == 'cukup' ? 'selected' : '' }}>

                            Cukup

                        </option>

                        <option value="kurang"
                            {{ old('kelayakan', $data->kelayakan) == 'kurang' ? 'selected' : '' }}>

                            Kurang

                        </option>

                    </select>

                </div>

                <!-- KEMAMPUAN -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Kemampuan Bayar
                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <span class="text-sm font-semibold text-gray-500">
                                Rp
                            </span>

                        </div>

                        <input type="number"
                               name="kemampuan_bayar"
                               value="{{ old('kemampuan_bayar', $data->kemampuan_bayar) }}"
                               class="w-full rounded-2xl border border-gray-200 pl-12 pr-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">

                    </div>

                </div>

                <!-- BESAR PINJAMAN -->
                <div class="space-y-2 md:col-span-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Besar Pinjaman
                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <span class="text-sm font-semibold text-gray-500">
                                Rp
                            </span>

                        </div>

                        <input type="number"
                               name="besar_pinjaman"
                               value="{{ old('besar_pinjaman', $data->besar_pinjaman) }}"
                               class="w-full rounded-2xl border border-gray-200 pl-12 pr-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">

                    </div>

                </div>

            </div>

        </div>

        <!-- REALISASI -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-green-50 to-emerald-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Data Realisasi
                </h2>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- TANGGAL -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Tanggal Realisasi
                    </label>

                    <input type="date"
                           name="tanggal_realisasi"
                           value="{{ old('tanggal_realisasi', $data->tanggal_realisasi) }}"
                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">

                </div>

                <!-- JUMLAH -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Jumlah Realisasi
                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <span class="text-sm font-semibold text-gray-500">
                                Rp
                            </span>

                        </div>

                        <input type="number"
                               name="jumlah_realisasi"
                               value="{{ old('jumlah_realisasi', $data->jumlah_realisasi) }}"
                               class="w-full rounded-2xl border border-gray-200 pl-12 pr-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">

                    </div>

                </div>

            </div>

        </div>

        <!-- ANGSURAN -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-purple-50 to-fuchsia-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Data Angsuran
                </h2>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- ANGSURAN -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Angsuran per Bulan
                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <span class="text-sm font-semibold text-gray-500">
                                Rp
                            </span>

                        </div>

                        <input type="number"
                               name="angsuran"
                               value="{{ old('angsuran', $data->angsuran) }}"
                               class="w-full rounded-2xl border border-gray-200 pl-12 pr-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">

                    </div>

                </div>

                <!-- JANGKA -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Jangka Waktu
                    </label>

                    <div class="relative">

                        <input type="number"
                               name="jangka_waktu"
                               value="{{ old('jangka_waktu', $data->jangka_waktu) }}"
                               class="w-full rounded-2xl border border-gray-200 px-4 py-3 pr-20 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">

                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center text-sm font-semibold text-gray-500">

                            Bulan

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- CATATAN -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-gray-50 to-slate-50">

                <h2 class="text-lg font-bold text-gray-800">
                    Catatan Tambahan
                </h2>

            </div>

            <div class="p-6">

                <textarea name="catatan"
                          rows="5"
                          placeholder="Masukkan catatan tambahan..."
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition">{{ old('catatan', $data->catatan) }}</textarea>

            </div>

        </div>

        <!-- ACTION -->
        <div class="flex flex-col sm:flex-row justify-end gap-3">

            <a href="{{ route('keputusan-kredit.index') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 hover:shadow-md text-gray-700 font-semibold transition">

                Batal

            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 hover:scale-[1.02] active:scale-[0.98] text-white font-semibold shadow-lg shadow-orange-200/60 transition duration-300">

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

                Update Keputusan

            </button>

        </div>

    </form>

</div>

@endsection