@extends('layouts.app')

@section('title', 'Tambah Pinjaman')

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

                Tambah Pinjaman

            </h1>

            <p class="text-gray-500 mt-3 text-sm md:text-base">

                Kelola pengajuan pinjaman anggota koperasi
                dengan sistem modern, otomatis, dan realtime.

            </p>

        </div>

        <a href="{{ route('pinjaman.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl border border-gray-200 bg-white text-gray-700 font-semibold hover:bg-gray-50 shadow-sm transition-all duration-300">

            <svg class="w-5 h-5"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>

            <span>Kembali</span>

        </a>

    </div>

    {{-- ERROR --}}
    @if ($errors->any())

        <div class="bg-red-50 border border-red-200 rounded-3xl p-5">

            <div class="flex items-center gap-3 mb-3">

                <div class="w-10 h-10 rounded-2xl bg-red-100 flex items-center justify-center">

                    <svg class="w-5 h-5 text-red-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8v4m0 4h.01M5.455 19h13.09c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.723 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>

                </div>

                <div>

                    <h3 class="font-bold text-red-700">
                        Terjadi Kesalahan
                    </h3>

                    <p class="text-sm text-red-500">
                        Periksa kembali data yang Anda inputkan.
                    </p>

                </div>

            </div>

            <ul class="space-y-2 text-sm text-red-600">

                @foreach ($errors->all() as $error)

                    <li class="flex items-start gap-2">

                        <span>•</span>

                        <span>{{ $error }}</span>

                    </li>

                @endforeach

            </ul>

        </div>

    @endif

    <form method="POST"
          action="{{ route('pinjaman.store') }}"
          class="space-y-7">

        @csrf

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <!-- LEFT -->
            <div class="xl:col-span-2 space-y-6">

                <!-- RELASI -->
                <div class="relative z-30 bg-white rounded-3xl border border-gray-100 shadow-sm">

                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center shadow-lg">

                                <svg class="w-6 h-6"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6m10 0H7"/>
                                </svg>

                            </div>

                            <div>

                                <h2 class="text-lg font-bold text-gray-900">
                                    Relasi Data
                                </h2>

                                <p class="text-sm text-gray-500">
                                    Pilih anggota dan pegawai
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- ANGGOTA -->
                        <div x-data="anggotaSearch()"
                             x-init="init(
                                @js($anggota->map(fn ($a) => ['id' => $a->id, 'nama' => $a->nama, 'no_anggota' => $a->no_anggota])),
                                @js(old('anggota_id', request('anggota_id')))
                             )"
                             @click.outside="showResults = false">

                            <input type="hidden"
                                   name="anggota_id"
                                   :value="selectedId">

                            <label class="block text-sm font-semibold text-gray-700 mb-3">

                                Cari & Pilih Anggota

                            </label>

                            <div class="relative z-50">

                            <div class="rounded-2xl border bg-white shadow-sm transition-shadow"
                                 :class="showResults && query.trim().length > 0 ? 'border-blue-300 ring-2 ring-blue-100' : 'border-gray-200'">

                                <div class="relative flex items-center">

                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="w-5 h-5 text-gray-400"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />

                                        </svg>

                                    </div>

                                    <input type="text"
                                           x-model="query"
                                           @input="onInput()"
                                           @focus="onFocus()"
                                           placeholder="Ketik nama atau no anggota..."
                                           autocomplete="off"
                                           :class="selected && !showResults ? 'rounded-t-2xl' : 'rounded-2xl'"
                                           class="w-full border-0 pl-12 pr-10 py-3.5 bg-transparent focus:ring-0 focus:outline-none text-gray-800 placeholder:text-gray-400">

                                    <button type="button"
                                            x-show="query.length > 0"
                                            @click="clearSearch()"
                                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="w-5 h-5"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M6 18L18 6M6 6l12 12" />

                                        </svg>

                                    </button>

                                </div>

                                <div x-show="selected && !showResults"
                                     x-transition
                                     class="px-4 py-3 border-t border-gray-100 bg-blue-50/60 rounded-b-2xl">

                                    <div class="flex items-center justify-between gap-3">

                                        <div class="min-w-0">

                                            <div class="text-xs font-semibold text-blue-600 uppercase tracking-wide">
                                                Anggota Terpilih
                                            </div>

                                            <div class="font-bold text-gray-800 truncate"
                                                 x-text="selected?.nama"></div>

                                            <div class="text-sm text-gray-600">
                                                No. Anggota:
                                                <span class="font-semibold text-blue-700"
                                                      x-text="selected?.no_anggota"></span>
                                            </div>

                                        </div>

                                        <button type="button"
                                                @click="clearSearch()"
                                                class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold text-blue-700 bg-white border border-blue-200 hover:bg-blue-50 transition-colors">

                                            Ubah

                                        </button>

                                    </div>

                                </div>

                            </div>

                            <div x-show="showResults && query.trim().length > 0"
                                 x-transition
                                 class="absolute left-0 right-0 top-full mt-1.5 bg-white border border-gray-200 rounded-2xl shadow-2xl ring-1 ring-black/5 max-h-72 overflow-y-auto z-50">

                                <div class="px-4 py-2.5 border-b border-gray-100 bg-gray-50 rounded-t-2xl">

                                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                        Hasil Pencarian
                                    </span>

                                </div>

                                <template x-if="filtered.length > 0">

                                    <div>

                                        <template x-for="item in filtered" :key="item.id">

                                            <button type="button"
                                                    @click="selectAnggota(item)"
                                                    class="w-full text-left px-4 py-3 hover:bg-blue-50 border-b border-gray-100 last:border-b-0 transition-colors">

                                                <div class="font-semibold text-gray-800"
                                                     x-text="item.nama"></div>

                                                <div class="text-sm text-gray-500 mt-0.5">
                                                    No. Anggota:
                                                    <span class="font-medium text-blue-600"
                                                          x-text="item.no_anggota"></span>
                                                </div>

                                            </button>

                                        </template>

                                    </div>

                                </template>

                                <template x-if="filtered.length === 0">

                                    <div class="px-4 py-8 text-center">

                                        <div class="text-sm font-medium text-gray-600">
                                            Anggota tidak ditemukan
                                        </div>

                                        <div class="text-xs text-gray-400 mt-1">
                                            Coba kata kunci lain
                                        </div>

                                    </div>

                                </template>

                            </div>

                            </div>

                            <p class="text-xs text-gray-500 mt-2">
                                Ketik nama atau nomor anggota untuk mencari secara otomatis
                            </p>

                            @error('anggota_id')

                                <p class="text-red-500 text-sm mt-2">

                                    {{ $message }}

                                </p>

                            @enderror

                        </div>

                        <!-- PEGAWAI -->
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-3">

                                Pegawai

                            </label>

                            <select name="pegawai_id"
                                    class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                    required>

                                <option value="">
                                    Pilih Pegawai
                                </option>

                                @foreach($pegawai as $p)

                                    <option value="{{ $p->id }}"
                                        {{ old('pegawai_id') == $p->id ? 'selected' : '' }}>

                                        {{ $p->nama }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

                <!-- DATA PINJAMAN -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-green-50">

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shadow-lg">

                                <svg class="w-6 h-6"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2m0 0c1.657 0 3 .895 3 2s-1.343 2-3 2m0-8V6m0 2v8m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>

                            </div>

                            <div>

                                <h2 class="text-lg font-bold text-gray-900">
                                    Data Pinjaman
                                </h2>

                                <p class="text-sm text-gray-500">
                                    Informasi utama pinjaman
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="p-6 space-y-5">

                        <!-- JUMLAH -->
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-3">

                                Jumlah Pinjaman

                            </label>

                            <input type="number"
                                   id="jumlah"
                                   name="jumlah_pinjaman"
                                   value="{{ old('jumlah_pinjaman') }}"
                                   placeholder="Masukkan jumlah pinjaman"
                                   class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 text-lg font-semibold focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                                   required>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- PROGRAM -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-3">

                                    Program

                                </label>

                                <select name="program"
                                        id="program"
                                        class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-green-500"
                                        required>

                                    <option value="10"
                                        {{ old('program') == 10 ? 'selected' : '' }}>

                                        Program 10 Bulan

                                    </option>

                                    <option value="20"
                                        {{ old('program') == 20 ? 'selected' : '' }}>

                                        Program 20 Bulan

                                    </option>

                                </select>

                            </div>

                            <!-- JASA -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-3">

                                    Jasa (%)

                                </label>

                                <input type="number"
                                       step="0.01"
                                       id="jasa"
                                       name="jasa_persen"
                                       value="{{ old('jasa_persen') }}"
                                       placeholder="Masukkan jasa"
                                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-green-500"
                                       required>

                            </div>

                        </div>

                        <!-- REKENING -->
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-3">

                                No Rekening

                            </label>

                            <input type="text"
                                   name="no_rekening"
                                   value="{{ old('no_rekening') }}"
                                   placeholder="Masukkan nomor rekening"
                                   class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-green-500">

                        </div>

                        <!-- TANGGAL -->
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-3">

                                Tanggal Dropping

                            </label>

                            <input type="date"
                                   name="tanggal_droping"
                                   value="{{ old('tanggal_droping', now()->format('Y-m-d')) }}"
                                   class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-green-500">

                        </div>

                    </div>

                </div>

                <!-- SIMPANAN -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-violet-50 to-purple-50">

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 rounded-2xl bg-purple-600 text-white flex items-center justify-center shadow-lg">

                                <svg class="w-6 h-6"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M17 9V7a5 5 0 00-10 0v2m-2 0h14l1 11H4L5 9z"/>
                                </svg>

                            </div>

                            <div>

                                <h2 class="text-lg font-bold text-gray-900">
                                    Simpanan & Potongan
                                </h2>

                                <p class="text-sm text-gray-500">
                                    Potongan simpanan dan provisi otomatis
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

                        <!-- PROVISI -->
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-3">

                                Administrasi (%)

                            </label>

                            <input type="number"
                                   step="0.01"
                                   id="provisi_persen"
                                   name="provisi_persen"
                                   value="{{ old('provisi_persen') }}"
                                   placeholder="0"
                                   class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3">

                        </div>

                        <!-- SIMPANAN POKOK -->
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-3">

                                Simpanan Pokok

                            </label>

                            <input type="number"
                                   id="simpanan_pokok"
                                   name="simpanan_pokok"
                                   value="{{ old('simpanan_pokok') }}"
                                   placeholder="0"
                                   class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3">

                        </div>

                        <!-- SIMPANAN WAJIB -->
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-3">

                                Simpanan Wajib

                            </label>

                            <input type="number"
                                   id="simpanan_wajib"
                                   name="simpanan_wajib"
                                   value="{{ old('simpanan_wajib') }}"
                                   placeholder="0"
                                   class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3">

                        </div>

                        <!-- SIMPANAN KHUSUS -->
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-3">

                                Simpanan Khusus

                            </label>

                            <input type="number"
                                   id="simpanan_khusus"
                                   name="simpanan_khusus"
                                   value="{{ old('simpanan_khusus') }}"
                                   placeholder="0"
                                   class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3">

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div>

                <div class="sticky top-6 space-y-6">

                    <!-- SUMMARY -->
                    <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-[2rem] overflow-hidden shadow-2xl">

                        <div class="p-6">

                            <p class="text-slate-400 text-sm">

                                Loan Summary

                            </p>

                            <h3 class="text-white text-xl font-bold mt-2">

                                Simulasi Angsuran

                            </h3>

                            <div class="mt-8 space-y-4">

                                <div class="flex justify-between text-slate-300">

                                    <span>Pokok / Bulan</span>

                                    <span id="pokok">
                                        Rp 0
                                    </span>

                                </div>

                                <div class="flex justify-between text-slate-300">

                                    <span>Jasa / Bulan</span>

                                    <span id="jasaHasil">
                                        Rp 0
                                    </span>

                                </div>

                                <div class="flex justify-between text-slate-300">

                                    <span>Total Potongan</span>

                                    <span id="totalPotongan"
                                          class="text-red-400">
                                        Rp 0
                                    </span>

                                </div>

                                <div class="flex justify-between text-slate-300">

                                    <span>Administrasi Provisi</span>

                                    <span id="provisiHasil"
                                          class="text-yellow-400">
                                        Rp 0
                                    </span>

                                </div>

                                <div class="border-t border-slate-700 pt-4 flex justify-between text-lg font-bold text-white">

                                    <span>Total / Bulan</span>

                                    <span id="total">
                                        Rp 0
                                    </span>

                                </div>

                                <div class="border-t border-slate-700 pt-4 flex justify-between text-lg font-bold text-emerald-400">

                                    <span>Diterima</span>

                                    <span id="diterima">
                                        Rp 0
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- STATUS -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-3xl p-5">

                        <div class="flex items-start gap-3">

                            <div class="w-10 h-10 rounded-2xl bg-yellow-100 flex items-center justify-center">

                                <svg class="w-5 h-5 text-yellow-600"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M13 16h-1v-4h-1m1-4h.01"/>
                                </svg>

                            </div>

                            <div>

                                <h3 class="font-bold text-yellow-700">
                                    Status Pengajuan
                                </h3>

                                <p class="text-sm text-yellow-600 mt-1">

                                    Setelah disimpan, pinjaman otomatis masuk ke status
                                    <strong>PROSES</strong>

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- ACTION -->
                    <div class="flex flex-col gap-3">

                        <button type="submit"
                                class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 px-5 py-4 text-white font-bold shadow-xl hover:scale-[1.02] transition-all duration-300">

                            Simpan Pengajuan

                        </button>

                        <a href="{{ route('pinjaman.index') }}"
                           class="w-full text-center rounded-2xl border border-gray-200 bg-white px-5 py-4 text-gray-700 font-semibold hover:bg-gray-50 transition-all duration-300">

                            Batal

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('alpine:init', () => {

    Alpine.data('anggotaSearch', () => ({

        anggotaList: [],
        query: '',
        selectedId: '',
        selected: null,
        filtered: [],
        showResults: false,

        init(anggotaList, selectedId = null) {

            this.anggotaList = anggotaList || [];

            if (selectedId) {

                const found = this.anggotaList.find(
                    (a) => String(a.id) === String(selectedId)
                );

                if (found) {
                    this.selectAnggota(found, false);
                }

            }

        },

        onInput() {

            if (this.selected && this.query !== this.formatLabel(this.selected)) {
                this.selectedId = '';
                this.selected = null;
            }

            this.filterResults();
            this.showResults = true;

        },

        onFocus() {

            if (this.query.trim().length > 0) {
                this.filterResults();
                this.showResults = true;
            }

        },

        filterResults() {

            const keyword = this.query.trim().toLowerCase();

            if (keyword.length === 0) {
                this.filtered = [];
                return;
            }

            this.filtered = this.anggotaList
                .filter((a) => {
                    const nama = (a.nama || '').toLowerCase();
                    const noAnggota = (a.no_anggota || '').toLowerCase();

                    return nama.includes(keyword) || noAnggota.includes(keyword);
                })
                .slice(0, 15);

        },

        formatLabel(item) {
            return `${item.nama} - ${item.no_anggota}`;
        },

        selectAnggota(item, closeResults = true) {

            this.selected = item;
            this.selectedId = item.id;
            this.query = this.formatLabel(item);
            this.filtered = [];

            if (closeResults) {
                this.showResults = false;
            }

        },

        clearSearch() {

            this.query = '';
            this.selectedId = '';
            this.selected = null;
            this.filtered = [];
            this.showResults = false;

        },

    }));

});

function rupiah(num)
{
    return 'Rp ' + Number(num || 0)
        .toLocaleString('id-ID');
}

function hitung()
{
    let jumlah = parseFloat(
        document.getElementById('jumlah').value
    ) || 0;

    let program = parseInt(
        document.getElementById('program').value
    ) || 10;

    let jasaPersen = parseFloat(
        document.getElementById('jasa').value
    ) || 0;

    let provisiPersen = parseFloat(
        document.getElementById('provisi_persen').value
    ) || 0;

    let simpananPokok = parseFloat(
        document.getElementById('simpanan_pokok').value
    ) || 0;

    let simpananWajib = parseFloat(
        document.getElementById('simpanan_wajib').value
    ) || 0;

    let simpananKhusus = parseFloat(
        document.getElementById('simpanan_khusus').value
    ) || 0;

    // ================= POKOK =================
    let pokok = jumlah / program;

    // ================= JASA =================
    let jasaBulanan =
        (jumlah * (jasaPersen / 100));

    // ================= PROVISI =================
    let provisi =
        jumlah * (provisiPersen / 100);

    // ================= TOTAL =================
    let total =
        pokok +
        jasaBulanan;

    // ================= TOTAL POTONGAN =================
    let totalPotongan =
        provisi +
        simpananPokok +
        simpananWajib +
        simpananKhusus;

    // ================= DITERIMA =================
    let diterima =
        jumlah -
        totalPotongan;

    if (diterima < 0) {
        diterima = 0;
    }

    // ================= RENDER =================
    document.getElementById('pokok').innerText =
        rupiah(pokok);

    document.getElementById('jasaHasil').innerText =
        rupiah(jasaBulanan);

    document.getElementById('provisiHasil').innerText =
        rupiah(provisi);

    document.getElementById('total').innerText =
        rupiah(total);

    document.getElementById('totalPotongan').innerText =
        rupiah(totalPotongan);

    document.getElementById('diterima').innerText =
        rupiah(diterima);
}

// ================= AUTO HITUNG =================
document.querySelectorAll('input, select')
    .forEach(el => {

        el.addEventListener('input', hitung);

    });

// ================= INIT =================
hitung();

</script>

@endsection