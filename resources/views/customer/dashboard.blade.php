
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Customer | AutoService</title>

    <link rel="icon" type="image/png"
          href="{{ asset('images/logo-autoservice.png') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172554;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 18px;
            color: white;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 30px;
            border-bottom: 1px solid #334477;
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            background: white;
            border-radius: 10px;
            padding: 4px;
        }

        .brand h2 {
            font-size: 19px;
        }

        .brand p {
            color: #93c5fd;
            font-size: 11px;
            margin-top: 3px;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 11px;
            margin: 30px 10px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar a i {
            width: 20px;
            text-align: center;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 25px 35px;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 16px 25px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #00000008;
            margin-bottom: 30px;
        }

        .topbar h3 {
            font-size: 18px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-icon {
            width: 42px;
            height: 42px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
        }

        .profile-info p {
            font-size: 13px;
            font-weight: bold;
        }

        .profile-info small {
            color: #64748b;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(120deg, #1e3a8a, #2563eb);
            color: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 14px;
            color: #dbeafe;
            line-height: 1.7;
        }

        .welcome-icon {
            font-size: 65px;
            opacity: 0.8;
            padding-right: 20px;
        }

        /* STATISTICS */
        .section-title {
            font-size: 18px;
            margin: 25px 0 17px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000008;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .card h2 {
            font-size: 28px;
            color: #1e293b;
        }

        .card-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .orange {
            background: #ffedd5;
            color: #ea580c;
        }

        /* QUICK MENU */
        .quick-menu {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .quick-menu a {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-decoration: none;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 2px 10px #00000008;
            transition: 0.3s;
        }

        .quick-menu a:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 15px #00000012;
        }

        .quick-menu i {
            font-size: 22px;
            color: #2563eb;
        }

        .quick-menu h4 {
            font-size: 13px;
        }

        .quick-menu p {
            font-size: 11px;
            color: #64748b;
            margin-top: 5px;
        }

        /* TABLE */
        .table-container {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000008;
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .table-header h3 {
            font-size: 17px;
        }

        .table-header a {
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            text-align: left;
            padding: 15px 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .diterima {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .in_progress {
            background: #ffedd5;
            color: #c2410c;
        }

        .selesai {
            background: #dcfce7;
            color: #15803d;
        }

        .ditolak {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        /* LOGOUT */
        .logout-form {
            margin-top: 30px;
        }

        .logout-form button {
            width: 100%;
            border: none;
            background: #dc2626;
            color: white;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-form button:hover {
            background: #b91c1c;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 35px;
            padding-bottom: 10px;
        }

        /* RESPONSIVE */
        @media(max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }

            .quick-menu {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar .menu-title {
                margin-top: 18px;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 22px;
            }

            .welcome-icon {
                font-size: 40px;
                padding: 0;
            }

            .topbar {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="brand">
        <img src="{{ asset('images/logo-autoservice.png') }}"
             alt="Logo AutoService">

        <div>
            <h2>AutoService</h2>
            <p>Customer Panel</p>
        </div>
    </div>

    <p class="menu-title">Menu Utama</p>

    <a href="{{ url('/customer/dashboard') }}" class="active">
        <i class="fas fa-house"></i>
        Dashboard
    </a>

    <a href="{{ route('kendaraan.index') }}">
        <i class="fas fa-car"></i>
        Data Kendaraan
    </a>

    <a href="{{ route('reservasi.create') }}">
        <i class="fas fa-calendar-plus"></i>
        Buat Reservasi
    </a>

    <a href="{{ route('reservasi.index') }}">
        <i class="fas fa-clock-rotate-left"></i>
        Riwayat Reservasi
    </a>

    <p class="menu-title">Akun</p>

    <form action="{{ route('logout') }}"
          method="POST"
          class="logout-form">

        @csrf

        <button type="submit">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </button>

    </form>

</div>


<!-- MAIN CONTENT -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">

        <h3>Dashboard Customer</h3>

        <div class="profile">

            <div class="profile-icon">
                <i class="fas fa-user"></i>
            </div>

            <div class="profile-info">
                <p>{{ $user->nama }}</p>
                <small>Customer</small>
            </div>

        </div>

    </div>


    <!-- WELCOME -->
    <div class="welcome">

        <div>
            <h2>Halo, {{ $user->nama }}! 👋</h2>

            <p>
                Selamat datang di AutoService.
                <br>
                Pesan layanan service kendaraan Anda dengan mudah,
                cepat, dan praktis.
            </p>
        </div>

        <div class="welcome-icon">
            <i class="fas fa-car-side"></i>
        </div>

    </div>


    <!-- STATISTIK -->
    <h3 class="section-title">Ringkasan Aktivitas</h3>

    <div class="cards">

        <div class="card">

            <div>
                <p>Total Kendaraan</p>
                <h2>{{ $jumlahKendaraan }}</h2>
            </div>

            <div class="card-icon blue">
                <i class="fas fa-car"></i>
            </div>

        </div>

        <div class="card">

            <div>
                <p>Total Reservasi</p>
                <h2>{{ $jumlahReservasi }}</h2>
            </div>

            <div class="card-icon orange">
                <i class="fas fa-calendar-check"></i>
            </div>

        </div>

    </div>


    <!-- MENU CEPAT -->
    <h3 class="section-title">Layanan AutoService</h3>

    <div class="quick-menu">

        <a href="{{ route('kendaraan.index') }}">

            <i class="fas fa-car"></i>

            <div>
                <h4>Data Kendaraan</h4>
                <p>Kelola kendaraan Anda</p>
            </div>

        </a>

        <a href="{{ route('reservasi.create') }}">

            <i class="fas fa-calendar-plus"></i>

            <div>
                <h4>Buat Reservasi</h4>
                <p>Pesan layanan service</p>
            </div>

        </a>

        <a href="{{ route('reservasi.index') }}">

            <i class="fas fa-history"></i>

            <div>
                <h4>Riwayat Reservasi</h4>
                <p>Pantau status service</p>
            </div>

        </a>

    </div>


    <!-- RESERVASI TERBARU -->
    <div class="table-container">

        <div class="table-header">

            <h3>
                <i class="fas fa-list-check"></i>
                Reservasi Terbaru
            </h3>

            <a href="{{ route('reservasi.index') }}">
                Lihat Semua
                <i class="fas fa-arrow-right"></i>
            </a>

        </div>

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kendaraan</th>
                    <th>Jenis Service</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($reservasiTerbaru as $reservasi)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <b>
                                {{ $reservasi->kendaraan->merk }}
                                {{ $reservasi->kendaraan->model }}
                            </b>
                        </td>

                        <td>{{ $reservasi->jenis_service }}</td>

                        <td>{{ $reservasi->tanggal_reservasi }}</td>

                        <td>{{ $reservasi->jam_reservasi }}</td>

                        <td>
                            <span class="status {{ strtolower($reservasi->status) }}">
                                {{ strtoupper(str_replace('_', ' ', $reservasi->status)) }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="empty">
                            <i class="fas fa-calendar-xmark"></i>
                            <br><br>
                            Belum ada reservasi.
                            <br><br>
                            Silakan buat reservasi service kendaraan Anda.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <!-- FOOTER -->
    <div class="footer">
        © 2026 AutoService - Sistem Informasi Pemesanan
        Layanan Service Kendaraan
    </div>

</div>

</body>
</html>
