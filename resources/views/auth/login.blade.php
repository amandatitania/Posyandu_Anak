<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Posyandu Mugi Lestari</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --emerald: #10b981;
      --emerald-dark: #059669;
      --ink: #0f172a;
      --muted: #6b7280;
      --soft-white: rgba(255,255,255,0.94);
    }

    body {
      font-family: "Nunito", sans-serif;
      height: 100vh;
      margin: 0;
      background: url('{{ asset("images/loginpict.jpg") }}') center/cover no-repeat fixed;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    body::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.40);
      backdrop-filter: blur(2.5px);
      z-index: 0;
    }

    .login-wrapper {
      z-index: 2;
      display: flex;
      max-width: 880px;
      width: 100%;
      border-radius: 18px;
      overflow: hidden;
      background: var(--soft-white);
      box-shadow: 0 25px 60px rgba(0,0,0,0.35);
    }

    .login-info {
      width: 48%;
      background: linear-gradient(155deg, var(--emerald), var(--emerald-dark));
      color: white;
      padding: 45px 35px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .login-info img {
      width: 85px;
      margin-bottom: 16px;
    }

    .login-info h2 {
      font-weight: 900;
      font-size: 2rem;
      margin-bottom: 8px;
    }

    .login-info p {
      opacity: 0.95;
      font-size: 1.05rem;
      line-height: 1.65;
    }

    .login-form {
      width: 52%;
      padding: 55px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: rgba(255,255,255,0.96);
    }

    .login-form h3 {
      font-weight: 800;
      font-size: 1.7rem;
      color: var(--emerald-dark);
    }

    .login-form .sub {
      font-size: 0.92rem;
      color: var(--muted);
      margin-bottom: 26px;
    }

    .input-group-custom {
      position: relative;
      margin-bottom: 22px;
    }

    .input-group-custom input {
      height: 48px;
      border-radius: 12px;
      padding-left: 42px;
      padding-right: 48px;
      border: 1px solid #d1d5db;
      font-size: 0.96rem;
    }

    .input-group-custom input:focus {
      border-color: var(--emerald);
      box-shadow: 0 0 0 3px rgba(16,185,129,0.20);
    }

    .input-group-custom i.left {
      position: absolute;
      top: 50%;
      left: 14px;
      transform: translateY(-50%);
      color: #94a3b8;
    }

    .input-group-custom i.toggle {
      position: absolute;
      top: 50%;
      right: 14px;
      transform: translateY(-50%);
      color: #94a3b8;
      cursor: pointer;
    }

    .btn-emerald {
      background: var(--emerald);
      border: none;
      height: 48px;
      color: white;
      font-weight: 700;
      border-radius: 12px;
    }

    .btn-emerald:hover {
      background: var(--emerald-dark);
      transform: translateY(-2px);
    }

    .small-link {
      color: var(--emerald-dark);
      text-decoration: none;
    }

    .small-link:hover {
      text-decoration: underline;
    }

    @media (max-width: 900px) {
      .login-wrapper {
        flex-direction: column;
      }
      .login-info, .login-form {
        width: 100%;
      }
    }
  </style>
</head>

<body>

<div class="login-wrapper">

  <!-- LEFT -->
  <section class="login-info">
    <img src="{{ asset('images/logoposyandu.png') }}" alt="Logo Posyandu">
    <h2>Posyandu Mugi Lestari</h2>
    <p>Sistem Informasi modern untuk pendataan anak, balita, imunisasi, dan pelayanan kesehatan masyarakat.</p>
  </section>

  <!-- RIGHT -->
  <section class="login-form">
    <h3>Masuk Akun</h3>
    <div class="sub">Silakan login untuk melanjutkan</div>

    {{-- ALERT ERROR GLOBAL --}}
    @if ($errors->any())
      <div class="alert alert-danger small mb-4">
        <i class="bi bi-exclamation-triangle me-1"></i>
        Email atau kata sandi salah. Silakan coba lagi.
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

      {{-- EMAIL --}}
      <div class="input-group-custom">
        <i class="bi bi-envelope left"></i>
        <input
          type="email"
          name="email"
          value="{{ old('email') }}"
          class="form-control @error('email') is-invalid @enderror"
          placeholder="Alamat Email"
          required
          autofocus
        >
        @error('email')
          <div class="invalid-feedback d-block small">
            {{ $message }}
          </div>
        @enderror
      </div>

      {{-- PASSWORD --}}
      <div class="input-group-custom">
        <i class="bi bi-lock left"></i>
        <input
          type="password"
          name="password"
          id="password"
          class="form-control @error('password') is-invalid @enderror"
          placeholder="Kata Sandi"
          required
        >
        <i class="bi bi-eye-slash toggle" id="togglePassword"></i>

        @error('password')
          <div class="invalid-feedback d-block small">
            {{ $message }}
          </div>
        @enderror
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <label class="small">
          <input type="checkbox" class="form-check-input me-1"> Ingat saya
        </label>
        <a href="{{ route('password.request') }}" class="small-link small">
          Lupa kata sandi?
        </a>
      </div>

      <button type="submit" class="btn btn-emerald w-100">Masuk</button>

      <div class="text-center mt-3 small text-muted">
        Belum punya akun?
        <a href="{{ route('register') }}" class="small-link fw-semibold">
          Daftar sekarang
        </a>
      </div>
    </form>
  </section>
</div>

<script>
  const togglePassword = document.getElementById("togglePassword");
  const password = document.getElementById("password");

  togglePassword.addEventListener("click", function () {
    password.type = password.type === "password" ? "text" : "password";
    this.classList.toggle("bi-eye");
    this.classList.toggle("bi-eye-slash");
  });
</script>

</body>
</html>
