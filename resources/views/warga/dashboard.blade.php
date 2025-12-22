{{-- resources/views/warga/dashboard.blade.php --}}
@extends('layouts.warga')

@push('styles')
<link rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:wght@300;400;500;600&display=swap"/>

<style>
    body{
        background:#f5f7fb;
    }

    .section-title{
        font-size:22px;
        font-weight:700;
    }

    /* ====== HEADER / HERO ====== */
    .dashboard-hero{
        border-radius:20px;
        background:linear-gradient(135deg,#4f46e5,#6366f1,#22c55e);
        color:#ffffff;
        padding:18px 22px;
        box-shadow:0 18px 40px rgba(15,23,42,.22);
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:18px;
        overflow:hidden;
        position:relative;
    }
    .dashboard-hero::before{
        content:"";
        position:absolute;
        right:-60px;
        top:-80px;
        width:260px;
        height:260px;
        border-radius:50%;
        background:rgba(191,219,254,.25);
    }
    .dashboard-hero::after{
        content:"";
        position:absolute;
        left:-40px;
        bottom:-70px;
        width:220px;
        height:220px;
        border-radius:50%;
        background:rgba(34,197,94,.16);
    }
    .dashboard-hero > *{
        position:relative;
        z-index:1;
    }
    .dashboard-hero-title{
        font-size:1.4rem;
        font-weight:700;
        margin-bottom:.25rem;
    }
    .dashboard-hero-sub{
        font-size:.9rem;
        opacity:.95;
    }
    .dashboard-hero-stat{
        display:flex;
        gap:16px;
        margin-top:14px;
        flex-wrap:wrap;
    }


    .dashboard-hero-stat-box{
        min-width:120px;
        padding:8px 12px;
        border-radius:14px;
        background:rgba(15,23,42,.22);
        backdrop-filter:blur(4px);
        font-size:.8rem;
    }
    .dashboard-hero-stat-label{
        opacity:.85;
    }
    .dashboard-hero-stat-value{
        font-size:1rem;
        font-weight:700;
    }



    /* ====== KARTU DASAR ====== */
    .card-soft{
        background:#ffffff;
        border-radius:18px;
        padding:18px 18px 16px;
        box-shadow:0 5px 18px rgba(15,23,42,.06);
        border:none;
    }

    .material-symbol{
        font-family:'Material Symbols Rounded';
        font-size:26px;
        font-variation-settings:'FILL'1,'wght'500,'GRAD'200,'opsz'48;
    }

    .profile-card{
        border-radius:18px;
        background:linear-gradient(135deg,#10b981,#22c55e);
        color:#ffffff;
        padding:18px 20px;
        box-shadow:0 10px 26px rgba(16,185,129,.45);
    }

    /* ====== KALENDER – gaya kartu biru ====== */
    .calendar-container{
        position:relative;
        border-radius:24px;
        background:linear-gradient(135deg,#1d4ed8,#2563eb,#4f46e5);
        color:#e5e7eb;
        box-shadow:0 20px 45px rgba(15,23,42,.25);
        padding:18px 20px 14px;
        overflow:hidden;
    }
    .calendar-container::before{
        content:"";
        position:absolute;
        right:-60px;
        top:-80px;
        width:260px;
        height:260px;
        border-radius:50%;
        background:rgba(219,234,254,0.18);
    }
    .calendar-container::after{
        content:"";
        position:absolute;
        left:-40px;
        bottom:-80px;
        width:200px;
        height:200px;
        border-radius:50%;
        background:rgba(30,64,175,0.18);
    }
    .calendar-container > *{
        position:relative;
        z-index:1;
    }

    .calendar-header{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:6px;
    }
    .calendar-header-title{
        font-size:.9rem;
        font-weight:600;
        color:#c7d2fe;
    }
    .calendar-month-label{
        font-size:1.05rem;
        font-weight:700;
        color:#eef2ff;
    }
    .calendar-nav-btn{
        border-radius:999px;
        border-color:rgba(191,219,254,.7);
        color:#e5e7eb;
        padding:2px 9px;
        font-size:.8rem;
    }
    .calendar-nav-btn:hover{
        background:rgba(191,219,254,.18);
    }

    .calendar-grid{
        display:grid;
        grid-template-columns:repeat(7,1fr);
        gap:4px;
        font-size:.75rem;
        margin-top:10px;
    }
    .calendar-day-header{
        text-align:center;
        font-weight:600;
        color:#bfdbfe;
        padding-bottom:4px;
    }
    .calendar-day{
        height:30px;
        border-radius:12px;
        display:flex;
        align-items:center;
        justify-content:center;
        cursor:pointer;
        font-size:.8rem;
        color:#e5e7eb;
        transition:background .15s ease, color .15s ease, transform .1s ease;
    }
    .calendar-day.disabled{
        opacity:.22;
        cursor:default;
    }
    .calendar-day.today{
        border:1px solid #bfdbfe;
    }
    .calendar-day.has-event{
        background:rgba(219,234,254,0.28);
        color:#f9fafb;
        font-weight:600;
    }
    .calendar-day.selected{
        background:#f9fafb;
        color:#1d4ed8;
        font-weight:700;
        transform:translateY(-1px);
    }

    .calendar-events-panel{
        margin-top:10px;
        background:rgba(15,23,42,0.18);
        border-radius:16px;
        padding:8px 10px;
        color:#e5e7eb;
        font-size:.8rem;
    }
    .calendar-events-panel ul{
        margin-bottom:0;
    }

    /* ====== EVENT TERDEKAT – kartu berwarna gonjreng ====== */
    .upcoming-event-item{
        display:flex;
        align-items:center;
        gap:12px;
        padding:10px 12px;
        border-radius:16px;
        position:relative;
        overflow:hidden;
        transition:background .18s ease, box-shadow .18s ease, transform .12s ease;
        margin-bottom:10px;
        border:1px solid rgba(15,23,42,0.05);
    }
    .upcoming-event-item::before{
        content:"";
        position:absolute;
        left:0;
        top:0;
        bottom:0;
        width:6px;
        background:linear-gradient(180deg,#3b82f6,#22c55e);
    }
    .upcoming-event-item:hover{
        box-shadow:0 10px 22px rgba(15,23,42,.15);
        transform:translateY(-1px);
    }

    .upcoming-event-item.event-blue{
        background:linear-gradient(135deg,#dbeafe,#60a5fa);
    }
    .upcoming-event-item.event-green{
        background:linear-gradient(135deg,#bbf7d0,#34d399);
    }
    .upcoming-event-item.event-pink{
        background:linear-gradient(135deg,#fce7f3,#f472b6);
    }

    .upcoming-event-thumb{
        width:54px;
        height:54px;
        flex-shrink:0;
        border-radius:14px;
        overflow:hidden;
        background:#e5e7eb;
        box-shadow:0 4px 10px rgba(15,23,42,.12);
    }
    .upcoming-event-thumb img{
        width:100%;
        height:100%;
        object-fit:cover;
    }

    .upcoming-event-tag{
        font-size:.7rem;
        font-weight:700;
        padding:2px 8px;
        border-radius:999px;
        background:rgba(255,255,255,.9);
        color:#1f2937;
        display:inline-block;
    }

    .upcoming-event-date-badge{
        font-size:.7rem;
        font-weight:600;
        padding:2px 8px;
        border-radius:999px;
        background:rgba(37,99,235,0.95);
        color:#f9fafb;
        display:inline-block;
    }

    .upcoming-event-title{
        font-size:1rem;
        font-weight:800;
        color:#0f172a;
        margin-top:2px;
        margin-bottom:2px;
    }
    .upcoming-event-meta{
        font-size:.8rem;
        color:#111827;
    }

    /* ====== AKSI CEPAT ====== */
    .quick-btn{
        border-radius:18px;
        border:none;
        box-shadow:0 6px 18px rgba(15,23,42,.08);
        font-size:.9rem;
        font-weight:600;
        display:flex;
        flex-direction:column;
        align-items:flex-start;
        gap:4px;
        padding:14px 14px 12px;
        text-align:left;
    }
    .quick-btn-label{
        font-size:.8rem;
        color:#6b7280;
        font-weight:500;
    }
</style>
@endpush

@section('content')
@php
    $anakAktif = $anakAktif ?? null;
@endphp

<div class="container-fluid py-3">

    {{-- ================= HEADER / HERO ================= --}}
    <div class="dashboard-hero mb-4">
        <div>
            <div class="dashboard-hero-title">Dashboard Warga Posyandu</div>
            <div class="dashboard-hero-sub">
                Pantau tumbuh kembang anak, jadwal kegiatan, dan riwayat pemeriksaan secara mudah.
            </div>

            <div class="dashboard-hero-stat">
                <div class="dashboard-hero-stat-box">
                    <div class="dashboard-hero-stat-label">Total Anak Terdaftar</div>
                    <div class="dashboard-hero-stat-value">
                        {{ $anak->count() }}
                    </div>
                </div>

                {{-- === DROPDOWN PILIH ANAK AKTIF (JIKA LEBIH DARI 1 ANAK) === --}}
@if($anak->count() > 1)
    <form method="GET" class="mt-3" style="max-width:260px">
        <label class="small fw-semibold mb-1">Pilih Anak</label>
        <select name="anak_id"
                class="form-select form-select-sm"
                onchange="this.form.submit()">
            @foreach($anak as $a)
                <option value="{{ $a->id }}"
                    {{ $anakAktif && $anakAktif->id === $a->id ? 'selected' : '' }}>
                    {{ $a->nama_lengkap }} ({{ $a->umur ?? '-' }})
                </option>
            @endforeach
        </select>
    </form>
@endif

                <div class="dashboard-hero-stat-box">
                    <div class="dashboard-hero-stat-label">Riwayat Pemeriksaan</div>
                    <div class="dashboard-hero-stat-value">
                        {{ $riwayatCount }}
                    </div>
                </div>
                <div class="dashboard-hero-stat-box">
                    <div class="dashboard-hero-stat-label">Total Imunisasi</div>
                    <div class="dashboard-hero-stat-value">
                        {{ $totalImunisasi }}
                    </div>
                </div>
            </div>
        </div>

        @if($anakAktif)
            <div class="profile-card" style="min-width:260px;max-width:320px;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small mb-1">Anak Aktif</div>
                        <h5 class="fw-bold mb-0">{{ $anakAktif->nama_lengkap }}</h5>
                        <div class="small mt-1">
                            {{ $anakAktif->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                            • {{ $anakAktif->umur ?? '-' }}
                        </div>
                        <div class="small opacity-75">
                            NIK: {{ $anakAktif->nik }}
                        </div>
                    </div>
                    <span class="material-symbol" style="font-size:42px;opacity:.9">child_care</span>
                </div>
            </div>
        @endif
    </div>

    {{-- ================= RINGKASAN & KALENDER ================= --}}
    <div class="row g-3 mb-4">

        {{-- Ringkasan + Grafik --}}
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3 text-secondary">Ringkasan Kesehatan Terakhir</h5>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <div class="card-soft d-flex gap-3 align-items-center">
                        <span class="material-symbol text-primary" style="font-size:34px;">monitor_heart</span>
                        <div>
                            <div class="small text-muted">Status Gizi</div>
                            <div class="fw-bold h6 mb-0">
                                {{ $lastCheck?->status_gizi ?? 'Belum Ada Data' }}
                            </div>
                            @if($lastCheck)
                                <div class="small text-muted">
                                    per {{ $lastCheck->tanggal->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">

                    <div class="card-soft d-flex gap-3 align-items-center">
                        <span class="material-symbol text-success" style="font-size:34px;">weight</span>
                        <div>
                            <div class="small text-muted">Berat Badan</div>
                            <div class="fw-bold h6 mb-0">
                                {{ $lastCheck?->berat_badan ?? '-' }} <span class="small">kg</span>
                            </div>
                            @if($lastCheck)
                                <div class="small text-muted">
                                    {{ $lastCheck->tanggal->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-soft d-flex gap-3 align-items-center">
                        <span class="material-symbol text-warning" style="font-size:34px;">height</span>
                        <div>
                            <div class="small text-muted">Tinggi Badan</div>
                            <div class="fw-bold h6 mb-0">
                                {{ $lastCheck?->tinggi_badan ?? '-' }} <span class="small">cm</span>
                            </div>
                            @if($lastCheck)
                                <div class="small text-muted">
                                    {{ $lastCheck->tanggal->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-soft">
                <h6 class="fw-bold mb-3 text-secondary">Grafik Pertumbuhan Anak</h6>
                <canvas id="growthChart" height="170"></canvas>
            </div>
        </div>

        {{-- Kalender & Event Terdekat --}}
        <div class="col-lg-6">
            <h5 class="fw-bold mb-3 text-secondary">Kalender Kegiatan Posyandu</h5>

            <div class="calendar-container mb-3">
                <div class="calendar-header">
                    <button id="prevMonth" class="btn btn-sm btn-outline-light calendar-nav-btn">‹</button>
                    <div>
                        <div class="calendar-header-title">Kalender Kegiatan</div>
                        <div id="calendarMonthLabel" class="calendar-month-label"></div>
                    </div>
                    <button id="nextMonth" class="btn btn-sm btn-outline-light calendar-nav-btn">›</button>
                </div>

                <div id="calendarGrid" class="calendar-grid"></div>

                <div class="calendar-events-panel">
                    <strong>Event tanggal <span id="selectedDateLabel">-</span></strong>
                    <ul id="eventList" class="mt-2 mb-0 ps-3"></ul>
                </div>
            </div>

            {{-- ==== EVENT TERDEKAT (gonjreng + judul event jelas) ==== --}}
<div class="card-soft">
    <h6 class="fw-bold mb-2 text-secondary">Event Terdekat</h6>

    @forelse($upcomingEvents as $e)
        @php
            $tanggalLabel = $e->tanggal instanceof \Carbon\Carbon
                ? $e->tanggal->format('d M Y')
                : \Carbon\Carbon::parse($e->tanggal)->format('d M Y');

            // sama seperti di controller: fallback judul
            $judulEvent =
                $e->judul
                ?? $e->nama_kegiatan
                ?? $e->title
                ?? 'Kegiatan Posyandu';

            $colorClasses = ['event-blue','event-green','event-pink'];
            $colorClass = $colorClasses[$loop->index % count($colorClasses)];
        @endphp

        <div class="upcoming-event-item {{ $colorClass }}">
            {{-- Thumbnail --}}
            <div class="upcoming-event-thumb">
                @if(!empty($e->gambar))
                    <img src="{{ asset('storage/'.$e->gambar) }}"
                         alt="{{ $judulEvent }}">
                @else
                    <div class="d-flex w-100 h-100 align-items-center justify-content-center bg-light">
                        <span class="material-symbol text-secondary">event</span>
                    </div>
                @endif
            </div>

            {{-- Info event --}}
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                    {{-- Tag kecil pakai judul event juga / bisa diganti kategori kalau ada --}}
                    <span class="upcoming-event-tag">
                        {{ $judulEvent }}
                    </span>
                    <span class="upcoming-event-date-badge">
                        {{ $tanggalLabel ?? 'Tanggal belum ditentukan' }}
                    </span>
                </div>

                {{-- Judul event besar --}}
                <div class="upcoming-event-title">
                    {{ $judulEvent }}
                </div>

                <div class="upcoming-event-meta">
                    @if(!empty($e->lokasi))
                        Lokasi: {{ $e->lokasi }}
                    @else
                        Jadwal kegiatan posyandu mendatang
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="small text-muted">Belum ada event terjadwal.</div>
    @endforelse
</div>


    {{-- ================= AKSI CEPAT ================= --}}
    <h5 class="fw-bold mb-2 text-secondary">Aksi Cepat</h5>
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <a href="{{ route('anak.index') }}" class="btn btn-light w-100 quick-btn">
                <span class="quick-btn-label">Lihat data lengkap</span>
                <span>Data Anak</span>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('warga.riwayat') }}" class="btn btn-light w-100 quick-btn">
                <span class="quick-btn-label">Riwayat penimbangan</span>
                <span>Riwayat Pemeriksaan</span>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('warga.laporan') }}" class="btn btn-light w-100 quick-btn">
                <span class="quick-btn-label">Rekap tumbuh kembang</span>
                <span>Laporan Anak</span>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="{{ route('warga.event') }}" class="btn btn-light w-100 quick-btn">
                <span class="quick-btn-label">Jadwal kegiatan</span>
                <span>Daftar Event</span>
            </a>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ================== GRAFIK PERTUMBUHAN ==================
    const growthCtx = document.getElementById('growthChart');
    if (growthCtx) {
        new Chart(growthCtx, {
            type: 'line',
            data: {
                labels: @json($tanggal),
                datasets: [
                    {
                        label: 'Berat Badan (kg)',
                        data: @json($berat),
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16,185,129,0.15)',
                        borderWidth: 2.5,
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Tinggi Badan (cm)',
                        data: @json($tinggi),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59,130,246,0.15)',
                        borderWidth: 2.5,
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                plugins: { legend: { position: 'bottom' } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero:false, grid:{ color:'#eef2f8' } }
                }
            }
        });
    }

    // ================== KALENDER EVENT ==================
    const events = @json($calendarEvents);
    const grid   = document.getElementById('calendarGrid');
    const monthLabel = document.getElementById('calendarMonthLabel');
    const prevBtn = document.getElementById('prevMonth');
    const nextBtn = document.getElementById('nextMonth');
    const selectedDateLabel = document.getElementById('selectedDateLabel');
    const eventList = document.getElementById('eventList');

    let current = new Date();

    function formatDate(d){
        const y = d.getFullYear();
        const m = String(d.getMonth()+1).padStart(2,'0');
        const day = String(d.getDate()).padStart(2,'0');
        return `${y}-${m}-${day}`;
    }

    function renderCalendar() {
        const year = current.getFullYear();
        const month = current.getMonth();

        const monthNames = [
            'Januari','Februari','Maret','April','Mei','Juni',
            'Juli','Agustus','September','Oktober','November','Desember'
        ];
        const dayHeaders = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];

        monthLabel.textContent = `${monthNames[month]} ${year}`;
        grid.innerHTML = '';

        // header hari
        dayHeaders.forEach(h => {
            const div = document.createElement('div');
            div.className = 'calendar-day-header';
            div.textContent = h;
            grid.appendChild(div);
        });

        const first = new Date(year, month, 1);
        const last  = new Date(year, month + 1, 0);
        const startDay = first.getDay();

        // hari sebelum awal bulan
        for (let i=0; i<startDay; i++) {
            const div = document.createElement('div');
            div.className = 'calendar-day disabled';
            grid.appendChild(div);
        }

        const todayStr = formatDate(new Date());

        for (let d=1; d<=last.getDate(); d++) {
            const dateObj = new Date(year, month, d);
            const dateStr = formatDate(dateObj);

            const div = document.createElement('div');
            div.className = 'calendar-day';
            div.textContent = d;

            if (dateStr === todayStr) {
                div.classList.add('today');
            }

            const dayEvents = events.filter(e => e.date === dateStr);
            if (dayEvents.length > 0) {
                div.classList.add('has-event');
                div.addEventListener('click', () => {
                    document
                        .querySelectorAll('.calendar-day')
                        .forEach(el => el.classList.remove('selected'));

                    div.classList.add('selected');
                    selectedDateLabel.textContent = dateObj.toLocaleDateString('id-ID');

                    eventList.innerHTML = '';
                    dayEvents.forEach(ev => {
                        const li = document.createElement('li');
                        li.textContent = ev.title + (ev.description ? ' - ' + ev.description : '');
                        eventList.appendChild(li);
                    });
                });
            }

            grid.appendChild(div);
        }
    }

    prevBtn.addEventListener('click', () => {
        current.setMonth(current.getMonth() - 1);
        renderCalendar();
    });
    nextBtn.addEventListener('click', () => {
        current.setMonth(current.getMonth() + 1);
        renderCalendar();
    });

    renderCalendar();
});
</script>
@endpush
