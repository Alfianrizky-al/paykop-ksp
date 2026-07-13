@extends('layouts.app')

@section('content')

@php

    use Carbon\Carbon;

    $selectedAngsuran = $angsuran ?? null;

    $hariTelat = 0;

    $dendaOtomatis = 0;

    if (
        $selectedAngsuran &&
        $selectedAngsuran->tanggal_jatuh_tempo
    ) {

        $today = Carbon::now();

        if (
            $today->gt($selectedAngsuran->tanggal_jatuh_tempo)
        ) {

            $hariTelat =
                $selectedAngsuran
                    ->tanggal_jatuh_tempo
                    ->diffInDays($today);

            if ($hariTelat >= 8) {

                $dendaOtomatis = 15000;
            }
        }
    }

    $totalFinal =
        ($selectedAngsuran->total_bayar ?? 0)
        +
        $dendaOtomatis;

@endphp

<div class="max-w-3xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">

        <div>

            <h1 class="text-2xl font-bold text-gray-900">
                Pembayaran Angsuran
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Form pembayaran cicilan pinjaman anggota
            </p>

        </div>

        <a href="{{ route('angsuran.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-blue-600 transition">

            <span>←</span>

            <span>Kembali</span>

        </a>

    </div>

    <!-- ERROR -->
    @if(session('error'))

        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-2xl">

            {{ session('error') }}

        </div>

    @endif

    @if ($errors->any())

        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-2xl">

            <ul class="list-disc list-inside text-sm space-y-1">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <!-- PILIH ANGSURAN -->
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-visible relative">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-indigo-50">

            <h2 class="font-semibold text-gray-800">
                Pilih Angsuran
            </h2>

        </div>

        <div class="p-6">

            <label class="block text-sm font-medium text-gray-700 mb-2">

                Data Angsuran

            </label>

            <div class="relative">

    <input
        type="text"
        id="searchAngsuran"
        placeholder="Cari Nama atau No Anggota..."
        class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-blue-500">

    <div
        id="resultAngsuran"
        class="absolute left-0 right-0 mt-2 bg-white border rounded-xl shadow-lg hidden max-h-72 overflow-y-auto z-50">
    </div>

</div>

    </div>

    @if($selectedAngsuran)

    <!-- DATA -->
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-slate-50 to-gray-50">

            <h2 class="font-semibold text-gray-800">
                Informasi Angsuran
            </h2>

        </div>

        <div class="p-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">

                <div class="bg-gray-50 rounded-2xl p-4">

                    <div class="text-gray-500 text-xs mb-1">
                        Nama Anggota
                    </div>

                    <div class="font-semibold text-gray-900">
                        {{ $selectedAngsuran->pinjaman->anggota->nama ?? '-' }}
                    </div>

                </div>

                <div class="bg-gray-50 rounded-2xl p-4">

                    <div class="text-gray-500 text-xs mb-1">
                        Angsuran Ke
                    </div>

                    <div class="font-semibold text-gray-900">
                        {{ $selectedAngsuran->angsuran_ke }}
                    </div>

                </div>

                <div class="bg-gray-50 rounded-2xl p-4">

                    <div class="text-gray-500 text-xs mb-1">
                        Jatuh Tempo
                    </div>

                    <div class="font-semibold text-gray-900">
                        {{ optional($selectedAngsuran->tanggal_jatuh_tempo)->format('d-m-Y') }}
                    </div>

                </div>

                <div class="bg-gray-50 rounded-2xl p-4">

                    <div class="text-gray-500 text-xs mb-1">
                        Hari Telat
                    </div>

                    <div class="font-semibold text-red-600">

                        {{ $hariTelat }} Hari

                    </div>

                </div>

                <div class="bg-gray-50 rounded-2xl p-4">

                    <div class="text-gray-500 text-xs mb-1">
                        Denda Otomatis
                    </div>

                    <div class="font-semibold text-red-600">

                        Rp {{ number_format($dendaOtomatis,0,',','.') }}

                    </div>

                </div>

                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4">

                    <div class="text-blue-600 text-xs mb-1">
                        Total Bayar Final
                    </div>

                    <div class="font-bold text-blue-700 text-lg">

                        Rp {{ number_format($totalFinal,0,',','.') }}

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- FORM -->
    <form method="POST"
            action="{{ route('angsuran.store') }}"
            enctype="multipart/form-data">

        @csrf

        <input type="hidden"
               name="id"
               value="{{ $selectedAngsuran->id }}">

        <div class="px-6 py-5 border-b bg-gradient-to-r from-green-50 to-emerald-50">

            <h2 class="font-semibold text-gray-800">
                Form Pembayaran
            </h2>

        </div>

        <div class="p-6 space-y-5">

            <!-- TANGGAL BAYAR -->
            <div>

                <label class="block text-sm font-medium mb-2 text-gray-700">

                    Tanggal Bayar

                </label>

                <input type="date"
                       name="tanggal_bayar"
                       value="{{ old('tanggal_bayar', now()->format('Y-m-d')) }}"
                       class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

            </div>

            <!-- METODE PEMBAYARAN -->
<div>

    <label class="block text-sm font-medium mb-2 text-gray-700">

        Metode Pembayaran

    </label>

    <select
        name="metode_pembayaran"
        id="metode_pembayaran"
        class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-blue-500">

        <option value="Tunai"
            {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>

            Tunai

        </option>

        <option value="Transfer"
            {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>

            Transfer

        </option>

    </select>

</div>

<!-- AREA TRANSFER -->
<div
    id="transferArea"
    class="hidden space-y-5">

    <!-- NOMOR REFERENSI -->

    <div>

        <label class="block text-sm font-medium mb-2 text-gray-700">

            Nomor Referensi Transfer

        </label>

        <input
            type="text"
            name="nomor_referensi"
            value="{{ old('nomor_referensi') }}"
            placeholder="Contoh : TRX-20260709-001"
            class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-blue-500">

    </div>

    <!-- BUKTI TRANSFER -->

    <div>

        <label class="block text-sm font-medium mb-2 text-gray-700">

            Upload Bukti Transfer

        </label>

        <input
            type="file"
            name="bukti_transfer"
            id="bukti_transfer"
            accept=".jpg,.jpeg,.png,.pdf"
            class="block w-full text-sm border border-gray-300 rounded-2xl p-3">

        <p class="text-xs text-gray-500 mt-2">

            Format :
            JPG, JPEG, PNG, PDF
            (Maksimal 2 MB)

        </p>

        <div
            id="namaFile"
            class="text-sm text-green-600 mt-2 font-medium hidden">
        </div>

    </div>

</div>

            <!-- DENDA -->
            <div>

                <label class="block text-sm font-medium mb-2 text-gray-700">

                    Denda Manual

                </label>

                <input type="number"
                       name="denda_manual"
                       value="{{ old('denda_manual', $dendaOtomatis) }}"
                       placeholder="0"
                       class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500">

            </div>

            <!-- PELUNASAN -->
            <div class="border border-yellow-200 rounded-2xl p-5 bg-yellow-50">

                <label class="flex items-start gap-4">

                    <input type="checkbox"
                           name="pelunasan_dipercepat"
                           value="1"
                           class="mt-1 rounded border-gray-300 text-yellow-600 focus:ring-yellow-500">

                    <div>

                        <div class="font-semibold text-sm text-yellow-800">

                            Pelunasan Dipercepat

                        </div>

                        <div class="text-xs text-yellow-700 mt-1 leading-relaxed">

                            Centang jika anggota ingin melunasi
                            seluruh sisa pinjaman sekarang.

                        </div>

                    </div>

                </label>

            </div>

            <!-- ACTION -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4">

                <a href="{{ route('angsuran.index') }}"
                   class="px-5 py-3 bg-gray-200 hover:bg-gray-300 text-center rounded-2xl font-medium transition">

                    Batal

                </a>

                <button type="submit"
                        class="px-5 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-2xl hover:opacity-95 font-semibold shadow-lg transition">

                    Simpan Pembayaran

                </button>

            </div>

        </div>

    </form>

    @endif

</div>


<script>

const search = document.getElementById('searchAngsuran');
const result = document.getElementById('resultAngsuran');

const data = [
@foreach($listAngsuran as $item)
{
    id: "{{ $item->id }}",
    nama: "{{ $item->pinjaman->anggota->nama }}",
    no: "{{ $item->pinjaman->anggota->no_anggota }}",
    angsuran: "{{ $item->angsuran_ke }}"
},
@endforeach
];

search.addEventListener('keyup', function(){

    let keyword = this.value.toLowerCase();

    result.innerHTML='';

    if(keyword.length==0){

        result.classList.add('hidden');

        return;
    }

    let found = data.filter(item =>

        item.nama.toLowerCase().includes(keyword)

        ||

        item.no.toLowerCase().includes(keyword)

    );

    if(found.length==0){

        result.innerHTML=
        `<div class="p-3 text-gray-500">
            Data tidak ditemukan
        </div>`;

        result.classList.remove('hidden');

        return;
    }

    found.forEach(item=>{

        result.innerHTML +=

        `<a
            href="{{ route('angsuran.create') }}?id=${item.id}"
            class="block p-3 hover:bg-blue-50 border-b">

            <div class="font-semibold">${item.no}</div>

            <div class="text-sm text-gray-600">

                ${item.nama}

            </div>

            <div class="text-xs text-gray-400">

                Angsuran ke-${item.angsuran}

            </div>

        </a>`;

    });

    result.classList.remove('hidden');

});

document.addEventListener('click', function(e){

    if(!search.contains(e.target) && !result.contains(e.target)){

        result.classList.add('hidden');

    }

});

document.addEventListener('click', function(e){

    if(!search.contains(e.target) && !result.contains(e.target)){

        result.classList.add('hidden');

    }

});

/*
|--------------------------------------------------------------------------
| METODE PEMBAYARAN
|--------------------------------------------------------------------------
*/

const metode = document.getElementById('metode_pembayaran');

const transferArea = document.getElementById('transferArea');

function toggleTransfer(){

    if(metode.value === 'Transfer'){

        transferArea.classList.remove('hidden');

    }else{

        transferArea.classList.add('hidden');

    }

}

toggleTransfer();

metode.addEventListener('change', toggleTransfer);

/*
|--------------------------------------------------------------------------
| NAMA FILE
|--------------------------------------------------------------------------
*/

const fileInput = document.getElementById('bukti_transfer');

const namaFile = document.getElementById('namaFile');

fileInput?.addEventListener('change', function(){

    if(this.files.length){

        namaFile.innerHTML =
            "✔ " + this.files[0].name;

        namaFile.classList.remove('hidden');

    }

});

</script>
</script>

@endsection