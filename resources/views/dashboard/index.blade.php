@extends('layouts.app')

@section('title', 'Dashboard Sistem')

@section('content')

<div class="max-w-7xl mx-auto space-y-5">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                Dashboard Sistem
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Ringkasan seluruh aktivitas koperasi simpan pinjam
            </p>
        </div>

        <div class="inline-flex items-center px-4 py-2 rounded-2xl bg-white border border-gray-200 shadow-sm text-xs sm:text-sm text-gray-600 w-fit">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>

    </div>

    {{-- FILTER BULAN / TAHUN --}}
    <form method="GET"
        class="bg-white rounded-3xl border border-gray-200 shadow-sm p-4 sm:p-5">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Bulan
                </label>
                <select
                    name="bulan"
                    class="w-full rounded-2xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ ($filter['bulan'] ?? now()->month) == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Tahun
                </label>
                <input
                    type="number"
                    name="tahun"
                    value="{{ $filter['tahun'] ?? now()->year }}"
                    class="w-full rounded-2xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div class="flex items-end">
                <button
                    type="submit"
                    class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition-all"
                >
                    Filter Dashboard
                </button>
            </div>

        </div>

    </form>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-white rounded-3xl border border-gray-200 p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm text-gray-500">Anggota</p>
                    <h2 class="text-2xl sm:text-3xl font-bold text-green-600 mt-1">
                        {{ $summary['totalAnggota'] ?? 0 }}
                    </h2>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center text-green-600">
                    👥
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-200 p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm text-gray-500">Pegawai</p>
                    <h2 class="text-2xl sm:text-3xl font-bold text-blue-600 mt-1">
                        {{ $summary['totalPegawai'] ?? 0 }}
                    </h2>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-600">
                    🧑‍💼
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-200 p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm text-gray-500">Pinjaman Aktif</p>
                    <h2 class="text-2xl sm:text-3xl font-bold text-indigo-600 mt-1">
                        {{ $pinjamanAktifFix ?? 0 }}
                    </h2>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600">
                    💳
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-200 p-4 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-xs sm:text-sm text-gray-500">Angsuran Masuk</p>
                    <h2 class="text-sm sm:text-xl font-bold text-emerald-600 mt-1 break-words">
                        Rp {{ number_format($summary['angsuranMasuk'] ?? 0, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                    💰
                </div>
            </div>
        </div>

    </div>

    {{-- CARI ANGGOTA --}}
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
            <h2 class="font-bold text-gray-800">Cari Anggota</h2>
            <p class="text-sm text-gray-500 mt-1">
                Cari berdasarkan nama anggota, atau pilih Kabupaten / Kecamatan dari dropdown
            </p>
        </div>

        <div class="p-5">

            <form method="GET">
                <input type="hidden" name="bulan" value="{{ $filter['bulan'] ?? now()->month }}">
                <input type="hidden" name="tahun" value="{{ $filter['tahun'] ?? now()->year }}">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">

                    <div class="lg:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Nama Anggota
                        </label>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Ketik nama anggota..."
                            class="w-full rounded-2xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Kabupaten
                        </label>
                        <select
                            name="kabupaten"
                            id="filter-kabupaten"
                            class="w-full rounded-2xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                        >
                            <option value="">Semua Kabupaten</option>
                            @foreach($kabupatenOptions as $kab)
                                <option value="{{ $kab }}" {{ request('kabupaten') == $kab ? 'selected' : '' }}>
                                    {{ $kab }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                            Kecamatan
                        </label>
                        @php
                            $selectedKabForKec = request('kabupaten');
                            $kecOptionsToShow = ($selectedKabForKec && isset($kecamatanByKab[$selectedKabForKec]))
                                ? $kecamatanByKab[$selectedKabForKec]
                                : $allKecamatanOptions;
                        @endphp
                        <select
                            name="kecamatan"
                            id="filter-kecamatan"
                            class="w-full rounded-2xl border border-gray-300 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                        >
                            <option value="">Semua Kecamatan</option>
                            @foreach($kecOptionsToShow as $kec)
                                <option value="{{ $kec }}" {{ request('kecamatan') == $kec ? 'selected' : '' }}>
                                    {{ $kec }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="flex flex-wrap items-center gap-3 mt-4">
                    <button
                        type="submit"
                        class="px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition-colors"
                    >
                        Cari / Filter
                    </button>

                    <a
                        href="{{ route('dashboard') }}?bulan={{ $filter['bulan'] ?? now()->month }}&tahun={{ $filter['tahun'] ?? now()->year }}"
                        class="px-5 py-3 rounded-2xl border border-gray-300 hover:bg-gray-50 text-sm font-medium text-gray-700"
                    >
                        Reset Filter
                    </a>
                </div>

            </form>

            @if(request('search') || request('kabupaten') || request('kecamatan'))

                <div class="mt-6">

                    @forelse($anggotaSearch as $anggota)

                        <div class="border border-gray-200 rounded-3xl p-5 mb-4">

                            <div class="grid md:grid-cols-2 gap-4">

                                <div>
                                    <div class="text-xs text-gray-500">Nama</div>
                                    <div class="font-bold text-lg text-gray-800">{{ $anggota['nama'] }}</div>
                                </div>

                                <div>
                                    <div class="text-xs text-gray-500">Alamat</div>
                                    <div class="font-semibold text-gray-700">{{ $anggota['alamat'] ?: '-' }}</div>
                                </div>

                                <div>
                                    <div class="text-xs text-gray-500">Kabupaten / Kecamatan</div>
                                    <div class="font-semibold text-gray-700">
                                        @if($anggota['kabupaten'] || $anggota['kecamatan'])
                                            {{ $anggota['kabupaten'] ?? '-' }}
                                            @if($anggota['kecamatan'])
                                                <span class="text-gray-400">/</span> {{ $anggota['kecamatan'] }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs text-gray-500">Pinjaman</div>
                                    <div class="font-bold text-blue-600">
                                        Rp {{ number_format($anggota['pinjaman'], 0, ',', '.') }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs text-gray-500">Sisa Angsuran</div>
                                    <div class="font-bold text-red-600">
                                        Rp {{ number_format($anggota['sisa_angsuran'], 0, ',', '.') }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs text-gray-500">Status</div>
                                    <div>
                                        @if($anggota['status'] == 'Lunas')
                                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                                LUNAS
                                            </span>
                                        @elseif($anggota['status'] == 'Berjalan')
                                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                                                BERJALAN
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold">
                                                TIDAK ADA PINJAMAN
                                            </span>
                                        @endif
                                    </div>
                                </div>

                            </div>

                            <div class="flex flex-wrap gap-2 mt-5">
                                <a
                                    href="{{ route('anggota.show', $anggota['id']) }}"
                                    class="px-4 py-2 rounded-xl bg-blue-100 text-blue-700 font-semibold text-sm"
                                >
                                    Detail
                                </a>
                                <a
                                    href="{{ route('angsuran.index') }}"
                                    class="px-4 py-2 rounded-xl bg-green-100 text-green-700 font-semibold text-sm"
                                >
                                    Bayar Angsuran
                                </a>
                            </div>

                        </div>

                    @empty
                        <div class="text-center py-8 text-gray-500">
                            Anggota tidak ditemukan
                        </div>
                    @endforelse

                </div>

            @endif

        </div>

    </div>

    {{-- FITUR SISTEM --}}
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-5 sm:p-6">

        <div class="mb-5">
            <h2 class="text-lg sm:text-xl font-bold text-gray-800">Fitur Sistem</h2>
            <p class="text-sm text-gray-500 mt-1">
                Akses cepat seluruh menu aplikasi koperasi
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">

            <a href="{{ route('anggota.index') }}"
                class="group rounded-3xl border border-gray-200 bg-gradient-to-br from-green-50 to-green-100 hover:shadow-lg hover:-translate-y-1 transition-all p-4">
                <div class="text-3xl">👥</div>
                <div class="mt-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Anggota</h3>
                    <p class="text-xs text-gray-500 mt-1">Kelola data anggota koperasi</p>
                </div>
            </a>

            <a href="{{ route('pegawai.index') }}"
                class="group rounded-3xl border border-gray-200 bg-gradient-to-br from-blue-50 to-blue-100 hover:shadow-lg hover:-translate-y-1 transition-all p-4">
                <div class="text-3xl">🧑‍💼</div>
                <div class="mt-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Pegawai</h3>
                    <p class="text-xs text-gray-500 mt-1">Data pegawai koperasi</p>
                </div>
            </a>

            <a href="{{ route('pengajuan-kredit.index') }}"
                class="group rounded-3xl border border-gray-200 bg-gradient-to-br from-yellow-50 to-amber-100 hover:shadow-lg hover:-translate-y-1 transition-all p-4">
                <div class="text-3xl">📝</div>
                <div class="mt-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Pengajuan</h3>
                    <p class="text-xs text-gray-500 mt-1">Pengajuan kredit anggota</p>
                </div>
            </a>

            <a href="{{ route('evaluasi-kredit.index') }}"
                class="group rounded-3xl border border-gray-200 bg-gradient-to-br from-cyan-50 to-sky-100 hover:shadow-lg hover:-translate-y-1 transition-all p-4">
                <div class="text-3xl">📊</div>
                <div class="mt-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Evaluasi</h3>
                    <p class="text-xs text-gray-500 mt-1">Analisa kredit anggota</p>
                </div>
            </a>

            <a href="{{ route('keputusan-kredit.index') }}"
                class="group rounded-3xl border border-gray-200 bg-gradient-to-br from-purple-50 to-fuchsia-100 hover:shadow-lg hover:-translate-y-1 transition-all p-4">
                <div class="text-3xl">✅</div>
                <div class="mt-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Keputusan</h3>
                    <p class="text-xs text-gray-500 mt-1">Persetujuan kredit</p>
                </div>
            </a>

            <a href="{{ route('pinjaman.index') }}"
                class="group rounded-3xl border border-gray-200 bg-gradient-to-br from-indigo-50 to-indigo-100 hover:shadow-lg hover:-translate-y-1 transition-all p-4">
                <div class="text-3xl">💳</div>
                <div class="mt-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Pinjaman</h3>
                    <p class="text-xs text-gray-500 mt-1">Kelola pinjaman anggota</p>
                </div>
            </a>

            <a href="{{ route('angsuran.index') }}"
                class="group rounded-3xl border border-gray-200 bg-gradient-to-br from-emerald-50 to-emerald-100 hover:shadow-lg hover:-translate-y-1 transition-all p-4">
                <div class="text-3xl">💵</div>
                <div class="mt-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Angsuran</h3>
                    <p class="text-xs text-gray-500 mt-1">Data pembayaran anggota</p>
                </div>
            </a>

            <a href="{{ route('gaji.index') }}"
                class="group rounded-3xl border border-gray-200 bg-gradient-to-br from-rose-50 to-pink-100 hover:shadow-lg hover:-translate-y-1 transition-all p-4">
                <div class="text-3xl">💼</div>
                <div class="mt-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Gaji</h3>
                    <p class="text-xs text-gray-500 mt-1">Penggajian pegawai</p>
                </div>
            </a>

        </div>

    </div>

    {{-- RINGKASAN PINJAMAN & ANGSURAN --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-blue-50">
                <h2 class="font-bold text-gray-800">Ringkasan Pinjaman</h2>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="rounded-2xl bg-indigo-50 p-4 text-center">
                        <div class="text-xs text-gray-500">Total Pinjaman</div>
                        <div class="mt-2 text-2xl font-bold text-indigo-600">
                            {{ $totalPinjaman ?? 0 }}
                        </div>
                    </div>
                    <div class="rounded-2xl bg-green-50 p-4 text-center">
                        <div class="text-xs text-gray-500">Pinjaman Lunas</div>
                        <div class="mt-2 text-2xl font-bold text-green-600">
                            {{ $pinjamanLunasFix ?? 0 }}
                        </div>
                    </div>
                    <div class="rounded-2xl bg-yellow-50 p-4 text-center">
                        <div class="text-xs text-gray-500">Pinjaman Aktif</div>
                        <div class="mt-2 text-2xl font-bold text-yellow-600">
                            {{ $pinjamanAktifFix ?? 0 }}
                        </div>
                    </div>
                </div>
                <div class="mt-5 rounded-2xl bg-red-50 border border-red-100 p-4">
                    <div class="text-sm text-gray-500">Total Sisa Pinjaman</div>
                    <div class="mt-2 text-2xl font-bold text-red-600">
                        Rp {{ number_format($sisaPinjaman ?? 0, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-teal-50">
                <h2 class="font-bold text-gray-800">Ringkasan Angsuran</h2>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="rounded-2xl bg-green-50 p-4 text-center">
                        <div class="text-xs text-gray-500">Sudah Bayar</div>
                        <div class="mt-2 text-2xl font-bold text-green-600">
                            {{ $angsuranLunas ?? 0 }}
                        </div>
                    </div>
                    <div class="rounded-2xl bg-yellow-50 p-4 text-center">
                        <div class="text-xs text-gray-500">Belum Bayar</div>
                        <div class="mt-2 text-2xl font-bold text-yellow-600">
                            {{ $angsuranBelum ?? 0 }}
                        </div>
                    </div>
                    <div class="rounded-2xl bg-red-50 p-4 text-center">
                        <div class="text-xs text-gray-500">Total Denda</div>
                        <div class="mt-2 text-lg font-bold text-red-600">
                            Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
                <div class="mt-5 rounded-2xl bg-emerald-50 border border-emerald-100 p-4">
                    <div class="text-sm text-gray-500">Angsuran Masuk Bulan Ini</div>
                    <div class="mt-2 text-2xl font-bold text-emerald-600">
                        Rp {{ number_format($summary['angsuranMasuk'] ?? 0, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- GRAFIK & KINERJA PEGAWAI --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-cyan-50">
                <h2 class="font-bold text-gray-800">Grafik Pembayaran {{ $filter['tahun'] ?? now()->year }}</h2>
                <p class="text-sm text-gray-500 mt-1">Total angsuran masuk per bulan</p>
            </div>
            <div class="p-5">
                @php
                    $grafikData = collect($grafik ?? []);
                    $maxGrafik = max($grafikData->max('total') ?? 0, 1);
                @endphp

                @if($grafikData->isEmpty())
                    <div class="text-center py-10 text-gray-500 text-sm">
                        Belum ada data pembayaran pada tahun ini
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($grafikData as $item)
                            @php
                                $bulanLabel = \Carbon\Carbon::create()
                                    ->month($item['bulan'])
                                    ->translatedFormat('F');
                                $persen = round(($item['total'] / $maxGrafik) * 100, 1);
                            @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs text-gray-600 mb-1">
                                    <span class="font-semibold">{{ $bulanLabel }}</span>
                                    <span>Rp {{ number_format($item['total'], 0, ',', '.') }}</span>
                                </div>
                                <div class="h-3 rounded-full bg-gray-100 overflow-hidden">
                                    <div
                                        class="h-full rounded-full bg-gradient-to-r from-blue-500 to-indigo-500"
                                        style="width: {{ $persen }}%"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-amber-50 to-orange-50">
                <h2 class="font-bold text-gray-800">Kinerja Pegawai</h2>
                <p class="text-sm text-gray-500 mt-1">Jumlah pinjaman yang ditangani per pegawai</p>
            </div>
            <div class="p-5">
                @php $pegawaiData = collect($pegawai ?? []); @endphp

                @if($pegawaiData->isEmpty())
                    <div class="text-center py-10 text-gray-500 text-sm">
                        Belum ada data kinerja pegawai
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($pegawaiData as $item)
                            <div class="flex items-center justify-between rounded-2xl border border-gray-100 px-4 py-3">
                                <div class="font-semibold text-gray-800 text-sm">
                                    {{ $item['nama'] }}
                                </div>
                                <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                    {{ $item['total'] }} pinjaman
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>

</div>

<script>
(function() {
    const kabSelect = document.getElementById('filter-kabupaten');
    const kecSelect = document.getElementById('filter-kecamatan');

    if (!kabSelect || !kecSelect) return;

    const kecByKab = @json($kecamatanByKab ?? []);

    function populateKecamatan(selectedKab, keepValue = null) {
        const currentValue = keepValue !== null ? keepValue : kecSelect.value;

        kecSelect.innerHTML = '<option value="">Semua Kecamatan</option>';

        let options = [];

        if (selectedKab && kecByKab[selectedKab]) {
            options = kecByKab[selectedKab];
        } else {
            const all = new Set();
            Object.values(kecByKab).forEach(arr => arr.forEach(k => all.add(k)));
            options = Array.from(all).sort();
        }

        options.forEach(kec => {
            const opt = document.createElement('option');
            opt.value = kec;
            opt.textContent = kec;
            if (kec === currentValue) opt.selected = true;
            kecSelect.appendChild(opt);
        });
    }

    kabSelect.addEventListener('change', function() {
        populateKecamatan(this.value);
    });

    const initialKab = kabSelect.value;
    const initialKec = @json(request('kecamatan'));
    if (initialKab) {
        populateKecamatan(initialKab, initialKec);
    }
})();
</script>

@endsection