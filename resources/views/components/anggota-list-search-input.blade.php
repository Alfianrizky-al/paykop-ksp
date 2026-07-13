@props(['placeholder' => 'Cari nama atau no anggota...'])

<div class="relative w-full lg:w-80">

    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-5 w-5 text-gray-400"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-4.35-4.35m2.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z"/>

        </svg>

    </div>

    <input type="text"
           x-model="query"
           placeholder="{{ $placeholder }}"
           class="w-full rounded-2xl border border-gray-200 bg-gray-50 pl-12 pr-10 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">

    <button type="button"
            x-show="query.length > 0"
            x-cloak
            @click="clearSearch()"
            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-5 w-5"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M6 18L18 6M6 6l12 12"/>

        </svg>

    </button>

</div>