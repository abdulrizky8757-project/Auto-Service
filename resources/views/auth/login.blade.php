
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | AutoService</title>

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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
        }

        .login-container {
            display: flex;
            width: 900px;
            max-width: 100%;
            min-height: 530px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }

        /* BAGIAN KIRI */
        .login-left {
            width: 45%;
            background: linear-gradient(145deg, #172554, #1d4ed8);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
        }

        .login-left img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            background: white;
            border-radius: 20px;
            padding: 10px;
            margin-bottom: 25px;
        }

        .login-left h1 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .login-left p {
            font-size: 14px;
            line-height: 1.8;
            color: #dbeafe;
        }

        .login-left .icon-car {
            font-size: 35px;
            margin-top: 30px;
            color: #93c5fd;
        }

        /* BAGIAN KANAN */
        .login-right {
            width: 55%;
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            font-size: 28px;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 9px;
        }

        .input-box {
            position: relative;
        }

        .input-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        .input-box input {
            width: 100%;
            padding: 14px 45px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        .input-box input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #64748b;
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(37,99,235,0.25);
        }

        .register {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #64748b;
        }

        .register a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .register a:hover {
            text-decoration: underline;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 7px;
        }

        .alert {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .login-container {
                flex-direction: column;
                width: 100%;
            }

            .login-left {
                width: 100%;
                padding: 30px 20px;
            }

            .login-left img {
                width: 95px;
                height: 95px;
                margin-bottom: 15px;
            }

            .login-left h1 {
                font-size: 24px;
            }

            .login-left .icon-car {
                display: none;
            }

            .login-right {
                width: 100%;
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- BAGIAN KIRI -->
    <div class="login-left">

        <img src="{{ asset('images/logo-autoservice.png') }}"
             alt="Logo AutoService">

        <h1>AutoService</h1>

        <p>
            Selamat Datang di AutoService.
            <br>
            Solusi mudah dan praktis untuk
            pemesanan layanan service kendaraan Anda.
        </p>

        <div class="icon-car">
            <i class="fas fa-car"></i>
            <i class="fas fa-tools"></i>
        </div>

    </div>

    <!-- BAGIAN KANAN -->
    <div class="login-right">

        <h2>Selamat Datang!</h2>

        <p class="subtitle">
            Silakan login untuk melanjutkan ke akun Anda.
        </p>

        @if(session('error'))
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST">

            @csrf

            <!-- EMAIL -->
            <div class="form-group">

                <label>Email</label>

                <div class="input-box">
                    <i class="fas fa-envelope"></i>

                    <input type="email"
                           name="email"
                           placeholder="Masukkan email Anda"
                           value="{{ old('email') }}"
                           required>
                </div>

            </div>

            <!-- PASSWORD -->
            <div class="form-group">

                <label>Password</label>

                <div class="input-box">
                    <i class="fas fa-lock"></i>

                    <input type="password"
                           name="password"
                           id="password"
                           placeholder="Masukkan password"
                           required>

                    <span class="toggle-password"
                          onclick="togglePassword()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </span>
                </div>

            </div>

            <!-- TOMBOL LOGIN -->
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i>
                Login Sekarang
            </button>

        </form>

        <div class="register">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>

        <div class="footer">
            © 2026 AutoService. All Rights Reserved.
        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

</body>
</html>
