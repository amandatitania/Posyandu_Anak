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
        <h2 class="fw-bold mb-0">Edit Indikator Penimbangan</h2>
        <a href="{{ route('datapenimbangan.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Tampilkan error success --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Form --}}
    <div class="card card-form shadow-sm">
       <form action="{{ route('datapenimbangan.update', ['datapenimbangan' => $data->id]) }}" method="POST">
    @csrf
    @method('PUT')

            @csrf
            @method('PUT')

            <div class="row g-3">

                {{-- Kode Penimbangan --}}
                <div class="col-md-4">
                    <label class="form-label">Kode Penimbangan <span class="text-danger">*</span></label>
                    <input type="text"
                           name="kode_penimbangan"
                           class="form-control @error('kode_penimbangan') is-invalid @enderror"
                           value="{{ old('kode_penimbangan', $data->kode_penimbangan) }}"
                           required>
                    @error('kode_penimbangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nama Penimbangan --}}
                <div class="col-md-8">
                    <label class="form-label">Nama Penimbangan <span class="text-danger">*</span></label>
                    <input type="text"
                           name="nama_penimbangan"
                           class="form-control @error('nama_penimbangan') is-invalid @enderror"
                           value="{{ old('nama_penimbangan', $data->nama_penimbangan) }}"
                           required>
                    @error('nama_penimbangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select name="kategori"
                            class="form-select @error('kategori') is-invalid @enderror">
                        <option value="">— Pilih Kategori —</option>
                        @foreach($kategoriList as $kategori)
                            <option value="{{ $kategori }}"
                                {{ old('kategori', $data->kategori) == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Satuan --}}
                <div class="col-md-4">
                    <label class="form-label">Satuan</label>
                    <select name="satuan"
                            class="form-select @error('satuan') is-invalid @enderror">
                        <option value="">— Pilih Satuan —</option>

                        @foreach($satuanList as $satuan)
                            <option value="{{ $satuan }}"
                                {{ old('satuan', $data->satuan) == $satuan ? 'selected' : '' }}>
                                {{ $satuan }}
                            </option>
                        @endforeach
                    </select>
                    @error('satuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Wajib --}}
                <div class="col-md-4">
                    <label class="form-label">Wajib Diukur?</label>
                    <select name="wajib"
                            class="form-select @error('wajib') is-invalid @enderror">
                        <option value="1" {{ old('wajib', $data->wajib)==1 ? 'selected' : '' }}>
                            Ya (Wajib)
                        </option>
                        <option value="0" {{ old('wajib', $data->wajib)==0 ? 'selected' : '' }}>
                            Tidak (Opsional)
                        </option>
                    </select>
                    @error('wajib')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Batas Normal Min --}}
                <div class="col-md-6">
                    <label class="form-label">Batas Normal (Minimum)</label>
                    <input type="number" step="0.01"
                           name="batas_normal_min"
                           class="form-control @error('batas_normal_min') is-invalid @enderror"
                           value="{{ old('batas_normal_min', $data->batas_normal_min) }}">
                    @error('batas_normal_min')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Batas Normal Max --}}
                <div class="col-md-6">
                    <label class="form-label">Batas Normal (Maksimum)</label>
                    <input type="number" step="0.01"
                           name="batas_normal_max"
                           class="form-control @error('batas_normal_max') is-invalid @enderror"
                           value="{{ old('batas_normal_max', $data->batas_normal_max) }}">
                    @error('batas_normal_max')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-12">
                    <label class="form-label">Deskripsi / Catatan</label>
                    <textarea name="deskripsi"
                              rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Contoh: Standar WHO, dilakukan tiap 3 bulan">{{ old('deskripsi', $data->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('datapenimbangan.index') }}" class="btn btn-light border me-2">Batal</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
