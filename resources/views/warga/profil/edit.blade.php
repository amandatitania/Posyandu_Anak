@extends('layouts.warga')

@section('content')

<style>
    body {
        background: #f5f7fb;
    }

    .glass-card {
        border-radius: 18px;
        padding: 28px;
        background: rgba(255,255,255,0.75);
        backdrop-filter: blur(10px);
        box-shadow: 0 6px 22px rgba(0,0,0,0.08);
    }

    h2.fw-bold {
        font-size: 28px;
        color: #1d3557;
    }

    .form-floating .form-control {
        border-radius: 12px;
        background: #f9fbfd;
        border: 1px solid #ccd6e3;
    }

    .form-floating label {
        color: #6c7a92;
    }

    .btn-gradient {
        background: linear-gradient(135deg, #1d3557, #406ea8);
        color: #fff !important;
        border-radius: 12px;
        padding: 12px 22px;
        font-weight: 600;
        border: none;
    }

    .btn-gradient:hover {
        opacity: .9;
        transform: translateY(-1px);
    }

    .btn-outline-secondary {
        border-radius: 12px;
        padding: 12px 22px;
        font-weight: 600;
    }
</style>

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Edit Profil</h2>
        <p class="text-muted">Perbarui informasi akun Anda.</p>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="glass-card">

        <form action="{{ route('warga.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6 form-floating">
                    <input type="text"
                           class="form-control"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required>
                    <label>Nama Lengkap</label>
                </div>

                <div class="col-md-6 form-floating">
                    <input type="email"
                           class="form-control"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required>
                    <label>Email</label>
                </div>

                <div class="col-md-6 form-floating">
                    <input type="text"
                           class="form-control"
                           name="phone"
                           value="{{ old('phone', $user->phone) }}">
                    <label>Nomor Telepon</label>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('warga.profil') }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-gradient">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
