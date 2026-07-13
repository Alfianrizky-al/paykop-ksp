<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
        content="{{ csrf_token() }}">

    <title>
        {{ config('app.name', 'Koperasi Payroll') }}
    </title>

    <!-- Google Font -->
    <link rel="preconnect"
        href="https://fonts.googleapis.com">

    <link rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="font-[Inter] antialiased bg-gray-100 text-gray-800">

    <div class="min-h-screen flex flex-col">

        <!-- Navigation -->
        @include('layouts.navigation')

        <!-- Header -->
        @isset($header)

            <header class="bg-white shadow-sm border-b border-gray-200">

                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">

                    {{ $header }}

                </div>

            </header>

        @endisset

        <!-- Main Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto">

            {{-- Support Blade Section --}}
            @yield('content')

            {{-- Support Breeze Slot --}}
            {{ $slot ?? '' }}

        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 py-4">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="flex flex-col md:flex-row items-center justify-between gap-2">

                    <div class="text-sm text-gray-500">
                        © {{ date('Y') }} Koperasi Payroll System
                    </div>

                    <div class="text-sm text-gray-400">
                        Sistem Informasi Penggajian & Kredit Koperasi
                    </div>

                </div>

            </div>

        </footer>

    </div>

</body>

</html>