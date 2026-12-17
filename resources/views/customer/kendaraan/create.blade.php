
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Kendaraan - AutoService</title>

    <link rel="icon"
          type="image/png"
          href="{{ asset('images/logo-autoservice.png') }}">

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

        /* NAVBAR */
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

        /* LAYOUT */
        .layout {
            display: flex;
            min-height: calc(100vh - 85px);
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: white;
            padding: 25px 15px;
            box-shadow: 2px 0 10px #00000008;
            flex-shrink: 0;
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

        /* CONTENT */
        .content {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h2 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            max-width: 750px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
        }

        .form-card h3 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .form-description {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #2563eb20;
        }

        .form-group input::placeholder {
            color: #94a3b8;
        }

        .required {
            color: #dc2626;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        /* BUTTON */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 30px;
        }

        /* RESPONSIVE */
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

            .form-card {
                padding: 20px;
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

            <button type="submit" class="logout">
                Logout
            </button>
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

            <h2>Tambah Kendaraan</h2>

            <p>
                Tambahkan informasi kendaraan Anda
                untuk melakukan pemesanan layanan service.
            </p>

        </div>


        <div class="form-card">

            <h3>Informasi Kendaraan</h3>

            <p class="form-description">
                Silakan isi seluruh informasi kendaraan
                dengan data yang benar.
            </p>


            <!-- PESAN ERROR -->
            @if($errors->any())

                <div class="alert">

                    <strong>Terjadi kesalahan!</strong>

                    <ul style="padding-left:20px; margin-top:8px;">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- FORM TAMBAH KENDARAAN -->
            <form action="{{ route('kendaraan.store') }}"
                  method="POST">

                @csrf


                <!-- MERK -->
                <div class="form-group">

                    <label>
                        Merk Kendaraan <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="merk"
                        value="{{ old('merk') }}"
                        placeholder="Contoh: Toyota, Honda, Suzuki"
                        required
                    >

                    @error('merk')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- MODEL -->
                <div class="form-group">

                    <label>
                        Model Kendaraan <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="model"
                        value="{{ old('model') }}"
                        placeholder="Contoh: Avanza, Brio, Ertiga"
                        required
                    >

                    @error('model')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- PLAT NOMOR -->
                <div class="form-group">

                    <label>
                        Plat Nomor <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="plat_nomor"
                        value="{{ old('plat_nomor') }}"
                        placeholder="Contoh: B 1234 ABC"
                        required
                    >

                    @error('plat_nomor')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- TAHUN -->
                <div class="form-group">

                    <label>
                        Tahun Kendaraan <span class="required">*</span>
                    </label>

                    <input
                        type="number"
                        name="tahun"
                        value="{{ old('tahun') }}"
                        placeholder="Contoh: 2022"
                        min="1900"
                        max="{{ date('Y') + 1 }}"
                        required
                    >

                    @error('tahun')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- BUTTON -->
                <div class="form-actions">

                    <button type="submit" class="btn btn-primary">
                        Simpan Kendaraan
                    </button>

                    <a href="{{ route('kendaraan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>


        <div class="footer">
            © 2026 AutoService - Sistem Informasi Pemesanan
            Layanan Service Kendaraan
        </div>

    </main>

</div>

</body>
</html>
