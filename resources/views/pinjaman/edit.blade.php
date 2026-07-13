@extends('layouts.app')

@section('title', 'Edit Pinjaman')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

        <div>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold mb-4">

                <div class="w-2 h-2 rounded-full bg-yellow-600"></div>

                Loan Management

            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight">

                Edit Pinjaman

            </h1>

            <p class="text-gray-500 mt-3 text-sm md:text-base">

                Perbarui data pinjaman anggota koperasi.
                Perubahan akan disinkronkan dengan perhitungan angsuran.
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
          action="{{ route('pinjaman.update', $pinjaman->id) }}"
          class="space-y-7">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <!-- LEFT -->
            <div class="xl:col-span-2 space-y-6">

                <!-- RELASI -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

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
                                    Pilih anggota dan pegawai penanggung jawab
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- ANGGOTA -->
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-3">

                                Anggota

                            </label>

                            <select name="anggota_id"
                                    class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                    required>

                                <option value="">
                                    Pilih Anggota
                                </option>

                                @foreach($anggota as $a)

                                    <option value="{{ $a->id }}"
                                        {{ old('anggota_id', $pinjaman->anggota_id) == $a->id ? 'selected' : '' }}>

                                        {{ $a->nama }}

                                    </option>

                                @endforeach

                            </select>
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
                                        {{ old('pegawai_id', $pinjaman->pegawai_id) == $p->id ? 'selected' : '' }}>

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
                                    Informasi utama pinjaman &amp; jadwal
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
                                   value="{{ old('jumlah_pinjaman', $pinjaman->jumlah_pinjaman) }}"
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
                                        {{ old('program', $pinjaman->program) == 10 ? 'selected' : '' }}>

                                        Program 10 Bulan

                                    </option>

                                    <option value="20"
                                        {{ old('program', $pinjaman->program) == 20 ? 'selected' : '' }}>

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
                                       value="{{ old('jasa_persen', $pinjaman->jasa_persen) }}"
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
                                   value="{{ old('no_rekening', $pinjaman->no_rekening) }}"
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
                                   value="{{ old('tanggal_droping', optional($pinjaman->tanggal_droping)->format('Y-m-d') ?? optional($pinjaman->tanggal)->format('Y-m-d')) }}"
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
                                    Simpanan &amp; Potongan
                                </h2>

                                <p class="text-sm text-gray-500">
                                    Potongan simpanan dan provisi (administrasi)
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
                                   value="{{ old('provisi_persen', $pinjaman->provisi_persen) }}"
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
                                   value="{{ old('simpanan_pokok', $pinjaman->simpanan_pokok) }}"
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
                                   value="{{ old('simpanan_wajib', $pinjaman->simpanan_wajib) }}"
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
                                   value="{{ old('simpanan_khusus', $pinjaman->simpanan_khusus) }}"
                                   placeholder="0"
                                   class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3">
                        </div>

                    </div>

                </div>

                <!-- STATUS -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50">

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 rounded-2xl bg-slate-600 text-white flex items-center justify-center shadow-lg">

                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>

                            </div>

                            <div>

                                <h2 class="text-lg font-bold text-gray-900">
                                    Status Pinjaman
                                </h2>

                                <p class="text-sm text-gray-500">
                                    Ubah status jika diperlukan
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="p-6">

                        <select name="status"
                                class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:ring-2 focus:ring-slate-500 focus:border-slate-500">

                            @php
                                $currentStatus = old('status', $pinjaman->status ?? 'berjalan');
                            @endphp

                            <option value="berjalan" {{ $currentStatus == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                            <option value="lunas" {{ $currentStatus == 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="macet" {{ $currentStatus == 'macet' ? 'selected' : '' }}>Macet</option>
                            <option value="ditutup" {{ $currentStatus == 'ditutup' ? 'selected' : '' }}>Ditutup</option>

                        </select>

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

                                Loan Summary (Live)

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

                    <!-- INFO -->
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
                                    Catatan Edit
                                </h3>

                                <p class="text-sm text-yellow-600 mt-1">

                                    Perubahan pada <strong>jumlah, program, atau jasa</strong> akan memperbarui ringkasan pinjaman tetapi <strong>tidak</strong> otomatis mengubah jadwal angsuran yang sudah ada (untuk menjaga data pembayaran).
                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- ACTION -->
                    <div class="flex flex-col gap-3">

                        <button type="submit"
                                class="w-full rounded-2xl bg-gradient-to-r from-yellow-600 to-orange-600 px-5 py-4 text-white font-bold shadow-xl hover:scale-[1.02] transition-all duration-300">

                            Simpan Perubahan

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