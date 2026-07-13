@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center">
        <h1 class="text-xl font-bold">Edit Jaminan</h1>

        <a href="{{ route('jaminan.index') }}"
           class="text-sm text-gray-600 hover:underline">
            ← Kembali
        </a>
    </div>

    <!-- CARD -->
    <div class="bg-white p-6 rounded shadow">

        <form method="POST"
              action="{{ route('jaminan.update', $jaminan->id) }}"
              class="space-y-4">

            @csrf
            @method('PUT')

            <!-- ANGGOTA -->
            <div>
                <label class="text-sm">Anggota</label>
                <select name="anggota_id"
                        class="w-full border rounded p-2 mt-1">

                    @foreach($anggota as $a)
                        <option value="{{ $a->id }}"
                            {{ $jaminan->anggota_id == $a->id ? 'selected' : '' }}>
                            {{ $a->nama }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- NAMA JAMINAN -->
            <div>
                <label class="text-sm">Nama Jaminan</label>
                <input type="text" name="nama"
                       value="{{ old('nama', $jaminan->nama) }}"
                       class="w-full border rounded p-2 mt-1">
            </div>

            <!-- NILAI TAKSIRAN -->
            <div>
                <label class="text-sm">Nilai Taksiran</label>
                <input type="number" name="nilai_taksiran"
                       value="{{ old('nilai_taksiran', $jaminan->nilai_taksiran) }}"
                       class="w-full border rounded p-2 mt-1">
            </div>

            <!-- ACTION -->
            <div class="flex justify-end gap-2 pt-4">

                <a href="{{ route('jaminan.index') }}"
                   class="px-4 py-2 bg-gray-300 rounded">
                    Batal
                </a>

                <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Update
                </button>

            </div>

        </form>

    </div>

</div>

@endsection