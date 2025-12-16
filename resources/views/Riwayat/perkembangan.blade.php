@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-3">Riwayat Perkembangan Anak & Balita</h4>

{{-- Filter Anak --}}
<form method="GET" action="{{ route('riwayat.perkembangan') }}" class="mb-3">
    <label class="form-label">Pilih Anak:</label>
    <select name="anak_id" class="form-select w-auto d-inline-block">
        <option value="">-- Pilih Anak --</option>
        @foreach($anak as $a)
            <option value="{{ $a->id }}" {{ $selectedId == $a->id ? 'selected' : '' }}>
                {{ $a->nama_lengkap ?? $a->nama }}
            </option>
        @endforeach
    </select>
    <button class="btn btn-success btn-sm ms-2">Tampilkan</button>
</form>

{{-- Identitas Anak --}}
@if($selectedAnak)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title mb-2">Identitas Anak</h5>
            <div><strong>Nama:</strong> {{ $selectedAnak->nama_lengkap ?? $selectedAnak->nama }}</div>
            <div><strong>Jenis Kelamin:</strong> {{ $selectedAnak->jenis_kelamin ?? '-' }}</div>
            <div>
                <strong>Tanggal Lahir:</strong>
                @php
                    $tglLahir = $selectedAnak->tgl_lahir ?? $selectedAnak->tanggal_lahir ?? null;
                @endphp
                {{ $tglLahir ? \Carbon\Carbon::parse($tglLahir)->format('d-m-Y') : '-' }}
            </div>
            <div><strong>Nama Ibu:</strong> {{ $selectedAnak->nama_ibu ?? '-' }}</div>
        </div>
    </div>
@endif

@if($riwayat->isNotEmpty())

    {{-- Grafik Pertumbuhan Berat & Tinggi --}}
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title mb-3">Grafik Pertumbuhan (Berat & Tinggi Badan)</h5>
            <canvas id="growthChart" height="120"></canvas>
        </div>
    </div>

    {{-- Grafik Lingkar Kepala --}}
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title mb-3">Grafik Lingkar Kepala</h5>
            <canvas id="headChart" height="80"></canvas>
        </div>
    </div>

    {{-- Tabel Riwayat Pertumbuhan Fisik (Antropometri) --}}
    <h5 class="mt-4 fw-bold">Riwayat Pertumbuhan Fisik (Antropometri)</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Usia (bln)</th>
                    <th>BB (kg)</th>
                    <th>TB/PB (cm)</th>
                    <th>Lingkar Kepala (cm)</th>
                    <th>LILA (cm)</th>
                    <th>Suhu (°C)</th>
                    <th>Z BB/U</th>
                    <th>Z TB/U</th>
                    <th>Z BB/TB</th>
                    <th>BB/U</th>
                    <th>TB/U</th>
                    <th>BB/TB</th>
                    <th>Status Gizi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayat as $r)
                    <tr>
                        <td>{{ optional($r->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ $r->usia_bulan ?? '-' }}</td>
                        <td>{{ $r->berat_badan ?? '-' }}</td>
                        <td>{{ $r->tinggi_badan ?? '-' }}</td>
                        <td>{{ $r->lingkar_kepala ?? '-' }}</td>
                        <td>{{ $r->lila ?? '-' }}</td>
                        <td>{{ $r->suhu_tubuh ?? '-' }}</td>
                        <td>{{ $r->z_bb_u ?? '-' }}</td>
                        <td>{{ $r->z_tb_u ?? '-' }}</td>
                        <td>{{ $r->z_bb_tb ?? '-' }}</td>
                        <td>{{ $r->bb_u ?? '-' }}</td>
                        <td>{{ $r->tb_u ?? '-' }}</td>
                        <td>{{ $r->bb_tb ?? '-' }}</td>
                        <td>{{ $r->status_gizi ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tabel Perkembangan (SDIDTK) --}}
    <h5 class="mt-4 fw-bold">Riwayat Perkembangan (SDIDTK)</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Usia (bln)</th>
                    <th>Motorik Kasar</th>
                    <th>Motorik Halus</th>
                    <th>Bahasa</th>
                    <th>Sosial & Kemandirian</th>
                    <th>Catatan Perkembangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayat as $r)
                    <tr>
                        <td>{{ optional($r->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ $r->usia_bulan ?? '-' }}</td>
                        <td>{{ $r->motorik_kasar ?? '-' }}</td>
                        <td>{{ $r->motorik_halus ?? '-' }}</td>
                        <td>{{ $r->bahasa ?? '-' }}</td>
                        <td>{{ $r->sosial ?? '-' }}</td>
                        <td>{!! $r->catatan ? nl2br(e($r->catatan)) : '-' !!}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@else
    @if($selectedId)
        <div class="alert alert-warning mt-3">
            Belum ada data penimbangan untuk anak ini.
        </div>
    @endif
@endif

@endsection

@push('scripts')
<script>
    @if($riwayat->isNotEmpty())
    const labels      = @json($labels);
    const beratData   = @json($bbSeries);
    const tinggiData  = @json($tbSeries);
    const lingkarData = @json($lkSeries);

    // Grafik Berat & Tinggi
    const ctxGrowth = document.getElementById('growthChart').getContext('2d');
    new Chart(ctxGrowth, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Berat Badan (kg)',
                    data: beratData,
                    borderWidth: 2,
                    tension: 0.3
                },
                {
                    label: 'Tinggi Badan (cm)',
                    data: tinggiData,
                    borderWidth: 2,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: false }
            }
        }
    });

    // Grafik Lingkar Kepala
    const ctxHead = document.getElementById('headChart').getContext('2d');
    new Chart(ctxHead, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Lingkar Kepala (cm)',
                    data: lingkarData,
                    borderWidth: 2,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: false }
            }
        }
    });
    @endif
</script>
@endpush
