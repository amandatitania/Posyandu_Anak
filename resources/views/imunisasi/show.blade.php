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
    .status-badge {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .status-diberikan {
        background: #d1fae5;
        color: #065f46;
    }
    .status-ditunda {
        background: #fef3c7;
        color: #92400e;
    }
    .status-terlewat {
        background: #fee2e2;
        color: #991b1b;
    }
</style>
@endpush

@section('content')
<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-primary">
            <i class="bi bi-syringe-fill me-2"></i> Detail Data Imunisasi
        </h4>

        <a href="{{ route('imunisasi.index') }}" class="btn btn-outline-secondary btn-sm btn-rounded">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- CARD --}}
    <div class="card detail-card">
        <div class="card-header">
            Informasi Lengkap Imunisasi
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered detail-table mb-0">
                <tbody>
                    <tr>
                        <th><i class="bi bi-person me-1 text-muted"></i> Nama Anak</th>
                        <td>{{ $imunisasi->anak->nama_lengkap ?? '—' }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-credit-card me-1 text-muted"></i> NIK Anak</th>
                        <td>{{ $imunisasi->anak->nik ?? '—' }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-calendar3 me-1 text-muted"></i> Tanggal Imunisasi</th>
                        <td>
                            {{ $imunisasi->tanggal
                                ? \Carbon\Carbon::parse($imunisasi->tanggal)->translatedFormat('d F Y')
                                : '—' }}
                        </td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-syringe me-1 text-muted"></i> Jenis Imunisasi</th>
                        <td class="fw-semibold">{{ $imunisasi->jenis ?? '—' }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-person-badge me-1 text-muted"></i> Petugas</th>
                        <td>{{ $imunisasi->petugas ?? '—' }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-check-circle me-1 text-muted"></i> Status</th>
                        <td>
                            <span class="status-badge status-{{ $imunisasi->status }}">
                                {{ ucfirst($imunisasi->status) }}
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-journal-text me-1 text-muted"></i> Keterangan</th>
                        <td>{{ $imunisasi->keterangan ?? '—' }}</td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-image me-1 text-muted"></i> Foto Bukti</th>
                        <td>
                            @if($imunisasi->foto_bukti)
                                <a href="{{ asset('storage/'.$imunisasi->foto_bukti) }}" target="_blank">
                                    <img src="{{ asset('storage/'.$imunisasi->foto_bukti) }}"
                                         class="img-thumbnail" style="max-width: 300px; max-height: 300px;" alt="Foto Bukti">
                                </a>
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th><i class="bi bi-clock me-1 text-muted"></i> Dibuat Pada</th>
                        <td>
                            {{ $imunisasi->created_at
                                ? $imunisasi->created_at->translatedFormat('d F Y, H:i')
                                : '—' }}
                        </td>
                    </tr>

                    @if($imunisasi->updated_at && $imunisasi->updated_at != $imunisasi->created_at)
                    <tr>
                        <th><i class="bi bi-clock-history me-1 text-muted"></i> Terakhir Diupdate</th>
                        <td>
                            {{ $imunisasi->updated_at->translatedFormat('d F Y, H:i') }}
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white text-end">
            <a href="{{ route('imunisasi.edit', $imunisasi) }}" class="btn btn-primary btn-rounded">
                <i class="bi bi-pencil-square me-1"></i> Edit Data
            </a>
        </div>
    </div>

</div>
@endsection
