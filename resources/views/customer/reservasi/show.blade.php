
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Reservasi</title>
</head>
<body style="font-family:Arial;padding:30px;">

<h2>Detail Reservasi</h2>

<p><b>Kendaraan:</b>
    {{ $reservasi->kendaraan->merk }}
    {{ $reservasi->kendaraan->model }}
</p>

<p><b>Plat Nomor:</b>
    {{ $reservasi->kendaraan->plat_nomor }}
</p>

<p><b>Jenis Service:</b> {{ $reservasi->jenis_service }}</p>

<p><b>Keluhan:</b> {{ $reservasi->keluhan }}</p>

<p><b>Tanggal:</b> {{ $reservasi->tanggal_reservasi }}</p>

<p><b>Jam:</b> {{ $reservasi->jam_reservasi }}</p>

<p><b>Status:</b> {{ $reservasi->status }}</p>

<p><b>Catatan Admin:</b>
    {{ $reservasi->catatan_admin ?? '-' }}
</p>

<h3>Riwayat Status</h3>

@forelse($reservasi->riwayatStatus as $riwayat)
    <div style="padding:10px;border-bottom:1px solid #ddd;">
        <b>{{ $riwayat->status }}</b>
        <p>{{ $riwayat->keterangan }}</p>
        <small>{{ $riwayat->created_at }}</small>
    </div>
@empty
    <p>Belum ada riwayat status.</p>
@endforelse

<br>
<a href="{{ route('reservasi.index') }}">Kembali</a>

</body>
</html>
