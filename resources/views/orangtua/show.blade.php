@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .detail-card {
        border-radius: 18px;
        border: none;
        box-shadow: 0 5px 16px rgba(0,0,0,0.08);
    }
    .detail-card .card-header {
        background: #f1f5f9;
        border-bottom: 1px solid #e2e8f0;
        padding: 18px 22px;
        font-size: 1.2rem;
        font-weight: 600;
        color: #0f172a;
    }
    .detail-table th {
        width: 260px;
        background: #f8fafc;
        color: #1e293b;
        font-weight: 600;
        border-right: 1px solid #e2e8f0;
    }
    .detail-table td {
        background: white;
        color: #334155;
    }
    .btn-rounded {
        border-radius: 10px;
        padding: 8px 16px;
        font-size: .9rem;
    }
</style>
@endpush

@section('content')
<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-primary">
            <i class="bi bi-person-lines-fill me-2"></i> Detail Data Orang Tua
        </h4>

        <a href="{{ route('orangtua.index') }}" class="btn btn-outline-secondary btn-sm btn-rounded">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- CARD --}}
    <div class="card detail-card">
        <div class="card-header">
            Informasi Lengkap
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered detail-table mb-0">
                <tbody>
                    <tr>
                        <th><i class="bi bi-house-door me-1 text-muted"></i> No KK</th>
                        <td>{{ $orangtua->no_kk }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-credit-card-2-front me-1 text-muted"></i> NIK Ibu</th>
                        <td>{{ $orangtua->nik_ibu }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-person-heart me-1 text-muted"></i> Nama Ibu</th>
                        <td>{{ $orangtua->nama_ibu }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-droplet-half me-1 text-muted"></i> Golongan Darah Ibu</th>
                        <td>{{ $orangtua->golongan_darah_ibu ?? '—' }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-geo-alt me-1 text-muted"></i> Tempat Lahir Ibu</th>
                        <td>{{ $orangtua->tempat_lahir_ibu ?? '—' }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-calendar3 me-1 text-muted"></i> Tanggal Lahir Ibu</th>
                        <td>
                            {{ $orangtua->tanggal_lahir_ibu
                                ? \Carbon\Carbon::parse($orangtua->tanggal_lahir_ibu)->translatedFormat('d F Y')
                                : '—' }}
                        </td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-credit-card me-1 text-muted"></i> NIK Ayah</th>
                        <td>{{ $orangtua->nik_ayah }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-person-badge me-1 text-muted"></i> Nama Ayah</th>
                        <td>{{ $orangtua->nama_ayah }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-geo me-1 text-muted"></i> Alamat</th>
                        <td>{{ $orangtua->alamat }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-telephone me-1 text-muted"></i> Nomor Telepon</th>
                        <td>{{ $orangtua->no_telp ?? '—' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white text-end">
            {{-- WAJIB: pakai ID agar tidak error --}}
            <a href="{{ route('orangtua.edit', $orangtua) }}" class="btn btn-primary btn-rounded">
    <i class="bi bi-pencil-square me-1"></i> Edit Data
</a>

        </div>
    </div>

</div>
@endsection
