@extends('layouts.siswa')

@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:ital,wght@0,300;0,500;1,300&display=swap');

        .dash-wrap {
            font-family: 'DM Sans', sans-serif;
            padding: 1.5rem 0;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: #ffffff;
            border: 0.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem 1.1rem;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .stat-card .stat-num {
            font-size: 26px;
            font-weight: 500;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: 12px;
            color: #64748b;
            letter-spacing: 0.02em;
        }

        .stat-card .stat-icon {
            font-size: 18px;
            margin-bottom: 6px;
        }

        .stat-hadir .stat-num,
        .stat-hadir .stat-icon {
            color: #1B7A4E;
        }

        .stat-izin .stat-num,
        .stat-izin .stat-icon {
            color: #1A5FA8;
        }

        .stat-sakit .stat-num,
        .stat-sakit .stat-icon {
            color: #A06514;
        }

        .stat-alpha .stat-num,
        .stat-alpha .stat-icon {
            color: #A02B2B;
        }

        .progress-bar-wrap {
            height: 3px;
            background: #f1f5f9;
            border-radius: 99px;
            margin-top: 8px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            border-radius: 99px;
        }

        .main-card {
            background: #ffffff;
            border: 0.5px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 0.5px solid #e2e8f0;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .header-title {
            font-family: 'Fraunces', serif;
            font-size: 22px;
            font-weight: 500;
            color: #0f172a;
            margin: 0 0 2px;
            letter-spacing: -0.01em;
        }

        .header-sub {
            font-size: 13px;
            color: #64748b;
            font-weight: 300;
            margin: 0;
        }

        .filter-row {
            padding: 0.9rem 1.5rem;
            border-bottom: 0.5px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            background: #f8fafc;
        }

        .filter-label {
            font-size: 12px;
            color: #94a3b8;
            margin-right: 2px;
        }

        .filter-chip {
            font-size: 12px;
            padding: 5px 12px;
            border-radius: 999px;
            border: 0.5px solid #e2e8f0;
            background: #ffffff;
            color: #64748b;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.15s;
        }

        .filter-chip:hover {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
            table-layout: fixed;
        }

        thead th {
            text-align: left;
            padding: 11px 16px;
            font-size: 11.5px;
            font-weight: 500;
            color: #94a3b8;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            border-bottom: 0.5px solid #e2e8f0;
            background: #f8fafc;
        }

        thead th:nth-child(1) {
            width: 28%;
        }

        thead th:nth-child(2) {
            width: 22%;
        }

        thead th:nth-child(3) {
            width: 18%;
        }

        thead th:nth-child(4) {
            width: 22%;
        }

        thead th:nth-child(5) {
            width: 10%;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr {
            transition: background 0.12s;
        }

        tbody tr:hover {
            background: #EFF6FF;
        }

        tbody td {
            padding: 12px 16px;
            color: #0f172a;
            vertical-align: middle;
        }

        .date-main {
            font-weight: 500;
            font-size: 13.5px;
        }

        .date-day {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 1px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 500;
            letter-spacing: 0.01em;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }

        .badge-hadir {
            background: #E5F7EE;
            color: #1B7A4E;
        }

        .badge-hadir .badge-dot {
            background: #1B7A4E;
        }

        .badge-izin {
            background: #E6EFF9;
            color: #1A5FA8;
        }

        .badge-izin .badge-dot {
            background: #1A5FA8;
        }

        .badge-sakit {
            background: #FEF5E6;
            color: #A06514;
        }

        .badge-sakit .badge-dot {
            background: #A06514;
        }

        .badge-alpha {
            background: #FDEAEA;
            color: #A02B2B;
        }

        .badge-alpha .badge-dot {
            background: #A02B2B;
        }

        .time-cell {
            font-variant-numeric: tabular-nums;
        }

        .time-dash {
            color: #94a3b8;
            font-style: italic;
            font-size: 12px;
        }

        .lokasi-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
            font-size: 11px;
            font-weight: 500;
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .card-footer {
            padding: 10px 16px;
            border-top: 0.5px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }

        .footer-info {
            font-size: 12px;
            color: #94a3b8;
        }

        .empty-state {
            padding: 3rem;
            text-align: center;
            color: #94a3b8;
            font-size: 13.5px;
        }

        .empty-state svg {
            display: block;
            margin: 0 auto 10px;
            opacity: 0.35;
        }

        @media (max-width: 640px) {

            thead th:nth-child(5),
            tbody td:nth-child(5) {
                display: none;
            }
        }
    </style>

    <div class="max-w-5xl mx-auto dash-wrap">

        @php
            $total = $absensis->count();
            $hadir = $absensis->where('status', 'Hadir')->count();
            $izin = $absensis->where('status', 'Izin')->count();
            $sakit = $absensis->where('status', 'Sakit')->count();
            $alpha = $absensis->where('status', 'Alpha')->count();
            $pctHadir = $total > 0 ? round($hadir / $total * 100) : 0;
            $pctIzin = $total > 0 ? round($izin / $total * 100) : 0;
            $pctSakit = $total > 0 ? round($sakit / $total * 100) : 0;
            $pctAlpha = $total > 0 ? round($alpha / $total * 100) : 0;
        @endphp

        <div class="stat-grid">
            <div class="stat-card stat-hadir">
                <span class="stat-num">{{ $hadir }}</span>
                <span class="stat-label">Hadir</span>
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="width:{{ $pctHadir }}%; background:#1B7A4E"></div>
                </div>
            </div>

            <div class="stat-card stat-izin">
                <span class="stat-num">{{ $izin }}</span>
                <span class="stat-label">Izin</span>
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="width:{{ $pctIzin }}%; background:#1A5FA8"></div>
                </div>
            </div>

            <div class="stat-card stat-sakit">
                <span class="stat-num">{{ $sakit }}</span>
                <span class="stat-label">Sakit</span>
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="width:{{ $pctSakit }}%; background:#A06514"></div>
                </div>
            </div>

            <div class="stat-card stat-alpha">
                <span class="stat-num">{{ $alpha }}</span>
                <span class="stat-label">Alpha</span>
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="width:{{ $pctAlpha }}%; background:#A02B2B"></div>
                </div>
            </div>
        </div>

        <div class="main-card">

            <div class="card-header">
                <div>
                    <h1 class="header-title">Absensi Siswa</h1>
                    <p class="header-sub">Kelola absensi harian siswa</p>
                </div>

                <form action="{{ route('absensi.store') }}" method="POST" class="flex items-center gap-2 flex-wrap">
                    @csrf

                    <input type="hidden" name="lokasi" id="lokasi">

                    <select name="status"
                        class="border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-300">
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                    </select>

                    <button type="submit" style="
                                            background:#0f172a;
                                            color:white;
                                            border:none;
                                            border-radius:10px;
                                            padding:10px 16px;
                                            font-size:13px;
                                            font-weight:500;
                                            cursor:pointer;
                                            transition:.2s;
                                        ">
                        Simpan Absensi
                    </button>
                </form>
            </div>

            @if(session('success'))
                <div
                    style="margin:1rem 1.5rem 0; background:#E5F7EE; color:#1B6B44; border:0.5px solid #A7DDBF; border-radius:8px; padding:10px 14px; font-size:13px;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div
                    style="margin:1rem 1.5rem 0; background:#FDEAEA; color:#A02B2B; border:0.5px solid #F5C0C0; border-radius:8px; padding:10px 14px; font-size:13px;">
                    {{ session('error') }}
                </div>
            @endif

            <div class="filter-row">
                <span class="filter-label">Filter:</span>

                <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}"
                    class="filter-chip {{ !request('status') ? 'active-chip' : '' }}"
                    style="{{ !request('status') ? 'background:#0f172a;color:#fff;border-color:#0f172a;' : '' }}">
                    Semua
                </a>

                @foreach(['Hadir', 'Izin', 'Sakit', 'Alpha'] as $s)
                    <a href="{{ request()->fullUrlWithQuery(['status' => $s]) }}" class="filter-chip"
                        style="{{ request('status') === $s ? 'background:#0f172a;color:#fff;border-color:#0f172a;' : '' }}">
                        {{ $s }}
                    </a>
                @endforeach
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Jam Masuk</th>
                            <th>Lokasi</th>
                            <th style="text-align:right">#</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($absensis as $absen)

                            @php
                                $badgeClass = match ($absen->status) {
                                    'Hadir' => 'badge-hadir',
                                    'Izin' => 'badge-izin',
                                    'Sakit' => 'badge-sakit',
                                    'Alpha' => 'badge-alpha',
                                    default => 'badge-hadir',
                                };

                                $tglFormatted = \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d M Y');
                                $hariName = \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('l');
                            @endphp

                            <tr>
                                <td>
                                    <div class="date-main">{{ $tglFormatted }}</div>
                                    <div class="date-day">{{ $hariName }}</div>
                                </td>

                                <td>
                                    <span class="badge {{ $badgeClass }}">
                                        <span class="badge-dot"></span>
                                        {{ $absen->status }}
                                    </span>
                                </td>

                                <td class="{{ $absen->jam_masuk ? 'time-cell' : 'time-dash' }}">
                                    {{ $absen->jam_masuk ?? '—' }}
                                </td>

                                <td>
                                    @if($absen->lokasi)
                                        <a href="{{ $absen->lokasi }}" target="_blank"
                                            style="color:#2563eb;text-decoration:none;font-size:12px;">
                                            Lihat Lokasi
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td style="text-align:right; color:#94a3b8; font-size:12px;">
                                    #{{ $loop->iteration }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        Belum ada data absensi
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer">
                <span class="footer-info">
                    Menampilkan {{ $absensis->firstItem() ?? 0 }}–{{ $absensis->lastItem() ?? 0 }}
                    dari {{ $absensis->total() ?? $absensis->count() }} data
                </span>
            </div>

        </div>

    </div>

    <script>

        document.addEventListener("DOMContentLoaded", function () {

            if (!navigator.geolocation) {
                alert("Browser tidak mendukung geolocation");
                return;
            }

            navigator.geolocation.getCurrentPosition(

                function (position) {

                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;

                    document.getElementById('lokasi').value =
                        'https://www.google.com/maps?q=' + lat + ',' + lng;

                    console.log("Lokasi berhasil:", lat, lng);
                },

                function (error) {

                    console.log(error);

                    switch (error.code) {

                        case error.PERMISSION_DENIED:
                            alert("Izin lokasi ditolak");
                            break;

                        case error.POSITION_UNAVAILABLE:
                            alert("Lokasi tidak tersedia");
                            break;

                        case error.TIMEOUT:
                            alert("Request lokasi timeout");
                            break;

                        default:
                            alert("Gagal mengambil lokasi");
                            break;
                    }

                },

                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }

            );

        });

    </script>

@endsection