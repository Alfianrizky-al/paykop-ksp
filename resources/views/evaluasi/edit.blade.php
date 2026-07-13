@extends('layouts.app')

@section('title', 'Edit Evaluasi Kredit')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

            <h1 class="text-2xl font-bold text-gray-800">
                Edit Evaluasi Kredit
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

    <!-- SUCCESS -->
    @if(session('success'))

        <div class="bg-green-50 border border-green-200 text-green-700 rounded-2xl p-4">

            {{ session('success') }}

        </div>

    @endif

    <!-- ERROR -->
    @if(session('error'))

        <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4">

            {{ session('error') }}

        </div>

    @endif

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
          action="{{ route('evaluasi-kredit.update', $evaluasi->id) }}"
          class="space-y-6">

        @csrf
        @method('PUT')

        <!-- RELASI -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-4 border-b bg-gradient-to-r from-blue-50 to-indigo-50">

                <h2 class="font-semibold text-gray-800">
                    Data Relasi
                </h2>

            </div>

            <div class="p-6">

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Pilih Anggota
                </label>

                <select name="anggota_id"
                        class="w-full rounded-2xl border border-gray-200 px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    <option value="">-- Pilih Anggota --</option>

                    @foreach($anggota as $a)

                        <option value="{{ $a->id }}"
                            {{ old('anggota_id', $evaluasi->anggota_id) == $a->id ? 'selected' : '' }}>

                            {{ $a->no_anggota }} - {{ $a->nama }}

                        </option>

                    @endforeach

                </select>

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
                           value="{{ old('etos_kerja', $evaluasi->etos_kerja) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="number"
                           name="umur"
                           placeholder="Umur"
                           value="{{ old('umur', $evaluasi->umur) }}"
                           step="1"
                           min="0"
                           inputmode="numeric"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="lingkungan"
                           placeholder="Lingkungan"
                           value="{{ old('lingkungan', $evaluasi->lingkungan) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="keluarga"
                           placeholder="Pers./Jml Keluarga"
                           value="{{ old('keluarga', $evaluasi->keluarga) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="data_bank"
                           placeholder="Data Bank"
                           value="{{ old('data_bank', $evaluasi->data_bank) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="keharmonisan"
                           placeholder="Keharmonisan"
                           value="{{ old('keharmonisan', $evaluasi->keharmonisan) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="tanggung_jawab"
                           placeholder="Rasa Tanggung Jawab"
                           value="{{ old('tanggung_jawab', $evaluasi->tanggung_jawab) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="ktp_sim"
                           placeholder="KTP/SIM"
                           value="{{ old('ktp_sim', $evaluasi->ktp_sim) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="kebiasaan"
                           placeholder="Kebiasaan"
                           value="{{ old('kebiasaan', $evaluasi->kebiasaan) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                </div>

                <textarea name="karakter_kesimpulan"
                          rows="4"
                          placeholder="Kesimpulan Karakter"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('karakter_kesimpulan', $evaluasi->karakter_kesimpulan) }}</textarea>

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
                           value="{{ old('usaha', $evaluasi->usaha) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="number"
                           name="volume_usaha"
                           placeholder="Volume Usaha (Rp)"
                           value="{{ old('volume_usaha', $evaluasi->volume_usaha) }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="number"
                           name="modal_dimiliki"
                           placeholder="Modal Yang Ada"
                           value="{{ old('modal_dimiliki', $evaluasi->modal_dimiliki) }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="number"
                           name="modal_sendiri"
                           placeholder="Modal Sendiri"
                           value="{{ old('modal_sendiri', $evaluasi->modal_sendiri) }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="number"
                           name="modal_pinjaman"
                           placeholder="Modal Pinjaman"
                           value="{{ old('modal_pinjaman', $evaluasi->modal_pinjaman) }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="lama_usaha"
                           placeholder="Lama Usaha"
                           value="{{ old('lama_usaha', $evaluasi->lama_usaha) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="sarana"
                           placeholder="Sarana Yang Ada"
                           value="{{ old('sarana', $evaluasi->sarana) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                </div>

                <textarea name="kapital_kesimpulan"
                          rows="4"
                          placeholder="Kesimpulan Kapital"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kapital_kesimpulan', $evaluasi->kapital_kesimpulan) }}</textarea>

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
                           value="{{ old('kemampuan_usaha', $evaluasi->kemampuan_usaha) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="segmen_pasar"
                           placeholder="Segmen Pasar"
                           value="{{ old('segmen_pasar', $evaluasi->segmen_pasar) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="prospek_usaha"
                           placeholder="Prospek Usaha"
                           value="{{ old('prospek_usaha', $evaluasi->prospek_usaha) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="usaha_lain"
                           placeholder="Usaha Lain"
                           value="{{ old('usaha_lain', $evaluasi->usaha_lain) }}"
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
                           value="{{ old('harta', $evaluasi->harta) }}"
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
                       value="{{ old('keterangan_harta', $evaluasi->keterangan_harta) }}"
                       class="w-full rounded-2xl border border-gray-200 px-4 py-3">

            </div>

        </div>

    </div>

</div>

                    <input type="number"
                           name="laba_bulanan"
                           placeholder="Laba Bulanan"
                           value="{{ old('laba_bulanan', $evaluasi->laba_bulanan) }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                </div>

                <textarea name="kapasitas_kesimpulan"
                          rows="4"
                          placeholder="Kesimpulan Kapasitas"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kapasitas_kesimpulan', $evaluasi->kapasitas_kesimpulan) }}</textarea>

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
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kondisi_usaha', $evaluasi->kondisi_usaha) }}</textarea>

                <textarea name="kondisi_persaingan"
                          rows="3"
                          placeholder="Kondisi Persaingan"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kondisi_persaingan', $evaluasi->kondisi_persaingan) }}</textarea>

                <textarea name="kondisi_pemasaran"
                          rows="3"
                          placeholder="Kondisi Pemasaran"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kondisi_pemasaran', $evaluasi->kondisi_pemasaran) }}</textarea>

                <textarea name="kondisi_produksi"
                          rows="3"
                          placeholder="Kondisi Produksi"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kondisi_produksi', $evaluasi->kondisi_produksi) }}</textarea>

                <textarea name="kondisi_kesimpulan"
                          rows="4"
                          placeholder="Kesimpulan Kondisi"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kondisi_kesimpulan', $evaluasi->kondisi_kesimpulan) }}</textarea>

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
                           value="{{ old('jenis_agunan', $evaluasi->jenis_agunan) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="status_kepemilikan"
                           placeholder="Status Kepemilikan"
                           value="{{ old('status_kepemilikan', $evaluasi->status_kepemilikan) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="posisi_agunan"
                           placeholder="Posisi Agunan"
                           value="{{ old('posisi_agunan', $evaluasi->posisi_agunan) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="asal_agunan"
                           placeholder="Asal Agunan"
                           value="{{ old('asal_agunan', $evaluasi->asal_agunan) }}"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                    <input type="text"
                           name="prospek_penjualan"
                           placeholder="Prospek Penjualan"
                           value="{{ old('prospek_penjualan', $evaluasi->prospek_penjualan) }}"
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
                           value="{{ old('pajak', $evaluasi->pajak) }}"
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
                       value="{{ old('keterangan_pajak', $evaluasi->keterangan_pajak) }}"
                       placeholder="PBB Rumah, Pajak Kendaraan, Pajak Ruko, dll"
                       class="w-full rounded-2xl border border-gray-200 px-4 py-3">

            </div>

        </div>

    </div>

</div>

                    <input type="number"
                           name="nilai_taksiran"
                           placeholder="Nilai Taksiran"
                           value="{{ old('nilai_taksiran', $evaluasi->nilai_taksiran) }}"
                           step="0.01"
                           min="0"
                           inputmode="decimal"
                           class="rounded-2xl border border-gray-200 px-4 py-3">

                </div>

                <textarea name="kolateral_kesimpulan"
                          rows="4"
                          placeholder="Kesimpulan Kolateral"
                          class="w-full rounded-2xl border border-gray-200 px-4 py-3">{{ old('kolateral_kesimpulan', $evaluasi->kolateral_kesimpulan) }}</textarea>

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

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

@endsection