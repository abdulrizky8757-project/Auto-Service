
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - AutoService</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-autoservice.png') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f1f5f9;
            color: #1e293b;
        }

        /* NAVBAR */
        .navbar {
            background: #1e293b;
            color: white;
            padding: 15px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            background: white;
            border-radius: 10px;
            padding: 4px;
        }

        .brand h3 {
            margin: 0;
            color: white;
            font-size: 22px;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .navbar-right span {
            font-size: 14px;
        }

        .btn-logout {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-logout:hover {
            background: #b91c1c;
        }

        /* CONTENT */
        .content {
            max-width: 1250px;
            margin: auto;
            padding: 30px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin: 0 0 10px;
            font-size: 26px;
        }

        .welcome p {
            color: #64748b;
            line-height: 1.6;
        }

        /* STATISTIC CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 18px;
            margin: 25px 0 30px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            border-left: 5px solid #2563eb;
        }

        .card h3 {
            color: #64748b;
            font-size: 14px;
            margin: 0 0 15px;
        }

        .card h2 {
            color: #2563eb;
            font-size: 30px;
            margin: 0;
        }

        .card p {
            color: #94a3b8;
            font-size: 12px;
            margin-bottom: 0;
        }

        .card.menunggu {
            border-left-color: #eab308;
        }

        .card.diterima {
            border-left-color: #2563eb;
        }

        .card.progress {
            border-left-color: #8b5cf6;
        }

        .card.selesai {
            border-left-color: #16a34a;
        }

        /* BUTTON */
        .btn-primary {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        /* TABLE */
        .table-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .table-header h3 {
            margin: 0;
            font-size: 19px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 800px;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:hover td {
            background: #f8fafc;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status.menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .status.diterima {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status.in_progress {
            background: #ede9fe;
            color: #6d28d9;
        }

        .status.selesai {
            background: #dcfce7;
            color: #166534;
        }

        .status.ditolak {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-detail {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 8px 13px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-detail:hover {
            background: #1d4ed8;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .navbar {
                padding: 15px 20px;
            }

            .content {
                padding: 20px 15px;
            }

            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .card {
                padding: 17px;
            }

            .card h2 {
                font-size: 25px;
            }

            .navbar-right {
                width: 100%;
                justify-content: space-between;
            }

            .table-section {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="brand">

        <img src="{{ asset('images/logo-autoservice.png') }}"
             alt="Logo AutoService">

        <h3>Admin AutoService</h3>

    </div>

    <div class="navbar-right">

        <span>
            Halo, <b>{{ Auth::user()->nama }}</b>
        </span>

        <form action="{{ route('logout') }}"
              method="POST"
              style="margin: 0;">

            @csrf

            <button type="submit" class="btn-logout">
                Logout
            </button>

        </form>

    </div>

</div>


<!-- CONTENT -->
<div class="content">

    <!-- WELCOME -->
    <div class="welcome">

        <h2>Dashboard Admin</h2>

        <p>
            Selamat datang di halaman pengelolaan
            service kendaraan AutoService.
        </p>

    </div>


    <!-- STATISTIK -->
    <div class="cards">

        <div class="card">

            <h3>Total Reservasi</h3>

            <h2>{{ $totalReservasi }}</h2>

            <p>Seluruh pemesanan</p>

        </div>

        <div class="card menunggu">

            <h3>Menunggu</h3>

            <h2>{{ $menunggu }}</h2>

            <p>Menunggu konfirmasi</p>

        </div>

        <div class="card diterima">

            <h3>Diterima</h3>

            <h2>{{ $diterima }}</h2>

            <p>Reservasi diterima</p>

        </div>

        <div class="card progress">

            <h3>In Progress</h3>

            <h2>{{ $inProgress }}</h2>

            <p>Sedang dikerjakan</p>

        </div>

        <div class="card selesai">

            <h3>Selesai</h3>

            <h2>{{ $selesai }}</h2>

            <p>Service selesai</p>

        </div>

    </div>


    <!-- TABEL RESERVASI -->
    <div class="table-section">

        <div class="table-header">

            <h3>Reservasi Terbaru</h3>

            <a href="{{ route('admin.reservasi.index') }}"
               class="btn-primary">

                Lihat Semua Reservasi

            </a>

        </div>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Customer</th>
                        <th>Kendaraan</th>
                        <th>Jenis Service</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($reservasiTerbaru as $reservasi)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $reservasi->user->nama }}
                            </td>

                            <td>
                                {{ $reservasi->kendaraan->merk }}
                                {{ $reservasi->kendaraan->model }}
                            </td>

                            <td>
                                {{ $reservasi->jenis_service }}
                            </td>

                            <td>
                                {{ $reservasi->tanggal_reservasi }}
                            </td>

                            <td>

                                @php
                                    $status = strtolower(
                                        str_replace(
                                            ' ',
                                            '_',
                                            trim($reservasi->status)
                                        )
                                    );
                                @endphp

                                <span class="status {{ $status }}">
                                    {{ str_replace('_', ' ', $status) }}
                                </span>

                            </td>

                            <td>

                                <a href="{{ route(
                                    'admin.reservasi.show',
                                    $reservasi->id
                                ) }}" class="btn-detail">

                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="empty">
                                Belum ada reservasi masuk.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- FOOTER -->
<div class="footer">

    &copy; {{ date('Y') }} AutoService.
    Sistem Informasi Pemesanan Layanan Service Kendaraan.

</div>

</body>
</html>
