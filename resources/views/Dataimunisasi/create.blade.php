@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .card {
        border-radius: 14px;
        border: 1px solid #e5e7eb;
    }
    label {
        font-weight: 500;
        color: #334155;
    }
    .form-control {
        border-radius: 10px;
    }
    .btn {
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-0">
            <i class="bi bi-plus-square-dotted me-2"></i> Tambah Data Imunisasi
        </h3>
        <a href="{{ route('dataimunisasi.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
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

    {{-- Card Form --}}
    <div class="card shadow-sm p-4">
        <form action="{{ route('dataimunisasi.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Kode Imunisasi <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="kode_imunisasi"
                        class="form-control"
                        placeholder="contoh: DPT-HB-Hib-1"
                        value="{{ old('kode_imunisasi') }}"
                        required
                    >
                </div>

                <div class="col-md-8">
                    <label>Nama Imunisasi <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="nama_imunisasi"
                        class="form-control"
                        placeholder="contoh: DPT-HB-Hib dosis 1"
                        value="{{ old('nama_imunisasi') }}"
                        required
                    >
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Jenis Vaksin</label>
                    <input
                        type="text"
                        name="jenis_vaksin"
                        class="form-control"
                        placeholder="contoh: Kombinasi / Tunggal"
                        value="{{ old('jenis_vaksin') }}"
                    >
                </div>
                <div class="col-md-4">
                    <label>Dosis</label>
                    <input
                        type="text"
                        name="dosis"
                        class="form-control"
                        placeholder="contoh: 0.5 ml"
                        value="{{ old('dosis') }}"
                    >
                </div>
                <div class="col-md-4">
                    <label>Usia Anjuran</label>
                    <input
                        type="text"
                        name="usia_anjuran"
                        class="form-control"
                        placeholder="contoh: 2 bulan"
                        value="{{ old('usia_anjuran') }}"
                    >
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Interval Pemberian</label>
                    <input
                        type="text"
                        name="interval_pemberian"
                        class="form-control"
                        placeholder="contoh: 4 minggu setelah dosis pertama"
                        value="{{ old('interval_pemberian') }}"
                    >
                </div>
                <div class="col-md-6">
                    <label>Sumber Program</label>
                    <input
                        type="text"
                        name="sumber_program"
                        class="form-control"
                        placeholder="contoh: Program Nasional / Swasta"
                        value="{{ old('sumber_program') }}"
                    >
                </div>
            </div>

            <div class="mb-3">
                <label>Deskripsi / Tujuan Imunisasi</label>
                <textarea
                    name="deskripsi"
                    class="form-control"
                    rows="3"
                    placeholder="contoh: Mencegah penyakit difteri, tetanus, hepatitis B, dll."
                >{{ old('deskripsi') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Catatan Khusus</label>
                <textarea
                    name="catatan_khusus"
                    class="form-control"
                    rows="2"
                    placeholder="contoh: Tidak diberikan jika anak sedang demam tinggi."
                >{{ old('catatan_khusus') }}</textarea>
            </div>

            {{-- Checkbox wajib (boolean 0/1) --}}
            <div class="form-check form-switch mb-4">
                {{-- kalau tidak dicentang, kirim 0 --}}
                <input type="hidden" name="wajib" value="0">

                {{-- kalau dicentang, kirim 1 --}}
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="wajib"
                    id="wajib"
                    value="1"
                    {{ old('wajib', 1) ? 'checked' : '' }}
                >
                <label class="form-check-label fw-semibold" for="wajib">
                    Tandai sebagai vaksin wajib
                </label>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-save2 me-1"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
