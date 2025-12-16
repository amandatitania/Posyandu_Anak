{{-- resources/views/faq/create.blade.php --}}
@extends('layouts.app')

@push('styles')
<style>
    .card-soft {
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 18px rgba(0,0,0,.06);
    }
    .form-label {
        font-weight: 600;
        color: #1e293b;
    }
    .title-text {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .subtitle-text {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 16px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">

    {{-- Header tanpa tombol kembali --}}
    <h4 class="title-text">➕ Tambah FAQ</h4>
    <div class="subtitle-text">
        Tambahkan pertanyaan dan jawaban yang sering ditanyakan oleh warga posyandu.
    </div>

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger small shadow-sm">
            <div class="fw-semibold mb-1">Terjadi kesalahan:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-soft border-0">
        <div class="card-body">

            <form action="{{ route('faq.store') }}" method="POST">
                @csrf

                {{-- Pertanyaan --}}
                <div class="mb-3">
                    <label for="pertanyaan" class="form-label">
                        Pertanyaan <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="pertanyaan"
                           name="pertanyaan"
                           class="form-control @error('pertanyaan') is-invalid @enderror"
                           value="{{ old('pertanyaan') }}"
                           placeholder="Contoh: Bagaimana cara mendaftar Posyandu?"
                           required>
                    @error('pertanyaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jawaban --}}
                <div class="mb-3">
                    <label for="jawaban" class="form-label">
                        Jawaban <span class="text-danger">*</span>
                    </label>
                    <textarea id="jawaban"
                              name="jawaban"
                              rows="4"
                              class="form-control @error('jawaban') is-invalid @enderror"
                              placeholder="Tulis jawaban atau penjelasan lengkap di sini...">{{ old('jawaban') }}</textarea>
                    @error('jawaban')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Urutan tampilan --}}
                <div class="mb-3">
                    <label for="sort_order" class="form-label">
                        Urutan Tampilan (opsional)
                    </label>
                    <input type="number"
                           id="sort_order"
                           name="sort_order"
                           class="form-control @error('sort_order') is-invalid @enderror"
                           value="{{ old('sort_order') }}"
                           min="1"
                           placeholder="Contoh: 1 untuk posisi paling atas">
                    <div class="form-text small">
                        Semakin kecil angkanya, semakin atas posisinya.
                        Jika kosong, sistem akan menentukan otomatis.
                    </div>
                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status aktif --}}
                <div class="mb-3 form-check">
                    <input type="checkbox"
                           class="form-check-input @error('is_active') is-invalid @enderror"
                           id="is_active"
                           name="is_active"
                           value="1"
                           {{ old('is_active', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        Tampilkan ke warga (aktif)
                    </label>
                    @error('is_active')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol submit --}}
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('faq.index') }}" class="btn btn-light">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i> Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
