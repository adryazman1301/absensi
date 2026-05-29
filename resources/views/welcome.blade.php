<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f8fafc] text-slate-900 antialiased">

    <div class="min-h-screen flex items-center justify-center px-6">

        <!-- Box -->
        <div class="w-full max-w-md rounded-[32px] border border-slate-200 bg-white p-10 shadow-[0_10px_40px_rgba(15,23,42,0.05)]">

            <!-- Logo -->
            <div class="mb-10 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-900 text-white">
                    A
                </div>

                <h1 class="mt-5 text-2xl font-semibold tracking-tight text-slate-900">
                    AbsensiApp
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Sistem absensi modern sederhana
                </p>
            </div>

            <!-- Button -->
            <div class="space-y-3">

                @if (Route::has('login'))

                    @auth

                        <a href="{{ url('/dashboard') }}"
                            class="flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-black">
                            Dashboard
                        </a>

                    @else

                        <a href="{{ route('login') }}"
                            class="flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-700 transition hover:border-slate-900 hover:text-slate-900">
                            Login
                        </a>

                        @if (Route::has('register'))

                            <a href="{{ route('register') }}"
                                class="flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-black">
                                Register
                            </a>

                        @endif

                    @endauth

                @endif

            </div>

        </div>

    </div>

</body>

</html>