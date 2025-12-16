{{-- resources/views/galeri/create.blade.php --}}
@extends('layouts.app')

@push('styles')
<style>
    .card-soft {
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
    }

    .page-sub {
        color: #64748b;
        margin-top: 2px;
        margin-bottom: 18px;
    }

    .form-control, textarea {
        border-radius: 12px !important;
        padding: 10px 14px !important;
        border: 1px solid #d1d5db;
        transition: .2s;
    }

    .form-control:focus, textarea:focus {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 4px rgba(13,110,253,.15) !important;
    }

    .btn-modern {
        border-radius: 10px !important;
        padding: 8px 16px !important;
        font-weight: 600;
    }
</style>
@endpush



@section('content')
<div class="container-fluid py-3">

    {{-- Judul Halaman --}}
    <h3 class="page-title">🖼️ Tambah Foto Galeri</h3>
    <div class="page-sub">Unggah dokumentasi kegiatan Posyandu Anak & Balita.</div>


    {{-- Error Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger small shadow-sm">
            <div class="fw-semibold mb-1">Terjadi kesalahan pada data yang kamu masukkan:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    {{-- Card Form --}}
    <div class="card card-soft border-0">
        <div class="card-body p-4">

            <form action="{{ route('galeri-foto.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf


                {{-- Judul --}}
                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">
                        Judul Foto / Kegiatan <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="judul"
                           name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           placeholder="Contoh: Penimbangan Balita Bulan November"
                           value="{{ old('judul') }}"
                           required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">
                        Deskripsi (opsional)
                    </label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Contoh: Dokumentasi kegiatan penimbangan balita bulan November.">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                {{-- Tanggal kegiatan --}}
                <div class="mb-3">
                    <label for="tanggal" class="form-label fw-semibold">
                        Tanggal Kegiatan (opsional)
                    </label>
                    <input type="date"
                           id="tanggal"
                           name="tanggal"
                           class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal') }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                {{-- Upload Foto --}}
                <div class="mb-3">
                    <label for="path_foto" class="form-label fw-semibold">
                        File Foto <span class="text-danger">*</span>
                    </label>
                    <input type="file"
                           id="path_foto"
                           name="path_foto"
                           class="form-control @error('path_foto') is-invalid @enderror"
                           accept="image/*"
                           required>
                    <div class="form-text small">
                        Format: JPG, JPEG, PNG. Maksimal 2 MB.
                    </div>
                    @error('path_foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                {{-- Status --}}
                <div class="mb-3 form-check">
                    <input type="checkbox"
                           class="form-check-input"
                           id="is_published"
                           name="is_published"
                           value="1"
                           {{ old('is_published', 1) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_published">
                        Tampilkan ke warga (Publish)
                    </label>
                </div>


                <hr class="my-4">

                {{-- Tombol submit --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('galeri-foto.index') }}" class="btn btn-light btn-modern">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-success btn-modern">
                        <i class="bi bi-check-circle me-1"></i> Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
