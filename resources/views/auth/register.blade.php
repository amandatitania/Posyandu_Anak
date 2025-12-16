<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Posyandu Mugi Lestari</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --emerald: #10b981;
            --emerald-dark: #059669;
            --muted: #6b7280;
        }

        body {
            font-family: 'Nunito', sans-serif;

            background:
                linear-gradient(rgba(255, 255, 255, 0.45), rgba(255, 255, 255, 0.55)),
                url('{{ asset("images/registerpict.jpg") }}') center/cover no-repeat fixed;

            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(4px);
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 950px;
            display: flex;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.20);
            animation: fadeIn 0.6s ease;
        }

        .left-panel {
            width: 45%;
            background: var(--emerald-dark);
            padding: 50px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
        }

        .left-panel img.logo {
            width: 110px;
            margin-bottom: 25px;
        }

        .left-panel .illustration {
            margin-top: 30px;
            width: 90%;
            border-radius: 14px;
        }

        .right-panel {
            width: 55%;
            padding: 45px 40px;
        }

        .right-panel h3 {
            font-weight: 800;
            font-size: 1.7rem;
            color: var(--emerald-dark);
            margin-bottom: 25px;
        }

        .input-group-modern {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-modern i.input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
        }

        .input-group-modern input,
        .input-group-modern select {
            width: 100%;
            height: 50px;
            padding-left: 48px;
            padding-right: 60px;
            border-radius: 14px;
            border: 1.5px solid #d1d5db;
            background: #f9fafb;
            transition: 0.25s;
            font-size: 15px;
        }

        .input-group-modern input:focus,
        .input-group-modern select:focus {
            border-color: var(--emerald);
            background: white;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
        }

        /* BOX UNTUK ICON MATA */
        .password-toggle-box {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            background: white;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: 0.2s;
        }

        .password-toggle-box:hover {
            background: #f1f5f9;
        }

        .password-toggle-box i {
            font-size: 1.1rem;
            color: #6b7280;
        }

        .btn-emerald {
            width: 100%;
            height: 50px;
            border-radius: 14px;
            border: none;
            font-weight: 700;
            color: white;
            background: var(--emerald);
            transition: 0.25s;
            font-size: 16px;
        }

        .btn-emerald:hover {
            background: var(--emerald-dark);
            transform: translateY(-2px);
        }

        .footer-text {
            margin-top: 18px;
            text-align: center;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .footer-text a {
            color: var(--emerald-dark);
            font-weight: 700;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        @media(max-width:900px) {
            .register-container {
                flex-direction: column;
                max-width: 500px;
            }

            .left-panel,
            .right-panel {
                width: 100%;
            }
        }
    </style>

</head>

<body>

    <div class="register-container">

        <!-- LEFT PANEL -->
        <div class="left-panel">
            <img src="{{ asset('images/logoposyandu.png') }}" class="logo">
            <h2 class="fw-bold mt-2">Selamat Datang di</h2>
            <h2 class="fw-bold">Posyandu Mugi Lestari</h2>
            <p>Anak & Balita Sehat, Keluarga Bahagia</p>
            <img src="{{ asset('images/allpict.jpg') }}" class="illustration">
        </div>

        <!-- RIGHT PANEL -->
        <div class="right-panel">
            <h3>Form Pendaftaran</h3>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="input-group-modern">
                    <i class="bi bi-person input-icon"></i>
                    <input type="text" name="name" placeholder="Nama Lengkap" required>
                </div>

                <div class="input-group-modern">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" name="email" placeholder="Alamat Email" required>
                </div>

                <div class="input-group-modern">
                    <i class="bi bi-phone input-icon"></i>
                    <input type="text" name="phone" placeholder="Nomor Telepon" required>
                </div>

                <!-- PASSWORD WITH EYE BOX -->
                <div class="input-group-modern">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" id="password" name="password" placeholder="Kata Sandi" required>

                    <div class="password-toggle-box" data-target="password">
                        <i class="bi bi-eye-slash"></i>
                    </div>
                </div>

                <!-- CONFIRM PASSWORD WITH EYE BOX -->
                <div class="input-group-modern">
                    <i class="bi bi-shield-check input-icon"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="Konfirmasi Kata Sandi" required>

                    <div class="password-toggle-box" data-target="password_confirmation">
                        <i class="bi bi-eye-slash"></i>
                    </div>
                </div>

                <div class="input-group-modern">
                    <i class="bi bi-people input-icon"></i>
                    <select name="role" required>
                        <option value="">Pilih Role</option>
                        <option value="kader">Kader</option>
                        <option value="warga">Warga</option>
                    </select>
                </div>

                <button type="submit" class="btn-emerald">Register</button>
            </form>

            <div class="footer-text">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login di sini</a>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT SHOW/HIDE PASSWORD -->
    <script>
        document.querySelectorAll('.password-toggle-box').forEach(box => {
            box.addEventListener('click', function () {
                const target = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');

                if (target.type === "password") {
                    target.type = "text";
                    icon.classList.remove("bi-eye-slash");
                    icon.classList.add("bi-eye");
                } else {
                    target.type = "password";
                    icon.classList.remove("bi-eye");
                    icon.classList.add("bi-eye-slash");
                }
            });
        });
    </script>

</body>

</html>
