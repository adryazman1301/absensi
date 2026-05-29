@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="mb-8">
        <p class="text-xs font-semibold tracking-[0.15em] uppercase text-amber-600 mb-2 flex items-center gap-2">
            <span class="block w-4 h-px bg-amber-600"></span>
            Overview
        </p>
        <h1 class="text-3xl font-semibold text-slate-900 tracking-tight mb-1.5">Dashboard</h1>
        <p class="text-slate-400 text-sm font-light">Ringkasan aktivitas, absensi, dan laporan dalam satu tampilan.</p>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

        {{-- Kehadiran --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col gap-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.1em] text-slate-400 mb-1">Kehadiran Hari Ini</p>
                    <p class="text-4xl font-semibold text-slate-900 tracking-tight">87<span class="text-2xl text-slate-300">%</span></p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div>
                <div class="w-full bg-slate-100 rounded-full h-1.5 mb-2">
                    <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 87%"></div>
                </div>
                <p class="text-xs text-slate-400">Dari 120 siswa terdaftar</p>
            </div>
        </div>

        {{-- Total Siswa --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col gap-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.1em] text-slate-400 mb-1">Total Siswa</p>
                    <p class="text-4xl font-semibold text-slate-900 tracking-tight">120</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                </div>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="inline-flex items-center gap-1 text-xs text-emerald-600 font-medium">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5L12 3m0 0l7.5 7.5M12 3v18"/></svg>
                    +3 siswa baru
                </span>
                <span class="text-xs text-slate-300">·</span>
                <span class="text-xs text-slate-400">bulan ini</span>
            </div>
        </div>

        {{-- Notifikasi --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col gap-4">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.1em] text-slate-400 mb-1">Notif Baru</p>
                    <p class="text-4xl font-semibold text-slate-900 tracking-tight">3</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center flex-shrink-0 relative">
                    <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                    </svg>
                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-amber-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center">3</span>
                </div>
            </div>
            <p class="text-xs text-slate-400">Cek permohonan izin dan sakit yang menunggu.</p>
        </div>

    </div>

    {{-- Bottom Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Rekap Absensi --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <div>
                    <p class="text-sm font-semibold text-slate-800">Rekap Absensi Minggu Ini</p>
                    <p class="text-xs text-slate-400 mt-0.5">Senin – Jumat</p>
                </div>
                <a href="{{ route('admin.absensi') }}" class="text-xs font-medium text-amber-600 hover:text-amber-700 transition flex items-center gap-1">
                    Lihat semua
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    @foreach([['Senin','104','10','4','2'],['Selasa','98','14','5','3'],['Rabu','108','7','3','2'],['Kamis','112','5','2','1'],['Jumat','101','11','5','3']] as $row)
                    <div class="flex items-center gap-4">
                        <span class="text-xs text-slate-400 w-12 flex-shrink-0">{{ $row[0] }}</span>
                        <div class="flex-1 flex gap-1 h-6">
                            <div class="bg-emerald-100 rounded flex items-center justify-center" style="width: {{ round($row[1]/120*100) }}%">
                                <span class="text-[10px] font-medium text-emerald-700 px-1">{{ $row[1] }}</span>
                            </div>
                            <div class="bg-blue-100 rounded flex items-center justify-center" style="width: {{ round($row[2]/120*100) }}%">
                                <span class="text-[10px] font-medium text-blue-600 px-1">{{ $row[2] }}</span>
                            </div>
                            <div class="bg-amber-100 rounded flex items-center justify-center" style="width: {{ round($row[3]/120*100) }}%">
                                <span class="text-[10px] font-medium text-amber-600 px-1">{{ $row[3] }}</span>
                            </div>
                            <div class="bg-red-100 rounded flex items-center justify-center" style="width: {{ round($row[4]/120*100) }}%">
                                <span class="text-[10px] font-medium text-red-600 px-1">{{ $row[4] }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="flex items-center gap-4 mt-5 pt-4 border-t border-slate-100">
                    <span class="flex items-center gap-1.5 text-xs text-slate-500"><span class="w-2.5 h-2.5 rounded-sm bg-emerald-400 inline-block"></span>Hadir</span>
                    <span class="flex items-center gap-1.5 text-xs text-slate-500"><span class="w-2.5 h-2.5 rounded-sm bg-blue-400 inline-block"></span>Izin</span>
                    <span class="flex items-center gap-1.5 text-xs text-slate-500"><span class="w-2.5 h-2.5 rounded-sm bg-amber-400 inline-block"></span>Sakit</span>
                    <span class="flex items-center gap-1.5 text-xs text-slate-500"><span class="w-2.5 h-2.5 rounded-sm bg-red-400 inline-block"></span>Alpha</span>
                </div>
            </div>
        </div>

        {{-- Aktivitas Terbaru --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <p class="text-sm font-semibold text-slate-800">Aktivitas Terbaru</p>
                <p class="text-xs text-slate-400 mt-0.5">Hari ini</p>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach([
                    ['Andi Saputra','Absen masuk','07:12','emerald'],
                    ['Rina Dewi','Permohonan izin','07:30','blue'],
                    ['Budi Santoso','Absen masuk','07:45','emerald'],
                    ['Sari Wulan','Keterangan sakit','08:10','amber'],
                    ['Dani Pratama','Absen masuk','08:20','emerald'],
                ] as $act)
                <div class="flex items-center gap-3 px-6 py-3.5">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 text-xs font-semibold flex items-center justify-center flex-shrink-0">
                        {{ strtoupper(substr($act[0], 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-medium text-slate-800 truncate">{{ $act[0] }}</p>
                        <p class="text-xs text-slate-400">{{ $act[1] }}</p>
                    </div>
                    <span class="text-[11px] text-slate-300 tabular-nums flex-shrink-0">{{ $act[2] }}</span>
                </div>
                @endforeach
            </div>
            <div class="px-6 py-3 border-t border-slate-100 bg-slate-50/50">
                <a href="{{ route('admin.absensi') }}" class="text-xs font-medium text-amber-600 hover:text-amber-700 transition flex items-center gap-1">
                    Lihat semua aktivitas
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>

    </div>

</div>

@endsection