<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Warga | Posyandu Anak Mugi Lestari - Desa Candirenggo</title>

  {{-- Bootstrap --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700" rel="stylesheet">

  {{-- Chart.js --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <style>
    :root {
      --brand:#10b981;
      --brand-dark:#059669;
      --bg:#f3f4f6;
      --card:#ffffff;
      --text:#0f172a;
      --muted:#6b7280;
      --border-soft:#e5e7eb;
    }

    body {
      background:var(--bg);
      color:var(--text);
      font-family:'Nunito',sans-serif;
      min-height:100vh;
      display:flex;
      flex-direction:column;
    }

    /* ================= NAVBAR ================= */
    .navbar-warga {
      background:linear-gradient(120deg,#059669,#10b981);
      box-shadow:0 6px 18px rgba(15,23,42,.22);
    }

    .navbar-warga.navbar { padding-block:.45rem; }

    .navbar-brand-block {
      display:flex;
      align-items:center;
      gap:.6rem;
      color:#fff;
      text-decoration:none;
    }

    .brand-logo-img {
      width:42px;
      height:42px;
      border-radius:14px;
      overflow:hidden;
      background:#ecfdf5;
      display:grid;
      place-items:center;
      box-shadow:0 4px 12px rgba(0,0,0,.18);
    }

    .brand-logo-img img {
      width:100%;
      height:100%;
      object-fit:contain;
      padding:4px;
    }

    .brand-text-title {
      font-size:.95rem;
      font-weight:700;
      line-height:1.2;
    }

    .brand-text-sub {
      font-size:.78rem;
      opacity:.9;
    }

    .navbar-warga .nav-link {
      color:#e5f9f0;
      font-weight:500;
      font-size:.9rem;
      padding-inline:.9rem;
      padding-block:.5rem;
      border-radius:999px;
      display:inline-flex;
      align-items:center;
      gap:.4rem;
      transition:.18s;
    }

    .navbar-warga .nav-link:hover {
      background:rgba(15,118,110,.28);
      color:#fff;
    }

    .navbar-warga .nav-link.active {
      background:#ecfdf5;
      color:#065f46;
      box-shadow:0 4px 14px rgba(15,23,42,.18);
    }

    /* ===== DROPDOWN ===== */
    .dropdown-menu {
      border-radius:14px;
      border:1px solid var(--border-soft);
    }

    /* ===== PROFIL ===== */
    .nav-profile-link {
      display:inline-flex;
      align-items:center;
      gap:8px;
      font-weight:600;
    }

    .nav-profile-avatar {
      width:34px;
      height:34px;
      border-radius:50%;
      object-fit:cover;
      border:2px solid rgba(255,255,255,.85);
      background:#ecfdf5;
    }


    main {
      flex:1;
      padding:20px 0 24px;
    }

    .main-container {
      width:100%;
      padding-inline:1rem;
    }

    footer {
      background:rgba(255,255,255,.95);
      border-top:1px solid var(--border-soft);
      color:var(--muted);
      font-size:.84rem;
      padding:10px 12px;
      text-align:center;
    }

    .navbar-toggler { border-color:rgba(255,255,255,.7); }
    .navbar-toggler-icon { filter:invert(1); }

    @media (max-width:991.98px){
      .navbar-warga .nav-link { margin-bottom:.2rem }
      .main-container { padding-inline:.75rem }
    }
  </style>

  @stack('styles')
</head>
<body>


    <nav class="navbar navbar-expand-lg navbar-warga navbar-dark sticky-top">
  <div class="container-fluid px-3 px-md-4 px-lg-5">

    {{-- BRAND --}}
    <a class="navbar-brand navbar-brand-block" href="{{ route('warga.dashboard') }}">
      <div class="brand-logo-img">
        <img src="{{ asset('images/logoposyandu.png') }}" alt="Logo Posyandu">
      </div>
      <div>
        <div class="brand-text-title">Posyandu Anak & Balita Mugi Lestari</div>
        <div class="brand-text-sub">Desa Candirenggo · Panel Warga</div>
      </div>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavWarga">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse mt-2 mt-lg-0" id="navbarNavWarga">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

        {{-- MENU UTAMA --}}
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('warga.dashboard')?'active':'' }}"
             href="{{ route('warga.dashboard') }}">Dashboard</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('warga.anak')?'active':'' }}"
             href="{{ route('warga.anak') }}">Data Anak</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('warga.riwayat')?'active':'' }}"
             href="{{ route('warga.riwayat') }}">Riwayat</a>

            </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('warga.event')?'active':'' }}"
             href="{{ route('warga.event') }}">Event</a>

            </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('warga.laporan')?'active':'' }}"
             href="{{ route('warga.laporan') }}">Laporan</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('warga.pengumuman')?'active':'' }}"
             href="{{ route('warga.pengumuman') }}">Pengumuman</a>

            </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('warga.galeri')?'active':'' }}"
             href="{{ route('warga.galeri') }}">Galeri Foto</a>
        </li>

        {{-- DROPDOWN BANTUAN --}}
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle
             {{ request()->routeIs('warga.faq') || request()->routeIs('warga.saran') ? 'active' : '' }}"
             href="#" role="button" data-bs-toggle="dropdown">
            Bantuan
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li>
              <a class="dropdown-item {{ request()->routeIs('warga.faq')?'active':'' }}"
                 href="{{ route('warga.faq') }}">
                <i class="bi bi-question-circle me-2"></i>FAQ
              </a>
            </li>
            <li>
              <a class="dropdown-item {{ request()->routeIs('warga.saran')?'active':'' }}"
                 href="{{ route('warga.saran') }}">
                <i class="bi bi-chat-dots me-2"></i>Kotak Saran
              </a>
            </li>
          </ul>
        </li>

        {{-- PROFIL --}}
        <li class="nav-item dropdown ms-lg-3">
          <a class="nav-link dropdown-toggle nav-profile-link" href="#" data-bs-toggle="dropdown">
            <img
              src="{{ Auth::user()->photo ? asset('storage/'.Auth::user()->photo) : asset('images/default-avatar.png') }}"
              class="nav-profile-avatar"
              alt="Foto Profil">
            {{ Auth::user()->name }}
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li class="dropdown-header small text-muted px-3 pb-1">Akun Warga</li>
            <li>
              <a class="dropdown-item" href="{{ route('warga.profil') }}">
                <i class="bi bi-person me-2"></i>Profil
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item text-danger"
                 href="{{ route('logout') }}"
                 onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right me-2"></i>Keluar
              </a>
              <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                @csrf
              </form>
            </li>
          </ul>
        </li>

      </ul>
    </div>

</div>
</nav>

<main>
  <div class="main-container">
    @yield('content')
  </div>
</main>

<footer>
  &copy; {{ date('Y') }} Posyandu Anak Mugi Lestari – Desa Candirenggo · Panel Warga
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
