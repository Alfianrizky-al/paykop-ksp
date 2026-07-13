<nav x-data="{ open: false }"
    class="sticky top-0 z-50 border-b border-white/10 bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 shadow-xl">

    <!-- TOP LINE -->
    <div class="h-[2px] bg-gradient-to-r from-cyan-400 via-blue-400 to-indigo-400"></div>

    <!-- CONTAINER -->
    <div class="max-w-[1600px] mx-auto px-3 sm:px-5 lg:px-6">

        <!-- NAVBAR -->
        <div class="flex items-center justify-between h-[58px] gap-2">

            <!-- LEFT -->
            <div class="flex items-center gap-3 min-w-0 flex-1 overflow-hidden">

                <!-- LOGO -->
                <a href="{{ route('dashboard') }}"
                    class="shrink-0 flex items-center gap-2">

                    <!-- ICON -->
                    <div
                        class="w-8 h-8 rounded-xl bg-white flex items-center justify-center shadow-md">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 text-blue-700"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0-6C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z" />

                        </svg>

                    </div>

                    <!-- TEXT -->
                    <div class="hidden md:block leading-tight">

                        <h1 class="text-white text-lg font-bold tracking-tight">
                            KSP BM
                        </h1>

                        <p class="text-blue-100 text-[11px]">
                            Sistem Penggajian Koperasi
                        </p>

                    </div>

                </a>

                <!-- DESKTOP MENU -->
                <div class="hidden xl:flex flex-1 min-w-0 overflow-hidden">

                    <div class="flex items-center gap-1 overflow-x-auto scrollbar-hide w-full">

                        <a href="{{ route('dashboard') }}"
                            class="{{ request()->routeIs('dashboard') ? 'bg-white text-blue-700 shadow-sm' : 'text-white hover:bg-white/10 hover:text-cyan-200' }}
                            shrink-0 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200">

                            Dashboard

                        </a>

                        <a href="{{ route('pegawai.index') }}"
                            class="{{ request()->routeIs('pegawai.*') ? 'bg-white text-blue-700 shadow-sm' : 'text-white hover:bg-white/10 hover:text-cyan-200' }}
                            shrink-0 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200">

                            Pegawai

                        </a>

                        <a href="{{ route('anggota.index') }}"
                            class="{{ request()->routeIs('anggota.*') ? 'bg-white text-blue-700 shadow-sm' : 'text-white hover:bg-white/10 hover:text-cyan-200' }}
                            shrink-0 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200">

                            Anggota

                        </a>

                        <a href="{{ route('pengajuan-kredit.index') }}"
                            class="{{ request()->routeIs('pengajuan-kredit.*') ? 'bg-white text-blue-700 shadow-sm' : 'text-white hover:bg-white/10 hover:text-cyan-200' }}
                            shrink-0 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200">

                            Pengajuan

                        </a>

                        <a href="{{ route('evaluasi-kredit.index') }}"
                            class="{{ request()->routeIs('evaluasi-kredit.*') ? 'bg-white text-blue-700 shadow-sm' : 'text-white hover:bg-white/10 hover:text-cyan-200' }}
                            shrink-0 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200">

                            Evaluasi

                        </a>

                        <a href="{{ route('pinjaman.index') }}"
                            class="{{ request()->routeIs('pinjaman.*') ? 'bg-white text-blue-700 shadow-sm' : 'text-white hover:bg-white/10 hover:text-cyan-200' }}
                            shrink-0 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200">

                            Pinjaman

                        </a>

                        
                        <a href="{{ route('keputusan-kredit.index') }}"
                            class="{{ request()->routeIs('keputusan-kredit.*') ? 'bg-white text-blue-700 shadow-sm' : 'text-white hover:bg-white/10 hover:text-cyan-200' }}
                            shrink-0 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200">

                            Keputusan

                        </a>

                        <a href="{{ route('angsuran.index') }}"
                            class="{{ request()->routeIs('angsuran.*') ? 'bg-white text-blue-700 shadow-sm' : 'text-white hover:bg-white/10 hover:text-cyan-200' }}
                            shrink-0 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200">

                            Angsuran

                        </a>

                        <a href="{{ route('gaji.index') }}"
                            class="{{ request()->routeIs('gaji.*') ? 'bg-white text-blue-700 shadow-sm' : 'text-white hover:bg-white/10 hover:text-cyan-200' }}
                            shrink-0 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-200">

                            Gaji

                        </a>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="hidden sm:flex items-center shrink-0">

                <x-dropdown align="right" width="60">

                    <x-slot name="trigger">

                        <button
                            class="flex items-center gap-3 bg-white/10 hover:bg-white/15 border border-white/10 px-3 py-2 rounded-xl transition-all duration-200">

                            <div
                                class="w-9 h-9 rounded-xl bg-white text-blue-700 flex items-center justify-center text-sm font-bold shadow-sm">

                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                            </div>

                            <div class="hidden lg:block text-left leading-tight">

                                <div class="text-sm font-semibold text-white">

                                    {{ Auth::user()->name }}

                                </div>

                                <div class="text-[11px] text-blue-100">

                                    Administrator

                                </div>

                            </div>

                            <svg class="fill-current h-4 w-4 text-white"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20">

                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />

                            </svg>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <div class="px-4 py-3 border-b bg-gray-50">

                            <div class="font-semibold text-gray-800 text-sm">
                                {{ Auth::user()->name }}
                            </div>

                            <div class="text-xs text-gray-500 mt-1">
                                {{ Auth::user()->email }}
                            </div>

                        </div>

                        <div class="py-1">

                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('dashboard')">
                                Dashboard
                            </x-dropdown-link>

                            <form method="POST"
                                action="{{ route('logout') }}">

                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                    this.closest('form').submit();">

                                    Logout

                                </x-dropdown-link>

                            </form>

                        </div>

                    </x-slot>

                </x-dropdown>

            </div>

            <!-- MOBILE BUTTON -->
            <div class="flex items-center xl:hidden shrink-0">

                <button @click="open = ! open"
                    class="relative inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/10 text-white hover:bg-white/20 active:scale-95 transition-all duration-300 shadow-lg border border-white/10 overflow-hidden">

                    <!-- BACKGROUND GLOW -->
                    <div class="absolute inset-0 bg-gradient-to-r from-cyan-400/20 to-blue-500/20 opacity-0"
                        :class="open ? 'opacity-100 animate-pulse' : 'opacity-0'"></div>

                    <!-- ICON -->
                    <div class="relative w-5 h-5 flex items-center justify-center">

                        <!-- LINE 1 -->
                        <span
                            class="absolute h-0.5 w-5 bg-white rounded-full transform transition-all duration-300 ease-in-out"
                            :class="open
                                ? 'rotate-45 translate-y-0'
                                : '-translate-y-1.5'">
                        </span>

                        <!-- LINE 2 -->
                        <span
                            class="absolute h-0.5 w-5 bg-white rounded-full transition-all duration-300 ease-in-out"
                            :class="open
                                ? 'opacity-0 scale-0'
                                : 'opacity-100 scale-100'">
                        </span>

                        <!-- LINE 3 -->
                        <span
                            class="absolute h-0.5 w-5 bg-white rounded-full transform transition-all duration-300 ease-in-out"
                            :class="open
                                ? '-rotate-45 translate-y-0'
                                : 'translate-y-1.5'">
                        </span>

                    </div>

                </button>

            </div>

        </div>

    </div>

    <!-- MOBILE NAVIGATION -->
    <div x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
        class="xl:hidden bg-white border-t border-gray-200 shadow-2xl">

        <div class="px-3 py-3 space-y-1">

            <a href="{{ route('dashboard') }}"
                class="block px-3 py-2.5 rounded-lg text-[13px] font-medium
                {{ request()->routeIs('dashboard')
                    ? 'bg-blue-600 text-white shadow-sm'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                Dashboard

            </a>

            <a href="{{ route('pegawai.index') }}"
                class="block px-3 py-2.5 rounded-lg text-[13px] font-medium
                {{ request()->routeIs('pegawai.*')
                    ? 'bg-blue-600 text-white shadow-sm'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                Pegawai

            </a>

            <a href="{{ route('anggota.index') }}"
                class="block px-3 py-2.5 rounded-lg text-[13px] font-medium
                {{ request()->routeIs('anggota.*')
                    ? 'bg-blue-600 text-white shadow-sm'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                Anggota

            </a>

            <a href="{{ route('pengajuan-kredit.index') }}"
                class="block px-3 py-2.5 rounded-lg text-[13px] font-medium
                {{ request()->routeIs('pengajuan-kredit.*')
                    ? 'bg-blue-600 text-white shadow-sm'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                Pengajuan Kredit

            </a>

            <a href="{{ route('evaluasi-kredit.index') }}"
                class="block px-3 py-2.5 rounded-lg text-[13px] font-medium
                {{ request()->routeIs('evaluasi-kredit.*')
                    ? 'bg-blue-600 text-white shadow-sm'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                Evaluasi Kredit

            </a>

            <a href="{{ route('keputusan-kredit.index') }}"
                class="block px-3 py-2.5 rounded-lg text-[13px] font-medium
                {{ request()->routeIs('keputusan-kredit.*')
                    ? 'bg-blue-600 text-white shadow-sm'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                Keputusan Kredit

            </a>

            <a href="{{ route('pinjaman.index') }}"
                class="block px-3 py-2.5 rounded-lg text-[13px] font-medium
                {{ request()->routeIs('pinjaman.*')
                    ? 'bg-blue-600 text-white shadow-sm'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                Pinjaman

            </a>

            <a href="{{ route('angsuran.index') }}"
                class="block px-3 py-2.5 rounded-lg text-[13px] font-medium
                {{ request()->routeIs('angsuran.*')
                    ? 'bg-blue-600 text-white shadow-sm'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                Angsuran

            </a>

            <a href="{{ route('gaji.index') }}"
                class="block px-3 py-2.5 rounded-lg text-[13px] font-medium
                {{ request()->routeIs('gaji.*')
                    ? 'bg-blue-600 text-white shadow-sm'
                    : 'text-gray-700 hover:bg-gray-100' }}">

                Gaji

            </a>

            <!-- USER -->
            <div class="border-t border-gray-200 pt-3 mt-3">

                <div class="px-3 mb-2">

                    <div class="font-semibold text-sm text-gray-800">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="text-[12px] text-gray-500">
                        {{ Auth::user()->email }}
                    </div>

                </div>

                <a href="{{ route('profile.edit') }}"
                    class="block px-3 py-2 rounded-lg text-[13px] font-medium text-gray-700 hover:bg-gray-100 transition">

                    Profile

                </a>

                <form method="POST"
                    action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                        class="w-full text-left px-3 py-2 rounded-lg text-[13px] font-medium text-red-600 hover:bg-red-50 transition">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

</nav>