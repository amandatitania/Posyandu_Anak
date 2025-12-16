{{-- resources/views/pengumuman/create.blade.php --}}
@extends('layouts.app')

@push('styles')
<style>
    .card-soft {
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }

    .form-control, .form-select, textarea {
        border-radius: 12px !important;
        padding: 10px 14px !important;
        border: 1px solid #d1d5db;
        transition: .2s;
    }

    .form-control:focus, textarea:focus {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 4px rgba(13,110,253,.15) !important;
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

    .btn-modern {
        border-radius: 10px !important;
        padding: 8px 16px !important;
        font-weight: 600;
    }

    .alert-danger {
        border-radius: 12px;
    }
</style>
@endpush



@section('content')
<div class="container-fluid py-3">

    {{-- Judul Halaman --}}
    <h3 class="page-title">📝 Tambah Pengumuman</h3>
    <div class="page-sub">Buat pengumuman baru untuk ditampilkan kepada warga posyandu.</div>


    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger small shadow-sm">
            <div class="fw-semibold mb-1">Ada kesalahan pada data yang kamu masukkan:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    {{-- Form Card --}}
    <div class="card card-soft border-0">
        <div class="card-body p-4">

            <form action="{{ route('pengumuman.store') }}" method="POST">
                @csrf

                {{-- Judul --}}
                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">
                        Judul Pengumuman <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="judul"
                           name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           placeholder="Masukkan judul pengumuman..."
                           value="{{ old('judul') }}"
                           required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Isi --}}
                <div class="mb-3">
                    <label for="isi" class="form-label fw-semibold">
                        Isi Pengumuman <span class="text-danger">*</span>
                    </label>
                    <textarea id="isi"
                              name="isi"
                              rows="6"
                              class="form-control @error('isi') is-invalid @enderror"
                              placeholder="Tulis isi pengumuman secara ringkas dan jelas...">{{ old('isi') }}</textarea>
                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal publikasi --}}
                <div class="mb-3">
                    <label for="tanggal_publikasi" class="form-label fw-semibold">
                        Tanggal Publikasi <span class="text-muted">(opsional)</span>
                    </label>
                    <input type="date"
                           id="tanggal_publikasi"
                           name="tanggal_publikasi"
                           class="form-control @error('tanggal_publikasi') is-invalid @enderror"
                           value="{{ old('tanggal_publikasi') }}">
                    <div class="form-text small">
                        Jika dikosongkan, sistem otomatis memakai tanggal hari ini.
                    </div>
                    @error('tanggal_publikasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status Publish --}}
                <div class="mb-3 form-check">
                    <input type="checkbox"
                           class="form-check-input"
                           id="is_published"
                           name="is_published"
                           value="1"
                           {{ old('is_published', '1') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_published">
                        Tampilkan ke warga (Publish)
                    </label>
                </div>

                <hr class="my-4">

                {{-- Tombol bawah --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('pengumuman.index') }}" class="btn btn-light btn-modern">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-success btn-modern">
                        <i class="bi bi-check-circle me-1"></i> Simpan Pengumuman
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
