<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Posyandu Mugi Lestari</title>

  {{-- Bootstrap --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  {{-- Google Font --}}
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet" />

  <style>
    :root {
      --brand: #10b981;
      --brand-dark: #059669;
      --brand-soft: #ecfdf5;
      --text-main: #0f172a;
      --text-muted: #6b7280;
      --bg: #f8fafc;
      --card: #ffffff;
      --border-soft: #e5e7eb;
    }

    body {
      font-family: "Nunito", sans-serif;
      background-color: var(--bg);
      color: var(--text-main);
      overflow-x: hidden;
    }

    /* NAVBAR */
    .navbar {
      background-color: #ffffff;
      box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06);
      padding: 0.8rem 0;
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      font-weight: 800;
      font-size: 1.25rem;
      color: var(--brand-dark) !important;
      letter-spacing: 0.02em;
    }

    .navbar-brand img {
      width: 48px;
      height: 48px;
      margin-right: 10px;
      object-fit: contain;
    }

    .navbar-subtitle {
      font-size: 0.8rem;
      font-weight: 500;
      color: var(--text-muted);
      margin-top: -4px;
    }

    /* HERO SECTION */
    .hero {
      min-height: calc(100vh - 72px);
      display: flex;
      align-items: center;
      padding: 3.5rem 0 3rem;
      position: relative;
      background: radial-gradient(circle at top left, #ecfdf5 0, #f9fafb 42%, #e0f2fe 100%);
      overflow: hidden;
    }

    .hero-inner {
      position: relative;
      z-index: 1;
    }

    .hero::before {
      content: "";
      position: absolute;
      width: 420px;
      height: 420px;
      background: rgba(16, 185, 129, 0.08);
      border-radius: 50%;
      top: -120px;
      right: -80px;
      filter: blur(1px);
    }

    .hero::after {
      content: "";
      position: absolute;
      width: 260px;
      height: 260px;
      background: rgba(59, 130, 246, 0.06);
      border-radius: 50%;
      bottom: -100px;
      left: -60px;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.3rem 0.7rem;
      border-radius: 999px;
      background: rgba(16, 185, 129, 0.08);
      color: #047857;
      font-size: 0.8rem;
      font-weight: 600;
      margin-bottom: 0.9rem;
    }

    .hero-badge span.dot {
      width: 8px;
      height: 8px;
      border-radius: 999px;
      background: #22c55e;
    }

    .hero-title {
      font-weight: 800;
      color: var(--text-main);
      font-size: 2.6rem;
      line-height: 1.25;
      margin-bottom: 0.8rem;
    }

    .hero-title span.highlight {
      color: var(--brand-dark);
    }

    .hero-subtitle {
      color: var(--text-muted);
      font-size: 1.02rem;
      line-height: 1.7;
      max-width: 560px;
    }

    .hero-list {
      margin-top: 1.2rem;
      margin-bottom: 0.5rem;
    }

    .hero-list li {
      color: var(--text-muted);
      font-size: 0.95rem;
      margin-bottom: 0.15rem;
    }

    .hero-list strong {
      color: var(--text-main);
    }

    .hero-buttons .btn {
      padding: 0.75rem 2rem;
      font-size: 1.02rem;
      border-radius: 999px;
      transition: all 0.25s ease;
      font-weight: 600;
    }

    .btn-success {
      background-color: var(--brand);
      border-color: var(--brand);
    }

    .btn-success:hover {
      background-color: var(--brand-dark);
      border-color: var(--brand-dark);
      transform: translateY(-1px);
      box-shadow: 0 10px 24px rgba(5, 150, 105, 0.25);
    }

    .btn-outline-success {
      color: var(--brand-dark);
      border-color: var(--brand);
      background: #ffffff;
    }

    .btn-outline-success:hover {
      background-color: var(--brand);
      color: #fff;
      transform: translateY(-1px);
      box-shadow: 0 10px 22px rgba(16, 185, 129, 0.22);
    }

    .hero-meta {
      margin-top: 1.25rem;
      display: flex;
      flex-wrap: wrap;
      gap: 1.25rem;
      font-size: 0.9rem;
      color: var(--text-muted);
    }

    .hero-meta span {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
    }

    .meta-dot {
      width: 6px;
      height: 6px;
      border-radius: 999px;
      background: #6ee7b7;
    }

    /* HERO IMAGE BLOCK */
    .hero-visual-wrapper {
      position: relative;
      max-width: 500px;
      margin-left: auto;
    }

    .hero-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 24px;
      padding: 0.75rem;
      box-shadow: 0 16px 40px rgba(15, 23, 42, 0.2);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(148, 163, 184, 0.25);
    }

    .hero-image-inner {
      border-radius: 20px;
      overflow: hidden;
    }

    .hero-image-inner img {
      width: 100%;
      display: block;
      object-fit: cover;
      transition: transform 0.45s ease;
    }

    .hero-card:hover img {
      transform: scale(1.04);
    }

    .hero-pill {
      position: absolute;
      bottom: 10px;
      left: 14px;
      background: rgba(15, 23, 42, 0.82);
      color: #e5e7eb;
      padding: 0.4rem 0.7rem;
      border-radius: 999px;
      font-size: 0.78rem;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
    }

    .hero-pill span.indicator {
      width: 8px;
      height: 8px;
      border-radius: 999px;
      background: #22c55e;
    }

    /* STATS MINI BAR */
    .hero-stats {
      display: flex;
      gap: 1rem;
      margin-top: 1rem;
      font-size: 0.8rem;
      color: var(--text-muted);
    }

    .hero-stat-item {
      padding: 0.65rem 0.9rem;
      border-radius: 0.9rem;
      background: rgba(255, 255, 255, 0.9);
      border: 1px solid rgba(148, 163, 184, 0.35);
    }

    .hero-stat-item .value {
      font-weight: 700;
      font-size: 0.9rem;
      color: var(--text-main);
    }

    /* FEATURES SECTION */
    .features {
      padding: 0 0 3rem;
      background: transparent;
    }

    .features-header {
      text-align: center;
      margin-bottom: 1.8rem;
    }

    .features-header h2 {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--text-main);
      margin-bottom: 0.3rem;
    }

    .features-header p {
      color: var(--text-muted);
      font-size: 0.95rem;
      margin: 0;
    }

    .feature-card {
      background: var(--card);
      border-radius: 18px;
      padding: 1.3rem 1.2rem;
      border: 1px solid rgba(148, 163, 184, 0.3);
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
      height: 100%;
      transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }

    .feature-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 40px rgba(15, 23, 42, 0.1);
      border-color: rgba(16, 185, 129, 0.5);
    }

    .feature-label {
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #16a34a;
      margin-bottom: 0.25rem;
    }

    .feature-title {
      font-size: 1rem;
      font-weight: 700;
      margin-bottom: 0.3rem;
    }

    .feature-text {
      font-size: 0.9rem;
      color: var(--text-muted);
      margin-bottom: 0;
    }

    @media (max-width: 992px) {
      .hero {
        padding: 3rem 0 2.5rem;
      }

      .hero-title {
        font-size: 2.2rem;
      }

      .hero-inner {
        text-align: center;
      }

      .hero-subtitle,
      .hero-list {
        margin-left: auto;
        margin-right: auto;
      }

      .hero-buttons {
        justify-content: center;
      }

      .hero-meta {
        justify-content: center;
      }

      .hero-visual-wrapper {
        margin: 2.4rem auto 0;
      }

      .hero-stats {
        justify-content: center;
      }
    }

    @media (max-width: 576px) {
      .hero {
        padding: 2.4rem 0 2rem;
      }

      .hero-title {
        font-size: 1.9rem;
      }

      .navbar {
        padding-inline: 0.75rem;
      }
    }
  </style>
</head>

<body>
  {{-- NAVBAR --}}
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand" href="/">
        <img src="{{ asset('images/logoposyandu.png') }}" alt="Logo Posyandu" />
        <div>
          <div>Posyandu Mugi Lestari</div>
          <div class="navbar-subtitle">Desa Candirenggo · Kecamatan Ayah</div>
        </div>
      </a>
    </div>
  </nav>

  {{-- HERO --}}
  <section class="hero">
    <div class="container hero-inner">
      <div class="row align-items-center justify-content-between">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <div class="hero-badge">
            <span class="dot"></span>
            Platform digital untuk kader & orang tua
          </div>

          <h1 class="hero-title">
            Sistem Manajemen <span class="highlight">Posyandu Anak &amp; Balita</span>
          </h1>

          <p class="hero-subtitle">
            Membantu kader mencatat data anak &amp; balita, memantau tumbuh kembang,
            mengatur jadwal imunisasi, dan menyusun laporan secara cepat dan rapi.
          </p>

          <ul class="hero-list list-unstyled">
            <li><strong>• Tepat guna:</strong> dirancang untuk kebutuhan Posyandu di tingkat desa.</li>
            <li><strong>• Mudah digunakan:</strong> tampilan sederhana untuk kader dan orang tua.</li>
            <li><strong>• Data terpusat:</strong> riwayat pemeriksaan anak tersimpan dengan aman.</li>
          </ul>

          <div class="hero-buttons mt-4 d-flex flex-wrap gap-2">
            <a href="{{ route('login') }}" class="btn btn-outline-success">
              Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-success">
              Register
            </a>
          </div>

          <div class="hero-meta">
            <span><span class="meta-dot"></span> Akses dari HP maupun komputer</span>
            <span><span class="meta-dot"></span> Dibangun khusus untuk Posyandu Mugi Lestari</span>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="hero-visual-wrapper">
            <div class="hero-card">
              <div class="hero-image-inner">
                <img src="{{ asset('images/allpict.jpg') }}" alt="Ilustrasi Posyandu" />
              </div>
              <div class="hero-pill">
                <span class="indicator"></span>
                Layanan Posyandu berjalan lebih teratur
              </div>
            </div>

            <div class="hero-stats">
              <div class="hero-stat-item">
                <div class="value">Data Anak</div>
                <div>Terpantau tiap bulan</div>
              </div>
              <div class="hero-stat-item">
                <div class="value">Imunisasi</div>
                <div>Jadwal lebih teratur</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- FEATURES --}}
  <section class="features">
    <div class="container">
      <div class="features-header">
        <h2>Kenapa menggunakan sistem ini?</h2>
        <p>Memberi dukungan nyata bagi kader dan orang tua dalam layanan Posyandu.</p>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-label">Pencatatan</div>
            <div class="feature-title">Data Anak &amp; Balita Terpusat</div>
            <p class="feature-text">
              Seluruh data identitas, riwayat pemeriksaan, dan hasil penimbangan tersimpan dalam satu sistem.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-label">Pemantauan</div>
            <div class="feature-title">Pantau Tumbuh Kembang</div>
            <p class="feature-text">
              Grafik pertumbuhan membantu kader dan orang tua memantau status gizi dan perkembangan anak.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-label">Pelaporan</div>
            <div class="feature-title">Laporan Lebih Praktis</div>
            <p class="feature-text">
              Membantu menyusun rekap bulanan yang rapi untuk kebutuhan pelaporan ke desa atau puskesmas.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- FOOTER --}}
  <footer>
    &copy; {{ date('Y') }} <strong>Posyandu Mugi Lestari</strong>. Semua hak dilindungi.
  </footer>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
