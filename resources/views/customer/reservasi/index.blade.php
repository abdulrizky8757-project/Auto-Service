
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Reservasi</title>
</head>
<body style="font-family:Arial;background:#f1f5f9;padding:30px;">

<h2>Riwayat Pemesanan Service</h2>

<table width="100%" border="1" cellpadding="10"
       cellspacing="0" style="background:white;border-collapse:collapse;">
    <tr style="background:#2563eb;color:white;">
        <th>No</th>
        <th>Kendaraan</th>
        <th>Jenis Service</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Status</th>
        <th>Detail</th>
    </tr>

    @forelse($reservasis as $reservasi)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                {{ $reservasi->kendaraan->merk }}
                {{ $reservasi->kendaraan->model }}
            </td>
            <td>{{ $reservasi->jenis_service }}</td>
            <td>{{ $reservasi->tanggal_reservasi }}</td>
            <td>{{ $reservasi->jam_reservasi }}</td>
            <td>{{ $reservasi->status }}</td>
            <td>
                <a href="{{ route('reservasi.show', $reservasi->id) }}">
                    Detail
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" align="center">
                Belum ada reservasi.
            </td>
        </tr>
    @endforelse
</table>

<br>
<a href="{{ route('customer.dashboard') }}">Kembali ke Dashboard</a>

</body>
</html>
