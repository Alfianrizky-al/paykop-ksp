<section class="max-w-4xl">

    <!-- HEADER -->
    <div class="mb-8">

        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold mb-4">

            <div class="w-2 h-2 rounded-full bg-blue-600"></div>

            Account Settings

        </div>

        <h2 class="text-3xl font-bold text-gray-900">
            Informasi Profile
        </h2>

        <p class="mt-3 text-sm md:text-base text-gray-500 leading-relaxed">
            Update informasi akun dan alamat email Anda
            dengan tampilan modern dan aman.
        </p>

    </div>

    <!-- SEND VERIFICATION -->
    <form id="send-verification"
          method="post"
          action="{{ route('verification.send') }}">

        @csrf

    </form>

    <!-- CARD -->
    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">

        <!-- TOP -->
        <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center shadow-lg">

                    <svg class="w-7 h-7"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>

                </div>

                <div>

                    <h3 class="text-xl font-bold text-gray-900">
                        Profile User
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Kelola data personal akun Anda
                    </p>

                </div>

            </div>

        </div>

        <!-- FORM -->
        <form method="post"
              action="{{ route('profile.update') }}"
              class="p-6 md:p-8 space-y-7">

            @csrf
            @method('patch')

            <!-- NAME -->
            <div>

                <label for="name"
                       class="block text-sm font-semibold text-gray-700 mb-3">

                    Nama Lengkap

                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                        <svg class="w-5 h-5 text-gray-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804"/>
                        </svg>

                    </div>

                    <x-text-input id="name"
                                  name="name"
                                  type="text"
                                  class="block w-full rounded-2xl border border-gray-200 bg-gray-50 pl-12 pr-4 py-3.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-all"
                                  :value="old('name', $user->name)"
                                  required
                                  autofocus
                                  autocomplete="name" />

                </div>

                <x-input-error class="mt-2"
                               :messages="$errors->get('name')" />

            </div>

            <!-- EMAIL -->
            <div>

                <label for="email"
                       class="block text-sm font-semibold text-gray-700 mb-3">

                    Email Address

                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">

                        <svg class="w-5 h-5 text-gray-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M16 12H8m8 0l-8-5m8 5l-8 5"/>
                        </svg>

                    </div>

                    <x-text-input id="email"
                                  name="email"
                                  type="email"
                                  class="block w-full rounded-2xl border border-gray-200 bg-gray-50 pl-12 pr-4 py-3.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-all"
                                  :value="old('email', $user->email)"
                                  required
                                  autocomplete="username" />

                </div>

                <x-input-error class="mt-2"
                               :messages="$errors->get('email')" />

                <!-- VERIFICATION -->
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

                    <div class="mt-5 rounded-2xl border border-yellow-200 bg-yellow-50 p-5">

                        <div class="flex items-start gap-3">

                            <div class="w-10 h-10 rounded-2xl bg-yellow-100 flex items-center justify-center">

                                <svg class="w-5 h-5 text-yellow-600"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M13 16h-1v-4h-1m1-4h.01"/>
                                </svg>

                            </div>

                            <div class="flex-1">

                                <p class="text-sm font-semibold text-yellow-700">

                                    Email belum diverifikasi

                                </p>

                                <p class="text-sm text-yellow-600 mt-1">

                                    Silahkan verifikasi email untuk meningkatkan keamanan akun.

                                </p>

                                <button form="send-verification"
                                        class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold shadow-sm transition-all duration-300">

                                    Kirim Ulang Verifikasi

                                </button>

                                @if (session('status') === 'verification-link-sent')

                                    <div class="mt-4 rounded-xl bg-green-100 border border-green-200 px-4 py-3 text-sm text-green-700">

                                        Link verifikasi baru berhasil dikirim ke email Anda.

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                @endif

            </div>

            <!-- ACTION -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-4 pt-2">

                <x-primary-button class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-3 text-sm font-semibold text-white shadow-xl hover:scale-[1.02] transition-all duration-300 border-0">

                    Simpan Perubahan

                </x-primary-button>

                @if (session('status') === 'profile-updated')

                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2500)"
                        class="text-sm text-green-600 font-semibold"
                    >

                        Profile berhasil diperbarui.

                    </p>

                @endif

            </div>

        </form>

    </div>

</section>