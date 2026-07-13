@extends('layouts.app')

@section('content')

<div class="space-y-4">

    <!-- HEADER -->
    <div class="flex justify-between items-center">
        <h1 class="text-xl font-bold">Data Jaminan</h1>

        <a href="{{ route('jaminan.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Jaminan
        </a>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded shadow overflow-hidden">

        @if($data->isEmpty())

            <div class="p-6 text-center text-gray-500">
                Tidak ada data jaminan
            </div>

        @else

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">

                <!-- HEAD -->
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Anggota</th>
                        <th class="px-4 py-3 text-left">Nama Jaminan</th>
                        <th class="px-4 py-3 text-left">Nilai</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody class="divide-y">

                    @foreach($data as $i => $item)
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3">{{ $i + 1 }}</td>

                        <td class="px-4 py-3">
                            {{ $item->anggota->nama ?? '-' }}
                        </td>

                        <td class="px-4 py-3 font-medium">
                            {{ $item->nama }}
                        </td>

                        <td class="px-4 py-3 font-semibold">
                            Rp {{ number_format($item->nilai_taksiran, 0, ',', '.') }}
                        </td>

                        <td class="px-4 py-3">
                            <a href="{{ route('jaminan.edit', $item->id) }}"
                               class="text-blue-600 hover:underline">
                                Edit
                            </a>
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