@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .card-form { border:1px solid #e5e7eb; border-radius:16px; background:#fff; }
    label { font-weight:600; margin-bottom:4px; color:#0f172a; }
    .form-control, .form-select, textarea {
        border-radius:10px;
        border:1px solid #d1d5db;
        box-shadow:none;
    }
    .form-control:focus, .form-select:focus, textarea:focus {
        border-color:#10b981;
        box-shadow:0 0 0 .15rem rgba(16,185,129,.25);
    }
</style>
@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-success"></i>Edit Data Imunisasi</h2>
        <a href="{{ route('imunisasi.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Alert Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong><i class="bi bi-exclamation-triangle"></i> Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-form shadow-sm p-4">
        <form action="{{ route('imunisasi.update', $imunisasi) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Anak --}}
            <div class="mb-3">
                <label><i class="bi bi-person me-1 text-muted"></i> Nama Anak</label>
                <select name="anak_id" class="form-select" required>
                    <option value="">-- Pilih Anak --</option>
                    @foreach($anakList as $anak)
                        <option value="{{ $anak->id }}" {{ old('anak_id', $imunisasi->anak_id) == $anak->id ? 'selected' : '' }}>
                            {{ $anak->nama_lengkap }} ({{ $anak->nik }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Jenis Imunisasi --}}
            <div class="mb-3">
                <label><i class="bi bi-syringe me-1 text-muted"></i> Jenis Imunisasi</label>
                <select name="data_imunisasi_id" class="form-select" required>
                    <option value="">-- Pilih Jenis --</option>
                    @foreach($masterJenis as $master)
                        <option value="{{ $master->id }}"
                            {{ old('data_imunisasi_id', optional($imunisasi->dataImunisasi)->id) == $master->id ? 'selected' : '' }}>
                            {{ $master->nama_imunisasi }} ({{ $master->usia_anjuran ?? 'Usia tidak ditentukan' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row mb-3">
                {{-- Tanggal --}}
                <div class="col-md-6">
                    <label><i class="bi bi-calendar-date me-1 text-muted"></i> Tanggal Imunisasi</label>
                    <input type="date" name="tanggal" class="form-control"
                           value="{{ old('tanggal', $imunisasi->tanggal) }}" required>
                </div>

                {{-- Petugas --}}
                <div class="col-md-6">
                    <label><i class="bi bi-person-badge me-1 text-muted"></i> Petugas</label>
                    <input type="text" name="petugas" class="form-control"
                           value="{{ old('petugas', $imunisasi->petugas) }}"
                           placeholder="Nama petugas pemeriksa">
                </div>
            </div>

            {{-- Status --}}
            <div class="mb-3">
                <label><i class="bi bi-check-circle me-1 text-muted"></i> Status</label>
                <select name="status" class="form-select" required>
                    <option value="diberikan" {{ old('status', $imunisasi->status) == 'diberikan' ? 'selected' : '' }}>Diberikan</option>
                    <option value="ditunda" {{ old('status', $imunisasi->status) == 'ditunda' ? 'selected' : '' }}>Ditunda</option>
                    <option value="terlewat" {{ old('status', $imunisasi->status) == 'terlewat' ? 'selected' : '' }}>Terlewat</option>
                </select>
            </div>

            {{-- Keterangan --}}
            <div class="mb-3">
                <label><i class="bi bi-journal-text me-1 text-muted"></i> Keterangan Tambahan</label>
                <textarea name="keterangan" class="form-control" rows="3"
                          placeholder="Contoh: anak sedang batuk, ditunda 1 minggu">{{ old('keterangan', $imunisasi->keterangan) }}</textarea>
            </div>

            {{-- Foto Bukti Saat Ini --}}
            @if($imunisasi->foto_bukti)
            <div class="mb-3">
                <label class="d-block"><i class="bi bi-image me-1 text-muted"></i> Foto Bukti Saat Ini</label>
                <img src="{{ asset('storage/'.$imunisasi->foto_bukti) }}"
                     class="img-thumbnail mb-2" style="max-width: 200px; max-height: 200px;" alt="Foto Lama">

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="ganti_foto" id="gantiFoto" value="1">
                    <label class="form-check-label" for="gantiFoto">
                        Ganti foto baru
                    </label>
                </div>
            </div>
            @endif

            {{-- Upload Foto Baru --}}
            <div class="mb-4" id="uploadFotoSection" style="{{ $imunisasi->foto_bukti ? 'display:none' : '' }}">
                <label><i class="bi bi-camera me-1 text-muted"></i> Upload Foto Bukti (Opsional)</label>
                <input type="file" name="foto_bukti" class="form-control" accept="image/*">
                <small class="text-muted">Format: JPG, PNG, max 2MB</small>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('imunisasi.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i> Update Data
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gantiFotoCheckbox = document.getElementById('gantiFoto');
    const uploadSection = document.getElementById('uploadFotoSection');

    if (gantiFotoCheckbox) {
        gantiFotoCheckbox.addEventListener('change', function() {
            uploadSection.style.display = this.checked ? 'block' : 'none';
        });
    }
});
</script>
@endpush
@endsection
