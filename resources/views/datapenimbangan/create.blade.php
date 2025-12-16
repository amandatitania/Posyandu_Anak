@extends('layouts.app')

@push('styles')
<style>
    .card-form {
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        padding: 25px;
    }
    h2 { color: #0f172a; }
    .form-label { font-weight: 600; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Tambah Indikator Penimbangan</h2>
        <a href="{{ route('datapenimbangan.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>



    {{-- Form --}}
    <div class="card card-form shadow-sm">
        <form action="{{ route('datapenimbangan.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                {{-- Kode Penimbangan --}}
                <div class="col-md-4">
                    <label class="form-label">Kode Penimbangan <span class="text-danger">*</span></label>
                    <input type="text" name="kode_penimbangan" class="form-control @error('kode_penimbangan') is-invalid @enderror"
                           placeholder="Contoh: BBU, TBU, BB/TB"
                           value="{{ old('kode_penimbangan') }}" required>
                    @error('kode_penimbangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nama Penimbangan --}}
                <div class="col-md-8">
                    <label class="form-label">Nama Penimbangan <span class="text-danger">*</span></label>
                    <input type="text" name="nama_penimbangan" class="form-control @error('nama_penimbangan') is-invalid @enderror"
                           placeholder="Contoh: Berat Badan menurut Umur"
                           value="{{ old('nama_penimbangan') }}" required>
                    @error('nama_penimbangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror"
                           placeholder="Contoh: Gizi, Antropometri"
                           value="{{ old('kategori') }}">
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Satuan --}}
                <div class="col-md-4">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror"
                           placeholder="Contoh: kg, cm, z-score"
                           value="{{ old('satuan') }}">
                    @error('satuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Wajib --}}
                <div class="col-md-4">
                    <label class="form-label">Wajib Diukur?</label>
                    <select name="wajib" class="form-select @error('wajib') is-invalid @enderror">
                        <option value="1" {{ old('wajib', 1)==1 ? 'selected' : '' }}>Ya (Wajib)</option>
                        <option value="0" {{ old('wajib')==='0' ? 'selected' : '' }}>Tidak (Opsional)</option>
                    </select>
                    @error('wajib')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Batas Normal Min --}}
                <div class="col-md-6">
                    <label class="form-label">Batas Normal (Minimum)</label>
                    <input type="number" step="0.01" name="batas_normal_min"
                           class="form-control @error('batas_normal_min') is-invalid @enderror"
                           placeholder="Contoh: -2.0"
                           value="{{ old('batas_normal_min') }}">
                    @error('batas_normal_min')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Batas Normal Max --}}
                <div class="col-md-6">
                    <label class="form-label">Batas Normal (Maksimum)</label>
                    <input type="number" step="0.01" name="batas_normal_max"
                           class="form-control @error('batas_normal_max') is-invalid @enderror"
                           placeholder="Contoh: 2.0"
                           value="{{ old('batas_normal_max') }}">
                    @error('batas_normal_max')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-12">
                    <label class="form-label">Deskripsi / Catatan</label>
                    <textarea name="deskripsi" rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Contoh: Standar WHO, pengukuran harus dilakukan minimal per 3 bulan">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('datapenimbangan.index') }}" class="btn btn-light border me-2">Batal</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg me-1"></i> Simpan Data
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
