
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kendaraan - AutoService</title>

    <link rel="icon" href="{{ asset('images/logo-autoservice.png') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        /* Navbar */
        .navbar {
            background: #1e293b;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            background: white;
            padding: 4px;
            border-radius: 10px;
        }

        .brand h2 {
            font-size: 21px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
        }

        /* Layout */
        .layout {
            display: flex;
            min-height: calc(100vh - 85px);
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: white;
            padding: 25px 15px;
            box-shadow: 2px 0 10px #00000008;
        }

        .sidebar h4 {
            color: #94a3b8;
            font-size: 12px;
            margin: 10px 12px 15px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            padding: 13px 15px;
            margin-bottom: 8px;
            text-decoration: none;
            color: #475569;
            border-radius: 8px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        /* Main Content */
        .content {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-header h2 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
        }

        /* Card */
        .summary {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
            margin-bottom: 25px;
            max-width: 280px;
        }

        .summary h3 {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 12px;
        }

        .summary h1 {
            color: #2563eb;
            font-size: 30px;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        /* Table */
        .table-container {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
            overflow-x: auto;
        }

        .table-header {
            margin-bottom: 20px;
        }

        .table-header h3 {
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #eff6ff;
            color: #1e40af;
            padding: 15px;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        tr:hover {
            background: #f8fafc;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 30px;
        }

        /* Responsive */
        @media(max-width: 768px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                display: flex;
                overflow-x: auto;
                padding: 12px;
            }

            .sidebar h4 {
                display: none;
            }

            .sidebar a {
                white-space: nowrap;
                margin: 0 5px;
            }

            .content {
                padding: 18px;
            }

            .navbar {
                padding: 12px 15px;
            }

            .brand h2 {
                font-size: 17px;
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

        <h2>AutoService</h2>
    </div>

    <div class="user-menu">
        <span>{{ Auth::user()->nama }}</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout" type="submit">Logout</button>
        </form>
    </div>

</div>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <h4>Menu Utama</h4>

        <a href="{{ route('customer.dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('kendaraan.index') }}" class="active">
            Data Kendaraan
        </a>

        <a href="{{ route('reservasi.create') }}">
            Buat Reservasi
        </a>

        <a href="{{ route('reservasi.index') }}">
            Riwayat Reservasi
        </a>

    </aside>

    <!-- CONTENT -->
    <main class="content">

        <div class="page-header">

            <div>
                <h2>Data Kendaraan</h2>
                <p>Kelola informasi kendaraan yang Anda miliki.</p>
            </div>

            <a href="{{ route('kendaraan.create') }}"
               class="btn btn-primary">
                + Tambah Kendaraan
            </a>

        </div>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <!-- SUMMARY -->
        <div class="summary">
            <h3>Total Kendaraan Terdaftar</h3>
            <h1>{{ $kendaraans->count() }}</h1>
            <p style="color:#64748b;font-size:13px;margin-top:8px;">
                Kendaraan milik Anda
            </p>
        </div>

        <!-- TABLE -->
        <div class="table-container">

            <div class="table-header">
                <h3>Daftar Kendaraan</h3>
            </div>

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Merk</th>
                        <th>Model</th>
                        <th>Plat Nomor</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($kendaraans as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><b>{{ $item->merk }}</b></td>
                        <td>{{ $item->model }}</td>
                        <td>{{ $item->plat_nomor }}</td>
                        <td>{{ $item->tahun }}</td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('kendaraan.edit', $item->id) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('kendaraan.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data kendaraan.
                            Silakan tambahkan kendaraan Anda.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </main>

</div>

</body>
</html>
