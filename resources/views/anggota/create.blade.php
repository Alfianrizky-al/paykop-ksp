@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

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
                              d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

                    </svg>

                </div>

                <div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                        Form Pendaftaran Anggota
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Input data anggota koperasi beserta simpanan awal dan dokumen pendukung
                    </p>

                </div>

            </div>

        </div>

        <a href="{{ route('anggota.index') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-2xl text-sm font-semibold transition">

            ← Kembali

        </a>

    </div>

    <!-- ERROR -->
    @if ($errors->any())

        <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-5">

            <div class="font-semibold mb-2">
                Terjadi kesalahan:
            </div>

            <ul class="list-disc list-inside text-sm space-y-1">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form method="POST"
          action="{{ route('anggota.store') }}"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf

        <!-- ================= DATA ANGGOTA ================= -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-white">

                <div class="flex items-center gap-2">

                    <div class="w-2 h-6 rounded-full bg-blue-600"></div>

                    <h2 class="text-lg font-bold text-gray-800">
                        Data Anggota
                    </h2>

                </div>

                <p class="text-sm text-gray-500 mt-1">
                    Informasi identitas lengkap anggota koperasi
                </p>

            </div>

            <div class="p-6 md:p-8">

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    <!-- NAMA -->
                    <div class="xl:col-span-2">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Anggota
                        </label>

                        <input type="text"
                               name="nama"
                               value="{{ old('nama') }}"
                               placeholder="Masukkan nama anggota"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                        @error('nama')

                            <p class="text-red-500 text-sm mt-2">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                    <!-- NO ANGGOTA -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            No Anggota
                        </label>

                        <input type="text"
                               name="no_anggota"
                               value="{{ old('no_anggota') }}"
                               placeholder="Nomor anggota"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                        @error('no_anggota')

                            <p class="text-red-500 text-sm mt-2">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                    <!-- NAMA IBU -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Ibu Kandung
                        </label>

                        <input type="text"
                               name="nama_ibu"
                               value="{{ old('nama_ibu') }}"
                               placeholder="Nama ibu kandung"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- PEKERJAAN -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Pekerjaan
                        </label>

                        <input type="text"
                               name="pekerjaan"
                               value="{{ old('pekerjaan') }}"
                               placeholder="Pekerjaan anggota"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- NO KTP -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            No KTP
                        </label>

                        <input type="text"
                               name="no_ktp"
                               value="{{ old('no_ktp') }}"
                               placeholder="Nomor KTP"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- TEMPAT LAHIR -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tempat Lahir
                        </label>

                        <input type="text"
                               name="tempat_lahir"
                               value="{{ old('tempat_lahir') }}"
                               placeholder="Tempat lahir"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- TANGGAL LAHIR -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Lahir
                        </label>

                        <input type="date"
                               name="tanggal_lahir"
                               value="{{ old('tanggal_lahir') }}"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- BIDANG USAHA -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Bidang Usaha
                        </label>

                        <input type="text"
                               name="bidang_usaha"
                               value="{{ old('bidang_usaha') }}"
                               placeholder="Bidang usaha"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- RESORT -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Resort
                        </label>

                        <input type="text"
                               name="resort"
                               value="{{ old('resort') }}"
                               placeholder="Nama resort"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- KECAMATAN -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Kecamatan
                        </label>

                        <input type="text"
                               name="kecamatan"
                               value="{{ old('kecamatan') }}"
                               placeholder="Nama kecamatan"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- KABUPATEN -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Kabupaten
                        </label>

                        <input type="text"
                               name="kabupaten"
                               value="{{ old('kabupaten') }}"
                               placeholder="Nama kabupaten"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- NO REKENING -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            No Rekening
                        </label>

                        <input type="text"
                               name="no_rekening"
                               value="{{ old('no_rekening') }}"
                               placeholder="Nomor rekening"
                               class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- PIC -->
                    <div class="md:col-span-2 xl:col-span-3">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Petugas / PIC
                        </label>

                        <select name="pegawai_id"
                                class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm transition">

                            <option value="">
                                -- Pilih Petugas (PIC) --
                            </option>

                            @foreach($pegawai as $p)

                                <option value="{{ $p->id }}"
                                    {{ old('pegawai_id') == $p->id ? 'selected' : '' }}>

                                    {{ $p->nama }}

                                </option>

                            @endforeach

                        </select>

                        @error('pegawai_id')

                            <p class="text-red-500 text-sm mt-2">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                    <!-- ALAMAT -->
                    <div class="md:col-span-2 xl:col-span-3">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat Lengkap
                        </label>

                        <textarea name="alamat"
                                  rows="4"
                                  placeholder="Masukkan alamat lengkap anggota"
                                  class="w-full rounded-2xl border border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-100 px-4 py-3 text-sm resize-none transition">{{ old('alamat') }}</textarea>

                    </div>

                </div>

            </div>

        </div>

        <!-- ================= SIMPANAN AWAL ================= -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-green-50 to-white">

                <div class="flex items-center gap-2">

                    <div class="w-2 h-6 rounded-full bg-green-600"></div>

                    <h2 class="text-lg font-bold text-gray-800">
                        Simpanan Awal
                    </h2>

                </div>

                <p class="text-sm text-gray-500 mt-1">
                    Data simpanan awal anggota saat pendaftaran
                </p>

            </div>

            <div class="p-6 md:p-8">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <!-- SIMPANAN POKOK -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Simpanan Pokok
                        </label>

                        <input type="number"
                               name="simpanan_pokok"
                               value="{{ old('simpanan_pokok') }}"
                               placeholder="0"
                               class="w-full rounded-2xl border border-gray-200 focus:border-green-500 focus:ring focus:ring-green-100 px-4 py-3 text-sm transition">

                        @error('simpanan_pokok')

                            <p class="text-red-500 text-sm mt-2">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                    <!-- SIMPANAN WAJIB -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Simpanan Wajib
                        </label>

                        <input type="number"
                               name="simpanan_wajib"
                               value="{{ old('simpanan_wajib') }}"
                               placeholder="0"
                               class="w-full rounded-2xl border border-gray-200 focus:border-green-500 focus:ring focus:ring-green-100 px-4 py-3 text-sm transition">

                        @error('simpanan_wajib')

                            <p class="text-red-500 text-sm mt-2">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                    <!-- SIMPANAN KHUSUS -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Simpanan Wajib Khusus
                        </label>

                        <input type="number"
                               name="simpanan_khusus"
                               value="{{ old('simpanan_khusus') }}"
                               placeholder="0"
                               class="w-full rounded-2xl border border-gray-200 focus:border-green-500 focus:ring focus:ring-green-100 px-4 py-3 text-sm transition">

                        @error('simpanan_khusus')

                            <p class="text-red-500 text-sm mt-2">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                </div>

            </div>

        </div>

        <!-- ================= DOKUMEN ================= -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-purple-50 to-white">

                <div class="flex items-center gap-2">

                    <div class="w-2 h-6 rounded-full bg-purple-600"></div>

                    <h2 class="text-lg font-bold text-gray-800">
                        Dokumen Pendukung
                    </h2>

                </div>

                <p class="text-sm text-gray-500 mt-1">
                    Upload dokumen identitas dan dokumen pendukung lainnya
                </p>

            </div>

            <div class="p-6 md:p-8">

                <div class="border-2 border-dashed border-gray-300 rounded-3xl p-8 bg-gray-50">

                    <label class="block text-sm font-semibold text-gray-700 mb-3">

                        Upload Dokumen (Opsional)

                    </label>

                    <input type="file"
                           name="dokumen[]"
                           multiple
                           class="w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm">

                    <p class="text-xs text-gray-500 mt-4 leading-relaxed">

                        Anda dapat mengupload lebih dari satu dokumen seperti:
                        KTP, KK, surat usaha, NPWP, atau dokumen pendukung lainnya.

                    </p>

                </div>

            </div>

        </div>

        <!-- ACTION -->
        <div class="flex flex-col sm:flex-row justify-end gap-3">

            <a href="{{ route('anggota.index') }}"
               class="px-5 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-2xl text-sm font-semibold text-center transition">

                Batal

            </a>

            <button type="submit"
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white rounded-2xl text-sm font-semibold shadow-lg transition">

                Simpan Anggota

            </button>

        </div>

    </form>

</div>

@endsection