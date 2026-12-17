<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\RiwayatStatusReservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminReservasiController extends Controller
{
    // Daftar semua reservasi
    public function index()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $reservasis = Reservasi::with([
            'user',
            'kendaraan'
        ])->latest()->get();

        return view('admin.reservasi.index', compact('reservasis'));
    }

    // Detail reservasi
    public function show($id)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $reservasi = Reservasi::with([
            'user',
            'kendaraan',
            'riwayatStatus'
        ])->findOrFail($id);

        return view('admin.reservasi.show', compact('reservasi'));
    }

    // Mengubah status reservasi
    public function updateStatus(Request $request, $id)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'diterima',
                    'ditolak',
                    'in_progress',
                    'selesai'
                ])
            ],
            'catatan_admin' => 'nullable|string',
        ]);

        $reservasi = Reservasi::findOrFail($id);

        $statusLama = $reservasi->status;
        $statusBaru = $request->status;

        // Validasi alur perubahan status
        $alur = [
            'menunggu' => ['diterima', 'ditolak'],
            'diterima' => ['in_progress'],
            'in_progress' => ['selesai'],
            'ditolak' => [],
            'selesai' => [],
        ];

        if (!in_array($statusBaru, $alur[$statusLama] ?? [])) {
            return back()->with('error',
                'Perubahan status tidak sesuai alur reservasi.');
        }

        $reservasi->update([
            'status' => $statusBaru,
            'catatan_admin' => $request->catatan_admin,
        ]);

        RiwayatStatusReservasi::create([
            'reservasi_id' => $reservasi->id,
            'user_id' => Auth::id(),
            'status' => $statusBaru,
            'keterangan' => $request->catatan_admin
                ?? "Status berubah dari {$statusLama} menjadi {$statusBaru}.",
        ]);

        return redirect()->route('admin.reservasi.index')
            ->with('success', 'Status reservasi berhasil diperbarui.');
    }
}