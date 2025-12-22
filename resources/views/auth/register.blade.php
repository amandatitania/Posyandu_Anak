<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Posyandu Mugi Lestari</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --emerald:#10b981;
            --emerald-dark:#059669;
            --muted:#6b7280;
            --danger:#ef4444;
        }

        body{
            font-family:'Nunito',sans-serif;
            background:
                linear-gradient(rgba(255,255,255,.45),rgba(255,255,255,.55)),
                url('{{ asset("images/registerpict.jpg") }}') center/cover no-repeat fixed;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .register-container{
            max-width:950px;
            width:100%;
            display:flex;
            background:#fff;
            border-radius:26px;
            overflow:hidden;
            box-shadow:0 25px 50px rgba(0,0,0,.2);
        }

        .left-panel{
            width:45%;
            background:var(--emerald-dark);
            color:white;
            padding:50px 30px;
            text-align:center;
        }

        .left-panel img{width:110px;margin-bottom:20px}

        .right-panel{
            width:55%;
            padding:45px 40px;
        }

        .right-panel h3{
            font-weight:800;
            color:var(--emerald-dark);
            margin-bottom:20px;
        }

        .input-group-modern{
            position:relative;
            margin-bottom:14px;
        }

        .input-group-modern i{
            position:absolute;
            left:15px;
            top:50%;
            transform:translateY(-50%);
            color:#94a3b8;
        }

        .input-group-modern input,
        .input-group-modern select{
            width:100%;
            height:50px;
            padding-left:48px;
            padding-right:50px;
            border-radius:14px;
            border:1.5px solid #d1d5db;
            background:#f9fafb;
        }

        .input-group-modern input.is-invalid,
        .input-group-modern select.is-invalid{
            border-color:var(--danger);
        }

        .error-text{
            font-size:.8rem;
            color:var(--danger);
            margin-top:4px;
            margin-left:6px;
        }

        .password-toggle{
            position:absolute;
            right:12px;
            top:50%;
            transform:translateY(-50%);
            cursor:pointer;
            color:#6b7280;
        }

        .btn-emerald{
            width:100%;
            height:50px;
            border-radius:14px;
            background:var(--emerald);
            border:none;
            color:white;
            font-weight:700;
            margin-top:10px;
        }

        .btn-emerald:hover{background:var(--emerald-dark)}

        .footer-text{
            margin-top:16px;
            text-align:center;
            font-size:.9rem;
            color:var(--muted);
        }

        .footer-text a{
            color:var(--emerald-dark);
            font-weight:700;
            text-decoration:none;
        }

        @media(max-width:900px){
            .register-container{flex-direction:column}
            .left-panel,.right-panel{width:100%}
        }
    </style>
</head>

<body>

<div class="register-container">

    {{-- LEFT --}}
    <div class="left-panel">
        <img src="{{ asset('images/logoposyandu.png') }}">
        <h4 class="fw-bold">Posyandu Mugi Lestari</h4>
        <p>Anak & Balita Sehat, Keluarga Bahagia</p>
    </div>

    {{-- RIGHT --}}
    <div class="right-panel">
        <h3>Form Pendaftaran</h3>

        {{-- ERROR GLOBAL --}}
        @if ($errors->any())
            <div class="alert alert-danger py-2">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- NAMA --}}
            <div class="input-group-modern">
                <i class="bi bi-person"></i>
                <input type="text" name="name"
                       value="{{ old('name') }}"
                       class="@error('name') is-invalid @enderror"
                       placeholder="Nama Lengkap" required>
                @error('name') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            {{-- EMAIL --}}
            <div class="input-group-modern">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       class="@error('email') is-invalid @enderror"
                       placeholder="Email" required>
                @error('email') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            {{-- PHONE --}}
            <div class="input-group-modern">
                <i class="bi bi-phone"></i>
                <input type="text" name="phone"
                       value="{{ old('phone') }}"
                       class="@error('phone') is-invalid @enderror"
                       placeholder="Nomor Telepon" required>
                @error('phone') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="input-group-modern">
                <i class="bi bi-lock"></i>
                <input type="password" name="password"
                       id="password"
                       class="@error('password') is-invalid @enderror"
                       placeholder="Kata Sandi" required>
                <i class="bi bi-eye-slash password-toggle" data-target="password"></i>
                @error('password') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            {{-- CONFIRM --}}
            <div class="input-group-modern">
                <i class="bi bi-shield-check"></i>
                <input type="password" name="password_confirmation"
                       id="password_confirmation"
                       placeholder="Konfirmasi Kata Sandi" required>
                <i class="bi bi-eye-slash password-toggle" data-target="password_confirmation"></i>
            </div>

            {{-- ROLE --}}
            <div class="input-group-modern">
                <i class="bi bi-people"></i>
                <select name="role" id="role"
                        class="@error('role') is-invalid @enderror" required>
                    <option value="">Pilih Role</option>
                    <option value="kader" {{ old('role')=='kader'?'selected':'' }}>Kader</option>
                    <option value="warga" {{ old('role')=='warga'?'selected':'' }}>Warga</option>
                </select>
                @error('role') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            {{-- NIK WARGA --}}
            <div class="input-group-modern {{ old('role')=='warga' ? '' : 'd-none' }}"
                 id="nik-warga-wrapper">
                <i class="bi bi-person-vcard"></i>
                <input type="text"
                       name="nik_warga"
                       id="nik_warga"
                       value="{{ old('nik_warga') }}"
                       maxlength="16"
                       class="@error('nik_warga') is-invalid @enderror"
                       placeholder="NIK Warga (16 digit)">
                @error('nik_warga') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-emerald">Register</button>
        </form>

        <div class="footer-text">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </div>
    </div>
</div>

{{-- JS --}}
<script>
document.getElementById('role').addEventListener('change', function () {
    const wrap = document.getElementById('nik-warga-wrapper');
    const input = document.getElementById('nik_warga');

    if (this.value === 'warga') {
        wrap.classList.remove('d-none');
        input.required = true;
    } else {
        wrap.classList.add('d-none');
        input.required = false;
        input.value = '';
    }
});

document.querySelectorAll('.password-toggle').forEach(icon => {
    icon.addEventListener('click', function () {
        const target = document.getElementById(this.dataset.target);
        if (target.type === 'password') {
            target.type = 'text';
            this.classList.replace('bi-eye-slash','bi-eye');
        } else {
            target.type = 'password';
            this.classList.replace('bi-eye','bi-eye-slash');
        }
    });
});
</script>

</body>

</html>
