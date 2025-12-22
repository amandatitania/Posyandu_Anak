@extends('layouts.app')

@section('content')
<div class="container py-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="mb-0">➕ Tambah Data Anak</h2>
        <a href="{{ route('anak.index') }}" class="btn btn-outline-secondary">
            ← Kembali
        </a>
    </div>

    {{-- Alert sukses (jaga-jaga kalau dipakai kembali) --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Ringkasan error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('anak.store') }}" method="POST" novalidate>
                @csrf

                <div class="row g-3">
                    {{-- NIK --}}
                    <div class="col-md-6">
                        <label class="form-label">NIK <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nik"
                               class="form-control @error('nik') is-invalid @enderror"
                               value="{{ old('nik') }}"
                               maxlength="20"
                               placeholder="Contoh: 3578xxxxxxxxxxxx"
                               required>
                        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nama_lengkap"
                               class="form-control @error('nama_lengkap') is-invalid @enderror"
                               value="{{ old('nama_lengkap') }}"
                               maxlength="100"
                               placeholder="Contoh: Aisyah Putri Pratama"
                               required>
                        @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tempat Lahir --}}
                    <div class="col-md-4">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text"
                               name="tempat_lahir"
                               class="form-control @error('tempat_lahir') is-invalid @enderror"
                               value="{{ old('tempat_lahir') }}"
                               maxlength="100"
                               placeholder="Contoh: Surabaya">
                        @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date"
                               name="tanggal_lahir"
                               id="tanggal_lahir"
                               class="form-control @error('tanggal_lahir') is-invalid @enderror"
                               value="{{ old('tanggal_lahir') }}"
                               required>
                        @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Umur (otomatis bisa diisi manual jika mau) --}}
                    <div class="col-md-4">
                        <label class="form-label">Umur (opsional)</label>
                        <input type="text"
                               name="umur"
                               id="umur"
                               class="form-control @error('umur') is-invalid @enderror"
                               placeholder="cth: 5 tahun 6 bulan"
                               value="{{ old('umur') }}">
                        <div class="form-text">Akan diisi otomatis dari tanggal lahir, bisa Anda ubah.</div>
                        @error('umur') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="col-md-4">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin"
                                class="form-select @error('jenis_kelamin') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Anak Ke --}}
                    <div class="col-md-4">
                        <label class="form-label">Anak Ke</label>
                        <input type="number"
                               name="anak_ke"
                               class="form-control @error('anak_ke') is-invalid @enderror"
                               value="{{ old('anak_ke') }}"
                               min="1" max="20" placeholder="cth: 1">
                        @error('anak_ke') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Nama Ibu --}}
                    <div class="col-md-6">
                        <label class="form-label">Nama Ibu <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nama_ibu"
                               class="form-control @error('nama_ibu') is-invalid @enderror"
                               value="{{ old('nama_ibu') }}"
                               maxlength="100"
                               required>
                        @error('nama_ibu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Nama Ayah --}}
                    <div class="col-md-6">
                        <label class="form-label">Nama Ayah <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nama_ayah"
                               class="form-control @error('nama_ayah') is-invalid @enderror"
                               value="{{ old('nama_ayah') }}"
                               maxlength="100"
                               required>
                        @error('nama_ayah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- NIK IBU / WARGA (KHUSUS ADMIN & KADER) --}}
@if(in_array(auth()->user()->role, ['admin','kader']))
<div class="col-md-6">
    <label class="form-label">
        NIK Ibu / Warga <span class="text-danger">*</span>
    </label>
    <input type="text"
           name="nik_ibu"
           class="form-control @error('nik_ibu') is-invalid @enderror"
           value="{{ old('nik_ibu') }}"
           maxlength="16"
           placeholder="Masukkan NIK orang tua (warga)">
    @error('nik_ibu')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
@endif


                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success px-4">Simpan</button>
                    <a href="{{ route('anak.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
  // Auto-hitungan umur dari tanggal lahir -> "X tahun Y bulan"
  const tgl = document.getElementById('tanggal_lahir');
  const umurInput = document.getElementById('umur');

  function hitungUmur() {
    if (!tgl.value) return;
    const lahir = new Date(tgl.value);
    const now = new Date();

    let years = now.getFullYear() - lahir.getFullYear();
    let months = now.getMonth() - lahir.getMonth();

    if (months < 0 || (months === 0 && now.getDate() < lahir.getDate())) {
      years--;
      months += 12;
    }

    // Koreksi bulan jika tanggal hari ini < tanggal lahir
    if (now.getDate() < lahir.getDate()) {
      months = (months + 11) % 12;
    }

    umurInput.value = `${years} tahun ${months} bulan`;
  }

  if (tgl) {
    tgl.addEventListener('change', hitungUmur);
    // Isi otomatis saat halaman load jika tanggal_lahir sudah ada
    if (tgl.value && !umurInput.value) hitungUmur();
  }
</script>
@endpush
@endsection
