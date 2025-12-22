@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
    .kpi-box {
        background: #ffffff;
        border-radius: 18px;
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        border: 1px solid #e6e6e6;
        box-shadow: 0 5px 18px rgba(0,0,0,.06);
        transition: .3s;
    }
    .kpi-box:hover { transform: translateY(-3px); }

    .kpi-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 28px;
        color: #fff;
        flex-shrink: 0;
    }

    .chart-card {
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid #e6e6e6;
        padding: 20px;
        box-shadow: 0 5px 18px rgba(0,0,0,.06);
        transition: .3s;
    }
    .chart-card:hover { transform: translateY(-2px); }

    .filter-box input,
    .filter-box select { border-radius: 12px; }

    .section-title { font-weight: 700; font-size: 22px; margin-bottom: 6px; }
    .muted { color: #6b7280; }

    /* ================= TABLE FIX ================= */
   .table thead th {
    text-align: center !important;
    vertical-align: middle !important;

    background: #eef2f7 !important;
    color: #375079 !important;
    font-weight: 800 !important;
    padding-top: 14px !important;
    padding-bottom: 14px !important;


    border-bottom: 2px solid #96b7df !important;


    letter-spacing: 0.3px;

}

.table tbody td {
    vertical-align: middle !important;
}

/* ================= TABLE ALIGN & WRAP FIX ================= */

/* Tanggal & usia: jangan pecah baris */
.table td.col-date,
.table td.col-age {
    white-space: nowrap;
    text-align: center;
    font-size: 0.9rem;
}

/* NIK juga rapikan */
.table td.col-nik {
    white-space: nowrap;
    font-size: 0.9rem;
}

/* Catatan diperkecil & wrap rapi */
.table td.col-note {
    max-width: 280px;        /* batasi lebar */
    font-size: 0.85rem;      /* perkecil font */
    line-height: 1.4;
    white-space: normal;     /* boleh turun baris */
    word-break: break-word; /* aman untuk teks panjang */
    color: #374151;
}

/* Header konsisten */
.table thead th {
    white-space: nowrap;
}


</style>
@endpush



@section('content')

<h3 class="section-title">📊 Laporan Kesehatan Anak</h3>
<div class="muted mb-4">Dashboard statistik pertumbuhan balita berdasarkan data Posyandu.</div>


{{-- ================= KPI ================= --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="kpi-box">
            <div class="kpi-icon" style="background:#0ea5e9"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="fw-bold h4">{{ $totalBalita }}</div>
                <div class="text-muted small">Total Balita</div>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="kpi-box">
            <div class="kpi-icon" style="background:#3b82f6"><i class="bi bi-gender-male"></i></div>
            <div>
                <div class="fw-bold h5">{{ $totalLaki }}</div>
                <div class="text-muted small">Laki-laki</div>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="kpi-box">
            <div class="kpi-icon" style="background:#ec4899"><i class="bi bi-gender-female"></i></div>
            <div>
                <div class="fw-bold h5">{{ $totalPerempuan }}</div>
                <div class="text-muted small">Perempuan</div>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="kpi-box">
            <div class="kpi-icon" style="background:#f97316"><i class="bi bi-graph-down-arrow"></i></div>
            <div>
                <div class="fw-bold h5">{{ $totalStunting }}</div>
                <div class="text-muted small">Stunting</div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="kpi-box">
            <div class="kpi-icon" style="background:#8b5cf6"><i class="bi bi-clipboard2-pulse-fill"></i></div>
            <div>
                <div class="fw-bold h5">{{ $riwayatPemeriksaan }}</div>
                <div class="text-muted small">Riwayat Pemeriksaan</div>
            </div>
        </div>
    </div>
</div>


{{-- ================= PIE CHART ================= --}}
<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="chart-card">
            <h6 class="fw-bold mb-2"><i class="bi bi-pie-chart-fill text-success"></i> Distribusi Status Gizi</h6>
            <canvas id="chartGizi" height="260"></canvas>
        </div>
    </div>

    <div class="col-md-7">
        <div class="chart-card">
            <h6 class="fw-bold mb-2"><i class="bi bi-graph-up-arrow text-primary"></i> Kurva TB/U + WHO</h6>
            <canvas id="chartTBU" height="180"></canvas> {{-- ukuran diperkecil --}}
        </div>
    </div>
</div>


{{-- ================= BB/U CHART ================= --}}
<div class="chart-card mb-4">
    <h6 class="fw-bold mb-2"><i class="bi bi-activity text-danger"></i> Kurva BB/U + WHO</h6>
    <canvas id="chartBBU" height="180"></canvas> {{-- ukuran diperkecil --}}
</div>



{{-- ================= FILTER ================= --}}
<div class="chart-card mb-4 filter-box">
    <h6 class="fw-bold mb-3"><i class="bi bi-funnel-fill text-secondary"></i> Filter Data Pemeriksaan</h6>

    <form method="GET" class="row g-3">
        <div class="col-md-3">
            <label class="small">Dari Tanggal</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>

        <div class="col-md-3">
            <label class="small">Sampai Tanggal</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>

        <div class="col-md-2">
            <label class="small">Jenis Kelamin</label>
            <select name="jk" class="form-select">
                <option value="">Semua</option>
                <option value="L" {{ request('jk')=='L' ? 'selected':'' }}>Laki-laki</option>
                <option value="P" {{ request('jk')=='P' ? 'selected':'' }}>Perempuan</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="small">Status Gizi</label>
            <select name="gizi" class="form-select">
                <option value="">Semua</option>
                <option value="Normal">Normal</option>
                <option value="Gizi Kurang">Gizi Kurang</option>
                <option value="Gizi Buruk">Gizi Buruk</option>
                <option value="Stunting">Stunting</option>
                <option value="Risiko Stunting">Risiko Stunting</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="small">Cari</label>
            <input type="text" name="q" class="form-control" placeholder="Nama / NIK" value="{{ request('q') }}">
        </div>

        <div class="col-md-12 d-flex gap-2 mt-2">
            <button class="btn btn-primary">Terapkan</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Reset</a>

            <a href="{{ route('laporan.export.csv') }}" class="btn btn-secondary ms-auto">
                <i class="bi bi-filetype-csv"></i> CSV
            </a>
            <a href="{{ route('laporan.export.pdf') }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf-fill"></i> PDF
            </a>
            <a href="{{ route('laporan.export.excel') }}" class="btn btn-success">
                <i class="bi bi-filetype-xlsx"></i> Excel
            </a>
        </div>
    </form>
</div>



{{-- ================= TABLE ================= --}}
<div class="chart-card">
    <h6 class="fw-bold mb-3"><i class="bi bi-journal-medical"></i> Riwayat Pemeriksaan</h6>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
            <tr>
                <th>Tanggal</th>
                <th>NIK</th>
                <th>Nama Anak</th>
                <th>Jenis Kelamin</th>
                <th>Usia</th>
                <th>Berat Badan (kg)</th>
                <th>Tinggi Badan (cm)</th>
                <th>Status Gizi</th>
                <th>Catatan</th>
            </tr>
            </thead>
            <tbody>
            @foreach($data as $row)
                <tr>
                    <td class="text-center col-date">
    {{ optional($row->tanggal)->format('Y-m-d') }}
</td>
                    <td class="text-center col-nik">
    {{ optional($row->anak)->nik ?? '-' }}
</td>
                    <td>{{ optional($row->anak)->nama_lengkap ?? '-' }}</td>
                    <td class="text-center">{{ optional($row->anak)->jenis_kelamin ?? '-' }}</td>

                    <td class="text-center">
                        @php $u = $row->usia_bulan; @endphp
                        @if(is_null($u)) -
                        @elseif(is_numeric($u))
                            @php $th = intdiv($u,12); $bl=$u%12; @endphp
                            {{ $th>0 ? $th.' th ' : '' }}
                            {{ $bl>0 ? $bl.' bln' : '' }}
                            @if($th==0 && $bl==0) 0 bln @endif
                        @else {{ $u }}
                        @endif
                    </td>

                    <td class="text-center">{{ $row->berat_badan ?? '-' }}</td>
                    <td class="text-center">{{ $row->tinggi_badan ?? '-' }}</td>

                    <td class="text-center">
                        @php
                            $cls = match($row->status_gizi) {
                                'Normal' => 'bg-success',
                                'Gizi Kurang','Risiko Stunting' => 'bg-warning',
                                'Gizi Buruk','Stunting' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $cls }}">{{ $row->status_gizi }}</span>
                    </td>

                    <td class="col-note">
    {{ $row->catatan ?? '-' }}
</td>

                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $data->links('pagination::bootstrap-5') }}


</div>

@endsection




@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

{{-- ========== PIE CHART ========== --}}
<script>
new Chart(document.getElementById("chartGizi"), {
    type: "doughnut",
    data: {
        labels: ["Normal","Gizi Kurang","Gizi Buruk","Stunting"],
        datasets: [{
            data: @json($chartGizi),
            backgroundColor: ["#10b981","#facc15","#f97316","#ef4444"],
            borderWidth: 0
        }]
    },
    options:{ plugins:{ legend:{ position:"bottom" }}, cutout:"60%" }
});
</script>



{{-- WHO dataset helpers --}}
<script>
function datasetWHO(label, data, color, dash=[]) {
    return {
        label: label,
        data: data,
        borderColor: color,
        borderWidth: 2,
        fill: false,
        tension: 0.25,
        pointRadius: 0,
        borderDash: dash
    };
}

function datasetChild(label, list, color) {
    return {
        label: label,
        data: list,
        borderColor: color,
        backgroundColor: color,
        borderWidth: 2,
        showLine: true,
        tension: 0.35,
        pointRadius: 4
    };
}

const male = @json($malePoints);
const female = @json($femalePoints);
</script>



{{-- ========== TB/U CHART ========== --}}
<script>
new Chart(document.getElementById("chartTBU"), {
    type: "line",
    data: {
        datasets: [
            datasetWHO("WHO Laki Median", @json($maleTBU_M_XY), "#0284c7"),
            datasetWHO("+2SD Laki", @json($maleTBU_P2_XY), "#38bdf8",[6,4]),
            datasetWHO("-2SD Laki", @json($maleTBU_M2_XY), "#38bdf8",[6,4]),

            datasetWHO("WHO Perempuan Median", @json($femaleTBU_M_XY), "#ec4899"),
            datasetWHO("+2SD Perempuan", @json($femaleTBU_P2_XY), "#f9a8d4",[6,4]),
            datasetWHO("-2SD Perempuan", @json($femaleTBU_M2_XY), "#f9a8d4",[6,4]),

            datasetChild("Anak Laki-laki", male.map(p => ({x:p.usia,y:p.tb})), "#0ea5e9"),
            datasetChild("Anak Perempuan", female.map(p => ({x:p.usia,y:p.tb})), "#ec4899"),
        ]
    },
    options:{
        plugins:{ legend:{ position:"bottom" }},
        scales:{
            x:{ title:{ display:true, text:"Usia (bulan)" }},
            y:{ title:{ display:true, text:"Tinggi Badan (cm)" }}
        }
    }
});
</script>



{{-- ========== BB/U CHART ========== --}}
<script>
new Chart(document.getElementById("chartBBU"), {
    type: "line",
    data: {
        datasets: [
            datasetWHO("WHO Laki Median", @json($maleBBU_M_XY), "#0284c7"),
            datasetWHO("+2SD Laki", @json($maleBBU_P2_XY), "#38bdf8",[6,4]),
            datasetWHO("-2SD Laki", @json($maleBBU_M2_XY), "#38bdf8",[6,4]),

            datasetWHO("WHO Perempuan Median", @json($femaleBBU_M_XY), "#ec4899"),
            datasetWHO("+2SD Perempuan", @json($femaleBBU_P2_XY), "#f9a8d4",[6,4]),
            datasetWHO("-2SD Perempuan", @json($femaleBBU_M2_XY), "#f9a8d4",[6,4]),

            datasetChild("Anak Laki-laki", male.map(p => ({x:p.usia,y:p.bb})), "#0ea5e9"),
            datasetChild("Anak Perempuan", female.map(p => ({x:p.usia,y:p.bb})), "#ec4899"),
        ]
    },
    options:{
        plugins:{ legend:{ position:"bottom" }},
        scales:{
            x:{ title:{ display:true, text:"Usia (bulan)" }},
            y:{ title:{ display:true, text:"Berat Badan (kg)" }}
        }
    }
});
</script>

@endpush
