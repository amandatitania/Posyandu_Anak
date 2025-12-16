@extends('layouts.app')

@section('content')
<h4 class="mb-3">Edit Profil</h4>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Nama</label>
    <input type="text" name="name" class="form-control" value="{{ $user->name }}">
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" value="{{ $user->email }}">
</div>

<div class="mb-3">
    <label>No HP</label>
    <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
</div>

<div class="mb-3">
    <label>Alamat</label>
    <textarea name="address" class="form-control">{{ $user->address }}</textarea>
</div>

<div class="mb-3">
    <label>Foto Profil</label>
    <input type="file" name="photo" class="form-control">
</div>

<div class="mb-3">
    <label>Password Baru (opsional)</label>
    <input type="password" name="password" class="form-control">
</div>

<div class="mb-3">
    <label>Konfirmasi Password</label>
    <input type="password" name="password_confirmation" class="form-control">
</div>

<button class="btn btn-success">Simpan Perubahan</button>
 <a href="{{ route('dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-x-circle me-1"></i> Batal
    </a>
</form>
@endsection
