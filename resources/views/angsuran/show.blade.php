@extends('layouts.app')

@section('content')

@php

    $telatHari = (int) ($angsuran->hari_telat ?? 0);

    if (
        $telatHari <= 0
        && $angsuran->status == 'belum'
        && $angsuran->tanggal_jatuh_tempo
        && now()->gt($angsuran->tanggal_jatuh_tempo)
    ) {
        $telatHari = $angsuran->tanggal_jatuh_tempo->diffInDays(now());
    }

    $isTelat = $telatHari >= 8;
    $totalBayar = ($angsuran->total_bayar ?? 0) + ($angsuran->denda ?? 0);

@endphp

<div class="max-w-lg mx-auto space-y-4">

    <!-- HEADER -->
    <div class="flex justify-between items-center">

        <div>

            <h1 class="text-xl font-bold">
                Detail Angsuran
            </h1>

            <p class="text-gray-500 text-sm">
                Informasi lengkap angsuran
            </p>

        </div>

        <a href="{{ route('angsuran.index', request()->only('periode')) }}"
           class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 text-sm">

            ← Kembali

        </a>

    </div>

    <!-- CARD -->
    <div class="bg-white rounded shadow overflow-hidden {{ $isTelat ? 'ring-2 ring-red-200' : '' }}">

        <div class="divide-y text-sm">

            <!-- ANGGOTA -->
            <div class="flex justify-between items-center px-5 py-4">

                <span class="text-gray-500 font-medium">Anggota</span>

                <span class="font-bold text-gray-900 text-right">

                    {{ $angsuran->pinjaman->anggota->nama ?? '-' }}

                </span>

            </div>

            <!-- ANGSURAN -->
            <div class="flex justify-between items-center px-5 py-4">

                <span class="text-gray-500 font-medium">Angsuran</span>

                <span class="font-semibold">

                    Ke-{{ $angsuran->angsuran_ke }}

                </span>

            </div>

            <!-- JATUH TEMPO -->
            <div class="flex justify-between items-center px-5 py-4">

                <span class="text-gray-500 font-medium">Jatuh Tempo</span>

                <span class="font-semibold">

                    {{ optional($angsuran->tanggal_jatuh_tempo)->format('d-m-Y') ?? '-' }}

                </span>

            </div>

            <!-- TANGGAL BAYAR -->
            <div class="flex justify-between items-center px-5 py-4">

                <span class="text-gray-500 font-medium">Tanggal Bayar</span>

                @if($angsuran->tanggal_bayar)

                    <span class="font-semibold text-green-700">

                        {{ optional($angsuran->tanggal_bayar)->format('d-m-Y') }}

                    </span>

                @else

                    <span class="text-gray-400">-</span>

                @endif

            </div>

            <!-- POKOK -->
            <div class="flex justify-between items-center px-5 py-4">

                <span class="text-gray-500 font-medium">Pokok</span>

                <span class="font-semibold">

                    Rp {{ number_format($angsuran->pokok ?? 0, 0, ',', '.') }}

                </span>

            </div>

            <!-- JASA -->
            <div class="flex justify-between items-center px-5 py-4">

                <span class="text-gray-500 font-medium">Jasa</span>

                <span class="font-semibold">

                    Rp {{ number_format($angsuran->jasa ?? 0, 0, ',', '.') }}

                </span>

            </div>

            <!-- DENDA -->
            <div class="flex justify-between items-center px-5 py-4">

                <span class="text-gray-500 font-medium">Denda</span>

                @if(($angsuran->denda ?? 0) > 0)

                    <span class="font-semibold text-red-600">

                        Rp {{ number_format($angsuran->denda ?? 0, 0, ',', '.') }}

                    </span>

                @else

                    <span class="text-gray-400">-</span>

                @endif

            </div>

            <!-- TOTAL -->
            <div class="flex justify-between items-center px-5 py-4 bg-gray-50">

                <span class="font-bold text-gray-700">Total</span>

                <span class="font-bold text-lg">

                    Rp {{ number_format($totalBayar, 0, ',', '.') }}

                </span>

            </div>

            <!-- ===================================================== -->
            <!-- INFORMASI PEMBAYARAN -->
            <!-- ===================================================== -->

            <div class="px-5 py-4 bg-blue-50 border-t">

            <div class="font-semibold text-blue-700 mb-4">

                Informasi Pembayaran

            </div>

            <!-- METODE -->

            <div class="flex justify-between items-center mb-3">

            <span class="text-gray-500">

                Metode

            </span>

            @if($angsuran->metode_pembayaran == 'Transfer')

            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">

                Transfer

            </span>

            @else

            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">

                Tunai

            </span>

        @endif

    </div>

            <!-- REFERENSI -->

            <div class="flex justify-between items-center mb-3">

            <span class="text-gray-500">

                Referensi

            </span>

            <span class="font-medium text-right">

            {{ $angsuran->nomor_referensi ?: '-' }}

            </span>

        </div>

        <!-- ===================================================== -->
<!-- BUKTI TRANSFER -->
<!-- ===================================================== -->

<div class="pt-3 border-t">

    <div class="text-gray-500 mb-3">

        Bukti Transfer

    </div>

    @if($angsuran->bukti_transfer)

        @php

            $ext = strtolower(
                pathinfo(
                    $angsuran->bukti_transfer,
                    PATHINFO_EXTENSION
                )
            );

        @endphp

        {{-- IMAGE --}}

        @if(in_array($ext,['jpg','jpeg','png','webp']))

            <img
                src="{{ asset('storage/'.$angsuran->bukti_transfer) }}"
                class="rounded-xl border shadow-sm w-full max-h-60 object-contain bg-gray-50">

            <a
                href="{{ asset('storage/'.$angsuran->bukti_transfer) }}"
                target="_blank"
                class="mt-3 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">

                🔍 Lihat Ukuran Asli

            </a>

        {{-- PDF --}}

        @elseif($ext == 'pdf')

            <div class="flex items-center gap-3 p-4 rounded-xl border bg-gray-50">

                <div class="text-4xl">

                    📄

                </div>

                <div class="flex-1">

                    <div class="font-semibold">

                        Bukti Transfer.pdf

                    </div>

                    <div class="text-xs text-gray-500">

                        Dokumen PDF

                    </div>

                </div>

            </div>

            <a
                href="{{ asset('storage/'.$angsuran->bukti_transfer) }}"
                target="_blank"
                class="mt-3 inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm">

                📄 Lihat PDF

            </a>

        @endif

    @else

        <div class="text-gray-400 italic">

            Tidak ada bukti transfer

        </div>

    @endif

</div>


            <!-- TELAT -->
            <div class="flex justify-between items-center px-5 py-4 {{ $isTelat ? 'bg-red-50' : '' }}">

                <span class="text-gray-500 font-medium">Telat</span>

                @if($telatHari > 0)

                    @if($telatHari >= 8)

                        <span class="font-semibold text-red-600">

                            {{ $telatHari }} Hari

                        </span>

                    @else

                        <span class="font-semibold text-yellow-600">

                            {{ $telatHari }} Hari

                        </span>

                    @endif

                @else

                    <span class="text-gray-400">-</span>

                @endif

            </div>

            <!-- STATUS -->
            <div class="flex justify-between items-center px-5 py-4">

                <span class="text-gray-500 font-medium">Status</span>

                @if($angsuran->status == 'sudah')

                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded font-semibold">

                        SUDAH

                    </span>

                @else

                    <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded font-semibold">

                        BELUM

                    </span>

                @endif

            </div>

            <!-- AKSI -->
            <div class="px-5 py-4">

                <span class="text-gray-500 font-medium block mb-3">Aksi</span>

                @if($angsuran->status == 'belum')

                    <a href="{{ route('angsuran.create', $angsuran->id) }}"
                       class="block w-full text-center bg-blue-600 text-white px-4 py-2.5 rounded hover:bg-blue-700 font-semibold text-sm">

                        Bayar

                    </a>

                @else

                    <span class="block w-full text-center text-green-600 font-semibold text-sm py-2">

                        ✔ Lunas

                    </span>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection