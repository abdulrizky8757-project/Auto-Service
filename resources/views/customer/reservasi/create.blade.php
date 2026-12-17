
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Service Kendaraan</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error { color: red; }
    </style>
</head>
<body>

<div class="container">

    <h2>Form Pemesanan Service</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if($kendaraans->isEmpty())
        <p>Anda belum memiliki kendaraan.</p>
        <a href="{{ route('kendaraan.create') }}">
            Tambahkan kendaraan terlebih dahulu
        </a>
    @else

    <form action="{{ route('reservasi.store') }}" method="POST">
        @csrf

        <label>Pilih Kendaraan</label>
        <select name="kendaraan_id" required>
            <option value="">-- Pilih Kendaraan --</option>

            @foreach($kendaraans as $kendaraan)
                <option value="{{ $kendaraan->id }}"
                    {{ old('kendaraan_id') == $kendaraan->id ? 'selected' : '' }}>
                    {{ $kendaraan->merk }}
                    {{ $kendaraan->model }}
                    - {{ $kendaraan->plat_nomor }}
                </option>
            @endforeach
        </select>

        <label>Jenis Service</label>
        <input type="text" name="jenis_service"
            value="{{ old('jenis_service') }}"
            placeholder="Contoh: Ganti oli, tune up, servis rem"
            required>

        <label>Keluhan Kendaraan</label>
        <textarea name="keluhan" rows="4"
            placeholder="Jelaskan keluhan kendaraan Anda..."
            required>{{ old('keluhan') }}</textarea>

        <label>Tanggal Reservasi</label>
        <input type="date" name="tanggal_reservasi"
            min="{{ date('Y-m-d') }}"
            value="{{ old('tanggal_reservasi') }}"
            required>

        <label>Jam Reservasi</label>
        <input type="time" name="jam_reservasi"
            value="{{ old('jam_reservasi') }}"
            required>

        <button type="submit">Kirim Reservasi</button>

    </form>

    @endif

    <br>
    <a href="{{ route('customer.dashboard') }}">Kembali ke Dashboard</a>

</div>
</body>
</html>
