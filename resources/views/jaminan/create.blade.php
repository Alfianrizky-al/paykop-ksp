@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center">
        <h1 class="text-xl font-bold">Tambah Jaminan</h1>

        <a href="{{ route('jaminan.index') }}"
           class="text-sm text-gray-600 hover:underline">
            ← Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('jaminan.store') }}" class="space-y-6">
    @csrf

    <!-- RELASI -->
    <div class="bg-white p-6 rounded shadow space-y-3">
        <h2 class="font-semibold">Relasi</h2>

        <select name="anggota_id"
                class="w-full border p-2 rounded">
            <option value="">Pilih Anggota</option>
            @foreach($anggota as $a)
                <option value="{{ $a->id }}">{{ $a->nama }}</option>
            @endforeach
        </select>
    </div>

    <!-- DATA JAMINAN -->
    <div class="bg-white p-6 rounded shadow space-y-4">

        <div class="flex justify-between items-center">
            <h2 class="font-semibold">Data Jaminan</h2>

            <button type="button"
                    onclick="tambah()"
                    class="bg-blue-500 text-white px-3 py-1 rounded text-sm">
                + Tambah
            </button>
        </div>

        <div id="jaminan-wrapper" class="space-y-3">

            <div class="jaminan-item grid grid-cols-5 gap-2 items-center">
                <input type="text" name="nama[]"
                       placeholder="Nama Jaminan"
                       class="col-span-2 border p-2 rounded">

                <input type="number" name="nilai_taksiran[]"
                       placeholder="Nilai Taksiran"
                       class="col-span-2 border p-2 rounded">

                <button type="button"
                        onclick="hapus(this)"
                        class="bg-red-500 text-white px-2 py-1 rounded text-sm">
                    Hapus
                </button>
            </div>

        </div>

    </div>

    <!-- ACTION -->
    <div class="flex justify-end gap-2">
        <a href="{{ route('jaminan.index') }}"
           class="px-4 py-2 bg-gray-300 rounded">
            Batal
        </a>

        <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Simpan
        </button>
    </div>

    </form>

</div>

<!-- SCRIPT -->
<script>
function tambah() {
    let html = `
        <div class="jaminan-item grid grid-cols-5 gap-2 items-center">
            <input type="text" name="nama[]" placeholder="Nama Jaminan"
                   class="col-span-2 border p-2 rounded">

            <input type="number" name="nilai_taksiran[]" placeholder="Nilai Taksiran"
                   class="col-span-2 border p-2 rounded">

            <button type="button"
                    onclick="hapus(this)"
                    class="bg-red-500 text-white px-2 py-1 rounded text-sm">
                Hapus
            </button>
        </div>
    `;

    document.getElementById('jaminan-wrapper')
        .insertAdjacentHTML('beforeend', html);
}

function hapus(el) {
    const parent = el.closest('.jaminan-item');

    // minimal 1 row tidak boleh dihapus semua
    if (document.querySelectorAll('.jaminan-item').length === 1) {
        alert('Minimal 1 jaminan harus ada');
        return;
    }

    parent.remove();
}
</script>

@endsection