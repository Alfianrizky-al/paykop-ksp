@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-8 shadow text-sm leading-relaxed print:shadow-none">

    <!-- ACTION -->
    <div class="flex justify-end mb-6 print:hidden">

        <button onclick="window.print()"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">

            Cetak

        </button>

    </div>

    <!-- JUDUL -->
    <div class="text-center mb-8">

        <h2 class="font-bold text-xl uppercase">
            Surat Akad Kredit
        </h2>

        <p class="text-xs text-gray-500 mt-1">
            Koperasi Simpan Pinjam Bhakti Mandiri
        </p>

    </div>

    <!-- PEMBUKA -->
    <div class="space-y-3">

        <p>
            Yang bertanda tangan di bawah ini:
        </p>

        <div class="ml-4 space-y-1">

            <div>
                Nama :
                <b>{{ $pinjaman->anggota->nama ?? '-' }}</b>
            </div>

            <div>
                Pekerjaan :
                {{ $pinjaman->anggota->pekerjaan ?? '-' }}
            </div>

            <div>
                Alamat :
                {{ $pinjaman->anggota->alamat ?? '-' }}
            </div>

            <div>
                No. KTP :
                {{ $pinjaman->anggota->no_ktp ?? '-' }}
            </div>

        </div>

    </div>

    <!-- ISI -->
    <div class="mt-6 space-y-4">

        <p>
            Dengan ini menyatakan telah menerima fasilitas pinjaman / kredit dari
            Koperasi Simpan Pinjam <b>Bhakti Mandiri</b>
            dengan rincian sebagai berikut:
        </p>

        <!-- RINCIAN -->
        <div class="border border-gray-300 rounded overflow-hidden">

            <table class="w-full text-sm">

                <tbody>

                    <tr class="border-b">
                        <td class="px-4 py-3 w-52 bg-gray-50">
                            Jumlah Pinjaman
                        </td>

                        <td class="px-4 py-3 font-semibold">
                            Rp {{ number_format($pinjaman->jumlah_pinjaman ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="px-4 py-3 bg-gray-50">
                            Program Pinjaman
                        </td>

                        <td class="px-4 py-3">
                            {{ $pinjaman->program ?? 0 }} Bulan
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="px-4 py-3 bg-gray-50">
                            Jasa
                        </td>

                        <td class="px-4 py-3">
                            {{ $pinjaman->jasa_persen ?? 0 }} %
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="px-4 py-3 bg-gray-50">
                            Angsuran Pokok
                        </td>

                        <td class="px-4 py-3">
                            Rp {{ number_format($pinjaman->angsuran_pokok ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="px-4 py-3 bg-gray-50">
                            Angsuran Jasa
                        </td>

                        <td class="px-4 py-3">
                            Rp {{ number_format($pinjaman->angsuran_jasa ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="px-4 py-3 bg-gray-50">
                            Total Angsuran / Bulan
                        </td>

                        <td class="px-4 py-3 font-semibold">
                            Rp {{ number_format($pinjaman->total_angsuran ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="px-4 py-3 bg-gray-50">
                            Simpanan Pokok
                        </td>

                        <td class="px-4 py-3">
                            Rp {{ number_format($pinjaman->simpanan_pokok ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="px-4 py-3 bg-gray-50">
                            Simpanan Wajib
                        </td>

                        <td class="px-4 py-3">
                            Rp {{ number_format($pinjaman->simpanan_wajib ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="px-4 py-3 bg-gray-50">
                            Simpanan Khusus
                        </td>

                        <td class="px-4 py-3">
                            Rp {{ number_format($pinjaman->simpanan_khusus ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <td class="px-4 py-3 bg-gray-50 font-semibold">
                            Jumlah Diterima
                        </td>

                        <td class="px-4 py-3 font-bold text-green-700">
                            Rp {{ number_format($pinjaman->jumlah_diterima ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <!-- PERNYATAAN -->
        <div class="space-y-3 text-justify">

            <p>
                Saya bersedia membayar angsuran pinjaman setiap bulan sesuai
                dengan program pinjaman yang telah disepakati bersama.
            </p>

            <p>
                Apabila terjadi keterlambatan pembayaran angsuran lebih dari
                7 (tujuh) hari, maka saya bersedia dikenakan denda sesuai
                ketentuan koperasi.
            </p>

            <p>
                Jika pinjaman dilunasi sebelum masa program berakhir,
                maka jasa angsuran berikutnya dinyatakan putus / berhenti.
            </p>

            <p>
                Apabila saya tidak memenuhi kewajiban pembayaran sesuai
                perjanjian, maka pihak koperasi berhak melakukan tindakan
                sesuai aturan yang berlaku di koperasi.
            </p>

        </div>

    </div>

    <!-- TANGGAL -->
    <div class="mt-10 text-right">

        <p>
            {{ now()->translatedFormat('d F Y') }}
        </p>

    </div>

    <!-- TTD -->
    <table class="w-full mt-12 text-center">

        <tr>

            <td class="w-1/3">
                Mengetahui,
                <br>
                Bagian Kredit
            </td>

            <td class="w-1/3">
                Yang Membuat
                <br>
                Akad Kredit
            </td>

            <td class="w-1/3">
                Ikut
                <br>
                Bertanggung Jawab
            </td>

        </tr>

        <tr>
            <td class="h-24"></td>
            <td></td>
            <td></td>
        </tr>

        <tr>

            <td>
                <u>{{ $pinjaman->pegawai->nama ?? '-' }}</u>
            </td>

            <td>
                <u>{{ $pinjaman->anggota->nama ?? '-' }}</u>
            </td>

            <td>
                <u>________________</u>
            </td>

        </tr>

    </table>

</div>

@endsection