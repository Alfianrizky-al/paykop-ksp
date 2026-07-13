@extends('layouts.app')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow-lg">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-7 h-7 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6m10 0H7" />

                    </svg>

                </div>

                <div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
                        Data Pegawai
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Manajemen data pegawai koperasi simpan pinjam
                    </p>

                </div>

            </div>

        </div>

        <!-- BUTTON -->
        <a href="{{ route('pegawai.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white px-5 py-3 rounded-2xl text-sm font-semibold shadow-lg transition duration-300">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-5 h-5"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 4v16m8-8H4" />

            </svg>

            Tambah Pegawai

        </a>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))

        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl shadow-sm">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5 text-green-600"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 13l4 4L19 7" />

                    </svg>

                </div>

                <div class="font-medium">

                    {{ session('success') }}

                </div>

            </div>

        </div>

    @endif

    <!-- ERROR -->
    @if(session('error'))

        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl shadow-sm">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5 text-red-600"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </div>

                <div class="font-medium">

                    {{ session('error') }}

                </div>

            </div>

        </div>

    @endif

    <!-- CARD -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

        <!-- TOP -->
        <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-white">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>

                    <h2 class="text-lg font-bold text-gray-800">
                        Daftar Pegawai
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Seluruh data pegawai yang terdaftar pada sistem
                    </p>

                </div>

                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-blue-100 text-blue-700 text-sm font-semibold">

                    Total:
                    {{ count($data) }} Pegawai

                </div>

            </div>

        </div>

        @if(empty($data) || count($data) == 0)

            <!-- EMPTY -->
            <div class="py-20 px-6 text-center">

                <div class="w-24 h-24 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-5">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-12 h-12 text-gray-400"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6m10 0H7" />

                    </svg>

                </div>

                <h3 class="text-lg font-semibold text-gray-700 mb-2">
                    Tidak ada data pegawai
                </h3>

                <p class="text-sm text-gray-500 mb-6">
                    Silakan tambahkan data pegawai baru terlebih dahulu
                </p>

                <a href="{{ route('pegawai.create') }}"
                   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-2xl text-sm font-semibold transition">

                    + Tambah Pegawai

                </a>

            </div>

        @else

        <!-- TABLE -->
        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <!-- HEAD -->
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">

                    <tr>

                        <th class="px-6 py-4 text-left font-bold">
                            No
                        </th>

                        <th class="px-6 py-4 text-left font-bold">
                            NIK
                        </th>

                        <th class="px-6 py-4 text-left font-bold">
                            Nama Pegawai
                        </th>

                        <th class="px-6 py-4 text-left font-bold">
                            Jabatan
                        </th>

                        <th class="px-6 py-4 text-left font-bold">
                            Golongan
                        </th>

                        <!-- TAMBAHAN -->
                        <th class="px-6 py-4 text-left font-bold">
                            Gaji Pokok
                        </th>

                        <th class="px-6 py-4 text-center font-bold">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <!-- BODY -->
                <tbody class="divide-y divide-gray-100">

                    @foreach($data as $index => $p)

                    <tr class="hover:bg-blue-50/40 transition duration-200">

                        <!-- NO -->
                        <td class="px-6 py-4">

                            <div class="w-8 h-8 rounded-xl bg-gray-100 flex items-center justify-center font-semibold text-gray-700">

                                {{ $index + 1 }}

                            </div>

                        </td>

                        <!-- NIK -->
                        <td class="px-6 py-4">

                            <div class="font-semibold text-gray-800">

                                {{ $p->nik }}

                            </div>

                        </td>

                        <!-- NAMA -->
                        <td class="px-6 py-4">

                            <div class="flex items-center gap-3">

                                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold shadow">

                                    {{ strtoupper(substr($p->nama, 0, 1)) }}

                                </div>

                                <div>

                                    <div class="font-semibold text-gray-800">

                                        {{ $p->nama }}

                                    </div>

                                    <div class="text-xs text-gray-500">

                                        Pegawai Koperasi

                                    </div>

                                </div>

                            </div>

                        </td>

                        <!-- JABATAN -->
                        <td class="px-6 py-4">

                            <span class="inline-flex items-center px-3 py-1 rounded-xl bg-blue-100 text-blue-700 text-xs font-semibold">

                                {{ $p->jabatan ?? '-' }}

                            </span>

                        </td>

                        <!-- GOLONGAN -->
                        <td class="px-6 py-4">

                            <span class="inline-flex items-center px-3 py-1 rounded-xl bg-purple-100 text-purple-700 text-xs font-semibold">

                                {{ $p->golongan ?? '-' }}

                            </span>

                        </td>

                        <!-- GAJI POKOK -->
                        <td class="px-6 py-4">

                            <div class="inline-flex flex-col">

                                <span class="text-xs text-gray-500 mb-1">

                                    Gaji Pokok

                                </span>

                                <span class="font-bold text-green-600 text-sm">

                                    Rp {{ number_format($p->gaji_pokok ?? 0, 0, ',', '.') }}

                                </span>

                            </div>

                        </td>

                        <!-- AKSI -->
                        <td class="px-6 py-4">

                            <div class="flex items-center justify-center gap-3">

                                <!-- EDIT -->
                                <a href="{{ route('pegawai.edit', $p->id) }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-yellow-100 text-yellow-700 hover:bg-yellow-200 text-xs font-semibold transition">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-4 h-4"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M11 5h2m-1-1v2m-7 8l8-8 4 4-8 8H5v-4z" />

                                    </svg>

                                    Edit

                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('pegawai.destroy', $p->id) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data pegawai ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-red-100 text-red-700 hover:bg-red-200 text-xs font-semibold transition">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="w-4 h-4"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M19 7L5 7M10 11v6M14 11v6M6 7l1 12h10l1-12M9 7V4h6v3" />

                                        </svg>

                                        Delete

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        @endif

    </div>

</div>

@endsection