@extends('layouts.app')

@push('styles')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .card-form { border:1px solid #e5e7eb; border-radius:16px; background:#fff; }
    label { font-weight:600; margin-bottom:4px; color:#0f172a; }
    .form-control, .form-select, textarea {
      border-radius:10px;
      border:1px solid #d1d5db;
      box-shadow:none;
    }
    .form-control:focus, .form-select:focus, textarea:focus {
      border-color:#10b981;
      box-shadow:0 0 0 .15rem rgba(16,185,129,.25);
    }
  </style>
@endpush

@section('content')
<div class="container-fluid mt-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="fw-bold mb-0"><i class="bi bi-person-lines-fill me-2 text-success"></i>Tambah Data Orang Tua</h2>
    <a href="{{ route('orangtua.index') }}" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
  </div>

  <div class="card card-form shadow-sm p-4">
    <form action="{{ route('orangtua.store') }}" method="POST">
      @csrf

      {{-- Baris 1 --}}
      <div class="row mb-3">
        <div class="col-md-6">
          <label><i class="bi bi-card-heading me-1 text-muted"></i> No KK</label>
          <input type="text" name="no_kk" class="form-control" placeholder="Masukkan Nomor Kartu Keluarga" required>
        </div>
        <div class="col-md-6">
          <label><i class="bi bi-person-vcard me-1 text-muted"></i> NIK Ibu</label>
          <input type="text" name="nik_ibu" class="form-control" placeholder="Masukkan NIK Ibu" required>
        </div>
      </div>

      {{-- Baris 2 --}}
      <div class="row mb-3">
        <div class="col-md-6">
          <label><i class="bi bi-person-heart me-1 text-muted"></i> Nama Ibu</label>
          <input type="text" name="nama_ibu" class="form-control" placeholder="Masukkan nama lengkap ibu" required>
        </div>
        <div class="col-md-6">
          <label><i class="bi bi-droplet-half me-1 text-muted"></i> Golongan Darah Ibu</label>
          <input type="text" name="golongan_darah_ibu" class="form-control" placeholder="Contoh: O, A, B, AB">
        </div>
      </div>

      {{-- Baris 3 --}}
      <div class="row mb-3">
        <div class="col-md-6">
          <label><i class="bi bi-geo-alt me-1 text-muted"></i> Tempat Lahir Ibu</label>
          <input type="text" name="tempat_lahir_ibu" class="form-control" placeholder="Masukkan tempat lahir">
        </div>
        <div class="col-md-6">
          <label><i class="bi bi-calendar-date me-1 text-muted"></i> Tanggal Lahir Ibu</label>
          <input type="date" name="tanggal_lahir_ibu" class="form-control">
        </div>
      </div>

      {{-- Baris 4 --}}
      <div class="row mb-3">
        <div class="col-md-6">
          <label><i class="bi bi-person-vcard me-1 text-muted"></i> NIK Ayah</label>
          <input type="text" name="nik_ayah" class="form-control" placeholder="Masukkan NIK Ayah" required>
        </div>
        <div class="col-md-6">
          <label><i class="bi bi-person-bounding-box me-1 text-muted"></i> Nama Ayah</label>
          <input type="text" name="nama_ayah" class="form-control" placeholder="Masukkan nama lengkap ayah" required>
        </div>
      </div>

      {{-- Alamat & Kontak --}}
      <div class="mb-3">
        <label><i class="bi bi-house-door me-1 text-muted"></i> Alamat</label>
        <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
      </div>

      <div class="mb-4">
        <label><i class="bi bi-telephone me-1 text-muted"></i> No Telepon</label>
        <input type="text" name="no_telp" class="form-control" placeholder="Masukkan nomor telepon aktif">
      </div>

      <div class="d-flex justify-content-end gap-2">
        <button type="reset" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-repeat me-1"></i> Reset
        </button>
        <button type="submit" class="btn btn-success">
          <i class="bi bi-save me-1"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
