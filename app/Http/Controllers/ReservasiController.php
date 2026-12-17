<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Kendaraan;
use App\Models\RiwayatStatusReservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    // Menampilkan form reservasi
    public function create()
    {
        $kendaraans = Kendaraan::where('user_id', Auth::id())
            ->get();

        return view('customer.reservasi.create', compact('kendaraans'));
    }

    // Menyimpan reservasi
    public function store(Request $request)
    {
        $request->validate([
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'jenis_service' => 'required|string|max:150',
            'keluhan' => 'required|string',
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'jam_reservasi' => 'required|date_format:H:i',
        ]);

        // Memastikan kendaraan milik customer yang login
        $kendaraan = Kendaraan::where('user_id', Auth::id())
            ->findOrFail($request->kendaraan_id);

        // Menyimpan reservasi
        $reservasi = Reservasi::create([
            'user_id' => Auth::id(),
            'kendaraan_id' => $kendaraan->id,
            'jenis_service' => $request->jenis_service,
            'keluhan' => $request->keluhan,
            'tanggal_reservasi' => $request->tanggal_reservasi,
            'jam_reservasi' => $request->jam_reservasi,
            'status' => 'menunggu',
        ]);

        // Menyimpan riwayat status awal
        RiwayatStatusReservasi::create([
            'reservasi_id' => $reservasi->id,
            'user_id' => Auth::id(),
            'status' => 'menunggu',
            'keterangan' => 'Customer mengirim reservasi.',
        ]);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Reservasi berhasil dikirim. Menunggu konfirmasi admin.');
    }

    // Menampilkan riwayat reservasi customer
    public function index()
    {
        $reservasis = Reservasi::with('kendaraan')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('customer.reservasi.index', compact('reservasis'));
    }

    // Melihat detail dan riwayat status
    public function show($id)
    {
        $reservasi = Reservasi::with([
            'kendaraan',
            'riwayatStatus'
        ])
        ->where('user_id', Auth::id())
        ->findOrFail($id);

        return view('customer.reservasi.show', compact('reservasi'));
    }
}