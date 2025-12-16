@extends('layouts.app')

@push('styles')
<style>
    .detail-card {
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        padding: 25px;
    }
    .label {
        font-weight: 600;
        color: #475569;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Detail Indikator Penimbangan</h2>
        <a href="{{ route('datapenimbangan.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="detail-card shadow-sm">

        <div class="mb-3">
            <div class="label">Kode</div>
            <div class="fs-5">{{ $data->kode_penimbangan }}</div>
        </div>

        <div class="mb-3">
            <div class="label">Nama Penimbangan</div>
            <div class="fs-5">{{ $data->nama_penimbangan }}</div>
        </div>

        <div class="mb-3">
            <div class="label">Kategori</div>
            <div>{{ $data->kategori ?? '—' }}</div>
        </div>

        <div class="mb-3">
            <div class="label">Satuan</div>
            <div>{{ $data->satuan ?? '—' }}</div>
        </div>

        <div class="mb-3">
            <div class="label">Batas Normal</div>
            <div>{{ $data->batas_normal_label }}</div>
        </div>

        <div class="mb-3">
            <div class="label">Wajib Diukur?</div>
            <span class="badge {{ $data->wajib ? 'bg-success' : 'bg-secondary' }}">
                {{ $data->wajib ? 'Wajib' : 'Opsional' }}
            </span>
        </div>

        <div class="mb-3">
            <div class="label">Deskripsi</div>
            <div>{{ $data->deskripsi ?: '—' }}</div>
        </div>

    </div>

</div>
@endsection
