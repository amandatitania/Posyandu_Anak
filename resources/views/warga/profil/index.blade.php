@extends('layouts.warga')

@section('content')

<style>
    body {
        background: #f5f7fb;
    }

    h2.fw-bold {
        font-size: 30px;
        color: #1d3557;
    }

    .glass-card {
        border-radius: 18px;
        padding: 28px;
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(10px);
        box-shadow: 0 6px 22px rgba(0,0,0,0.08);
        transition: .2s ease;
    }

    .glass-card:hover {
        transform: translateY(-3px);
    }

    .profile-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #fff;
        box-shadow: 0 5px 18px rgba(0,0,0,0.15);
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
        padding: 12px 20px;
        font-weight: 600;
        border: none;
    }

    .btn-gradient:hover {
        opacity: .9;
        transform: translateY(-1px);
    }

    .section-title {
        font-size: 20px;
        font-weight: 700;
        color: #1d3557;
        margin-bottom: 18px;
    }
</style>

<div class="container py-3">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="fw-bold">Profil Warga</h2>
        <p class="text-muted">
            Perbarui foto, informasi akun, atau ubah password Anda.
        </p>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="row g-4">

        {{-- ================= FOTO PROFIL ================= --}}
        <div class="col-lg-4">
            <div class="glass-card text-center h-100">

                @php
                    $foto = $user->photo
                        ? asset('storage/' . $user->photo) . '?v=' . time()
                        : 'https://ui-avatars.com/api/?name='
                            . urlencode($user->name)
                            . '&size=200&background=406ea8&color=ffffff';
                @endphp

                <img
                    src="{{ $foto }}"
                    id="previewPhoto"
                    class="profile-photo mb-3"
                    alt="Foto Profil">

                <h4 class="fw-bold mt-2">{{ $user->name }}</h4>
                <div class="text-muted small">{{ $user->email }}</div>
                <div class="text-muted small mb-3">{{ $user->phone ?? '-' }}</div>

                <form
                    action="{{ route('warga.profil.photo') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="mt-3">

                    @csrf
                    @method('PUT')

                    <input
                        type="file"
                        name="photo"
                        class="form-control mb-3"
                        accept="image/*"
                        onchange="previewImage(event)"
                        required>

                    <button type="submit" class="btn-gradient w-100">
                        <i class="bi bi-upload me-1"></i> Perbarui Foto
                    </button>
                </form>
            </div>
        </div>

        {{-- ================= DATA AKUN ================= --}}
        <div class="col-lg-8">

            {{-- INFORMASI AKUN --}}
            <div class="glass-card mb-4">
                <div class="section-title">Informasi Akun</div>

                <form action="{{ route('warga.profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6 form-floating">
                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                value="{{ $user->name }}"
                                required>
                            <label>Nama Lengkap</label>
                        </div>

                        <div class="col-md-6 form-floating">
                            <input
                                type="email"
                                class="form-control"
                                name="email"
                                value="{{ $user->email }}"
                                required>
                            <label>Email</label>
                        </div>

                        <div class="col-md-6 form-floating">
                            <input
                                type="text"
                                class="form-control"
                                name="phone"
                                value="{{ $user->phone }}">
                            <label>Nomor Telepon</label>
                        </div>

                    </div>

                    <div class="text-end mt-3">
                        <button class="btn-gradient">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- UBAH PASSWORD --}}
            <div class="glass-card">
                <div class="section-title">Ubah Password</div>

                <form action="{{ route('warga.profil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6 form-floating">
                            <input
                                type="password"
                                class="form-control"
                                name="current_password"
                                required>
                            <label>Password Lama</label>
                        </div>

                        <div class="col-md-6 form-floating">
                            <input
                                type="password"
                                class="form-control"
                                name="new_password"
                                required>
                            <label>Password Baru</label>
                        </div>

                        <div class="col-md-6 form-floating">
                            <input
                                type="password"
                                class="form-control"
                                name="new_password_confirmation"
                                required>
                            <label>Konfirmasi Password</label>
                        </div>

                    </div>

                    <div class="text-end mt-3">
                        <button class="btn-gradient">
                            <i class="bi bi-shield-lock me-1"></i> Perbarui Password
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

{{-- PREVIEW FOTO --}}
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function () {
        document.getElementById('previewPhoto').src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

@endsection
