{{-- resources/views/saran/edit.blade.php --}}
@extends('layouts.app')

@push('styles')
<style>
    .card-soft {
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 18px rgba(0,0,0,.06);
    }

    .title-text {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .subtitle-text {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 16px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">

    {{-- Judul --}}
    <div>
        <h4 class="title-text">✏ Edit Saran</h4>
        <div class="subtitle-text">Ubah isi dan status saran dari warga.</div>
    </div>

    {{-- Error Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger small mt-2">
            <div class="fw-semibold mb-1">Terjadi kesalahan:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-soft border-0 shadow-sm mt-3">
        <div class="card-body">

            <form action="{{ route('saran.update', $saran) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama Pengirim --}}
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Pengirim (opsional)</label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $saran->nama) }}"
                           placeholder="Contoh: Ibu Sari / Bapak Andi">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($saran->user)
                        <div class="form-text small mt-1">
                            Akun warga: <strong>{{ $saran->user->name }}</strong> (User ID: {{ $saran->user_id }})
                        </div>
                    @endif
                </div>

                {{-- Isi Saran --}}
                <div class="mb-3">
                    <label for="isi" class="form-label">Isi Saran / Masukan <span class="text-danger">*</span></label>
                    <textarea id="isi"
                              name="isi"
                              rows="4"
                              class="form-control @error('isi') is-invalid @enderror"
                              placeholder="Tulis saran di sini...">{{ old('isi', $saran->isi) }}</textarea>
                    @error('isi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Logika Status: Tidak boleh mundur --}}
                @php
                    $current = $saran->status;
                    $statusOptions = [];

                    if ($current === 'baru') {
                        $statusOptions = ['baru', 'diproses'];
                    } elseif ($current === 'diproses') {
                        $statusOptions = ['diproses', 'selesai'];
                    } else {
                        $statusOptions = ['selesai'];
                    }

                    $statusOld = old('status', $saran->status);
                @endphp

                {{-- Status --}}
                <div class="mb-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>

                    <select id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror">
                        @foreach($statusOptions as $st)
                            <option value="{{ $st }}" {{ $statusOld == $st ? 'selected' : '' }}>
                                {{ ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>

                    <div class="form-text small">
                        <strong>Baru</strong> → belum ditindaklanjuti.
                        <strong>Diproses</strong> → sedang ditindaklanjuti.
                        <strong>Selesai</strong> → sudah ditangani sepenuhnya.
                    </div>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Submit --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('saran.index') }}" class="btn btn-light">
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
