@extends('layouts.app')

@section('title', 'Detail Evaluasi Kredit')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Detail Evaluasi Kredit
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Detail hasil analisa kelayakan kredit anggota koperasi
            </p>

        </div>

        <a href="{{ route('evaluasi-kredit.index') }}"
           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-gray-200 bg-white hover:bg-gray-100 text-sm font-semibold text-gray-700 shadow-sm transition">

            ← Kembali

        </a>

    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <!-- TOP HEADER -->
        <div class="bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 px-8 py-8 text-white">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                <div>

                    <h2 class="text-3xl font-bold">

                        {{ $evaluasi->anggota->nama ?? '-' }}

                    </h2>

                    <p class="text-blue-100 text-sm mt-2">

                        Evaluasi Kredit Anggota Koperasi

                    </p>

                </div>

                <div class="flex flex-wrap gap-4">

                    <div class="bg-white/10 border border-white/20 rounded-2xl px-5 py-4">

                        <div class="text-xs uppercase tracking-wide text-blue-100">
                            No Anggota
                        </div>

                        <div class="text-lg font-bold mt-1">

                            {{ $evaluasi->anggota->no_anggota ?? '-' }}

                        </div>

                    </div>

                    <div class="bg-white/10 border border-white/20 rounded-2xl px-5 py-4">

                        <div class="text-xs uppercase tracking-wide text-blue-100">
                            Tanggal Evaluasi
                        </div>

                        <div class="text-lg font-bold mt-1">

                            {{ $evaluasi->created_at?->format('d M Y') ?? '-' }}

                        </div>

                    </div>

                    <div class="bg-white/10 border border-white/20 rounded-2xl px-5 py-4">

                        <div class="text-xs uppercase tracking-wide text-blue-100">
                            Status
                        </div>

                        @php
                            $headerStatusColor = match($evaluasi->status) {
                                'DITERIMA' => 'bg-green-400 text-green-900',
                                'DIPERTIMBANGKAN' => 'bg-yellow-300 text-yellow-900',
                                'DITOLAK' => 'bg-red-400 text-red-900',
                                default => 'bg-gray-300 text-gray-800'
                            };
                        @endphp
                        <div class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-bold mt-1 {{ $headerStatusColor }}">
                            {{ $evaluasi->status ?? 'PROSES' }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- CONTENT -->
        <div class="p-6 lg:p-8 space-y-10">

            <!-- DATA ANGGOTA -->
            <div>

                <div class="flex items-center gap-3 mb-5">

                    <div class="w-2 h-7 rounded-full bg-blue-600"></div>

                    <h3 class="text-xl font-bold text-gray-800">
                        Data Anggota
                    </h3>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">

                        <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">
                            Nama
                        </div>

                        <div class="font-semibold text-gray-800">
                            {{ $evaluasi->anggota->nama ?? '-' }}
                        </div>

                    </div>

                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">

                        <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">
                            No Anggota
                        </div>

                        <div class="font-semibold text-gray-800">
                            {{ $evaluasi->anggota->no_anggota ?? '-' }}
                        </div>

                    </div>

                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">

                        <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">
                            Pekerjaan
                        </div>

                        <div class="font-semibold text-gray-800">
                            {{ $evaluasi->anggota->pekerjaan ?? '-' }}
                        </div>

                    </div>

                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">

                        <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">
                            No KTP
                        </div>

                        <div class="font-semibold text-gray-800">
                            {{ $evaluasi->anggota->no_ktp ?? '-' }}
                        </div>

                    </div>

                </div>

            </div>

            <!-- KARAKTER -->
            <div>

                <div class="flex items-center gap-3 mb-5">

                    <div class="w-2 h-7 rounded-full bg-green-600"></div>

                    <h3 class="text-xl font-bold text-gray-800">
                        Analisa Karakter
                    </h3>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    @php

                        $karakter = [

                            'Etos Kerja' => $evaluasi->etos_kerja,
                            'Umur' => $evaluasi->umur,
                            'Lingkungan' => $evaluasi->lingkungan,
                            'Keluarga' => $evaluasi->keluarga,
                            'Data Bank' => $evaluasi->data_bank,
                            'Keharmonisan' => $evaluasi->keharmonisan,
                            'Tanggung Jawab' => $evaluasi->tanggung_jawab,
                            'KTP/SIM' => $evaluasi->ktp_sim,
                            'Kebiasaan' => $evaluasi->kebiasaan,

                        ];

                    @endphp

                    @foreach($karakter as $label => $value)

                        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">

                            <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">
                                {{ $label }}
                            </div>

                            <div class="font-semibold text-gray-800">
                                {{ $value ?: '-' }}
                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-5 bg-green-50 border border-green-100 rounded-3xl p-6">

                    <div class="font-semibold text-green-800 mb-2">
                        Kesimpulan Karakter
                    </div>

                    <div class="text-sm text-gray-700 whitespace-pre-line">
                        {{ $evaluasi->karakter_kesimpulan ?: '-' }}
                    </div>

                </div>

            </div>

            <!-- KAPITAL -->
            <div>

                <div class="flex items-center gap-3 mb-5">

                    <div class="w-2 h-7 rounded-full bg-yellow-500"></div>

                    <h3 class="text-xl font-bold text-gray-800">
                        Analisa Kapital
                    </h3>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    @php

                        $kapital = [

                            'Usaha' => $evaluasi->usaha,
                            'Volume Usaha' => 'Rp ' . number_format($evaluasi->volume_usaha ?? 0,0,',','.'),
                            'Modal Dimiliki' => 'Rp ' . number_format($evaluasi->modal_dimiliki ?? 0,0,',','.'),
                            'Modal Sendiri' => 'Rp ' . number_format($evaluasi->modal_sendiri ?? 0,0,',','.'),
                            'Modal Pinjaman' => 'Rp ' . number_format($evaluasi->modal_pinjaman ?? 0,0,',','.'),
                            'Lama Usaha' => $evaluasi->lama_usaha,
                            'Sarana' => $evaluasi->sarana,

                        ];

                    @endphp

                    @foreach($kapital as $label => $value)

                        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">

                            <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">
                                {{ $label }}
                            </div>

                            <div class="font-semibold text-gray-800">
                                {{ $value ?: '-' }}
                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-5 bg-yellow-50 border border-yellow-100 rounded-3xl p-6">

                    <div class="font-semibold text-yellow-800 mb-2">
                        Kesimpulan Kapital
                    </div>

                    <div class="text-sm text-gray-700 whitespace-pre-line">
                        {{ $evaluasi->kapital_kesimpulan ?: '-' }}
                    </div>

                </div>

            </div>

            <!-- KAPASITAS -->
            <div>

                <div class="flex items-center gap-3 mb-5">

                    <div class="w-2 h-7 rounded-full bg-cyan-500"></div>

                    <h3 class="text-xl font-bold text-gray-800">
                        Analisa Kapasitas
                    </h3>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    @php

                        $kapasitas = [

                            'Kemampuan Usaha' => $evaluasi->kemampuan_usaha,
                            'Segmen Pasar' => $evaluasi->segmen_pasar,
                            'Prospek Usaha' => $evaluasi->prospek_usaha,
                            'Usaha Lain' => $evaluasi->usaha_lain,
                            'Harta' => 'Rp ' . number_format($evaluasi->harta ?? 0,0,',','.'),
                            'Laba Bulanan' => 'Rp ' . number_format($evaluasi->laba_bulanan ?? 0,0,',','.'),

                        ];

                    @endphp

                    @foreach($kapasitas as $label => $value)

                        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">

                            <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">
                                {{ $label }}
                            </div>

                            <div class="font-semibold text-gray-800">
                                {{ $value ?: '-' }}
                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-5 bg-cyan-50 border border-cyan-100 rounded-3xl p-6">

                    <div class="font-semibold text-cyan-800 mb-2">
                        Kesimpulan Kapasitas
                    </div>

                    <div class="text-sm text-gray-700 whitespace-pre-line">
                        {{ $evaluasi->kapasitas_kesimpulan ?: '-' }}
                    </div>

                </div>

            </div>

            <!-- KONDISI -->
            <div>

                <div class="flex items-center gap-3 mb-5">

                    <div class="w-2 h-7 rounded-full bg-purple-600"></div>

                    <h3 class="text-xl font-bold text-gray-800">
                        Analisa Kondisi
                    </h3>

                </div>

                <div class="space-y-5">

                    <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100">

                        <div class="font-semibold text-gray-800 mb-2">
                            Kondisi Usaha
                        </div>

                        <div class="text-sm text-gray-700 whitespace-pre-line">
                            {{ $evaluasi->kondisi_usaha ?: '-' }}
                        </div>

                    </div>

                    <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100">

                        <div class="font-semibold text-gray-800 mb-2">
                            Kondisi Persaingan
                        </div>

                        <div class="text-sm text-gray-700 whitespace-pre-line">
                            {{ $evaluasi->kondisi_persaingan ?: '-' }}
                        </div>

                    </div>

                    <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100">

                        <div class="font-semibold text-gray-800 mb-2">
                            Kondisi Pemasaran
                        </div>

                        <div class="text-sm text-gray-700 whitespace-pre-line">
                            {{ $evaluasi->kondisi_pemasaran ?: '-' }}
                        </div>

                    </div>

                    <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100">

                        <div class="font-semibold text-gray-800 mb-2">
                            Kondisi Produksi
                        </div>

                        <div class="text-sm text-gray-700 whitespace-pre-line">
                            {{ $evaluasi->kondisi_produksi ?: '-' }}
                        </div>

                    </div>

                    <div class="bg-purple-50 rounded-3xl p-6 border border-purple-100">

                        <div class="font-semibold text-purple-800 mb-2">
                            Kesimpulan Kondisi
                        </div>

                        <div class="text-sm text-gray-700 whitespace-pre-line">
                            {{ $evaluasi->kondisi_kesimpulan ?: '-' }}
                        </div>

                    </div>

                </div>

            </div>

            <!-- KOLATERAL -->
            <div>

                <div class="flex items-center gap-3 mb-5">

                    <div class="w-2 h-7 rounded-full bg-red-600"></div>

                    <h3 class="text-xl font-bold text-gray-800">
                        Analisa Kolateral
                    </h3>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    @php

                        $kolateral = [

                            'Jenis Agunan' => $evaluasi->jenis_agunan,
                            'Status Kepemilikan' => $evaluasi->status_kepemilikan,
                            'Posisi Agunan' => $evaluasi->posisi_agunan,
                            'Asal Agunan' => $evaluasi->asal_agunan,
                            'Prospek Penjualan' => $evaluasi->prospek_penjualan,
                            'Pajak' => 'Rp ' . number_format($evaluasi->pajak ?? 0,0,',','.'),
                            'Nilai Taksiran' => 'Rp ' . number_format($evaluasi->nilai_taksiran ?? 0,0,',','.'),

                        ];

                    @endphp

                    @foreach($kolateral as $label => $value)

                        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">

                            <div class="text-xs uppercase tracking-wide text-gray-500 mb-2">
                                {{ $label }}
                            </div>

                            <div class="font-semibold text-gray-800">
                                {{ $value ?: '-' }}
                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-5 bg-red-50 border border-red-100 rounded-3xl p-6">

                    <div class="font-semibold text-red-800 mb-2">
                        Kesimpulan Kolateral
                    </div>

                    <div class="text-sm text-gray-700 whitespace-pre-line">
                        {{ $evaluasi->kolateral_kesimpulan ?: '-' }}
                    </div>

                </div>

            </div>
@endsection