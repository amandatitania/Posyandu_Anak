@extends('layouts.app')

@push('styles')
<style>
  .card-clean{ border:1px solid #e5e7eb; border-radius:12px; }
  .form-section-title{ font-weight:700; margin-bottom:.25rem; }
  .form-section-sub{ color:#6b7280; font-size:.9rem; margin-bottom:1rem; }
  .req::after{ content:" *"; color:#dc2626; }
  .form-footer{ border-top:1px solid #e5e7eb; padding:12px; display:flex; gap:8px; justify-content:flex-end; }
  .help{ font-size:.8rem; color:#6b7280; }
</style>
@endpush

@section('content')
<div class="container mt-4">

  <div class="mb-3">
    <h2 class="mb-0">Edit Data Anak</h2>
    <div class="text-muted small">Perbarui data dengan teliti dan akurat</div>
  </div>

  <form action="{{ route('anak.update', $anak->id) }}" method="POST" novalidate>
    @csrf
    @method('PUT')

    <div class="card card-clean shadow-sm">
      <div class="card-header bg-white">
        <div class="form-section-title">Identitas Anak</div>
        <div class="form-section-sub">Data dasar anak sesuai dokumen resmi</div>
      </div>

      <div class="card-body">
        <div class="row g-3">

          {{-- NIK --}}
          <div class="col-md-6">
            <label class="form-label req">NIK</label>
            <input type="text" name="nik" maxlength="16" inputmode="numeric"
              oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,16)"
              class="form-control @error('nik') is-invalid @enderror"
              value="{{ old('nik', $anak->nik) }}" required>
            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="help">Hanya angka, maksimal 16 digit.</div>
          </div>

          {{-- Nama lengkap --}}
          <div class="col-md-6">
            <label class="form-label req">Nama Lengkap</label>
            <input type="text" name="nama_lengkap"
              class="form-control @error('nama_lengkap') is-invalid @enderror"
              value="{{ old('nama_lengkap', $anak->nama_lengkap) }}" required>
            @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- Tanggal lahir --}}
          <div class="col-md-4">
            <label class="form-label req">Tanggal Lahir</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir"
              class="form-control @error('tanggal_lahir') is-invalid @enderror"
              value="{{ old('tanggal_lahir', optional($anak->tanggal_lahir)->format('Y-m-d')) }}" required>
            @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- Umur otomatis --}}
          <div class="col-md-4">
            <label class="form-label">Umur <span class="text-muted" style="font-weight:400">(otomatis)</span></label>
            <input type="text" id="umur" name="umur"
              class="form-control @error('umur') is-invalid @enderror"
              value="{{ old('umur', $anak->umur) }}"
              placeholder="Contoh: 2 tahun 3 bulan">
            @error('umur') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="help">Format otomatis: “X tahun Y bulan”.</div>
          </div>

          {{-- Jenis kelamin --}}
          <div class="col-md-4">
            <label class="form-label req">Jenis Kelamin</label>
            <select name="jenis_kelamin"
              class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
              <option value="L" {{ old('jenis_kelamin', $anak->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
              <option value="P" {{ old('jenis_kelamin', $anak->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- Tempat lahir --}}
          @isset($anak->tempat_lahir)
          <div class="col-md-6">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" name="tempat_lahir"
              class="form-control @error('tempat_lahir') is-invalid @enderror"
              value="{{ old('tempat_lahir', $anak->tempat_lahir) }}">
            @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          @endisset

        </div>

        <hr class="my-4">

        {{-- ORANG TUA --}}
        <div class="form-section-title">Data Orang Tua</div>
        <div class="form-section-sub">Lengkapi sesuai kartu keluarga</div>

        <div class="row g-3">

            {{-- NIK IBU / WARGA --}}
  <div class="col-md-6">
    <label class="form-label req">NIK Ibu / Warga</label>

    @if(auth()->user()->role === 'warga')
        {{-- WARGA: READ ONLY --}}
        <input type="text"
               class="form-control"
               value="{{ $anak->nik_ibu }}"
               readonly>
        <input type="hidden" name="nik_ibu" value="{{ $anak->nik_ibu }}">
        <div class="help">NIK ini terhubung dengan akun Anda.</div>
    @else
        {{-- ADMIN / KADER: EDITABLE --}}
        <input type="text"
               name="nik_ibu"
               maxlength="16"
               inputmode="numeric"
               oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,16)"
               class="form-control @error('nik_ibu') is-invalid @enderror"
               value="{{ old('nik_ibu', $anak->nik_ibu) }}"
               required>
        @error('nik_ibu') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="help">Masukkan NIK orang tua/warga yang bertanggung jawab.</div>
    @endif
  </div>
          <div class="col-md-6">
            <label class="form-label req">Nama Ibu</label>
            <input type="text" name="nama_ibu"
              class="form-control @error('nama_ibu') is-invalid @enderror"
              value="{{ old('nama_ibu', $anak->nama_ibu) }}" required>
            @error('nama_ibu') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label req">Nama Ayah</label>
            <input type="text" name="nama_ayah"
              class="form-control @error('nama_ayah') is-invalid @enderror"
              value="{{ old('nama_ayah', $anak->nama_ayah) }}" required>
            @error('nama_ayah') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>
      </div>

      <div class="card-footer bg-white form-footer">
        <a href="{{ route('anak.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>

    </div>
  </form>
</div>
@endsection


@push('scripts')
<script>
/* ============================
   HITUNG UMUR: Tahun + Bulan
   ============================ */
function calcAgeFull(dateString){
  if (!dateString) return '';

  const dob = new Date(dateString);
  if (isNaN(dob)) return '';

  const now = new Date();

  let years = now.getFullYear() - dob.getFullYear();
  let months = now.getMonth() - dob.getMonth();
  let days = now.getDate() - dob.getDate();

  if (days < 0) months--;
  if (months < 0) { years--; months += 12; }

  let result = '';
  if (years > 0) result += years + ' tahun ';
  if (months > 0) result += months + ' bulan';

  return result.trim() === '' ? '0 bulan' : result.trim();
}

document.addEventListener('DOMContentLoaded', function(){
  const tgl = document.getElementById('tanggal_lahir');
  const umur = document.getElementById('umur');

  if(tgl && umur){
    // Hitung ulang ketika tanggal lahir diganti
    tgl.addEventListener('change', () => {
      umur.value = calcAgeFull(tgl.value);
    });

    // Saat halaman edit dibuka, format ulang jika perlu
    if(tgl.value){
      umur.value = calcAgeFull(tgl.value);
    }
  }
});
</script>
@endpush
