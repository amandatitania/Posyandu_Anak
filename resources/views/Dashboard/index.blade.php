@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
    --page-bg:#f5f7fb;
    --card-bg:#ffffff;
    --card-border:#e5e7eb;
    --text:#0f172a;
    --muted:#64748b;

    --emerald:#10b981;
    --emerald-soft:#ecfdf5;
    --emerald-dark:#059669;

    --blue:#0ea5e9;
    --blue-soft:#eff6ff;
    --pink:#ec4899;
    --pink-soft:#fdf2f8;
    --orange:#f97316;
    --orange-soft:#fff7ed;

    --kpi1:#ecfdf5; --kpi1b:#a7f3d0;
    --kpi2:#eff6ff; --kpi2b:#bfdbfe;
    --kpi3:#fdf2f8; --kpi3b:#fbcfe8;
    --kpi4:#fff7ed; --kpi4b:#fed7aa;
    --kpi5:#f0f9ff; --kpi5b:#bae6fd;

    --radius:18px;
    --radius-sm:14px;
    --shadow:0px 10px 30px rgba(15,23,42,0.08);
}

body {
    background: var(--page-bg);
    font-family: 'Nunito', sans-serif;
    color: var(--text);
}

.muted{
    color: var(--muted);
    font-size:.9rem;
}

/* CARD GENERIC */
.cardish {
    background: var(--card-bg);
    border: 1px solid var(--card-border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

/* HEADER */
.dashboard-header-title{
    font-size:1.6rem;
    font-weight:800;
    letter-spacing:.02em;
}
.dashboard-header-subtitle{
    font-size:.9rem;
}

/* Search bar */
.search-modern {
    width:320px;
    max-width:100%;
    background:white;
    border-radius:999px;
    border:1px solid #e2e8f0;
    padding:8px 14px;
    display:flex;
    align-items:center;
    box-shadow:0 4px 18px rgba(15,23,42,.08);
    transition:.25s;
}
.search-modern:hover{
    box-shadow:0 6px 22px rgba(15,23,42,.12);
}
.search-modern input {
    border:none;
    outline:none;
    width:100%;
    margin-left:8px;
    font-size:.92rem;
    color:var(--text);
}

/* KPI */
.kpi {
    border-radius:var(--radius);
    padding:16px 16px 12px;
    border:1px solid;
    position:relative;
    overflow:hidden;
}

.kpi-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:6px;
}

.kpi-label{
    font-size:.85rem;
    color:var(--muted);
    font-weight:500;
}

.kpi-icon{
    width:32px;
    height:32px;
    border-radius:999px;
    display:grid;
    place-items:center;
    font-size:16px;
    background:rgba(255,255,255,.8);
}

.kpi-value{
    font-size:1.6rem;
    font-weight:800;
    line-height:1.1;
}

.kpi-1 { background:var(--kpi1); border-color:var(--kpi1b); }
.kpi-2 { background:var(--kpi2); border-color:var(--kpi2b); }
.kpi-3 { background:var(--kpi3); border-color:var(--kpi3b); }
.kpi-4 { background:var(--kpi4); border-color:var(--kpi4b); }
.kpi-5 { background:var(--kpi5); border-color:var(--kpi5b); }

.kpi canvas{
    margin-top:2px;
}

/* Divider */
.divider{
    height:1px;
    background:var(--card-border);
    margin:10px 0;
}

/* Event */
.event-item {
    border-radius:var(--radius-sm);
    padding:12px 14px;
    background:#ecfdf5;
    border:1px solid #bbf7d0;
    transition:.2s;
}
.event-item:hover {
    background:#d1fae5;
    transform:translateY(-1px);
}
.event-thumb{
    width:72px;
    height:72px;
    border-radius:16px;
    overflow:hidden;
    flex-shrink:0;
    background:#e5e7eb;
}

/* Analytics */
.analytics-card {
    border-radius:var(--radius);
    overflow:hidden;
    background:white;
    box-shadow:var(--shadow);
    border:1px solid var(--card-border);
}
.analytics-header {
    background:linear-gradient(120deg,#059669,#10b981);
    padding:12px 18px;
    color:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
}
.analytics-header span.icon{
    width:30px;
    height:30px;
    border-radius:999px;
    background:rgba(255,255,255,.18);
    display:grid;
    place-items:center;
}
.analytics-item {
    padding:10px 12px;
    border-radius:var(--radius-sm);
    font-size:.85rem;
}
.analytics-grid {
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:10px;
}

.analytics-1{ background:#fff7ed; border:1px solid #fed7aa; }
.analytics-2{ background:#eff6ff; border:1px solid #bfdbfe; }
.analytics-3{ background:#ecfdf5; border:1px solid #bbf7d0; }
.analytics-4{ background:#fdf2f8; border:1px solid #fbcfe8; }

.analytics-value{
    font-size:1.1rem;
    font-weight:700;
}

/* CHART CARD TITLES */
.chart-title{
    font-weight:600;
    font-size:.95rem;
    display:flex;
    align-items:center;
    gap:6px;
}
.chart-title span.dot{
    width:8px;
    height:8px;
    border-radius:999px;
    background:#0ea5e9;
}

/* Responsive tweaks */
@media (max-width: 768px){
    .dashboard-header-title{
        font-size:1.3rem;
    }
}
</style>
@endpush


@section('content')

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
    <div class="mb-2 mb-md-0">
        <div class="dashboard-header-title">Dashboard</div>
        <div class="dashboard-header-subtitle muted">Posyandu Anak &amp; Balita</div>
    </div>

    <div class="search-modern mt-2 mt-md-0">
        <i class="bi bi-search text-muted"></i>
        <input id="globalSearch" placeholder="Cari event / kegiatan...">
    </div>
</div>


{{-- KPI --}}
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5 g-3">

    {{-- TOTAL ANAK --}}
    <div class="col">
        <div class="kpi kpi-1">
            <div class="kpi-header">
                <div class="kpi-label">Total Anak</div>
                <div class="kpi-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="kpi-value">{{ $totalAnak }}</div>
            <canvas id="spark1" height="40"></canvas>
        </div>
    </div>

    {{-- LAKI-LAKI --}}
    <div class="col">
        <div class="kpi kpi-2">
            <div class="kpi-header">
                <div class="kpi-label">Laki-laki</div>
                <div class="kpi-icon">
                    <i class="bi bi-gender-male"></i>
                </div>
            </div>
            <div class="kpi-value">{{ $totalLaki }}</div>
            <canvas id="spark2" height="40"></canvas>
        </div>
    </div>

    {{-- PEREMPUAN --}}
    <div class="col">
        <div class="kpi kpi-3">
            <div class="kpi-header">
                <div class="kpi-label">Perempuan</div>
                <div class="kpi-icon">
                    <i class="bi bi-gender-female"></i>
                </div>
            </div>
            <div class="kpi-value">{{ $totalPerempuan }}</div>
            <canvas id="spark3" height="40"></canvas>
        </div>
    </div>

    {{-- STUNTING --}}
    <div class="col">
        <div class="kpi kpi-4">
            <div class="kpi-header">
                <div class="kpi-label">Stunting</div>
                <div class="kpi-icon">
                    <i class="bi bi-activity"></i>
                </div>
            </div>
            <div class="kpi-value">{{ $stunting }}</div>
            <canvas id="spark4" height="40"></canvas>
        </div>
    </div>

    {{-- TOTAL KEGIATAN --}}
    <div class="col">
        <div class="kpi kpi-5">
            <div class="kpi-header">
                <div class="kpi-label">Total Kegiatan</div>
                <div class="kpi-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>
            </div>
            <div class="kpi-value">{{ $totalEvent }}</div>
            <canvas id="spark5" height="40"></canvas>
        </div>
    </div>

</div>




{{-- CHART + RINGKASAN --}}
<div class="row g-3 mt-3">

    {{-- LINE CHART --}}
    <div class="col-xl-8 col-12">
        <div class="p-3 cardish mb-2">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="chart-title">
                    <span class="dot"></span>
                    <span>Grafik Stunting (6 Bulan Terakhir)</span>
                </div>
                <small class="muted">Per anak (distinct / bulan)</small>
            </div>
            <canvas id="chartStunting" height="110"></canvas>
        </div>
    </div>

    {{-- RINGKASAN HARI INI --}}
    <div class="col-xl-4 col-12">
        <div class="p-3 cardish text-white"
             style="background:linear-gradient(180deg,#10b981,#059669)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="opacity-75">Ringkasan Hari Ini</div>
                    <div class="h3 fw-bold mt-1 mb-1">{{ $stunting }} anak stunting</div>
                    <small class="opacity-75">Perlu pemantauan dan konseling gizi lanjutan.</small>
                </div>

                <div style="width:55px;height:55px;border-radius:16px;background:rgba(255,255,255,.24);display:grid;place-items:center">
                    📊
                </div>
            </div>

            <div class="divider" style="background:rgba(255,255,255,.25);"></div>

            <a href="{{ route('laporan.index') }}" class="btn btn-light btn-sm rounded-pill mt-1">
                Lihat Laporan
            </a>
        </div>
    </div>

</div>


{{-- MINI CHARTS --}}
<div class="row g-3 mt-2">

    {{-- STATUS GIZI --}}
    <div class="col-xl-4 col-md-6 col-12">
        <div class="p-3 cardish h-100">
            <div class="chart-title mb-2">
                <span class="dot" style="background:#10b981;"></span>
                <span>Status Gizi (Distribusi)</span>
            </div>
            <canvas id="chartDonut" height="180"></canvas>
        </div>
    </div>

    {{-- STUNTING GENDER --}}
    <div class="col-xl-4 col-md-6 col-12">
        <div class="p-3 cardish h-100">
            <div class="chart-title mb-2">
                <span class="dot" style="background:#ec4899;"></span>
                <span>Stunting (Laki vs Perempuan)</span>
            </div>
            <canvas id="chartGender" height="180"></canvas>
        </div>
    </div>

    {{-- 🔹 RINGKASAN CEPAT & OPERASIONAL --}}
<div class="col-xl-4 col-md-12 col-12">
    <div class="p-3 cardish h-100 d-flex flex-column justify-content-between">

        {{-- Header --}}
        <div>
            <div class="chart-title mb-2">
                <span class="dot" style="background:#0ea5e9;"></span>
                <span>Ringkasan Cepat Posyandu</span>
            </div>

            <p class="muted mb-3">
                Ikhtisar kondisi terkini anak balita untuk mendukung
                pengambilan keputusan kader posyandu.
            </p>

            {{-- PRIORITAS --}}
            <div class="mb-2">
                <div class="fw-semibold mb-1">🔔 Prioritas Pemantauan</div>
                <small class="text-muted">
                    {{ $stunting }} anak terindikasi stunting dari total {{ $totalAnak }} anak terdaftar.
                </small>
            </div>

            {{-- IMUNISASI --}}
            <div class="mb-2">
                <div class="fw-semibold mb-1">💉 Status Imunisasi</div>
                <small class="text-muted">
                    {{ $imunisasiLengkap }}% anak telah memiliki riwayat imunisasi.
                    @if($imunisasiLengkap < 80)
                        Perlu sweeping imunisasi lanjutan.
                    @else
                        Cakupan tergolong baik.
                    @endif
                </small>
            </div>

            {{-- PENIMBANGAN --}}
            <div class="mb-2">
                <div class="fw-semibold mb-1">⚖️ Penimbangan Bulan Ini</div>
                <small class="text-muted">
                    {{ $cakupanTimbang }}% anak telah ditimbang.
                    @if($cakupanTimbang < 85)
                        Disarankan pengingat ke orang tua.
                    @else
                        Target bulanan hampir tercapai.
                    @endif
                </small>
            </div>

            {{-- REKOMENDASI --}}
            <div class="mt-2">
                <div class="fw-semibold mb-1">🩺 Rekomendasi Utama</div>
                <small class="text-muted">
                    {{ $rekomendasi }}
                </small>
            </div>
        </div>

        {{-- STATUS OPERASIONAL --}}
        <div class="mt-3 pt-2 border-top">
            <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 me-1">
                Data Aktif
            </span>
            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                Siap Evaluasi
            </span>
        </div>

    </div>
</div>



{{-- EVENTS + ANALISIS --}}
<div class="row g-3 mt-3">

    {{-- ================= EVENT LIST (KIRI) ================= --}}
    <div class="col-12 col-xxl-8">
        <div class="p-3 cardish h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="chart-title">
                    <span class="dot" style="background:#f97316;"></span>
                    <span>Recent Event List</span>
                </div>

                @if(count($recentEvent) > 3)
                    <button id="toggleEvent"
                        class="btn btn-sm btn-outline-success rounded-pill">
                        Lihat Semua
                    </button>
                @endif
            </div>

            <div id="eventList">
                @foreach($recentEvent as $index => $event)
                    @php
                        $tgl = \Carbon\Carbon::parse($event->tanggal)
                                ->translatedFormat('d F Y');

                        $foto = $event->foto
                            ? asset('storage/'.$event->foto)
                            : asset('images/default-event.jpg');

                        $searchText = strtolower(
                            $event->nama_kegiatan.' '.$tgl.' '.($event->lokasi ?? '').' '.($event->deskripsi ?? '')
                        );
                    @endphp

                    <div class="event-item d-flex gap-3 mb-2 align-items-stretch
                        {{ $index >= 3 ? 'd-none extra-event' : '' }}"
                        data-text="{{ $searchText }}">

                        <div class="event-thumb">
                            <img src="{{ $foto }}"
                                 style="width:100%;height:100%;object-fit:cover;"
                                 alt="Foto event">
                        </div>

                        <div class="flex-grow-1 d-flex flex-column justify-content-between">
                            <div>
                                <div class="fw-semibold">{{ $event->nama_kegiatan }}</div>

                                <div class="small text-muted mb-1">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $tgl }}
                                    @if($event->lokasi)
                                        <span class="ms-2">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $event->lokasi }}
                                        </span>
                                    @endif
                                </div>

                                @if($event->deskripsi)
                                    <div class="small muted">
                                        {{ Str::limit($event->deskripsi, 90) }}
                                    </div>
                                @endif
                            </div>

                            <div class="mt-2">
                                <a href="{{ route('event.show', $event->id) }}"
                                   class="btn btn-sm btn-success rounded-pill px-3">
                                    Detail Event
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($recentEvent->isEmpty())
                    <div class="muted">Belum ada event baru.</div>
                @endif
            </div>
        </div>
    </div>

    {{-- ================= ANALISIS & REKOMENDASI (KANAN) ================= --}}
    <div class="col-12 col-xxl-4">
        <div class="analytics-card h-100">
            <div class="analytics-header">
                <span>Analisis &amp; Rekomendasi</span>
                <span class="icon">🩺</span>
            </div>

            <div class="analytics-body p-3">
                <div class="analytics-grid">

                    <div class="analytics-item analytics-1">
                        <div class="analytics-item-title">Prevalensi Stunting</div>
                        <div class="analytics-value text-danger">
                            {{ $prevalensiStunting }}%
                        </div>
                        <small class="text-muted">
                            Persentase anak stunting dibanding total anak terdaftar.
                        </small>
                    </div>

                    <div class="analytics-item analytics-2">
                        <div class="analytics-item-title">Cakupan Timbang</div>
                        <div class="analytics-value text-primary">
                            {{ $cakupanTimbang }}%
                        </div>
                        <small class="text-muted">
                            Proporsi anak yang ditimbang bulan ini.
                        </small>
                    </div>

                    <div class="analytics-item analytics-3">
                        <div class="analytics-item-title">Cakupan Imunisasi</div>
                        <div class="analytics-value text-success">
                            {{ $imunisasiLengkap }}%
                        </div>
                        <small class="text-muted">
                            Anak yang sudah memiliki riwayat imunisasi.
                        </small>
                    </div>

                    <div class="analytics-item analytics-4">
                        <div class="analytics-item-title">Status Umum</div>
                        <small class="text-muted d-block">
                            {{ $rekomendasi }}
                        </small>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection


@push('scripts')
<script>
/* ===========================
   TOGGLE LIHAT SEMUA EVENT
=========================== */
const toggleBtn = document.getElementById('toggleEvent');
const extraEvents = document.querySelectorAll('.extra-event');

if (toggleBtn) {
    let expanded = false;

    toggleBtn.addEventListener('click', function () {
        expanded = !expanded;

        extraEvents.forEach(el => {
            el.classList.toggle('d-none', !expanded);
        });

        toggleBtn.textContent = expanded ? 'Sembunyikan' : 'Lihat Semua';
    });
}

/* ===========================
   LINE STUNTING
=========================== */
new Chart(document.getElementById('chartStunting'), {
    type:'line',
    data:{
        labels: @json(collect(range(5,0))->map(fn($i)=>now()->subMonths($i)->translatedFormat('M'))),
        datasets:[{
            data:@json($grafikStunting),
            borderColor:'#0ea5e9',
            backgroundColor:'rgba(14,165,233,0.18)',
            borderWidth:2,
            tension:.35,
            fill:true,
            pointRadius:3,
            pointBackgroundColor:'#0ea5e9'
        }]
    },
    options:{
        plugins:{legend:{display:false}},
        scales:{
            x:{ grid:{display:false} },
            y:{ grid:{color:'#e5e7eb'}, beginAtZero:true, ticks:{precision:0} }
        }
    }
});




/* ===========================
   DONUT STATUS GIZI
=========================== */
new Chart(document.getElementById('chartDonut'), {
    type:'doughnut',
    data:{
        labels:['Normal','Gizi Kurang','Gizi Buruk','Stunting'],
        datasets:[{
            data: @json(array_values($statusDistribusi)),
            backgroundColor:['#10b981','#f59e0b','#ef4444','#0ea5e9'],
            borderColor:'#ffffff',
            borderWidth:2
        }]
    },
    options:{
        plugins:{
            legend:{position:'bottom'}
        },
        cutout:'60%'
    }
});


/* ===========================
   BAR STUNTING GENDER
=========================== */
new Chart(document.getElementById('chartGender'), {
    type:'bar',
    data:{
        labels:['Laki-laki','Perempuan'],
        datasets:[{
            data: @json(array_values($stuntingGender)),
            backgroundColor:['#0ea5e9','#ec4899'],
            borderRadius:8,
            borderSkipped:false
        }]
    },
    options:{
        plugins:{legend:{display:false}},
        scales:{
            x:{ grid:{display:false} },
            y:{ beginAtZero:true, grid:{color:'#e5e7eb'}, ticks:{precision:0} }
        }
    }
});



/* ===========================
   OPTIONAL: SPARKLINES
   (kalau belum ada datanya, boleh kamu ganti nanti)
=========================== */
const sparkConfig = (ctx, data, colorBorder, colorBg) => {
    return new Chart(ctx,{
        type:'line',
        data:{
            labels:data.map((_,i)=>i+1),
            datasets:[{
                data:data,
                borderColor:colorBorder,
                backgroundColor:colorBg,
                borderWidth:2,
                tension:.35,
                fill:true,
                pointRadius:0
            }]
        },
        options:{
            plugins:{legend:{display:false}},
            scales:{x:{display:false},y:{display:false}}
        }
    });
};

sparkConfig(document.getElementById('spark1'), [3,4,4,5,6,7], '#10b981','rgba(16,185,129,.22)');
sparkConfig(document.getElementById('spark2'), [1,2,2,3,3,4], '#0ea5e9','rgba(14,165,233,.22)');
sparkConfig(document.getElementById('spark3'), [1,1,2,3,4,4], '#ec4899','rgba(236,72,153,.22)');
sparkConfig(document.getElementById('spark4'), [2,2,3,3,4,5], '#f97316','rgba(249,115,22,.22)');

/* 🔹 TOTAL KEGIATAN */
sparkConfig(
    document.getElementById('spark5'),
    [1,2,3,4,4,{{ $totalEvent }}],   // bisa kamu ganti pakai data real nanti
    '#0284c7',
    'rgba(2,132,199,.22)'
);

/* ===========================
   GLOBAL SEARCH UNTUK EVENT
=========================== */
const searchInput = document.getElementById('globalSearch');
const eventItems = document.querySelectorAll('.event-item');

if(searchInput){
    searchInput.addEventListener('input', function(e){
        const q = e.target.value.toLowerCase().trim();
        eventItems.forEach(item=>{
            const text = item.getAttribute('data-text') || '';
            item.style.display = text.includes(q) ? '' : 'none';
        });
    });
}
</script>
@endpush


