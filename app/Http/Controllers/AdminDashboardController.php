<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $totalReservasi = Reservasi::count();

        $menunggu = Reservasi::where('status', 'menunggu')->count();

        $diterima = Reservasi::where('status', 'diterima')->count();

        $inProgress = Reservasi::where('status', 'in_progress')->count();

        $selesai = Reservasi::where('status', 'selesai')->count();

        $reservasiTerbaru = Reservasi::with([
            'user',
            'kendaraan'
        ])->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalReservasi',
            'menunggu',
            'diterima',
            'inProgress',
            'selesai',
            'reservasiTerbaru'
        ));
    }
}