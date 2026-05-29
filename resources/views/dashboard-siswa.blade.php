@extends('layouts.siswa')

@section('content')

<div class="space-y-8">

    <!-- Welcome -->
    <div
        class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 p-8 text-white shadow-2xl">

        <div class="absolute top-0 right-0 w-72 h-72 bg-white/5 rounded-full blur-3xl"></div>

        <div class="relative z-10 flex items-center justify-between flex-wrap gap-6">

            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-slate-400 mb-3">
                    Dashboard Siswa
                </p>

                <h1 class="text-4xl font-bold leading-tight">
                    Selamat Datang,
                    <span class="text-slate-200">
                        {{ auth()->user()->name }}
                    </span>
                </h1>

                <p class="mt-4 text-slate-300 max-w-xl leading-relaxed">
                    Pantau kehadiran, lihat riwayat absensi, dan kelola akun siswa
                    dengan tampilan yang modern dan nyaman digunakan.
                </p>
            </div>

            <!-- Profile -->
            <div
                class="bg-white/10 backdrop-blur-xl border border-white/10 rounded-3xl p-5 min-w-[220px] shadow-xl">

                <div class="flex items-center gap-4">

                    <div
                        class="w-16 h-16 rounded-2xl bg-white text-slate-900 flex items-center justify-center text-2xl font-bold shadow-lg">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold">
                            {{ auth()->user()->name }}
                        </h2>

                        <p class="text-sm text-slate-300">
                            Siswa Active
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <!-- Card -->
        <div
            class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-xl transition-all duration-300">

            <div class="flex items-center justify-between mb-5">

                <div
                    class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-7 h-7"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0" />
                    </svg>
                </div>

                <span class="text-xs font-medium text-slate-400">
                    Bulan Ini
                </span>
            </div>

            <h2 class="text-3xl font-bold text-slate-900">
                24
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Total Kehadiran
            </p>
        </div>

        <!-- Card -->
        <div
            class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-xl transition-all duration-300">

            <div class="flex items-center justify-between mb-5">

                <div
                    class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-7 h-7"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>

                <span class="text-xs font-medium text-slate-400">
                    Data
                </span>
            </div>

            <h2 class="text-3xl font-bold text-slate-900">
                2
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Izin / Sakit
            </p>
        </div>

        <!-- Card -->
        <div
            class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-xl transition-all duration-300">

            <div class="flex items-center justify-between mb-5">

                <div
                    class="w-14 h-14 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-7 h-7"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0" />
                    </svg>
                </div>

                <span class="text-xs font-medium text-slate-400">
                    Bulan Ini
                </span>
            </div>

            <h2 class="text-3xl font-bold text-slate-900">
                0
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Alpha
            </p>
        </div>

        <!-- Card -->
        <div
            class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-xl transition-all duration-300">

            <div class="flex items-center justify-between mb-5">

                <div
                    class="w-14 h-14 rounded-2xl bg-violet-100 text-violet-600 flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-7 h-7"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0" />
                    </svg>
                </div>

                <span class="text-xs font-medium text-slate-400">
                    Status
                </span>
            </div>

            <h2 class="text-3xl font-bold text-slate-900">
                Aktif
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Akun Siswa
            </p>
        </div>

    </div>

    <!-- Activity -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Riwayat -->
        <div class="xl:col-span-2 bg-white rounded-3xl border border-slate-200 shadow-sm">

            <div class="p-6 border-b border-slate-100">
                <h2 class="text-xl font-bold text-slate-900">
                    Aktivitas Terbaru
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Riwayat aktivitas absensi terbaru siswa
                </p>
            </div>

            <div class="divide-y divide-slate-100">

                <div class="flex items-center justify-between p-6">

                    <div class="flex items-center gap-4">

                        <div
                            class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center">

                            ✓
                        </div>

                        <div>
                            <h3 class="font-semibold text-slate-800">
                                Berhasil Absensi
                            </h3>

                            <p class="text-sm text-slate-500">
                                Hari ini • 07:15 WIB
                            </p>
                        </div>
                    </div>

                    <span
                        class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-medium">
                        Hadir
                    </span>
                </div>

                <div class="flex items-center justify-between p-6">

                    <div class="flex items-center gap-4">

                        <div
                            class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center">

                            ⏱
                        </div>

                        <div>
                            <h3 class="font-semibold text-slate-800">
                                Login Sistem
                            </h3>

                            <p class="text-sm text-slate-500">
                                Hari ini • 06:58 WIB
                            </p>
                        </div>
                    </div>

                    <span
                        class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium">
                        Sistem
                    </span>
                </div>

            </div>
        </div>

        <!-- Info -->
        <div
            class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-3xl p-6 text-white shadow-2xl">

            <h2 class="text-xl font-bold mb-4">
                Informasi
            </h2>

            <div class="space-y-4 text-sm text-slate-300 leading-relaxed">

                <p>
                    Jangan lupa melakukan absensi setiap hari sebelum jam masuk sekolah.
                </p>

                <p>
                    Pastikan data profil dan akun selalu diperbarui untuk keamanan sistem.
                </p>

            </div>

            <div class="mt-8">
                <a href="{{ route('absensi.siswa') }}"
                    class="inline-flex items-center gap-2 bg-white text-slate-900 px-5 py-3 rounded-2xl font-semibold hover:scale-105 transition-all duration-300">

                    Buka Absensi

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

        </div>

    </div>

</div>

@endsection