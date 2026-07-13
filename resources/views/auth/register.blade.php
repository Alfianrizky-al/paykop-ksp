<x-guest-layout>

    <div class="w-full max-w-5xl mx-auto grid lg:grid-cols-2 overflow-hidden rounded-[32px] shadow-2xl border border-white/10 bg-white">

        <!-- LEFT SIDE -->
        <div class="hidden lg:flex relative bg-gradient-to-br from-blue-700 via-indigo-800 to-slate-900 p-10 text-white overflow-hidden">

            <!-- BACKGROUND EFFECT -->
            <div class="absolute inset-0 opacity-20">

                <div class="absolute top-0 left-0 w-72 h-72 bg-cyan-400 rounded-full blur-3xl"></div>

                <div class="absolute bottom-0 right-0 w-72 h-72 bg-indigo-500 rounded-full blur-3xl"></div>

            </div>

            <div class="relative z-10 flex flex-col justify-between w-full">

                <!-- LOGO -->
                <div>

                    <div class="w-16 h-16 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shadow-xl">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-8 h-8 text-white"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0-6C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z" />

                        </svg>

                    </div>

                    <div class="mt-8">

                        <h1 class="text-4xl font-black leading-tight">

                            KSP Payroll

                        </h1>

                        <p class="mt-3 text-blue-100 text-base leading-relaxed">

                            Sistem koperasi modern untuk pengelolaan anggota,
                            pinjaman, angsuran, dan payroll berbasis digital.

                        </p>

                    </div>

                </div>

                <!-- FEATURE -->
                <div class="space-y-4">

                    <div class="flex items-center gap-3 bg-white/10 border border-white/10 rounded-2xl px-5 py-4 backdrop-blur-md">

                        <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center">

                            ✓

                        </div>

                        <div>

                            <div class="font-semibold">
                                Dashboard Modern
                            </div>

                            <div class="text-sm text-blue-100">
                                Monitoring data koperasi realtime
                            </div>

                        </div>

                    </div>

                    <div class="flex items-center gap-3 bg-white/10 border border-white/10 rounded-2xl px-5 py-4 backdrop-blur-md">

                        <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center">

                            ✓

                        </div>

                        <div>

                            <div class="font-semibold">
                                Sistem Pinjaman Digital
                            </div>

                            <div class="text-sm text-blue-100">
                                Pengajuan hingga angsuran terintegrasi
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="bg-white px-6 py-8 sm:px-10 sm:py-10">

            <!-- MOBILE HEADER -->
            <div class="lg:hidden text-center mb-8">

                <div class="mx-auto w-16 h-16 rounded-3xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow-xl">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-8 h-8 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0-6C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z" />

                    </svg>

                </div>

                <h2 class="mt-5 text-2xl font-black text-gray-800">
                    KSP Payroll
                </h2>

                <p class="text-sm text-gray-500 mt-2">
                    Sistem Penggajian & Kredit Koperasi
                </p>

            </div>

            <!-- TITLE -->
            <div class="mb-8">

                <h2 class="text-3xl font-black text-gray-800">
                    Registrasi Akun
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Buat akun administrator baru untuk mengakses sistem koperasi
                </p>

            </div>

            <!-- FORM -->
            <form method="POST"
                  action="{{ route('register') }}"
                  class="space-y-6">

                @csrf

                <!-- NAME -->
                <div>

                    <x-input-label for="name"
                                   :value="__('Nama Lengkap')"
                                   class="text-sm font-semibold text-gray-700" />

                    <div class="relative mt-2">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5 text-gray-400"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                            </svg>

                        </div>

                        <x-text-input id="name"
                                      class="block w-full rounded-2xl border-gray-200 pl-12 pr-4 py-3 focus:border-blue-500 focus:ring-blue-100"
                                      type="text"
                                      name="name"
                                      :value="old('name')"
                                      required
                                      autofocus
                                      autocomplete="name"
                                      placeholder="Masukkan nama lengkap" />

                    </div>

                    <x-input-error :messages="$errors->get('name')"
                                   class="mt-2" />

                </div>

                <!-- EMAIL -->
                <div>

                    <x-input-label for="email"
                                   :value="__('Email')"
                                   class="text-sm font-semibold text-gray-700" />

                    <div class="relative mt-2">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5 text-gray-400"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M16 12H8m8 0l-8-8m8 8l-8 8" />

                            </svg>

                        </div>

                        <x-text-input id="email"
                                      class="block w-full rounded-2xl border-gray-200 pl-12 pr-4 py-3 focus:border-blue-500 focus:ring-blue-100"
                                      type="email"
                                      name="email"
                                      :value="old('email')"
                                      required
                                      autocomplete="username"
                                      placeholder="Masukkan email aktif" />

                    </div>

                    <x-input-error :messages="$errors->get('email')"
                                   class="mt-2" />

                </div>

                <!-- PASSWORD -->
                <div>

                    <x-input-label for="password"
                                   :value="__('Password')"
                                   class="text-sm font-semibold text-gray-700" />

                    <div class="relative mt-2">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5 text-gray-400"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 11c0 .552-.448 1-1 1s-1-.448-1-1 .448-1 1-1 1 .448 1 1zm6 0V9a6 6 0 10-12 0v2m12 0a2 2 0 012 2v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5a2 2 0 012-2m12 0H6" />

                            </svg>

                        </div>

                        <x-text-input id="password"
                                      class="block w-full rounded-2xl border-gray-200 pl-12 pr-4 py-3 focus:border-blue-500 focus:ring-blue-100"
                                      type="password"
                                      name="password"
                                      required
                                      autocomplete="new-password"
                                      placeholder="Masukkan password" />

                    </div>

                    <x-input-error :messages="$errors->get('password')"
                                   class="mt-2" />

                </div>

                <!-- CONFIRM PASSWORD -->
                <div>

                    <x-input-label for="password_confirmation"
                                   :value="__('Konfirmasi Password')"
                                   class="text-sm font-semibold text-gray-700" />

                    <div class="relative mt-2">

                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5 text-gray-400"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M9 12l2 2 4-4" />

                            </svg>

                        </div>

                        <x-text-input id="password_confirmation"
                                      class="block w-full rounded-2xl border-gray-200 pl-12 pr-4 py-3 focus:border-blue-500 focus:ring-blue-100"
                                      type="password"
                                      name="password_confirmation"
                                      required
                                      autocomplete="new-password"
                                      placeholder="Ulangi password" />

                    </div>

                    <x-input-error :messages="$errors->get('password_confirmation')"
                                   class="mt-2" />

                </div>

                <!-- ACTION -->
                <div class="pt-2 space-y-4">

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white py-3.5 rounded-2xl font-semibold shadow-xl transition duration-300">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M5 13l4 4L19 7" />

                        </svg>

                        Register Akun

                    </button>

                    <div class="text-center text-sm text-gray-500">

                        Sudah memiliki akun?

                        <a href="{{ route('login') }}"
                           class="font-semibold text-blue-600 hover:text-blue-700 hover:underline">

                            Login Sekarang

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

</x-guest-layout>