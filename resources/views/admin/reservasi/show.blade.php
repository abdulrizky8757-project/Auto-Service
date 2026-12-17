<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Reservasi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
            margin: 0;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        h2 {
            color: #1e293b;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
        }

        h3 {
            color: #2563eb;
            margin-top: 25px;
        }

        .data {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
        }

        .data p {
            margin: 12px 0;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 5px;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: bold;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            margin-top: 15px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .kembali {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 5px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
        }

        .riwayat {
            border-left: 3px solid #2563eb;
            padding: 10px 15px;
            margin: 15px 0;
            background: #f8fafc;
        }

        small {
            color: #64748b;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Detail Reservasi Customer</h2>

    {{-- Notifikasi berhasil --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Error validasi --}}
    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- DATA CUSTOMER --}}
    <h3>1. Data Customer</h3>

    <div class="data">
        <p>
            <b>Nama:</b>
            {{ $reservasi->user->nama }}
        </p>

        <p>
            <b>Email:</b>
            {{ $reservasi->user->email }}
        </p>

        <p>
            <b>No HP:</b>
            {{ $reservasi->user->no_hp }}
        </p>
    </div>

    {{-- DATA KENDARAAN --}}
    <h3>2. Data Kendaraan</h3>

    <div class="data">
        <p>
            <b>Merk:</b>
            {{ $reservasi->kendaraan->merk }}
        </p>

        <p>
            <b>Model:</b>
            {{ $reservasi->kendaraan->model }}
        </p>

        <p>
            <b>Plat Nomor:</b>
            {{ $reservasi->kendaraan->plat_nomor }}
        </p>

        <p>
            <b>Tahun:</b>
            {{ $reservasi->kendaraan->tahun }}
        </p>
    </div>

    {{-- DATA RESERVASI --}}
    <h3>3. Data Pemesanan Service</h3>

    <div class="data">
        <p>
            <b>Jenis Service:</b>
            {{ $reservasi->jenis_service }}
        </p>

        <p>
            <b>Keluhan:</b>
            {{ $reservasi->keluhan }}
        </p>

        <p>
            <b>Tanggal Reservasi:</b>
            {{ $reservasi->tanggal_reservasi }}
        </p>

        <p>
            <b>Jam Reservasi:</b>
            {{ $reservasi->jam_reservasi }}
        </p>

        <p>
            <b>Status Sekarang:</b>

            <span class="status">
                {{ strtoupper(str_replace('_', ' ', $reservasi->status)) }}
            </span>
        </p>

        <p>
            <b>Catatan Admin:</b>
            {{ $reservasi->catatan_admin ?? '-' }}
        </p>
    </div>

    <hr>

    {{-- UPDATE STATUS --}}
    <h3>4. Konfirmasi dan Update Status</h3>

    @php
        $statusSekarang = strtolower(
            str_replace(' ', '_', trim($reservasi->status))
        );

        $pilihanStatus = [
            'menunggu' => ['diterima', 'ditolak'],
            'diterima' => ['in_progress'],
            'in_progress' => ['selesai'],
            'ditolak' => [],
            'selesai' => [],
        ];

        $opsi = $pilihanStatus[$statusSekarang] ?? [];
    @endphp

    @if(count($opsi) > 0)

        <form
            action="{{ route('admin.reservasi.updateStatus', $reservasi->id) }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            <label for="status">Ubah Status Reservasi</label>

            <select name="status" id="status" required>

                <option value="">-- Pilih Status --</option>

                @foreach($opsi as $status)
                    <option value="{{ $status }}">
                        {{ strtoupper(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach

            </select>

            <label for="catatan_admin">Catatan Admin</label>

            <textarea
                name="catatan_admin"
                id="catatan_admin"
                rows="4"
                placeholder="Masukkan catatan untuk customer..."
            >{{ old('catatan_admin') }}</textarea>

            <button type="submit">
                Simpan Perubahan Status
            </button>

        </form>

    @else

        <div class="success">
            @if($statusSekarang == 'selesai')
                Reservasi ini sudah selesai dikerjakan.
            @elseif($statusSekarang == 'ditolak')
                Reservasi ini telah ditolak.
            @else
                Tidak ada perubahan status yang tersedia.
            @endif
        </div>

    @endif

    <hr>

    {{-- RIWAYAT STATUS --}}
    <h3>5. Riwayat Perubahan Status</h3>

    @forelse($reservasi->riwayatStatus as $riwayat)

        <div class="riwayat">

            <b>
                {{ strtoupper(str_replace('_', ' ', $riwayat->status)) }}
            </b>

            <p>
                {{ $riwayat->keterangan }}
            </p>

            <small>
                {{ $riwayat->created_at }}
            </small>

        </div>

    @empty

        <p>Belum ada riwayat perubahan status.</p>

    @endforelse

    <a href="{{ route('admin.reservasi.index') }}" class="kembali">
        Kembali ke Daftar Reservasi
    </a>

</div>

</body>
</html>
