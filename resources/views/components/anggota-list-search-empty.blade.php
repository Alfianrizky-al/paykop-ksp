<div x-show="noResults"
     x-cloak
     class="p-14 text-center">

    <div class="w-24 h-24 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-5">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-12 w-12 text-gray-400"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-4.35-4.35m2.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z"/>

        </svg>

    </div>

    <h3 class="text-xl font-bold text-gray-700">
        Tidak Ada Hasil
    </h3>

    <p class="text-gray-500 mt-2 text-sm">
        Tidak ditemukan data dengan nama atau no anggota
        "<span class="font-semibold text-gray-700" x-text="query"></span>"
    </p>

    <button type="button"
            @click="clearSearch()"
            class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-blue-100 hover:bg-blue-200 text-blue-700 text-sm font-semibold transition">

        Reset Pencarian

    </button>

</div>