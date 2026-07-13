@extends('layouts.app')

@section('title', 'Tambah Pengajuan Kredit')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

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
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />

                    </svg>

                </div>

                <div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                        Tambah Pengajuan Kredit
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Input data pengajuan kredit anggota koperasi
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
          action="{{ route('pengajuan-kredit.store') }}"
          class="space-y-6">

        @csrf

        <!-- DATA ANGGOTA -->
        <div class="relative z-30 bg-white rounded-3xl shadow-sm border border-gray-100">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-indigo-50 rounded-t-3xl">

                <h2 class="text-lg font-bold text-gray-800">
                    Data Anggota
                </h2>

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

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Cari & Pilih Anggota
                </label>

                <!-- COMBOBOX: search + dropdown dalam satu wrapper -->
                <div class="relative z-50">

                <div class="rounded-2xl border bg-white shadow-sm transition-shadow"
                     :class="showResults && query.trim().length > 0 ? 'border-blue-300 ring-2 ring-blue-100' : 'border-gray-200'">

                    <!-- Bar pencarian -->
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

                    <!-- Anggota terpilih (inline, di dalam combobox) -->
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

                <!-- HASIL PENCARIAN (mengambang di bawah input, tidak terpotong) -->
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
                               value="{{ old('jumlah_pengajuan') }}"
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
                              class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500">{{ old('terbilang') }}</textarea>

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
                           value="{{ old('tujuan_usaha') }}"
                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                </div>

                <!-- PROSPEK -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Prospek Usaha
                    </label>

                    <textarea name="prospek_usaha"
                              rows="4"
                              class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500">{{ old('prospek_usaha') }}</textarea>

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
                               value="{{ old('modal') }}"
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
                           value="{{ old('sumber_modal') }}"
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
                               value="{{ old('uang_tunai') }}"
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
                               value="{{ old('keuntungan_bulanan') }}"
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
                           value="{{ old('jumlah_karyawan') }}"
                           class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-pink-500 focus:border-pink-500">

                </div>

                <!-- WILAYAH USAHA -->
                <div class="space-y-2">

                    <label class="text-sm font-semibold text-gray-700">
                        Wilayah Usaha
                    </label>

                    <input type="text"
                           name="wilayah_usaha"
                           value="{{ old('wilayah_usaha') }}"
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
                       value="{{ old('jangka_waktu') }}"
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

                Simpan Pengajuan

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