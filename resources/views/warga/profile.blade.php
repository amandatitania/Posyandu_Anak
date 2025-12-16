@extends('layouts.warga')

@section('content')
<div class="container-fluid py-3">
    <h4 class="fw-bold mb-3">Profil Saya</h4>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $user->name ?? '-' }}</p>
            <p><strong>Email:</strong> {{ $user->email ?? '-' }}</p>
            {{-- Tambah field lain sesuai kolom di tabel users --}}
        </div>
    </div>
</div>
@endsection
