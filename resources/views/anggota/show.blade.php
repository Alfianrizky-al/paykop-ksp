@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div class="flex items-center gap-4">

            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow-lg text-white text-xl font-bold">
                {{ strtoupper(substr($anggota->nama ?? 'A', 0, 1)) }}
            </div>

            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                    Detail Anggota
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $anggota->no_anggota ?? '-' }} • Informasi lengkap anggota koperasi
                </p>
            </div>

        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('anggota.edit', $anggota->id) }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-yellow-100 hover:bg-yellow-200 text-yellow-700 font-semibold transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m-7 8l8-8 4 4-8 8H5v-4z" />
                </svg>
                Edit Data
            </a>

            <a href="{{ route('anggota.index') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-semibold transition">
                Kembali
            </a>
        </div>

    </div>

    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Pinjaman</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">
                        {{ $anggota->pinjaman ? $anggota->pinjaman->count() : 0 }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a5 5 0 00-10 0v2m-2 0h14l1 11H4L5 9z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Simpanan</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-1">
                        Rp {{ number_format($anggota->total_simpanan ?? 0, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0-6C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <h3 class="text-2xl font-bold text-indigo-600 mt-1">AKTIF</h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

    </div>

    <!-- BIODATA LENGKAP -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-white">
            <h2 class="font-bold text-lg text-gray-800">Biodata Lengkap Anggota</h2>
            <p class="text-sm text-gray-500 mt-1">Data identitas dan informasi anggota</p>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">No Anggota</div>
                <div class="font-bold text-gray-800 text-base">{{ $anggota->no_anggota ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Nama Lengkap</div>
                <div class="font-bold text-gray-800 text-base">{{ $anggota->nama ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">No KTP</div>
                <div class="font-semibold text-gray-800">{{ $anggota->no_ktp ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Nama Ibu Kandung</div>
                <div class="font-semibold text-gray-800">{{ $anggota->nama_ibu ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Tempat Lahir</div>
                <div class="font-semibold text-gray-800">{{ $anggota->tempat_lahir ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Tanggal Lahir</div>
                <div class="font-semibold text-gray-800">
                    {{ optional($anggota->tanggal_lahir)->format('d-m-Y') ?? '-' }}
                    @if($anggota->umur)
                        <span class="text-xs text-gray-500 ml-1">({{ $anggota->umur }} tahun)</span>
                    @endif
                </div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Pekerjaan</div>
                <div class="font-semibold text-gray-800">{{ $anggota->pekerjaan ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Bidang Usaha</div>
                <div class="font-semibold text-gray-800">{{ $anggota->bidang_usaha ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Resort</div>
                <div class="font-semibold text-gray-800">{{ $anggota->resort ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Kecamatan</div>
                <div class="font-semibold text-gray-800">{{ $anggota->kecamatan ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Kabupaten</div>
                <div class="font-semibold text-gray-800">{{ $anggota->kabupaten ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">No Rekening</div>
                <div class="font-bold text-emerald-700">{{ $anggota->no_rekening ?? '-' }}</div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Petugas / PIC</div>
                <div class="font-semibold text-gray-800">
                    {{ $anggota->pegawai->nama ?? '-' }}
                </div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4 md:col-span-2 xl:col-span-3">
                <div class="text-xs uppercase tracking-wide text-gray-500 mb-1">Alamat Lengkap</div>
                <div class="font-semibold text-gray-800 leading-relaxed">
                    {{ $anggota->alamat ?? '-' }}
                </div>
            </div>

        </div>

    </div>

    <!-- SIMPANAN AWAL -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-green-50 to-white">
            <h2 class="font-bold text-lg text-gray-800">Simpanan Awal</h2>
            <p class="text-sm text-gray-500 mt-1">Simpanan yang disetor saat pendaftaran</p>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-4 gap-4">

            <div class="bg-green-50 rounded-2xl p-5 border border-green-100">
                <div class="text-xs text-green-600 font-semibold">Simpanan Pokok</div>
                <div class="text-2xl font-bold text-green-700 mt-1">
                    Rp {{ number_format($anggota->simpanan_pokok ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-green-50 rounded-2xl p-5 border border-green-100">
                <div class="text-xs text-green-600 font-semibold">Simpanan Wajib</div>
                <div class="text-2xl font-bold text-green-700 mt-1">
                    Rp {{ number_format($anggota->simpanan_wajib ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-green-50 rounded-2xl p-5 border border-green-100">
                <div class="text-xs text-green-600 font-semibold">Simpanan Khusus</div>
                <div class="text-2xl font-bold text-green-700 mt-1">
                    Rp {{ number_format($anggota->simpanan_khusus ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-emerald-50 rounded-2xl p-5 border border-emerald-100">
                <div class="text-xs text-emerald-600 font-semibold">Total Simpanan Awal</div>
                <div class="text-2xl font-bold text-emerald-700 mt-1">
                    Rp {{ number_format($anggota->total_simpanan ?? 0, 0, ',', '.') }}
                </div>
            </div>

        </div>

    </div>

    <!-- DATA PINJAMAN -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-white flex justify-between items-center">
            <div>
                <h2 class="font-bold text-lg text-gray-800">Riwayat Pinjaman</h2>
                <p class="text-sm text-gray-500 mt-1">Daftar pinjaman anggota</p>
            </div>
            <div class="text-sm font-semibold text-blue-600">
                {{ $anggota->pinjaman ? $anggota->pinjaman->count() : 0 }} Data
            </div>
        </div>

        @if($anggota->pinjaman && $anggota->pinjaman->count())

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">

                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-5 py-4 text-left">Tanggal</th>
                            <th class="px-5 py-4 text-left">Jumlah</th>
                            <th class="px-5 py-4 text-left">Status</th>
                            <th class="px-5 py-4 text-left">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach($anggota->pinjaman as $p)
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="px-5 py-4 whitespace-nowrap font-medium text-gray-700">
                                {{ optional($p->tanggal)->format('d-m-Y') ?? '-' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap font-bold text-blue-700">
                                Rp {{ number_format($p->jumlah ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($p->status == 'lunas')
                                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                        ● LUNAS
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">
                                        ● BERJALAN
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('pinjaman.show', $p->id) }}" class="text-blue-600 hover:underline text-xs font-semibold">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else
            <div class="p-10 text-center text-gray-400 text-sm">
                Belum ada data pinjaman
            </div>
        @endif

    </div>

    <!-- DATA SIMPANAN -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-green-50 to-white flex justify-between items-center">
            <div>
                <h2 class="font-bold text-lg text-gray-800">Riwayat Simpanan</h2>
                <p class="text-sm text-gray-500 mt-1">Transaksi simpanan anggota</p>
            </div>
            <div class="text-sm font-semibold text-green-600">
                {{ $anggota->simpanan ? $anggota->simpanan->count() : 0 }} Data
            </div>
        </div>

        @if($anggota->simpanan && $anggota->simpanan->count())

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">

                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-5 py-4 text-left">Tanggal</th>
                            <th class="px-5 py-4 text-left">Jenis</th>
                            <th class="px-5 py-4 text-left">Nominal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach($anggota->simpanan as $s)
                        <tr class="hover:bg-green-50/40 transition">
                            <td class="px-5 py-4 whitespace-nowrap font-medium text-gray-700">
                                {{ optional($s->tanggal)->format('d-m-Y') ?? '-' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold">
                                    {{ strtoupper($s->jenis ?? '-') }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap font-bold text-green-600">
                                Rp {{ number_format($s->nominal ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else
            <div class="p-10 text-center text-gray-400 text-sm">
                Belum ada data simpanan
            </div>
        @endif

    </div>

    <!-- DOKUMEN -->
    @php
        // Safe handling: dokumen might be stored as JSON string or already array
        $dokumenFiles = $anggota->dokumen ?? null;

        if (is_string($dokumenFiles)) {
            $decoded = json_decode($dokumenFiles, true);
            $dokumenFiles = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($dokumenFiles)) {
            $dokumenFiles = [];
        }
    @endphp

    @if(count($dokumenFiles) > 0)
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b bg-gradient-to-r from-purple-50 to-white">
                <h2 class="font-bold text-lg text-gray-800">Dokumen Pendukung</h2>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($dokumenFiles as $file)
                        <a href="{{ asset('storage/'.$file) }}" target="_blank"
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl border border-gray-200 hover:bg-gray-50 text-sm font-medium text-gray-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l-4 4m0 0l-4-4m4 4V3m9 12v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6" />
                            </svg>
                            <span class="truncate">{{ basename($file) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

        </div>
    @endif

</div>

@endsection