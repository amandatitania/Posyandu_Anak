@extends('layouts.app')

@push('styles')
<style>
    :root {
        --emerald: #10b981;
        --emerald-dark: #059669;
        --card-border: #e5e7eb;
        --shadow: 0 6px 20px rgba(0,0,0,0.06);
    }

    body { background: #f3f4f6; }

    .page-wrapper {
        width: 100%;
        padding-left: 32px;
        padding-right: 32px;
    }

    .cardish {
        background: white;
        border-radius: 14px;
        border: 1px solid var(--card-border);
        box-shadow: var(--shadow);
    }

    .card-header-green {
        background: linear-gradient(135deg, #059669, #10b981);
        padding: 18px 26px;
        color: white;
    }

    .card-body-custom { padding: 26px 28px; }

    .label {
        font-size: .8rem;
        color: #6b7280;
        margin-bottom: 4px;
    }

    .value {
        font-weight: 600;
        color: #111827;
    }

    .badge-lg {
        padding: 6px 14px;
        font-size: .85rem;
        border-radius: 999px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid page-wrapper">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Detail Penimbangan</h3>
        <div class="text-muted">Informasi lengkap hasil penimbangan anak</div>
    </div>

    <div class="cardish">

        <div class="card-header-green d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-0">Data Penimbangan</h5>
                <small class="opacity-75">
                    {{ \Carbon\Carbon::parse($penimbangan->tanggal)->translatedFormat('d M Y') }}
                </small>
            </div>

            <span class="badge badge-lg bg-success">
                {{ $penimbangan->status_gizi ?? '—' }}
            </span>
        </div>

        <div class="card-body-custom">

            {{-- DATA ANAK --}}
            <h6 class="fw-bold mb-3">Data Anak</h6>
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="label">Nama Anak</div>
                    <div class="value">{{ optional($penimbangan->anak)->nama_lengkap ?? '—' }}</div>
                </div>

                <div class="col-md-4">
                    <div class="label">Tanggal Lahir</div>
                    <div class="value">{{ optional($penimbangan->anak)->tanggal_lahir ?? '—' }}</div>
                </div>

                <div class="col-md-4">
                    <div class="label">Usia</div>
                    <div class="value">{{ $penimbangan->usia_bulan ? $penimbangan->usia_bulan.' bulan' : '—' }}</div>
                </div>
            </div>

            {{-- HASIL PENIMBANGAN --}}
            <h6 class="fw-bold mb-3">Hasil Penimbangan</h6>
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="label">Berat Badan</div>
                    <div class="value">{{ $penimbangan->berat_badan ?? '—' }} kg</div>
                </div>

                <div class="col-md-3">
                    <div class="label">Tinggi Badan</div>
                    <div class="value">{{ $penimbangan->tinggi_badan ?? '—' }} cm</div>
                </div>

                <div class="col-md-3">
                    <div class="label">Lingkar Kepala</div>
                    <div class="value">{{ $penimbangan->lingkar_kepala ?? '—' }} cm</div>
                </div>

                <div class="col-md-3">
                    <div class="label">LILA</div>
                    <div class="value">{{ $penimbangan->lila ?? '—' }} cm</div>
                </div>

                <div class="col-md-3">
                    <div class="label">Suhu Tubuh</div>
                    <div class="value">{{ $penimbangan->suhu_tubuh ?? '—' }} °C</div>
                </div>
            </div>

            {{-- PETUGAS --}}
            <h6 class="fw-bold mb-3">Petugas & Catatan</h6>
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="label">Petugas</div>
                    <div class="value">{{ $penimbangan->petugas ?? '—' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="label">Catatan</div>
                    <div class="value">
                        {{ $penimbangan->catatan ?? 'Tidak ada catatan' }}
                    </div>
                </div>
            </div>

            {{-- AKSI --}}
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('penimbangan.index') }}" class="btn btn-light border">
                    Kembali
                </a>

                <a href="{{ route('penimbangan.edit', $penimbangan->id) }}"
                   class="btn btn-warning text-white">
                    Edit
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
