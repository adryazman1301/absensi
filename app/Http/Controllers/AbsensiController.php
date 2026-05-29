<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('absensi.index', compact('absensis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'status' => 'required',
            'latitude' => 'nullable',
            'longitude' => 'nullable',
            'lokasi' => 'nullable|string'
        ]);

        // cek apakah hari ini sudah absen
        $cek = Absensi::where('user_id', auth()->id())
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        if ($cek) {
            return back()->with('error', 'Kamu sudah melakukan absensi hari ini.');
        }

        Absensi::create([
            'user_id' => auth()->id(),
            'tanggal' => now()->toDateString(),
            'jam_masuk' => now()->format('H:i'),
            'status' => $request->status,

            // lokasi
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'lokasi' => $request->lokasi,
        ]);

        return back()->with('success', 'Absensi berhasil ditambahkan.');
    }

    public function admin()
    {
        $absensis = Absensi::with('user')
            ->latest()
            ->get();

        return view('admin.absensi', compact('absensis'));
    }
}