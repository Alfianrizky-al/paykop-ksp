@extends('layouts.app')

@section('title', 'Input Gaji')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
     x-data="gajiForm()"
     x-init="initForm()">

    <!-- HEADER -->
    <div class="mb-8">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

            <div>

                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold mb-4">

                    <div class="w-2 h-2 rounded-full bg-blue-600"></div>

                    Payroll Management

                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight">

                    Input Gaji Pegawai

                </h1>

                <p class="text-gray-500 mt-3 text-sm md:text-base leading-relaxed">

                    Kelola penggajian pegawai koperasi dengan sistem modern,
                    otomatis, dan real-time seperti aplikasi fintech profesional.

                </p>

            </div>

            <a href="{{ route('gaji.index') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white border border-gray-200 rounded-2xl hover:bg-gray-50 text-gray-700 font-semibold shadow-sm transition-all duration-300">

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

    </div>

    {{-- ERROR GLOBAL --}}
    @if ($errors->any())

        <div class="mb-6 bg-red-50 border border-red-200 rounded-3xl p-5">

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

                        <span class="mt-1">•</span>

                        <span>{{ $error }}</span>

                    </li>

                @endforeach

            </ul>

        </div>

    @endif

    <form method="POST"
          action="{{ route('gaji.store') }}"
          @submit.prevent="submitForm($event)"
          class="space-y-7">

        @csrf

        <!-- SINKRON -->
        <input type="hidden"
               name="tunjangan_kinerja"
               :value="hasil.tunjangan">

        <input type="hidden"
               name="tabita"
               :value="hasil.tabita">

        <input type="hidden"
               name="gaji_bersih"
               :value="hasil.gajiBersih">

        <!-- GRID -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <!-- LEFT -->
            <div class="xl:col-span-2 space-y-6">

                <!-- DATA PEGAWAI -->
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
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>

                            </div>

                            <div>

                                <h2 class="text-lg font-bold text-gray-900">
                                    Data Pegawai
                                </h2>

                                <p class="text-sm text-gray-500">
                                    Informasi dasar penggajian pegawai
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="p-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-3">

                                    Pilih Pegawai

                                </label>

                                <select name="pegawai_id"
                                        x-model="form.pegawai_id"
                                        @change="hitungGaji()"
                                        required
                                        class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-blue-500">

                                    <option value="">
                                        -- Pilih Pegawai --
                                    </option>

                                    @foreach($pegawai as $p)

                                        <option value="{{ $p->id }}">
                                            {{ $p->nama }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-3">

                                    Periode Bulan

                                </label>

                                <input type="month"
                                       name="periode_bulan"
                                       x-model="form.periode_bulan"
                                       required
                                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-blue-500">

                            </div>

                        </div>

                    </div>

                </div>

                <!-- GAJI POKOK -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-green-50">

                        <h2 class="text-lg font-bold text-gray-900">
                            Gaji Pokok
                        </h2>

                    </div>

                    <div class="p-6">

                        <input type="number"
                               name="gaji_pokok"
                               x-model.number="form.gaji_pokok"
                               @input="hitungGaji()"
                               placeholder="Masukkan nominal gaji pokok"
                               required
                               class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 text-lg font-semibold focus:ring-2 focus:ring-green-500">

                    </div>

                </div>

                <!-- TUNJANGAN -->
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
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>

            </div>

            <div>

                <h2 class="text-lg font-bold text-gray-900">
                    Tunjangan Kinerja
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Perhitungan otomatis berdasarkan jumlah anggota
                </p>

            </div>

        </div>

    </div>

    <div class="p-6 space-y-6">

        <!-- INPUT -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- NOMINAL -->
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-3">

                    Nominal per Anggota

                </label>

                <input type="number"
                       name="rate_tunjangan"
                       x-model.number="form.rate_tunjangan"
                       @input="hitungGaji()"
                       placeholder="Rp 0"
                       step="0.01"
                       min="0"
                       inputmode="decimal"
                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 text-lg font-semibold focus:ring-2 focus:ring-purple-500 focus:border-transparent">

            </div>

            <!-- JUMLAH -->
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-3">

                    Jumlah Anggota

                </label>

                <input type="number"
                       name="jumlah_anggota"
                       x-model.number="form.jumlah_anggota"
                       @input="hitungGaji()"
                       placeholder="0"
                       min="0"
                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 text-lg font-semibold focus:ring-2 focus:ring-purple-500 focus:border-transparent">

            </div>

        </div>

        <!-- HASIL KALKULASI -->
        <div class="bg-gradient-to-r from-purple-600 via-violet-600 to-indigo-700 rounded-3xl overflow-hidden shadow-xl">

            <div class="p-6 md:p-7">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                    <!-- LEFT -->
                    <div>

                        <p class="text-purple-100 text-sm font-medium">

                            Total Tunjangan Kinerja

                        </p>

                        <h3 class="text-3xl md:text-4xl font-black text-white mt-3"
                            x-text="formatRupiah(hasil.tunjangan)">
                        </h3>

                        <p class="text-purple-100 text-sm mt-3">

                            Kalkulasi otomatis realtime berdasarkan performa anggota.

                        </p>

                    </div>

                    <!-- ICON -->
                    <div class="flex justify-center md:justify-end">

                        <div class="w-20 h-20 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center">

                            <svg class="w-10 h-10 text-white"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>

                        </div>

                    </div>

                </div>

                <!-- DETAIL -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-7">

                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl p-4">

                        <div class="text-purple-100 text-sm">
                            Nominal per Anggota
                        </div>

                        <div class="text-white font-bold text-lg mt-2"
                             x-text="formatRupiah(form.rate_tunjangan)">
                        </div>

                    </div>

                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl p-4">

                        <div class="text-purple-100 text-sm">
                            Jumlah Anggota
                        </div>

                        <div class="text-white font-bold text-lg mt-2"
                             x-text="form.jumlah_anggota || 0">
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

                <!-- POTONGAN -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-orange-50 to-red-50">

                        <h2 class="text-lg font-bold text-gray-900">
                            Potongan Gaji
                        </h2>

                    </div>

                    <div class="p-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- TABITA -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-3">

                                    Tabita (%)

                                </label>

                                <input type="number"
                                       name="tabita_persen"
                                       x-model.number="form.tabita_persen"
                                       @input="hitungGaji()"
                                       placeholder="0"
                                       step="0.01"
                                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-orange-500">

                            </div>

                            <!-- PIUTANG -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-3">

                                    Piutang Khusus

                                </label>

                                <input type="number"
                                       name="piutang"
                                       x-model.number="form.piutang"
                                       @input="hitungGaji()"
                                       placeholder="Rp 0"
                                       step="0.01"
                                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-orange-500">

                            </div>

                            <!-- MAKAN -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-3">

                                    Potongan Makan

                                </label>

                                <input type="number"
                                       name="makan"
                                       x-model.number="form.makan"
                                       @input="hitungGaji()"
                                       placeholder="Rp 0"
                                       step="0.01"
                                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-orange-500">

                            </div>

                            <!-- LAIN -->
                            <div>

                                <label class="block text-sm font-semibold text-gray-700 mb-3">

                                    Potongan Lain-lain

                                </label>

                                <input type="number"
                                       name="lain_lain"
                                       x-model.number="form.lain_lain"
                                       @input="hitungGaji()"
                                       placeholder="Rp 0"
                                       step="0.01"
                                       class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-orange-500">

                            </div>

                        </div>

                    </div>

                </div>

                <!-- RINCIAN -->
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-gray-50">

                        <h2 class="text-lg font-bold text-gray-900">
                            Rincian Perhitungan Gaji
                        </h2>

                    </div>

                    <div class="p-6 space-y-4">

                        <div class="flex justify-between items-center py-3 border-b">

                            <span>Gaji Pokok</span>

                            <span class="font-bold"
                                  x-text="formatRupiah(hasil.pokok)">
                            </span>

                        </div>

                        <div class="flex justify-between items-center py-3 border-b">

                            <span>Tunjangan Kinerja</span>

                            <span class="font-bold text-purple-700"
                                  x-text="formatRupiah(hasil.tunjangan)">
                            </span>

                        </div>

                        <div class="flex justify-between items-center py-3 border-b">

                            <span>Potongan Tabita</span>

                            <span class="font-bold text-orange-600"
                                  x-text="formatRupiah(hasil.tabita)">
                            </span>

                        </div>

                        <div class="flex justify-between items-center py-3 border-b">

                            <span>Piutang Khusus</span>

                            <span class="font-bold text-red-600"
                                  x-text="formatRupiah(form.piutang)">
                            </span>

                        </div>

                        <div class="flex justify-between items-center py-3 border-b">

                            <span>Potongan Makan</span>

                            <span class="font-bold text-red-600"
                                  x-text="formatRupiah(form.makan)">
                            </span>

                        </div>

                        <div class="flex justify-between items-center py-3 border-b">

                            <span>Potongan Lain-lain</span>

                            <span class="font-bold text-red-600"
                                  x-text="formatRupiah(form.lain_lain)">
                            </span>

                        </div>

                        <div class="flex justify-between items-center py-4 rounded-2xl bg-red-50 px-5">

                            <span class="font-bold text-red-700">
                                Total Potongan
                            </span>

                            <span class="text-2xl font-black text-red-600"
                                  x-text="formatRupiah(hasil.totalPotongan)">
                            </span>

                        </div>

                        <div class="flex justify-between items-center py-5 rounded-2xl bg-gradient-to-r from-emerald-500 to-green-600 px-5 shadow-lg">

                            <div>

                                <div class="text-emerald-100 text-sm">
                                    Gaji Bersih Diterima
                                </div>

                            </div>

                            <div class="text-3xl font-black text-white"
                                 x-text="formatRupiah(hasil.gajiBersih)">
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div>

                <div class="sticky top-6">

                    <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-[2rem] overflow-hidden shadow-2xl">

                        <div class="p-6">

                            <p class="text-slate-400 text-sm">
                                Payroll Summary
                            </p>

                            <h3 class="text-white text-xl font-bold mt-2">
                                Total Gaji Bersih
                            </h3>

                            <div class="mt-6 text-4xl font-bold text-emerald-400"
                                 x-text="formatRupiah(hasil.gajiBersih)">
                            </div>

                            <div class="mt-8 space-y-4">

                                <div class="flex justify-between text-slate-300">

                                    <span>Gaji Pokok</span>

                                    <span x-text="formatRupiah(hasil.pokok)"></span>

                                </div>

                                <div class="flex justify-between text-slate-300">

                                    <span>Tunjangan</span>

                                    <span class="text-green-400"
                                          x-text="formatRupiah(hasil.tunjangan)">
                                    </span>

                                </div>

                                <div class="flex justify-between text-slate-300">

                                    <span>Potongan</span>

                                    <span class="text-red-400"
                                          x-text="formatRupiah(hasil.totalPotongan)">
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="mt-6 flex flex-col gap-3">

                        <button type="submit"
                                class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 px-5 py-4 text-white font-bold shadow-xl hover:scale-[1.02] transition-all duration-300">

                            Simpan Data Gaji

                        </button>

                        <a href="{{ route('gaji.index') }}"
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

    Alpine.data('gajiForm', () => ({

        form: {
            pegawai_id: '',
            periode_bulan: '',
            gaji_pokok: 0,
            rate_tunjangan: 0,
            jumlah_anggota: 0,
            tabita_persen: 0,
            piutang: 0,
            makan: 0,
            lain_lain: 0,
        },

        hasil: {
            pokok: 0,
            tabita: 0,
            tunjangan: 0,
            totalPotongan: 0,
            gajiBersih: 0,
        },

        initForm() {
            this.hitungGaji();
        },

        formatRupiah(angka) {

            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0,
            }).format(angka || 0);
        },

        hitungGaji() {

            const pokok = parseFloat(this.form.gaji_pokok || 0);

            const tabitaPersen = parseFloat(this.form.tabita_persen || 0);

            const rate = parseFloat(this.form.rate_tunjangan || 0);

            const jumlah = parseFloat(this.form.jumlah_anggota || 0);

            const piutang = parseFloat(this.form.piutang || 0);

            const makan = parseFloat(this.form.makan || 0);

            const lain = parseFloat(this.form.lain_lain || 0);

            const tabita = pokok * (tabitaPersen / 100);

            const tunjangan = rate * jumlah;

            const totalPotongan =
                tabita +
                piutang +
                makan +
                lain;

            let gajiBersih =
                pokok +
                tunjangan -
                totalPotongan;

            if (gajiBersih < 0) {
                gajiBersih = 0;
            }

            this.hasil = {
                pokok: pokok,
                tabita: tabita,
                tunjangan: tunjangan,
                totalPotongan: totalPotongan,
                gajiBersih: gajiBersih,
            };
        },

        submitForm(event) {

            if (
                !this.form.pegawai_id ||
                !this.form.periode_bulan ||
                !this.form.gaji_pokok
            ) {

                alert('Harap isi semua field yang wajib!');

                return;
            }

            event.target.submit();
        },

    }));

});
</script>

@endsection