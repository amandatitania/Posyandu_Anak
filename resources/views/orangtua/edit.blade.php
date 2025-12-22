@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>✏️ Edit Data Orang Tua</h2>

    <form action="{{ route('orangtua.update', $orangtua) }}" method="POST" class="mt-3">
    @csrf
    @method('PUT')

        <div class="row mb-3">
            <div class="col-md-6">
                <label>No KK</label>
                <input type="text" name="no_kk" class="form-control" value="{{ $orangtua->no_kk }}" required>
            </div>
            <div class="col-md-6">
                <label>NIK Ibu</label>
                <input type="text" name="nik_ibu" class="form-control" value="{{ $orangtua->nik_ibu }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Nama Ibu</label>
            <input type="text" name="nama_ibu" class="form-control" value="{{ $orangtua->nama_ibu }}" required>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Golongan Darah Ibu</label>
                <input type="text" name="golongan_darah_ibu" class="form-control" value="{{ $orangtua->golongan_darah_ibu }}">
            </div>
            <div class="col-md-4">
                <label>Tempat Lahir Ibu</label>
                <input type="text" name="tempat_lahir_ibu" class="form-control" value="{{ $orangtua->tempat_lahir_ibu }}">
            </div>
            <div class="col-md-4">
                <label>Tanggal Lahir Ibu</label>
                <input type="date" name="tanggal_lahir_ibu" class="form-control" value="{{ $orangtua->tanggal_lahir_ibu }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>NIK Ayah</label>
                <input type="text" name="nik_ayah" class="form-control" value="{{ $orangtua->nik_ayah }}" required>
            </div>
            <div class="col-md-6">
                <label>Nama Ayah</label>
                <input type="text" name="nama_ayah" class="form-control" value="{{ $orangtua->nama_ayah }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" required>{{ $orangtua->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label>No Telepon</label>
            <input type="text" name="no_telp" class="form-control" value="{{ $orangtua->no_telp }}">
        </div>

        <button type="submit" class="btn btn-success">💾 Update</button>
        <a href="{{ route('orangtua.index') }}" class="btn btn-secondary">↩️ Kembali</a>
    </form>
</div>
@endsection
