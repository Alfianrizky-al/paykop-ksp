@extends('layouts.app')

@section('title', 'Tambah Evaluasi Kredit')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

            <h1 class="text-2xl font-bold text-gray-800">
                Tambah Evaluasi Kredit
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Form analisa kelayakan kredit anggota koperasi
            </p>

        </div>

        <a href="{{ route('evaluasi-kredit.index') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-2xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">

            ← Kembali

        </a>

    </div>

    <!-- ERROR -->
    @if($errors->any())

        <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4">

            <div class="font-semibold mb-2">
                Terjadi kesalahan:
            </div>

            <ul class="list-disc pl-5 text-sm space-y-1">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form method="POST"
          action="{{ route('evaluasi-kredit.store') }}"
          class="space-y-6">

        @csrf

        <!-- RELASI -->
        <div class="relative z-30 bg-white rounded-3xl shadow-sm border border-gray-100">

            <div class="px-6 py-4 border-b bg-gradient-to-r from-blue-50 to-indigo-50 rounded-t-3xl">

                <h2 class="font-semibold text-gray-800">
                    Data Relasi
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

        <!-- KARAKTER -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-4 border-b bg-gradient-to-r from-green-50 to-emerald-50">

                <h2 class="font-semibold text-gray-800">
                    Analisa Karakter
                </h2>

            </div>

            <div class="p-6 space-y-4">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text"
                           name="etos_kerja"
                           placeholder="Etos Kerja"
                           value="{{ old('etos_kerja') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="number"
                           name="umur"
                           placeholder="Umur"
                           value="{{ old('umur') }}"
                           step="1"
                           min="0"
                           inputmode="numeric"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="lingkungan"
                           placeholder="Lingkungan"
                           value="{{ old('lingkungan') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="keluarga"
                           placeholder="Pers./Jml Keluarga"
                           value="{{ old('keluarga') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="data_bank"
                           placeholder="Data Bank"
                           value="{{ old('data_bank') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="keharmonisan"
                           placeholder="Keharmonisan"
                           value="{{ old('keharmonisan') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="tanggung_jawab"
                           placeholder="Rasa Tanggung Jawab"
                           value="{{ old('tanggung_jawab') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="ktp_sim"
                           placeholder="KTP/SIM"
                           value="{{ old('ktp_sim') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="kebiasaan"
                           placeholder="Kebiasaan"
                           value="{{ old('kebiasaan') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                </div>

                <textarea name="karakter_kesimpulan"
                          rows="4"
                          placeholder="Kesimpulan Karakter"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('karakter_kesimpulan') }}</textarea>

            </div>

        </div>

        <!-- KAPITAL -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-4 border-b bg-gradient-to-r from-yellow-50 to-amber-50">

                <h2 class="font-semibold text-gray-800">
                    Analisa Kapital
                </h2>

            </div>

            <div class="p-6 space-y-4">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text"
                           name="usaha"
                           placeholder="Usaha"
                           value="{{ old('usaha') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="number"
                           name="volume_usaha"
                           placeholder="Volume Usaha (Rp)"
                           value="{{ old('volume_usaha') }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="number"
                           name="modal_dimiliki"
                           placeholder="Modal Yang Ada"
                           value="{{ old('modal_dimiliki') }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="number"
                           name="modal_sendiri"
                           placeholder="Modal Sendiri"
                           value="{{ old('modal_sendiri') }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="number"
                           name="modal_pinjaman"
                           placeholder="Modal Pinjaman"
                           value="{{ old('modal_pinjaman') }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="lama_usaha"
                           placeholder="Lama Usaha"
                           value="{{ old('lama_usaha') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="sarana"
                           placeholder="Sarana Yang Ada"
                           value="{{ old('sarana') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                </div>

                <textarea name="kapital_kesimpulan"
                          rows="4"
                          placeholder="Kesimpulan Kapital"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kapital_kesimpulan') }}</textarea>

            </div>

        </div>

        <!-- KAPASITAS -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-4 border-b bg-gradient-to-r from-cyan-50 to-sky-50">

                <h2 class="font-semibold text-gray-800">
                    Analisa Kapasitas
                </h2>

            </div>

            <div class="p-6 space-y-4">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text"
                           name="kemampuan_usaha"
                           placeholder="Kemampuan Usaha"
                           value="{{ old('kemampuan_usaha') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="segmen_pasar"
                           placeholder="Segmen Pasar"
                           value="{{ old('segmen_pasar') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="prospek_usaha"
                           placeholder="Prospek Usaha"
                           value="{{ old('prospek_usaha') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="usaha_lain"
                           placeholder="Usaha Lain"
                           value="{{ old('usaha_lain') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

<!-- HARTA -->
<div class="md:col-span-2">

    <div class="bg-blue-50 border border-blue-100 rounded-3xl p-5">

        <div class="mb-4">

            <h3 class="font-semibold text-blue-800">
                Data Harta / Aset
            </h3>

            <p class="text-sm text-blue-600 mt-1">
                Informasi aset yang dimiliki anggota
            </p>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nilai Harta
                </label>

                <div class="relative">

                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                        Rp
                    </span>

                    <input type="number"
                           name="harta"
                           value="{{ old('harta') }}"
                           placeholder="0"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="w-full rounded-2xl border border-gray-200 pl-12 pr-4 py-3">

                </div>

            </div>

            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Keterangan Harta
                </label>

                <input type="text"
                       name="keterangan_harta"
                       value="{{ old('keterangan_harta') }}"
                       class="w-full rounded-2xl border border-gray-200 px-4 py-3">

            </div>

        </div>

    </div>

</div>

                    <input type="number"
                           name="laba_bulanan"
                           placeholder="Laba Bulanan"
                           value="{{ old('laba_bulanan') }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                </div>

                <textarea name="kapasitas_kesimpulan"
                          rows="4"
                          placeholder="Kesimpulan Kapasitas"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kapasitas_kesimpulan') }}</textarea>

            </div>

        </div>

        <!-- KONDISI -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-4 border-b bg-gradient-to-r from-purple-50 to-fuchsia-50">

                <h2 class="font-semibold text-gray-800">
                    Analisa Kondisi
                </h2>

            </div>

            <div class="p-6 space-y-4">

                <textarea name="kondisi_usaha"
                          rows="3"
                          placeholder="Kondisi Usaha"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kondisi_usaha') }}</textarea>

                <textarea name="kondisi_persaingan"
                          rows="3"
                          placeholder="Kondisi Persaingan"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kondisi_persaingan') }}</textarea>

                <textarea name="kondisi_pemasaran"
                          rows="3"
                          placeholder="Kondisi Pemasaran"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kondisi_pemasaran') }}</textarea>

                <textarea name="kondisi_produksi"
                          rows="3"
                          placeholder="Kondisi Produksi"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kondisi_produksi') }}</textarea>

                <textarea name="kondisi_kesimpulan"
                          rows="4"
                          placeholder="Kesimpulan Kondisi"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kondisi_kesimpulan') }}</textarea>

            </div>

        </div>

        <!-- KOLATERAL -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-4 border-b bg-gradient-to-r from-red-50 to-rose-50">

                <h2 class="font-semibold text-gray-800">
                    Analisa Kolateral
                </h2>

            </div>

            <div class="p-6 space-y-4">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text"
                           name="jenis_agunan"
                           placeholder="Jenis Agunan"
                           value="{{ old('jenis_agunan') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="status_kepemilikan"
                           placeholder="Status Kepemilikan"
                           value="{{ old('status_kepemilikan') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="posisi_agunan"
                           placeholder="Posisi Agunan"
                           value="{{ old('posisi_agunan') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="asal_agunan"
                           placeholder="Asal Agunan"
                           value="{{ old('asal_agunan') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="prospek_penjualan"
                           placeholder="Prospek Penjualan"
                           value="{{ old('prospek_penjualan') }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

<!-- PAJAK -->
<div class="md:col-span-2">

    <div class="bg-amber-50 border border-amber-100 rounded-3xl p-5">

        <div class="mb-4">

            <h3 class="font-semibold text-amber-800">
                Informasi Pajak Agunan
            </h3>

            <p class="text-sm text-amber-600 mt-1">
                Pajak yang berkaitan dengan aset atau agunan
            </p>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nilai Pajak
                </label>

                <div class="relative">

                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                        Rp
                    </span>

                    <input type="number"
                           name="pajak"
                           value="{{ old('pajak') }}"
                           placeholder="0"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="w-full rounded-2xl border border-gray-200 pl-12 pr-4 py-3">

                </div>

            </div>

            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Keterangan Pajak
                </label>

                <input type="text"
                       name="keterangan_pajak"
                       value="{{ old('keterangan_pajak') }}"
                       placeholder="PBB Rumah, Pajak Kendaraan, Pajak Ruko, dll"
                       class="w-full rounded-2xl border border-gray-200 px-4 py-3">

            </div>

        </div>

    </div>

</div>

                    <input type="number"
                           name="nilai_taksiran"
                           placeholder="Nilai Taksiran"
                           value="{{ old('nilai_taksiran') }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                </div>

                <textarea name="kolateral_kesimpulan"
                          rows="4"
                          placeholder="Kesimpulan Kolateral"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kolateral_kesimpulan') }}</textarea>

            </div>

        </div>

        <!-- ACTION -->
        <div class="flex flex-col sm:flex-row gap-3 sm:justify-between sm:items-center pt-2">

            <a href="{{ route('evaluasi-kredit.index') }}"
               class="text-sm text-gray-600 hover:text-gray-900 transition">

                ← Kembali

            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-700 px-6 py-3 text-sm font-semibold text-white shadow transition">

                Simpan Evaluasi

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