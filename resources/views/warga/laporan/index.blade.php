@extends('layouts.warga')

@section('content')

<style>

    body {
        background: #f4f7fb;
    }

    /* ===== HEADER ===== */
    .page-header {
        border-radius: 20px;
        background: linear-gradient(135deg, #16a34a, #22c55e);
        color: #ffffff;
        padding: 22px 26px;
        box-shadow: 0 18px 40px rgba(34,197,94,.35);
        margin-bottom: 24px;
    }

    .page-header h4 {
        font-weight: 800;
        margin-bottom: 4px;
    }

    /* ===== CARD ===== */
    .laporan-card {
        border-radius: 20px;
        background: #ffffff;
        padding: 22px;
        box-shadow: 0 8px 22px rgba(15,23,42,.08);
        border: 1px solid #e5e7eb;
        margin-bottom: 22px;
    }

    .section-title {
        font-weight: 800;
        color: #14532d;
        margin-bottom: 14px;
        font-size: 16px;
    }

    /* ===== CARD HIJAU LEMBUT ===== */
.card-soft-green {
    background: #ecfdf5;
    border: 1px solid #86efac;
    box-shadow: 0 8px 20px rgba(16,185,129,.15);
}

.card-soft-green .section-title {
    color: #065f46;
}

.card-soft-green strong {
    color: #064e3b;
}


    /* ===== STAT BOX ===== */
    .stat-box {
        border-radius: 18px;
        padding: 16px;
        color: #ffffff;
        box-shadow: 0 10px 24px rgba(0,0,0,.12);
    }

    .stat-penimbangan {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    .stat-imunisasi {
        background: linear-gradient(135deg, #f59e0b, #f97316);
    }

    .stat-gizi {
        background: linear-gradient(135deg, #22c55e, #16a34a);
    }

    .stat-label {
        font-size: 13px;
        opacity: .9;
    }

    .stat-value {
        font-size: 22px;
        font-weight: 800;
    }

    /* ===== BADGE ===== */
    .badge-status {
        background: linear-gradient(135deg, #bbf7d0, #86efac);
        color: #14532d;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        display: inline-block;
    }

    /* ===== TABLE ===== */
    .table thead {
        background: #f0fdf4;
        color: #14532d;
    }

    .table td, .table th {
        vertical-align: middle;
        font-size: 14px;
    }

    /* ===== DROPDOWN ===== */
    .anak-select {
        border-radius: 14px;
        padding: 10px 14px;
        font-weight: 600;
    }

</style>


<div class="container-fluid py-3">

    {{-- ================= HEADER ================= --}}
    <div class="page-header">
        <h4>
            <i class="bi bi-graph-up-arrow me-1"></i>
            Laporan Perkembangan Anak
        </h4>
        <div class="small opacity-90">
            Monitoring tumbuh kembang anak berdasarkan data penimbangan dan imunisasi.
        </div>
    </div>

    {{-- ================= VALIDASI DATA ================= --}}
    @if($anaks->isEmpty() || !$anakAktif)
        <div class="alert alert-light border">
            Belum ada data anak yang dapat ditampilkan.
        </div>
    @else

        {{-- ================= PILIH ANAK ================= --}}
        @if($anaks->count() > 1)
    <div class="laporan-card card-soft-green">
        <div class="section-title">
            <i class="bi bi-people-fill me-1"></i>
            Pilih Anak
        </div>
        <form method="GET" style="max-width:320px">
            <select name="anak_id"
                    class="form-select anak-select"
                    onchange="this.form.submit()">
                @foreach($anaks as $a)
                    <option value="{{ $a->id }}"
                        {{ $anakAktif->id === $a->id ? 'selected' : '' }}>
                        {{ $a->nama_lengkap }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>
@endif

        @php
            $row              = $ringkasan[0];
            $anak             = $row['anak'];
            $lastCheck        = $row['lastCheck'];
            $totalPenimbangan = $row['totalPenimbangan'];
            $totalImunisasi   = $row['totalImunisasi'];

            $jkText = $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
        @endphp

        {{-- ================= IDENTITAS ANAK ================= --}}
      <div class="laporan-card card-soft-green">
    <div class="section-title">
        <i class="bi bi-person-badge-fill me-1"></i>
        Identitas Anak
    </div>

    <div class="row small">
        <div class="col-md-6 mb-2">
            <strong>Nama Lengkap</strong><br>
            {{ $anak->nama_lengkap }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Jenis Kelamin</strong><br>
            {{ $jkText }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Tanggal Lahir</strong><br>
            {{ $anak->tanggal_lahir ?? '-' }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>NIK Anak</strong><br>
            {{ $anak->nik }}
        </div>
    </div>
</div>

        {{-- ================= STATISTIK ================= --}}
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="stat-box stat-penimbangan">
                    <div class="stat-label">Total Penimbangan</div>
                    <div class="stat-value">{{ $totalPenimbangan }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box stat-imunisasi">
                    <div class="stat-label">Total Imunisasi</div>
                    <div class="stat-value">{{ $totalImunisasi }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box stat-gizi">
                    <div class="stat-label">Status Gizi Terakhir</div>
                    <div class="stat-value">
                        {{ $lastCheck->status_gizi ?? 'Belum Ada' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= GRAFIK ================= --}}
        <div class="laporan-card">
            <div class="section-title">Grafik Pertumbuhan Anak</div>
            <canvas id="growthChart" height="130"></canvas>
        </div>

        {{-- ================= RIWAYAT ================= --}}
      <div class="laporan-card card-soft-green">
    <div class="section-title">
        <i class="bi bi-clipboard-data-fill me-1"></i>
        Riwayat Penimbangan
    </div>

    @if($riwayat->isEmpty())
        <div class="text-muted small">
            Belum terdapat data penimbangan.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Berat (kg)</th>
                        <th>Tinggi (cm)</th>
                        <th>Status Gizi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $r)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}</td>
                            <td>{{ $r->berat_badan }}</td>
                            <td>{{ $r->tinggi_badan }}</td>
                            <td>
                                <span class="badge-status">
                                    {{ $r->status_gizi }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    
</div>


    @endif
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('growthChart');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($tanggal),
            datasets: [
                {
                    label: 'Berat Badan (kg)',
                    data: @json($berat_badan),
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34,197,94,0.25)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Tinggi Badan (cm)',
                    data: @json($tinggi_badan),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59,130,246,0.25)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { weight: 'bold' } }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: false }
            }
        }
    });
}
</script>
@endpush
