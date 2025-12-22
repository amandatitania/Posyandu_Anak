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
        <div><strong>Nama:</strong> {{ $selectedAnak->nama_lengkap ?? '-' }}</div>
        <div><strong>Jenis Kelamin:</strong> {{ $selectedAnak->jenis_kelamin ?? '-' }}</div>
        <div>
            <strong>Tanggal Lahir:</strong>
            {{ $selectedAnak->tanggal_lahir
                ? \Carbon\Carbon::parse($selectedAnak->tanggal_lahir)->format('d-m-Y')
                : '-' }}
        </div>
        <div><strong>Nama Ibu:</strong> {{ $selectedAnak->nama_ibu ?? '-' }}</div>
    </div>
</div>
@endif

{{-- ================= ANTROPOMETRI ================= --}}
@if($riwayatPenimbangan->isNotEmpty())

<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title mb-3">Grafik Pertumbuhan (Berat & Tinggi Badan)</h5>
        <canvas id="growthChart" height="120"></canvas>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title mb-3">Grafik Lingkar Kepala</h5>
        <canvas id="headChart" height="80"></canvas>
    </div>
</div>

<h5 class="mt-4 fw-bold">Riwayat Pertumbuhan Fisik (Antropometri)</h5>
<div class="table-responsive">
<table class="table table-bordered table-sm">
    <thead class="table-light">
        <tr>
            <th>Tanggal</th>
            <th>Usia (bln)</th>
            <th>BB</th>
            <th>TB</th>
            <th>LK</th>
            <th>LILA</th>
            <th>Suhu</th>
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
        @foreach($riwayatPenimbangan as $r)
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

@elseif($selectedId)
<div class="alert alert-warning">
    Belum ada data penimbangan.
</div>
@endif

{{-- ================= SDIDTK ================= --}}
<h5 class="mt-4 fw-bold">Riwayat Perkembangan (SDIDTK)</h5>

@if($riwayatPerkembangan->isNotEmpty())
<div class="table-responsive">
<table class="table table-bordered table-sm">
    <thead class="table-light">
        <tr>
            <th>Tanggal</th>
            <th>Usia (bln)</th>
            <th>Motorik Kasar</th>
            <th>Motorik Halus</th>
            <th>Bahasa</th>
            <th>Sosial</th>
            <th>Catatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($riwayatPerkembangan as $p)
        <tr>
            <td>{{ optional($p->tanggal)->format('d-m-Y') }}</td>
           <td>
@php
  $usia = \Carbon\Carbon::parse($selectedAnak->tanggal_lahir)
      ->diffInMonths(\Carbon\Carbon::parse($p->tanggal));
@endphp
{{ $usia }}
</td>

            <td>{{ $p->motorik_kasar ?? '-' }}</td>
            <td>{{ $p->motorik_halus ?? '-' }}</td>
            <td>{{ $p->bahasa ?? '-' }}</td>
            <td>{{ $p->sosial ?? '-' }}</td>
            <td>{!! $p->catatan ? nl2br(e($p->catatan)) : '-' !!}</td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@else
<div class="alert alert-info">
    Belum ada data perkembangan (SDIDTK).
</div>
@endif

@endsection

@push('scripts')
@if($riwayatPenimbangan->isNotEmpty())
<script>
const labels = @json($labels);
const beratData = @json($bbSeries);
const tinggiData = @json($tbSeries);
const lingkarData = @json($lkSeries);

new Chart(document.getElementById('growthChart'), {
    type: 'line',
    data: {
        labels,
        datasets: [
            { label: 'Berat Badan (kg)', data: beratData, borderWidth: 2, tension: .3 },
            { label: 'Tinggi Badan (cm)', data: tinggiData, borderWidth: 2, tension: .3 }
        ]
    }
});

new Chart(document.getElementById('headChart'), {
    type: 'line',
    data: {
        labels,
        datasets: [
            { label: 'Lingkar Kepala (cm)', data: lingkarData, borderWidth: 2, tension: .3 }
        ]
    }
});
</script>
@endif
@endpush
