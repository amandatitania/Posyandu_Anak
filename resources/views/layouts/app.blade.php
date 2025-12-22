<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'Posyandu') }}</title>

  <link rel="dns-prefetch" href="//fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet">

  {{-- Bootstrap Icons --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  @vite(['resources/sass/app.scss','resources/js/app.js'])

  {{-- Charts & Calendar (CDN) --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>

  <style>
    :root{
      --brand:#10b981;   /* Emerald */
      --brand-2:#059669; /* Emerald darker */
      --bg:#f4f7f9;
      --card:#ffffff;
      --text:#0f172a;
      --muted:#64748b;
      --line:#e5e7eb;

      /* tombol icon */
      --icon-bg:#ffffff; --icon-bd:#e5e7eb; --icon-hover:#f3f4f6;
    }

    /* ===== Dark mode (aktif saat data-theme="dark") ===== */
    :root[data-theme="dark"]{
      --bg:#0b1220;
      --card:#0e1729;
      --text:#e5eef8;
      --muted:#93a4b7;
      --line:#1f2a3a;
      --icon-bg:#0e1729; --icon-bd:#1f2a3a; --icon-hover:#16233b;
      --brand:#34d399;   /* sedikit lebih terang di dark mode */
      --brand-2:#10b981;
    }

    *{box-sizing:border-box}
    body{
      background:var(--bg);
      color:var(--text);
      font-family: 'Nunito', system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol','Noto Color Emoji';
    }

    .app{min-height:100vh; display:flex; gap:18px; padding:18px;}
    @media (max-width: 992px){ .app{padding:12px} }

    /* ===== Sidebar (Hijau) ===== */
    .sidenav{
      width:270px;
      background:linear-gradient(180deg, var(--brand), var(--brand-2));
      color:#ffffff;
      border-radius:18px;
      padding:14px;
      position:sticky;
      top:18px;
      height:calc(100vh - 36px);
      box-shadow:0 10px 30px rgba(0,0,0,.25);
      overflow:auto;
    }
    @media (max-width: 992px){
      .sidenav{ width:100%; height:auto; position:static; }
    }

    .brand{
      display:flex;
      flex-direction:column;
      align-items:center;
      text-align:center;
      gap:8px;
      padding:16px 12px;
      border-radius:12px;
      background:rgba(255,255,255,.15);
      margin-bottom:8px;
      font-weight:700;
      position:relative;
    }

    .brand-logo{
      width:72px;
      height:72px;
      border-radius:999px;
      overflow:hidden;
      background:rgba(255,255,255,.25);
      display:grid;
      place-items:center;
    }

    .brand-logo img{
      max-width:100%;
      max-height:100%;
      object-fit:contain;
    }

    .brand-text-title{
      font-size:.9rem;
      line-height:1.3;
    }

    .brand-text-sub{
      font-size:.8rem;
      opacity:.9;
    }

    .brand .badge{
      font-size:.75rem;
      color:#065f46;
      background:#bbf7d0;
      padding:2px 10px;
      border-radius:999px;
    }

    /* ===== Group menu ===== */
    .menu-group{
      margin-top:8px;
    }

    /* Judul kategori statis (tanpa dropdown) */
    .menu-title-static{
      font-size:.75rem;
      text-transform:uppercase;
      letter-spacing:.06em;
      padding:8px 10px 4px;
      opacity:.9;
    }

    /* Judul kategori yang bisa collapse (dropdown) */
    .menu-title-btn{
      width:100%;
      background:transparent;
      border:none;
      color:#e5f9f0;
      font-size:.75rem;
      text-transform:uppercase;
      letter-spacing:.06em;
      padding:8px 10px 4px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      border-radius:10px;
      opacity:.9;
    }
    .menu-title-btn span.label{
      pointer-events:none;
    }
    .menu-title-btn .chevron{
      font-size:.8rem;
      transition:transform .18s ease;
    }
    .menu-title-btn[aria-expanded="true"] .chevron{
      transform:rotate(180deg);
    }
    .menu-title-btn:hover{
      background:rgba(255,255,255,.12);
    }

    .nav{list-style:none; margin:0; padding:0 0 4px 0}
    .nav a{
      display:flex; align-items:center; gap:12px; padding:10px 14px; border-radius:12px; color:#f8fafc; text-decoration:none;
      transition:background .18s ease, transform .18s ease, color .18s ease;
    }
    .nav a .ico{
      width:28px; height:28px; display:grid; place-items:center; border-radius:10px; background:rgba(255,255,255,.14)
    }
    .nav a:hover{background:rgba(255,255,255,.18); transform:translateX(3px)}
    .nav a.active{background:rgba(255,255,255,.28); color:#ffffff; outline:1px solid rgba(255,255,255,.35)}

    /* ===== Main ===== */
    .main{flex:1; display:flex; flex-direction:column;}
    .topbar{
      background:var(--card); border:1px solid var(--line); border-radius:18px; padding:12px 14px; display:flex; align-items:center; gap:12px;
    }

    .actions{display:flex; align-items:center; gap:8px; margin-left:auto;}
    .actions .btn-icon{
      width:38px;height:38px;border-radius:12px;border:1px solid var(--line); background:var(--icon-bg); display:grid; place-items:center;
      position:relative;
    }
    .actions .btn-icon:hover{ background:var(--icon-hover); }
    .actions .primary{background:var(--brand); color:#fff; border-color:var(--brand-2)}
    .content{margin-top:14px; background:var(--card); border:1px solid var(--line); border-radius:18px; padding:18px;}
    .muted{color:var(--muted)}
    .divider{height:1px;background:var(--line);margin:12px 0}

    @media (max-width: 992px){
      .sidenav .collapse-wrap{display:none}
      .sidenav.toggled .collapse-wrap{display:block}
      .toggle-sidebar{display:inline-flex}
    }
    @media (min-width: 993px){
      .toggle-sidebar{display:none}
    }

    /* ===== Notif Dropdown ===== */
    .notif-menu{
      width: 360px;
      max-width: 86vw;
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 12px 30px rgba(2,8,23,.12);
    }
    .notif-scroll{
      max-height: 360px;
      overflow: auto;
    }
    .dropdown-header{
      background: var(--bg);
      border-bottom: 1px solid var(--line);
      font-weight: 700;
    }
    .dropdown-footer{
      background: var(--bg);
      border-top: 1px solid var(--line);
    }
    .btn-icon.has-unread::after{
      content:"";
      position:absolute; top:7px; right:7px;
      width:8px; height:8px; border-radius:999px; background:#ef4444;
      box-shadow:0 0 0 2px var(--icon-bg);
    }


/* FIX DROPDOWN PROFILE TIDAK MUNCUL */
.dropdown-menu {
    z-index: 9999 !important;
}

  </style>
  @stack('styles')
</head>

<body>
<div id="app" class="app">

  {{-- ===== Sidebar ===== --}}
  <aside class="sidenav" id="sidenav">
    <div class="brand">
      {{-- Logo di tengah --}}
      <div class="brand-logo">
        <img src="{{ asset('images/logoposyandu.png') }}" alt="Logo Posyandu">
      </div>

      {{-- Teks nama posyandu --}}
      <div class="brand-text">
        <div class="brand-text-title">
          Posyandu Anak & Balita Mugi Lestari
        </div>
        <div class="brand-text-sub">
          Desa Candirenggo
        </div>
      </div>

      {{-- Badge admin --}}
      <span class="badge">Admin</span>

      {{-- Tombol toggle (muncul di layar kecil) --}}
      <button class="btn btn-sm btn-light toggle-sidebar mt-2"
              onclick="document.getElementById('sidenav').classList.toggle('toggled')">
        ☰
      </button>
    </div>

    @php
        $groupPosyanduActive = request()->routeIs('anak.*')
            || request()->routeIs('orangtua.*')
            || request()->routeIs('dataimunisasi.*')
            || request()->routeIs('datapenimbangan.*');

        $groupPemeriksaanActive = request()->routeIs('pemeriksaan.imunisasi')
            || request()->routeIs('pemeriksaan.penimbangan');

        $groupRiwayatActive = request()->routeIs('riwayat.perkembangan')
            || request()->routeIs('riwayat.gizi');

        $groupAktivitasActive = request()->routeIs('event.*')
            || request()->routeIs('laporan.*');

        $groupKontenActive = request()->routeIs('pengumuman.*')
            || request()->routeIs('galeri-foto.*')
            || request()->routeIs('faq.*')
            || request()->routeIs('saran.*');
    @endphp

    <div class="collapse-wrap">
      {{-- ===== DASHBOARD (TIDAK dropdown) ===== --}}
      <div class="menu-group">
        <div class="menu-title-static">Dashboard</div>
        <ul class="nav">
          <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-speedometer2"></i></span><span>Dashboard</span>
            </a>
          </li>
        </ul>
      </div>

      {{-- ===== POSYANDU ANAK & BALITA (dropdown) ===== --}}
      <div class="menu-group">
        <button class="menu-title-btn"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu-posyandu"
                aria-expanded="{{ $groupPosyanduActive ? 'true' : 'false' }}">
          <span class="label">Posyandu Anak & Balita</span>
          <i class="bi bi-chevron-down chevron"></i>
        </button>
        <ul class="nav collapse {{ $groupPosyanduActive ? 'show' : '' }}" id="menu-posyandu">
          <li>
            <a href="{{ route('anak.index') }}" class="{{ request()->routeIs('anak.*') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-person-badge"></i></span><span>Data Anak & Balita</span>
            </a>
          </li>
          <li>
            <a href="{{ route('orangtua.index') }}" class="{{ request()->routeIs('orangtua.*') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-people"></i></span><span>Data Orang Tua</span>
            </a>
          </li>
          <li>
            <a href="{{ route('dataimunisasi.index') }}" class="{{ request()->routeIs('dataimunisasi.*') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-syringe"></i></span><span>Data Imunisasi</span>
            </a>
          </li>
          <li>
            <a href="{{ route('datapenimbangan.index') }}" class="{{ request()->routeIs('datapenimbangan.*') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-clipboard-pulse"></i></span><span>Data Penimbangan</span>
            </a>
          </li>
        </ul>
      </div>

      {{-- ===== PEMERIKSAAN (dropdown) ===== --}}
      <div class="menu-group">
        <button class="menu-title-btn"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu-pemeriksaan"
                aria-expanded="{{ $groupPemeriksaanActive ? 'true' : 'false' }}">
          <span class="label">Pemeriksaan</span>
          <i class="bi bi-chevron-down chevron"></i>
        </button>
        <ul class="nav collapse {{ $groupPemeriksaanActive ? 'show' : '' }}" id="menu-pemeriksaan">
          <li>
            <a href="{{ route('pemeriksaan.imunisasi') }}" class="{{ request()->routeIs('pemeriksaan.imunisasi') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-capsule-pill"></i></span><span>Imunisasi</span>
            </a>
          </li>
          <li>
            <a href="{{ route('pemeriksaan.penimbangan') }}" class="{{ request()->routeIs('pemeriksaan.penimbangan') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-clipboard-data"></i></span><span>Penimbangan</span>
            </a>
          </li>
        </ul>
      </div>

      {{-- ===== RIWAYAT (dropdown) ===== --}}
      <div class="menu-group">
        <button class="menu-title-btn"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu-riwayat"
                aria-expanded="{{ $groupRiwayatActive ? 'true' : 'false' }}">
          <span class="label">Riwayat</span>
          <i class="bi bi-chevron-down chevron"></i>
        </button>
        <ul class="nav collapse {{ $groupRiwayatActive ? 'show' : '' }}" id="menu-riwayat">
          <li>
            <a href="{{ route('riwayat.perkembangan') }}" class="{{ request()->routeIs('riwayat.perkembangan') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-graph-up-arrow"></i></span><span>Perkembangan Anak</span>
            </a>
          </li>
          <li>
            <a href="{{ route('riwayat.gizi') }}" class="{{ request()->routeIs('riwayat.gizi') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-apple"></i></span><span>Pantau Gizi</span>
            </a>
          </li>
        </ul>
      </div>

      {{-- ===== AKTIVITAS (dropdown) ===== --}}
      <div class="menu-group">
        <button class="menu-title-btn"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu-aktivitas"
                aria-expanded="{{ $groupAktivitasActive ? 'true' : 'false' }}">
          <span class="label">Aktivitas</span>
          <i class="bi bi-chevron-down chevron"></i>
        </button>
        <ul class="nav collapse {{ $groupAktivitasActive ? 'show' : '' }}" id="menu-aktivitas">
          <li>
            <a href="{{ route('event.index') }}" class="{{ request()->routeIs('event.*') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-calendar3-event"></i></span><span>Event</span>
            </a>
          </li>
          <li>
            <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-file-earmark-text"></i></span><span>Laporan</span>
            </a>
          </li>
        </ul>
      </div>

      {{-- ===== KONTEN & INFORMASI (dropdown) ===== --}}
      <div class="menu-group">
        <button class="menu-title-btn"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu-konten"
                aria-expanded="{{ $groupKontenActive ? 'true' : 'false' }}">
          <span class="label">Konten & Informasi</span>
          <i class="bi bi-chevron-down chevron"></i>
        </button>
        <ul class="nav collapse {{ $groupKontenActive ? 'show' : '' }}" id="menu-konten">
          <li>
            <a href="{{ route('pengumuman.index') }}" class="{{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-megaphone"></i></span><span>Pengumuman</span>
            </a>
          </li>
          <li>
            <a href="{{ route('galeri-foto.index') }}" class="{{ request()->routeIs('galeri-foto.*') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-images"></i></span><span>Galeri Foto</span>
            </a>
          </li>
          <li>
            <a href="{{ route('faq.index') }}" class="{{ request()->routeIs('faq.*') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-question-circle"></i></span><span>FAQ & Bantuan</span>
            </a>
          </li>
          <li>
            <a href="{{ route('saran.index') }}" class="{{ request()->routeIs('saran.*') ? 'active' : '' }}">
              <span class="ico"><i class="bi bi-chat-dots"></i></span><span>Kotak Saran</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </aside>

  {{-- ===== Main ===== --}}
  <section class="main">
    <div class="topbar">
      <button class="btn btn-sm btn-light toggle-sidebar" onclick="document.getElementById('sidenav').classList.toggle('toggled')">☰</button>

      <div class="actions">
        {{-- Toggle tema --}}
        <button id="themeToggle" class="btn-icon" title="Theme">
          <i id="themeIcon" class="bi bi-moon-stars"></i>
        </button>

        {{-- Notifikasi -> DROPDOWN --}}
        <div class="dropdown">
          <button id="notifDropdown" class="btn-icon has-unread" title="Notifications" data-bs-toggle="dropdown" aria-expanded="false" aria-haspopup="true">
            <i class="bi bi-bell"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end notif-menu p-0" aria-labelledby="notifDropdown">
            <div class="dropdown-header px-3 py-2 d-flex align-items-center gap-2">
              <i class="bi bi-bell"></i> <span>Notifikasi</span>
            </div>

            <div class="notif-scroll">
              <div class="list-group list-group-flush">
                @hasSection('notif-items')
                  @yield('notif-items')
                @else
                  <div class="list-group-item d-flex align-items-start">
                    <div class="me-2 text-warning"><i class="bi bi-exclamation-circle"></i></div>
                    <div>
                      <div class="fw-semibold">Tidak ada notifikasi baru</div>
                      <div class="small text-muted">Semua aman 🎉</div>
                    </div>
                  </div>
                @endif
              </div>
            </div>

            <div class="dropdown-footer px-3 py-2 text-end">
              <a href="{{ route('event.index') }}" class="small text-decoration-none">Lihat semua</a>
            </div>
          </div>
        </div>

        @guest
  @if (Route::has('login'))
    <a class="btn btn-sm btn-outline-success" href="{{ route('login') }}">Login</a>
  @endif
@else
  <div class="dropdown">

    <button class="btn btn-sm primary dropdown-toggle d-flex align-items-center gap-2"
            data-bs-toggle="dropdown"
            aria-expanded="false">

        {{-- FOTO PROFIL --}}
        @php
            $photo = Auth::user()->photo
                ? asset('storage/'.Auth::user()->photo)
                : null;
        @endphp

        @if($photo)
            <img src="{{ $photo }}"
                 alt="Foto Profil"
                 style="width:28px;height:28px;border-radius:50%;object-fit:cover;">
        @else
            {{-- Avatar default (inisial) --}}
            <div style="
                width:28px;
                height:28px;
                border-radius:50%;
                background:rgba(255,255,255,.35);
                display:flex;
                align-items:center;
                justify-content:center;
                font-weight:700;
                font-size:.75rem;
            ">
                {{ strtoupper(substr(Auth::user()->name,0,1)) }}
            </div>
        @endif

        {{-- NAMA USER --}}
        <span>{{ Auth::user()->name }}</span>
    </button>

    <div class="dropdown-menu dropdown-menu-end">
        <a class="dropdown-item" href="{{ route('profile.edit') }}">
            <i class="bi bi-person me-2"></i> Profil Saya
        </a>

        <div class="dropdown-divider"></div>

        <a class="dropdown-item"
           href="{{ route('logout') }}"
           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
           <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>

  </div>
@endguest


      </div>
    </div>

    <div class="content">
      @yield('content')
    </div>
  </section>
</div>

{{-- Script: Theme toggle --}}
@push('scripts')
<script>
  (function(){
    const root = document.documentElement;
    const KEY = 'app-theme';
    const themeBtn = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');

    function applyTheme(mode){
      if(mode === 'dark'){
        root.setAttribute('data-theme', 'dark');
        if(themeIcon) themeIcon.className = 'bi bi-sun';
      }else{
        root.removeAttribute('data-theme');
        if(themeIcon) themeIcon.className = 'bi bi-moon-stars';
      }
    }

    // init from storage / media
    let saved = localStorage.getItem(KEY);
    if(!saved){
      saved = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }
    applyTheme(saved);

    // toggle
    themeBtn?.addEventListener('click', ()=>{
      const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
      const next = current === 'dark' ? 'light' : 'dark';
      localStorage.setItem(KEY, next);
      applyTheme(next);
    });

    // kalau notif dibuka, anggap sudah dibaca
    const notifBtn = document.getElementById('notifDropdown');
    notifBtn?.addEventListener('shown.bs.dropdown', () => {
      notifBtn.classList.remove('has-unread');
    });
  })();
</script>
@endpush

@stack('scripts')
</body>
</html>
