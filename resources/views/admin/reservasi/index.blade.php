
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Reservasi Admin</title>
</head>
<body style="font-family:Arial;background:#f1f5f9;padding:30px;">

<h2>Data Reservasi Masuk</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<table width="100%" border="1" cellpadding="10"
       cellspacing="0" style="background:white;border-collapse:collapse;">

    <tr style="background:#2563eb;color:white;">
        <th>No</th>
        <th>Customer</th>
        <th>Kendaraan</th>
        <th>Jenis Service</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @forelse($reservasis as $reservasi)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $reservasi->user->nama }}</td>

        <td>
            {{ $reservasi->kendaraan->merk }}
            {{ $reservasi->kendaraan->model }}
            ({{ $reservasi->kendaraan->plat_nomor }})
        </td>

        <td>{{ $reservasi->jenis_service }}</td>
        <td>{{ $reservasi->tanggal_reservasi }}</td>
        <td>{{ $reservasi->jam_reservasi }}</td>
        <td>{{ $reservasi->status }}</td>

        <td>
            <a href="{{ route('admin.reservasi.show', $reservasi->id) }}">
                Periksa
            </a>
        </td>
    </tr>

    @empty
    <tr>
        <td colspan="8" align="center">
            Belum ada reservasi.
        </td>
    </tr>
    @endforelse

</table>

<br>

<a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>

</body>
</html>
