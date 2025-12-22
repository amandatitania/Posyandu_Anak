@extends('layouts.warga')

@section('content')

<style>
    body {
        background: linear-gradient(180deg, #f1f5f9, #eef2f7);
    }

    /* ================= PAGE HEADER ================= */
    .page-header {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border-radius: 18px;
        padding: 22px 26px;
        color: #ffffff;
        box-shadow: 0 10px 26px rgba(0,0,0,.12);
        margin-bottom: 24px;
    }

    .page-header .icon {
        background: rgba(255,255,255,.25);
        padding: 12px;
        border-radius: 14px;
        font-size: 20px;
        margin-right: 10px;
    }

    /* ================= FORM CARD ================= */
    .form-card {
        border-radius: 20px;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(8px);
        box-shadow: 0 10px 28px rgba(0,0,0,.10);
        border: none;
    }

    /* ================= FORM CONTROL ================= */
    .form-control {
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 14px;
        border: 1px solid #cbd5e1;
    }

    .form-control:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 3px rgba(34,197,94,.15);
    }

    textarea.form-control {
        resize: none;
    }

    /* ================= SUBTEXT ================= */
    .form-text {
        font-size: 12px;
    }

    /* ================= BUTTON ================= */
    .btn-submit {
        border-radius: 14px;
        padding: 10px 18px;
        font-weight: 600;
        box-shadow: 0 8px 18px rgba(34,197,94,.25);
    }

    /* ================= ALERT ================= */
    .alert {
        border-radius: 14px;
    }
</style>

<div class="container-fluid py-4">

    {{-- ================= HEADER ================= --}}
    <div class="page-header">
        <div class="d-flex align-items-center">
            <div class="icon">
                <i class="bi bi-chat-dots"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1">Kotak Saran Warga</h5>
                <div class="small opacity-75">
                    Masukan dan saran Anda membantu kami meningkatkan kualitas layanan Posyandu
                </div>
            </div>
        </div>
    </div>

    {{-- ================= ALERT SUCCESS ================= --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            {{-- ================= FORM CARD ================= --}}
            <div class="card form-card">
                <div class="card-body p-4">

                    <div class="mb-3">
                        <h6 class="fw-bold mb-1 text-success">
                            <i class="bi bi-pencil-square me-1"></i>
                            Form Saran & Masukan
                        </h6>
                        <p class="text-muted small mb-0">
                            Silakan isi form berikut dengan sopan dan jelas.
                        </p>
                    </div>

                    <form action="{{ route('warga.saran.store') }}" method="POST">
                        @csrf

                        {{-- NAMA --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama <span class="text-muted">(opsional)</span>
                            </label>
                            <input type="text"
                                   name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', Auth::user()->name) }}"
                                   placeholder="Nama Anda">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Boleh dikosongkan jika ingin mengirim secara anonim.
                            </div>
                        </div>

                        {{-- KONTAK --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kontak <span class="text-muted">(opsional)</span>
                            </label>
                            <input type="text"
                                   name="kontak"
                                   class="form-control @error('kontak') is-invalid @enderror"
                                   value="{{ old('kontak') }}"
                                   placeholder="No. HP / WhatsApp / Email">
                            @error('kontak')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Diisi jika bersedia dihubungi oleh petugas.
                            </div>
                        </div>

                        {{-- ISI SARAN --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Saran / Masukan <span class="text-danger">*</span>
                            </label>
                            <textarea name="isi"
                                      rows="4"
                                      class="form-control @error('isi') is-invalid @enderror"
                                      placeholder="Tuliskan saran, masukan, atau keluhan Anda di sini...">{{ old('isi') }}</textarea>
                            @error('isi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SUBMIT --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-submit">
                                <i class="bi bi-send me-1"></i>
                                Kirim Saran
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
