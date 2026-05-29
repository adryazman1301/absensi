@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="mb-7">
        <p class="text-xs font-semibold tracking-[0.15em] uppercase text-amber-600 mb-2 flex items-center gap-2">
            <span class="block w-4 h-px bg-amber-600"></span>
            Monitoring
        </p>
        <h1 class="font-semibold text-slate-900 tracking-tight text-3xl mb-1.5">
            Data Absensi
        </h1>
        <p class="text-slate-400 text-sm font-light">
            Monitoring absensi seluruh siswa
        </p>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

        {{-- Toolbar --}}
        <div class="flex items-center justify-between gap-4 px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex-wrap">
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span>Tampilkan</span>
                <select class="text-sm text-slate-700 bg-white border border-slate-200 rounded-lg px-3 py-1.5 outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-50 transition">
                    <option>10</option>
                    <option>25</option>
                    <option>50</option>
                </select>
                <span>data</span>
            </div>
            <div class="relative">
                <input type="search" placeholder="Cari siswa atau status..."
                    class="text-sm text-slate-700 bg-white border border-slate-200 rounded-lg pl-3 pr-9 py-1.5 w-56 outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-50 transition placeholder:text-slate-300" />
                <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18.5a7.5 7.5 0 006.15-3.35z"/>
                </svg>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/40">
                        <th class="text-left px-6 py-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-slate-400 w-8">No</th>
                        <th class="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-slate-400">Nama Siswa</th>
                        <th class="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-slate-400">Tanggal</th>
                        <th class="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-slate-400">Status</th>
                        <th class="text-left px-4 py-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-slate-400 pr-6">Jam Masuk</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($absensis as $absen)

                        @php
                            $status = $absen->status;
                            $badgeClass = match($status) {
                                'Hadir'  => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/60',
                                'Izin'   => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/60',
                                'Sakit'  => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/60',
                                'Alpha'  => 'bg-red-50 text-red-700 ring-1 ring-red-200/60',
                                default  => 'bg-slate-100 text-slate-600 ring-1 ring-slate-200/60',
                            };
                            $dotClass = match($status) {
                                'Hadir'  => 'bg-emerald-500',
                                'Izin'   => 'bg-blue-500',
                                'Sakit'  => 'bg-amber-500',
                                'Alpha'  => 'bg-red-500',
                                default  => 'bg-slate-400',
                            };
                        @endphp

                        <tr class="hover:bg-slate-50/70 transition-colors group">

                            <td class="px-6 py-3.5 text-slate-300 text-xs tabular-nums">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center text-xs font-semibold flex-shrink-0 group-hover:bg-slate-200 transition-colors">
                                        {{ strtoupper(substr($absen->user->name ?? '?', 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-slate-800 text-[13.5px]">
                                        {{ $absen->user->name ?? '—' }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-4 py-3.5 text-slate-500 text-[13px]">
                                {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d M Y') }}
                            </td>

                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11.5px] font-medium {{ $badgeClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></span>
                                    {{ $status }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5 pr-6 text-slate-500 text-[13px] tabular-nums">
                                @if($absen->jam_masuk)
                                    {{ $absen->jam_masuk }}
                                @else
                                    <span class="text-slate-300 italic text-xs">—</span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <svg class="w-10 h-10 text-slate-200 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                                <p class="text-slate-400 text-sm">Belum ada data absensi</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        @if(method_exists($absensis, 'links'))
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/40 flex items-center justify-between gap-4 flex-wrap">
            <p class="text-xs text-slate-400">
                Menampilkan {{ $absensis->firstItem() ?? 0 }}–{{ $absensis->lastItem() ?? 0 }} dari {{ $absensis->total() }} data
            </p>
            {{ $absensis->links() }}
        </div>
        @endif

    </div>

</div>

@endsection