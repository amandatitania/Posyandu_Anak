@extends('layouts.warga')

@section('content')
<div class="container-fluid">

    {{-- Alert sukses kalau ada --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-chat-dots me-1 text-success"></i> Kotak Saran Warga
                    </h5>
                    <p class="text-muted small mb-3">
                        Silakan sampaikan masukan, keluhan, atau saran untuk perbaikan layanan Posyandu.
                    </p>

                    <form action="{{ route('warga.saran.store') }}" method="POST">
                        @csrf

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label class="form-label">Nama (opsional)</label>
                            <input type="text" name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', Auth::user()->name) }}">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Boleh dikosongkan jika ingin anonim.</div>
                        </div>

                        {{-- Kontak --}}
                        <div class="mb-3">
                            <label class="form-label">Kontak (opsional)</label>
                            <input type="text" name="kontak"
                                   class="form-control @error('kontak') is-invalid @enderror"
                                   value="{{ old('kontak') }}"
                                   placeholder="No. HP / WhatsApp / Email">
                            @error('kontak')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Diisi jika bersedia dihubungi petugas.</div>
                        </div>

                        {{-- Isi saran --}}
                        <div class="mb-3">
                            <label class="form-label">Saran / Masukan <span class="text-danger">*</span></label>
                            <textarea name="isi" rows="4"
                                      class="form-control @error('isi') is-invalid @enderror"
                                      placeholder="Tuliskan saran, masukan, atau keluhan Anda di sini...">{{ old('isi') }}</textarea>
                            @error('isi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-send me-1"></i> Kirim Saran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
