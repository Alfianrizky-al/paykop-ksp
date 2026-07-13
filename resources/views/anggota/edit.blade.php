@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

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
                              d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

                    </svg>

                </div>

                <div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                        Edit Data Anggota
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Perbarui data anggota koperasi beserta simpanan dan dokumen pendukung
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
          action="{{ route('anggota.update', $anggota->id) }}"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')

        <!-- ================= DATA ANGGOTA ================= -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-yellow-50 to-white">

                <div class="flex items-center gap-2">

                    <div class="w-2 h-6 rounded-full bg-yellow-500"></div>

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
                               value="{{ old('nama', $anggota->nama) }}"
                               placeholder="Masukkan nama anggota"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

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
                               value="{{ old('no_anggota', $anggota->no_anggota) }}"
                               placeholder="Nomor anggota"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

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
                               value="{{ old('nama_ibu', $anggota->nama_ibu) }}"
                               placeholder="Nama ibu kandung"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- PEKERJAAN -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Pekerjaan
                        </label>

                        <input type="text"
                               name="pekerjaan"
                               value="{{ old('pekerjaan', $anggota->pekerjaan) }}"
                               placeholder="Pekerjaan anggota"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- NO KTP -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            No KTP
                        </label>

                        <input type="text"
                               name="no_ktp"
                               value="{{ old('no_ktp', $anggota->no_ktp) }}"
                               placeholder="Nomor KTP"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- TEMPAT LAHIR -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tempat Lahir
                        </label>

                        <input type="text"
                               name="tempat_lahir"
                               value="{{ old('tempat_lahir', $anggota->tempat_lahir) }}"
                               placeholder="Tempat lahir"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- TANGGAL LAHIR -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Lahir
                        </label>

                        <input type="date"
                               name="tanggal_lahir"
                               value="{{ old('tanggal_lahir', $anggota->tanggal_lahir) }}"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- BIDANG USAHA -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Bidang Usaha
                        </label>

                        <input type="text"
                               name="bidang_usaha"
                               value="{{ old('bidang_usaha', $anggota->bidang_usaha) }}"
                               placeholder="Bidang usaha"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- RESORT -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Resort
                        </label>

                        <input type="text"
                               name="resort"
                               value="{{ old('resort', $anggota->resort) }}"
                               placeholder="Nama resort"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- KECAMATAN -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Kecamatan
                        </label>

                        <input type="text"
                               name="kecamatan"
                               value="{{ old('kecamatan', $anggota->kecamatan) }}"
                               placeholder="Nama kecamatan"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- KABUPATEN -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Kabupaten
                        </label>

                        <input type="text"
                               name="kabupaten"
                               value="{{ old('kabupaten', $anggota->kabupaten) }}"
                               placeholder="Nama kabupaten"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- NO REKENING -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            No Rekening
                        </label>

                        <input type="text"
                               name="no_rekening"
                               value="{{ old('no_rekening', $anggota->no_rekening) }}"
                               placeholder="Nomor rekening"
                               class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- PIC -->
                    <div class="md:col-span-2 xl:col-span-3">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Petugas / PIC
                        </label>

                        <select name="pegawai_id"
                                class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm transition">

                            <option value="">
                                -- Pilih Petugas (PIC) --
                            </option>

                            @foreach($pegawai as $p)

                                <option value="{{ $p->id }}"
                                    {{ old('pegawai_id', $anggota->pegawai_id) == $p->id ? 'selected' : '' }}>

                                    {{ $p->nama }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- ALAMAT -->
                    <div class="md:col-span-2 xl:col-span-3">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat Lengkap
                        </label>

                        <textarea name="alamat"
                                  rows="4"
                                  placeholder="Masukkan alamat lengkap anggota"
                                  class="w-full rounded-2xl border border-gray-200 focus:border-yellow-500 focus:ring focus:ring-yellow-100 px-4 py-3 text-sm resize-none transition">{{ old('alamat', $anggota->alamat) }}</textarea>

                    </div>

                </div>

            </div>

        </div>

        <!-- ================= SIMPANAN ================= -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-green-50 to-white">

                <div class="flex items-center gap-2">

                    <div class="w-2 h-6 rounded-full bg-green-600"></div>

                    <h2 class="text-lg font-bold text-gray-800">
                        Simpanan Anggota
                    </h2>

                </div>

                <p class="text-sm text-gray-500 mt-1">
                    Data simpanan anggota koperasi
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
                               value="{{ old('simpanan_pokok', $anggota->simpanan_pokok) }}"
                               placeholder="0"
                               class="w-full rounded-2xl border border-gray-200 focus:border-green-500 focus:ring focus:ring-green-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- SIMPANAN WAJIB -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Simpanan Wajib
                        </label>

                        <input type="number"
                               name="simpanan_wajib"
                               value="{{ old('simpanan_wajib', $anggota->simpanan_wajib) }}"
                               placeholder="0"
                               class="w-full rounded-2xl border border-gray-200 focus:border-green-500 focus:ring focus:ring-green-100 px-4 py-3 text-sm transition">

                    </div>

                    <!-- SIMPANAN KHUSUS -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Simpanan Wajib Khusus
                        </label>

                        <input type="number"
                               name="simpanan_khusus"
                               value="{{ old('simpanan_khusus', $anggota->simpanan_khusus) }}"
                               placeholder="0"
                               class="w-full rounded-2xl border border-gray-200 focus:border-green-500 focus:ring focus:ring-green-100 px-4 py-3 text-sm transition">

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

            <div class="p-6 md:p-8 space-y-6">

                <!-- FILE LAMA -->
                @if($anggota->dokumen && count(json_decode($anggota->dokumen, true)) > 0)

                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Dokumen Saat Ini
                        </label>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                            @foreach(json_decode($anggota->dokumen, true) as $file)

                                <a href="{{ asset('storage/dokumen/'.$file) }}"
                                   target="_blank"
                                   class="flex items-center justify-between p-4 rounded-2xl border border-gray-200 hover:border-purple-400 hover:bg-purple-50 transition">

                                    <div class="flex items-center gap-3">

                                        <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="w-5 h-5 text-purple-600"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M7 7V3a1 1 0 011-1h8a1 1 0 011 1v4m-5 8l3-3m0 0l-3-3m3 3H9m10 4a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h14z"/>

                                            </svg>

                                        </div>

                                        <div class="text-sm text-gray-700 break-all">

                                            {{ $file }}

                                        </div>

                                    </div>

                                    <span class="text-xs font-semibold text-purple-600">
                                        Lihat
                                    </span>

                                </a>

                            @endforeach

                        </div>

                    </div>

                @endif

                <!-- UPLOAD -->
                <div class="border-2 border-dashed border-gray-300 rounded-3xl p-8 bg-gray-50">

                    <label class="block text-sm font-semibold text-gray-700 mb-3">

                        Upload Dokumen Baru (Opsional)

                    </label>

                    <input type="file"
                           name="dokumen[]"
                           multiple
                           class="w-full rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm">

                    <p class="text-xs text-gray-500 mt-4 leading-relaxed">

                        Upload dokumen tambahan seperti KTP, KK,
                        surat usaha, NPWP, atau dokumen lainnya.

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
                    class="px-6 py-3 bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 text-white rounded-2xl text-sm font-semibold shadow-lg transition">

                Update Data Anggota

            </button>

        </div>

    </form>

</div>

@endsection