<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    // Menampilkan semua kendaraan customer
    public function index()
    {
        $kendaraans = Kendaraan::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('customer.kendaraan.index', compact('kendaraans'));
    }

    // Menampilkan form tambah kendaraan
    public function create()
    {
        return view('customer.kendaraan.create');
    }

    // Menyimpan kendaraan
    public function store(Request $request)
    {
        $request->validate([
            'merk' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'tahun' => 'nullable|digits:4',
            'plat_nomor' => 'required|string|max:15|unique:kendaraans,plat_nomor',
            'warna' => 'nullable|string|max:50',
        ]);

        Kendaraan::create([
            'user_id' => Auth::id(),
            'merk' => $request->merk,
            'model' => $request->model,
            'tahun' => $request->tahun,
            'plat_nomor' => strtoupper($request->plat_nomor),
            'warna' => $request->warna,
        ]);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $kendaraan = Kendaraan::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('customer.kendaraan.edit', compact('kendaraan'));
    }

    // Mengupdate kendaraan
    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::where('user_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'merk' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'tahun' => 'nullable|digits:4',
            'plat_nomor' => [
                'required',
                'string',
                'max:15',
                Rule::unique('kendaraans', 'plat_nomor')
                    ->ignore($kendaraan->id),
            ],
            'warna' => 'nullable|string|max:50',
        ]);

        $kendaraan->update([
            'merk' => $request->merk,
            'model' => $request->model,
            'tahun' => $request->tahun,
            'plat_nomor' => strtoupper($request->plat_nomor),
            'warna' => $request->warna,
        ]);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    // Menghapus kendaraan
    public function destroy($id)
    {
        $kendaraan = Kendaraan::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($kendaraan->reservasis()->exists()) {
            return back()->with('error',
                'Kendaraan tidak dapat dihapus karena memiliki riwayat reservasi.');
        }

        $kendaraan->delete();

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }
}