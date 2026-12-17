<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $jumlahKendaraan = $user->kendaraans()->count();

        $jumlahReservasi = $user->reservasis()->count();

        $reservasiTerbaru = $user->reservasis()
            ->with('kendaraan')
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'user',
            'jumlahKendaraan',
            'jumlahReservasi',
            'reservasiTerbaru'
        ));
    }
}