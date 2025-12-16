@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .card {
        border-radius: 14px;
        border: 1px solid #e5e7eb;
    }
    .table th {
        width: 280px;
        background: #f8fafc;
        color: #334155;
        font-weight: 600;
    }
    .table td {
        background: #ffffff;
        color: #1e293b;
    }
    .badge {
        font-size: 0.85rem;
        padding: 6px 10px;
        border-radius: 8px;
    }
    .btn {
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h4 class="text-primary mb-0">
                <i class="bi bi-info-circle-fill me-2"></i> Detail Data Imunisasi
            </h4>
            <a href="{{ route('dataimunisasi.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <table class="table table-bordered align-middle mb-0">
                <tbody>
                    <tr>
                        <th><i class="bi bi-upc-scan me-1 text-muted"></i> Kode Imunisasi</th>
                        <td>{{ $dataImunisasi->kode_imunisasi }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-capsule me-1 text-muted"></i> Nama Imunisasi</th>
                        <td>{{ $dataImunisasi->nama_imunisasi }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-bezier2 me-1 text-muted"></i> Jenis Vaksin</th>
                        <td>{{ $dataImunisasi->jenis_vaksin ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-droplet-half me-1 text-muted"></i> Dosis</th>
                        <td>{{ $dataImunisasi->dosis ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-hourglass-split me-1 text-muted"></i> Usia Anjuran</th>
                        <td>{{ $dataImunisasi->usia_anjuran ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-clock-history me-1 text-muted"></i> Interval Pemberian</th>
                        <td>{{ $dataImunisasi->interval_pemberian ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-bank me-1 text-muted"></i> Sumber Program</th>
                        <td>{{ $dataImunisasi->sumber_program ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-book me-1 text-muted"></i> Deskripsi / Tujuan Imunisasi</th>
                        <td>{{ $dataImunisasi->deskripsi ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-journal-text me-1 text-muted"></i> Catatan Khusus</th>
                        <td>{{ $dataImunisasi->catatan_khusus ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th><i class="bi bi-check2-circle me-1 text-muted"></i> Status</th>
                        <td>
                            @if($dataImunisasi->wajib)
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Wajib</span>
                            @else
                                <span class="badge bg-secondary"><i class="bi bi-dash-circle"></i> Opsional</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white text-end border-top-0">
            <a href="{{ route('dataimunisasi.edit', $dataImunisasi->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i> Edit Data
            </a>
        </div>
    </div>
</div>
@endsection
