{{-- resources/views/faq/edit.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    {{-- Header + tombol kembali --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Edit FAQ</h4>

        <a href="{{ route('faq.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger small">
            <div class="fw-semibold mb-1">Terjadi kesalahan:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('faq.update', $faqItem) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Pertanyaan --}}
                <div class="mb-3">
                    <label for="pertanyaan" class="form-label">
                        Pertanyaan <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           id="pertanyaan"
                           name="pertanyaan"
                           class="form-control @error('pertanyaan') is-invalid @enderror"
                           value="{{ old('pertanyaan', $faqItem->pertanyaan) }}"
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
                              placeholder="Tulis jawaban atau penjelasan untuk pertanyaan ini...">{{ old('jawaban', $faqItem->jawaban) }}</textarea>
                    @error('jawaban')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Urutan tampilan (sort_order) --}}
                <div class="mb-3">
                    <label for="sort_order" class="form-label">
                        Urutan tampilan (opsional)
                    </label>
                    <input type="number"
                           id="sort_order"
                           name="sort_order"
                           class="form-control @error('sort_order') is-invalid @enderror"
                           value="{{ old('sort_order', $faqItem->sort_order) }}"
                           min="0"
                           placeholder="Contoh: 1, 2, 3...">
                    <div class="form-text small">
                        Semakin kecil angkanya, posisi FAQ akan tampil lebih atas.
                        Jika dikosongkan, nilai urutan lama akan tetap digunakan.
                    </div>
                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status aktif --}}
                <div class="mb-3 form-check">
                    <input type="checkbox"
                           class="form-check-input"
                           id="is_active"
                           name="is_active"
                           {{ old('is_active', $faqItem->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">
                        Aktif (ditampilkan ke warga)
                    </label>
                </div>

                {{-- Tombol submit --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('faq.index') }}" class="btn btn-light">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
