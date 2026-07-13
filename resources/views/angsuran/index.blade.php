@extends('layouts.app')

@section('content')

<div class="space-y-4">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <h1 class="text-xl font-bold">
            Data Angsuran
        </h1>

        <div class="flex flex-col gap-3 w-full md:w-auto">

            @php
                $activeKategori = $kategori ?? request('kategori', 'semua');
                $filterQuery = request()->only(['tanggal_awal', 'tanggal_akhir', 'periode']);

                $kategoriTabs = [
                    'semua' => ['label' => 'Semua', 'count' => $counts['semua'] ?? 0, 'active' => 'bg-gray-800 text-white', 'idle' => 'bg-gray-100 text-gray-700 hover:bg-gray-200'],
                    'lunas' => ['label' => 'Sudah Lunas', 'count' => $counts['lunas'] ?? 0, 'active' => 'bg-green-600 text-white', 'idle' => 'bg-green-50 text-green-700 hover:bg-green-100'],
                    'berjalan' => ['label' => 'Masih Berjalan', 'count' => $counts['berjalan'] ?? 0, 'active' => 'bg-yellow-500 text-white', 'idle' => 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100'],
                    'denda' => ['label' => 'Ada Denda', 'count' => $counts['denda'] ?? 0, 'active' => 'bg-red-600 text-white', 'idle' => 'bg-red-50 text-red-700 hover:bg-red-100'],
                ];
            @endphp

            <!-- FILTER KATEGORI -->
            <div class="flex flex-wrap gap-2">

                @foreach($kategoriTabs as $key => $tab)

                    <a href="{{ route('angsuran.index', array_merge($filterQuery, ['kategori' => $key])) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold transition {{ $activeKategori === $key ? $tab['active'] : $tab['idle'] }}">

                        {{ $tab['label'] }}

                        <span class="inline-flex items-center justify-center min-w-[1.5rem] h-6 px-1.5 rounded-full text-[11px] font-bold {{ $activeKategori === $key ? 'bg-white/20 text-white' : 'bg-white/80 text-current' }}">
                            {{ $tab['count'] }}
                        </span>

                    </a>

                @endforeach

            </div>

            <!-- FILTER TANGGAL -->
            <form method="GET">

            <input type="hidden"
                    name="kategori"
                    value="{{ $activeKategori }}">

            @if(request('periode'))
                <input type="hidden" name="periode" value="{{ request('periode') }}">
            @endif

            <div class="bg-white rounded-xl shadow border p-5">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-end">

            <!-- SEARCH -->
            <div class="lg:col-span-5">

                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Cari Anggota (Nama atau No Anggota)
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari Nama atau No Anggota..."
                    class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500">

            </div>

            <!-- DARI -->
            <div class="lg:col-span-2">

                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Dari Tanggal
                </label>

                <input
                    type="date"
                    name="tanggal_awal"
                    value="{{ $tanggalAwal }}"
                    class="w-full rounded-lg border-gray-300">

            </div>

            <!-- SAMPAI -->
            <div class="lg:col-span-2">

                <label class="block text-sm font-medium text-gray-600 mb-2">
                    Sampai Tanggal
                </label>

                <input
                    type="date"
                    name="tanggal_akhir"
                    value="{{ $tanggalAkhir }}"
                    class="w-full rounded-lg border-gray-300">

            </div>

            <!-- FILTER -->
            <div class="lg:col-span-1">

                <button
                    type="submit"
                    class="w-full bg-gray-800 hover:bg-gray-900 text-white rounded-lg py-2.5">

                    Filter

                </button>

            </div>

            <!-- RESET -->
            <div class="lg:col-span-2">

                <a
                    href="{{ route('angsuran.index') }}"
                    class="block text-center w-full border border-gray-300 hover:bg-gray-100 rounded-lg py-2.5">

                    Reset

                </a>

            </div>

        </div>

    </div>

</form>

            @if(request('tanggal_awal') || request('tanggal_akhir'))

                <p class="text-xs text-gray-500">

                    Periode:
                    {{ request('tanggal_awal') ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d-m-Y') : '...' }}
                    s/d
                    {{ request('tanggal_akhir') ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y') : '...' }}
                    &middot;
                    {{ $kategoriTabs[$activeKategori]['label'] ?? 'Semua' }}
                    ({{ $data->count() }} data)

                </p>

            @elseif(request('periode'))

                <p class="text-xs text-gray-500">

                    Periode:
                    {{ \Carbon\Carbon::parse(request('periode') . '-01')->translatedFormat('F Y') }}
                    &middot;
                    {{ $kategoriTabs[$activeKategori]['label'] ?? 'Semua' }}
                    ({{ $data->count() }} data)

                </p>

            @elseif($activeKategori !== 'semua')

                <p class="text-xs text-gray-500">

                    Filter:
                    {{ $kategoriTabs[$activeKategori]['label'] ?? 'Semua' }}
                    ({{ $data->count() }} data)

                </p>

            @endif

        </div>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))

        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">

            {{ session('success') }}

        </div>

    @endif

    <!-- ERROR -->
    @if(session('error'))

        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">

            {{ session('error') }}

        </div>

    @endif

    <!-- CARD -->
    <div class="bg-white rounded shadow overflow-hidden">

        @if($data->isEmpty())

            <div class="p-6 text-center text-gray-500">

                @if(($kategori ?? request('kategori', 'semua')) !== 'semua')
                    Tidak ada data angsuran untuk kategori
                    <span class="font-semibold text-gray-700">{{ $kategoriTabs[$activeKategori]['label'] ?? '' }}</span>
                @else
                    Tidak ada data angsuran
                @endif

            </div>

        @else

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <!-- HEAD -->
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">

                    <tr>

                        <th class="px-4 py-3 text-left">
                            Anggota
                        </th>

                        <th class="px-4 py-3 text-left">
                            Angsuran
                        </th>

                        <th class="hidden md:table-cell px-4 py-3 text-left">
                            Jatuh Tempo
                        </th>

                        <th class="hidden md:table-cell px-4 py-3 text-left">
                            Tanggal Bayar
                        </th>

                        <th class="hidden md:table-cell px-4 py-3 text-left">
                            Pokok
                        </th>

                        <th class="hidden md:table-cell px-4 py-3 text-left">
                            Jasa
                        </th>

                        <th class="hidden md:table-cell px-4 py-3 text-left">
                            Denda
                        </th>

                        <th class="hidden md:table-cell px-4 py-3 text-left">
                            Total
                        </th>

                        <th class="hidden md:table-cell px-4 py-3 text-left">
                            Telat
                        </th>

                        <th class="px-4 py-3 text-left">
                            Status
                        </th>

                        <th class="px-4 py-3 text-left">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <!-- BODY -->
                <tbody class="divide-y">

                    @foreach($data as $item)

                    @php
                        $telatHari = (int) ($item->telat_hari ?? 0);
                        $isTelat = $telatHari >= 8;
                        $adaDenda = ($item->denda ?? 0) > 0 || ($item->status == 'belum' && $isTelat);
                    @endphp

                    <tr class="{{ $isTelat ? 'bg-red-50' : 'hover:bg-gray-50' }}">

                        <!-- ANGGOTA -->
                        <td class="px-4 py-3 font-medium whitespace-nowrap">

                            {{ $item->pinjaman->anggota->nama ?? '-' }}

                        </td>

                        <!-- ANGSURAN -->
                        <td class="px-4 py-3 whitespace-nowrap">

                            Ke-{{ $item->angsuran_ke }}

                        </td>

                        <!-- JATUH TEMPO -->
                        <td class="hidden md:table-cell px-4 py-3 whitespace-nowrap">

                            {{ optional($item->tanggal_jatuh_tempo)->format('d-m-Y') }}

                        </td>

                        <!-- TANGGAL BAYAR -->
                        <td class="hidden md:table-cell px-4 py-3 whitespace-nowrap">

                            @if($item->tanggal_bayar)

                                <span class="text-green-700 font-medium">

                                    {{ optional($item->tanggal_bayar)->format('d-m-Y') }}

                                </span>

                            @else

                                -

                            @endif

                        </td>

                        <!-- POKOK -->
                        <td class="hidden md:table-cell px-4 py-3 whitespace-nowrap">

                            Rp {{ number_format($item->pokok ?? 0,0,',','.') }}

                        </td>

                        <!-- JASA -->
                        <td class="hidden md:table-cell px-4 py-3 whitespace-nowrap">

                            Rp {{ number_format($item->jasa ?? 0,0,',','.') }}

                        </td>

                        <!-- DENDA -->
                        <td class="hidden md:table-cell px-4 py-3 whitespace-nowrap">

                            @if(($item->denda ?? 0) > 0)

                                <span class="text-red-600 font-semibold">

                                    Rp {{ number_format($item->denda ?? 0,0,',','.') }}

                                </span>

                            @else

                                -

                            @endif

                        </td>

                        <!-- TOTAL -->
                        <td class="hidden md:table-cell px-4 py-3 font-semibold whitespace-nowrap">

                            Rp {{ number_format(($item->total_bayar ?? 0) + ($item->denda ?? 0),0,',','.') }}

                        </td>

                        <!-- TELAT -->
                        <td class="hidden md:table-cell px-4 py-3 whitespace-nowrap">

                            @if($telatHari > 0)

                                @if($telatHari >= 8)

                                    <span class="text-red-600 font-semibold">

                                        {{ $telatHari }} Hari

                                    </span>

                                @else

                                    <span class="text-yellow-600 font-medium">

                                        {{ $telatHari }} Hari

                                    </span>

                                @endif

                            @else

                                -

                            @endif

                        </td>

                        <!-- STATUS -->
                        <td class="px-4 py-3 whitespace-nowrap">

                            @if($item->status == 'sudah')

                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded font-semibold">

                                    LUNAS

                                </span>

                            @elseif($adaDenda)

                                <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded font-semibold">

                                    DENDA

                                </span>

                            @else

                                <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded font-semibold">

                                    BERJALAN

                                </span>

                            @endif

                        </td>

                        <!-- AKSI -->
                        <td class="px-4 py-3 whitespace-nowrap">

                            <div class="flex flex-col gap-1">

                                <!-- DETAIL (MOBILE ONLY) -->
                                <a href="{{ route('angsuran.show', $item->id) }}"
                                   class="md:hidden bg-emerald-600 text-white px-3 py-1 rounded hover:bg-emerald-700 text-xs text-center">

                                    Detail

                                </a>

                                @if($item->status == 'belum')

                                    <a href="{{ route('angsuran.create', $item->id) }}"
                                       class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-xs text-center">

                                        Bayar

                                    </a>

                                @else

                                    <span class="text-green-600 font-semibold text-xs text-center">

                                        ✔ Lunas

                                    </span>

                                @endif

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