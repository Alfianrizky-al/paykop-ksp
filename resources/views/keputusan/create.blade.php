@extends('layouts.app')

@section('title', 'Tambah Keputusan Kredit')

@section('content')

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

        <div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold mb-4">

                <div class="w-2 h-2 rounded-full bg-blue-600"></div>

                Credit Decision System

            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight">

                Tambah Keputusan Kredit

            </h1>

            <p class="text-gray-500 mt-3 text-sm md:text-base">

                Form persetujuan dan realisasi kredit anggota koperasi
                dengan tampilan modern dan profesional.

            </p>

        </div>

        <!-- BACK -->
        <a href="{{ route('keputusan-kredit.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-100 transition-all duration-300 shadow-sm">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5"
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
    @if($errors->any())

        <div class="bg-red-50 border border-red-200 rounded-3xl p-5">

            <div class="flex items-center gap-3 mb-3">

                <div class="w-10 h-10 rounded-2xl bg-red-100 flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5 text-red-600"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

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

                @foreach($errors->all() as $error)

                    <li class="flex items-start gap-2">

                        <span>•</span>

                        <span>{{ $error }}</span>

                    </li>

                @endforeach

            </ul>

        </div>

    @endif

    <!-- FORM -->
    <form method="POST"
          action="{{ route('keputusan-kredit.store') }}"
          class="space-y-6">

        @csrf

        <!-- RELASI -->
        <div class="relative z-30 bg-white rounded-3xl border border-gray-100 shadow-sm">

            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-t-3xl">

                <h2 class="text-lg font-bold text-gray-900">
                    Relasi Anggota
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Pilih anggota koperasi untuk keputusan kredit
                </p>

            </div>

            <div class="p-6"
                 x-data="anggotaSearch()"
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

        </div>

        <!-- ANALISIS -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-green-50">

                <h2 class="text-lg font-bold text-gray-900">
                    Analisis Kredit
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Penilaian kemampuan dan kelayakan kredit anggota
                </p>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- KELAYAKAN -->
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-3">

                        Kelayakan Kredit

                    </label>

                    <select name="kelayakan"
                            class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">

                        <option value="baik"
                            {{ old('kelayakan') == 'baik' ? 'selected' : '' }}>

                            Baik

                        </option>

                        <option value="cukup"
                            {{ old('kelayakan') == 'cukup' ? 'selected' : '' }}>

                            Cukup

                        </option>

                        <option value="kurang"
                            {{ old('kelayakan') == 'kurang' ? 'selected' : '' }}>

                            Kurang

                        </option>

                    </select>

                </div>

                <!-- KEMAMPUAN -->
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-3">

                        Kemampuan Bayar

                    </label>

                    <input type="number"
                           name="kemampuan_bayar"
                           value="{{ old('kemampuan_bayar') }}"
                           placeholder="Masukkan nominal kemampuan bayar"
                           class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">

                </div>

                <!-- BESAR PINJAMAN -->
                <div class="md:col-span-2">

                    <label class="block text-sm font-semibold text-gray-700 mb-3">

                        Besar Pinjaman

                    </label>

                    <input type="number"
                           name="besar_pinjaman"
                           value="{{ old('besar_pinjaman') }}"
                           placeholder="Masukkan besar pinjaman"
                           class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">

                </div>

            </div>

        </div>

        <!-- REALISASI -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-yellow-50 to-orange-50">

                <h2 class="text-lg font-bold text-gray-900">
                    Realisasi Kredit
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Informasi realisasi pencairan kredit
                </p>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- TANGGAL -->
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-3">

                        Tanggal Realisasi

                    </label>

                    <input type="date"
                           name="tanggal_realisasi"
                           value="{{ old('tanggal_realisasi') }}"
                           class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all">

                </div>

                <!-- JUMLAH -->
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-3">

                        Jumlah Realisasi

                    </label>

                    <input type="number"
                           name="jumlah_realisasi"
                           value="{{ old('jumlah_realisasi') }}"
                           placeholder="Masukkan jumlah realisasi"
                           class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all">

                </div>

            </div>

        </div>

        <!-- ANGSURAN -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-fuchsia-50">

                <h2 class="text-lg font-bold text-gray-900">
                    Informasi Angsuran
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Data pembayaran kredit anggota
                </p>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- ANGSURAN -->
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-3">

                        Angsuran per Bulan

                    </label>

                    <input type="number"
                           name="angsuran"
                           value="{{ old('angsuran') }}"
                           placeholder="Pokok + Jasa"
                           class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all">

                </div>

                <!-- JANGKA -->
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-3">

                        Jangka Waktu

                    </label>

                    <input type="number"
                           name="jangka_waktu"
                           value="{{ old('jangka_waktu') }}"
                           placeholder="Jumlah bulan"
                           class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all">

                </div>

            </div>

        </div>

        <!-- CATATAN -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50">

                <h2 class="text-lg font-bold text-gray-900">
                    Catatan Tambahan
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Informasi tambahan keputusan kredit
                </p>

            </div>

            <div class="p-6">

                <textarea name="catatan"
                          rows="5"
                          placeholder="Masukkan catatan tambahan..."
                          class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition-all">{{ old('catatan') }}</textarea>

            </div>

        </div>

        <!-- ACTION -->
        <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">

            <a href="{{ route('keputusan-kredit.index') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-100 transition-all duration-300">

                Batal

            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 text-white text-sm font-bold shadow-xl hover:scale-[1.02] transition-all duration-300">

                Simpan Keputusan

            </button>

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
</script>

@endsection