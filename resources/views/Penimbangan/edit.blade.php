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

    .form-control, .form-select {
        border-radius: 10px;
        border: 1.2px solid #d1d5db !important;
        height: 44px;
    }

    textarea.form-control { min-height: 95px; }

    .btn-green {
        background: var(--emerald);
        border: none;
        padding: 10px 28px;
        border-radius: 10px;
        color: white;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="container-fluid page-wrapper">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Penimbangan</h3>
        <div class="text-muted">Perbarui data hasil penimbangan anak</div>
    </div>

    {{-- Error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cardish">

        <div class="card-header-green">
            <h5 class="fw-bold mb-0">Form Edit Penimbangan</h5>
            <small class="opacity-75">Silakan perbarui data yang diperlukan</small>
        </div>

        <div class="card-body-custom">

            <form action="{{ route('penimbangan.update', $penimbangan->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- DATA ANAK --}}
                <h6 class="fw-bold mb-3">Data Anak</h6>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Nama Anak</label>
                        <select name="anak_id" class="form-select" disabled>
                            @foreach($anakList as $anak)
                                <option value="{{ $anak->id }}"
                                    {{ $anak->id == $penimbangan->anak_id ? 'selected' : '' }}>
                                    {{ $anak->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Data anak tidak dapat diubah</small>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="text" class="form-control"
                               value="{{ optional($penimbangan->anak)->tanggal_lahir }}" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Usia (bulan)</label>
                        <input type="text" class="form-control"
                               value="{{ $penimbangan->usia_bulan }} bln" readonly>
                    </div>
                </div>

                {{-- TANGGAL --}}
                <div class="mb-4">
                    <label class="form-label">Tanggal Penimbangan</label>
                    <input type="date" name="tanggal"
                           value="{{ $penimbangan->tanggal }}"
                           class="form-control" required>
                </div>

                {{-- HASIL --}}
                <h6 class="fw-bold mb-3">Hasil Penimbangan</h6>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number" step="0.01" name="berat_badan"
                               value="{{ $penimbangan->berat_badan }}"
                               class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number" step="0.1" name="tinggi_badan"
                               value="{{ $penimbangan->tinggi_badan }}"
                               class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Lingkar Kepala (cm)</label>
                        <input type="number" step="0.1" name="lingkar_kepala"
                               value="{{ $penimbangan->lingkar_kepala }}"
                               class="form-control">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">LILA (cm)</label>
                        <input type="number" step="0.1" name="lila"
                               value="{{ $penimbangan->lila }}"
                               class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Suhu Tubuh (°C)</label>
                        <input type="number" step="0.1" name="suhu_tubuh"
                               value="{{ $penimbangan->suhu_tubuh }}"
                               class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Status Gizi</label>
                        <select name="status_gizi" class="form-select">
                            @foreach($statusOptions as $status)
                                <option value="{{ $status }}"
                                    {{ $status == $penimbangan->status_gizi ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- PETUGAS --}}
                <h6 class="fw-bold mb-3">Petugas & Catatan</h6>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Nama Petugas</label>
                        <input type="text" name="petugas"
                               value="{{ $penimbangan->petugas }}"
                               class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control">{{ $penimbangan->catatan }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('penimbangan.index') }}" class="btn btn-light border">
                        Batal
                    </a>
                    <button type="submit" class="btn-green">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
