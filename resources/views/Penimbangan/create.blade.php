@extends('layouts.app')

@push('styles')
<style>
  .cardish {
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:16px;
  }
  .help { font-size:.85rem; color:#6b7280 }
</style>
@endpush

@section('content')
<div class="container-fluid">

  {{-- Header --}}
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
    <div>
      <h2 class="fw-bold mb-0">Tambah Penimbangan</h2>
      <div class="text-muted small">Catat hasil penimbangan terbaru untuk anak &amp; balita</div>
    </div>
    <a href="{{ route('penimbangan.index') }}" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
  </div>

  {{-- Error Validation --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <div class="fw-semibold mb-1">
        <i class="bi bi-exclamation-triangle me-1"></i>Terjadi kesalahan:
      </div>
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- FORM --}}
  <form action="{{ route('penimbangan.store') }}" method="POST" class="cardish p-3 p-md-4">
    @csrf

    {{-- ===================== --}}
    {{-- DATA ANAK            --}}
    {{-- ===================== --}}
    <div class="mb-4">
      <h5 class="fw-bold mb-3">Data Anak</h5>
      <div class="row g-3">

        {{-- Nama Anak (select) --}}
        <div class="col-md-6">
          <label class="form-label fw-semibold">
            Nama Anak <span class="text-danger">*</span>
          </label>
          <select
            name="anak_id"
            id="anak_select"
            class="form-select @error('anak_id') is-invalid @enderror"
            required
          >
            <option value="">-- Pilih Anak --</option>
            @foreach($anakList as $anak)
              <option
                value="{{ $anak->id }}"
                data-jk="{{ $anak->jenis_kelamin }}"
                data-tgllahir="{{ $anak->tanggal_lahir }}"
                data-ibu="{{ $anak->nama_ibu }}"
                {{ old('anak_id') == $anak->id ? 'selected' : '' }}
              >
                {{ $anak->nama_lengkap }}
                @if(!empty($anak->nama_ibu))
                  ({{ $anak->nama_ibu }})
                @endif
              </option>
            @endforeach
          </select>
          @error('anak_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
          <div class="help mt-1">
            Data anak diambil dari menu <strong>Data Anak &amp; Balita</strong>.
          </div>
        </div>

        {{-- Jenis Kelamin (readonly) --}}
        <div class="col-md-3">
          <label class="form-label fw-semibold">Jenis Kelamin</label>
          <input
            type="text"
            id="anak_jk"
            class="form-control"
            value="—"
            readonly
          >
        </div>

        {{-- Tanggal Lahir (readonly) --}}
        <div class="col-md-3">
          <label class="form-label fw-semibold">Tanggal Lahir</label>
          <input
            type="text"
            id="anak_tanggal_lahir"
            class="form-control"
            placeholder="dd/mm/yyyy"
            readonly
          >
        </div>

        {{-- Nama Ibu (readonly) --}}
        <div class="col-md-6">
          <label class="form-label fw-semibold">Nama Ibu</label>
          <input
            type="text"
            id="anak_nama_ibu"
            class="form-control"
            value="—"
            readonly
          >
        </div>

      </div>
    </div>

    {{-- ===================== --}}
    {{-- HASIL PENIMBANGAN     --}}
    {{-- ===================== --}}
    <div class="mb-4">
      <h5 class="fw-bold mb-3">Hasil Penimbangan</h5>
      <div class="row g-3">

        {{-- Tanggal Penimbangan --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold">
            Tanggal Penimbangan <span class="text-danger">*</span>
          </label>
          <input
            type="date"
            name="tanggal"
            class="form-control @error('tanggal') is-invalid @enderror"
            value="{{ old('tanggal', now()->toDateString()) }}"
            required
          >
          @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Berat Badan --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold">Berat Badan (kg)</label>
          <input
            type="number"
            step="0.01"
            name="berat_badan"
            class="form-control @error('berat_badan') is-invalid @enderror"
            value="{{ old('berat_badan') }}"
            placeholder="Contoh: 12.5"
          >
          @error('berat_badan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Tinggi Badan --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold">Tinggi Badan (cm)</label>
          <input
            type="number"
            step="0.1"
            name="tinggi_badan"
            class="form-control @error('tinggi_badan') is-invalid @enderror"
            value="{{ old('tinggi_badan') }}"
            placeholder="Contoh: 90.3"
          >
          @error('tinggi_badan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Lingkar Kepala --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold">Lingkar Kepala (cm)</label>
          <input
            type="number"
            step="0.1"
            name="lingkar_kepala"
            class="form-control @error('lingkar_kepala') is-invalid @enderror"
            value="{{ old('lingkar_kepala') }}"
            placeholder="Contoh: 48.5"
          >
          @error('lingkar_kepala') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- LILA --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold">Lingkar Lengan Atas (LILA) (cm)</label>
          <input
            type="number"
            step="0.1"
            name="lila"
            class="form-control @error('lila') is-invalid @enderror"
            value="{{ old('lila') }}"
            placeholder="Contoh: 15.2"
          >
          @error('lila') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Suhu Tubuh --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold">Suhu Tubuh (°C)</label>
          <input
            type="number"
            step="0.1"
            name="suhu_tubuh"
            class="form-control @error('suhu_tubuh') is-invalid @enderror"
            value="{{ old('suhu_tubuh') }}"
            placeholder="Contoh: 36.7"
          >
          @error('suhu_tubuh') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

      </div>
    </div>

    {{-- ===================== --}}
    {{-- STATUS GIZI & CATATAN --}}
    {{-- ===================== --}}
    <div class="mb-3">
      <h5 class="fw-bold mb-3">Status Gizi &amp; Catatan</h5>
      <div class="row g-3">

        {{-- Status Gizi --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold">Status Gizi</label>
          <select
            name="status_gizi"
            class="form-select @error('status_gizi') is-invalid @enderror"
          >
            <option value="">-- Pilih Status --</option>
            @foreach($statusOptions as $status)
              <option value="{{ $status }}" {{ old('status_gizi') == $status ? 'selected' : '' }}>
                {{ $status }}
              </option>
            @endforeach
          </select>
          @error('status_gizi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Petugas --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold">Nama Petugas</label>
          <input
            type="text"
            name="petugas"
            class="form-control @error('petugas') is-invalid @enderror"
            value="{{ old('petugas') }}"
            placeholder="Nama petugas yang melakukan penimbangan"
          >
          @error('petugas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Catatan --}}
        <div class="col-md-4">
          <label class="form-label fw-semibold">Catatan Tambahan</label>
          <textarea
            name="catatan"
            rows="2"
            class="form-control @error('catatan') is-invalid @enderror"
            placeholder="Keterangan tambahan (opsional)"
          >{{ old('catatan') }}</textarea>
          @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">

      <a href="{{ route('penimbangan.index') }}" class="btn btn-light border">
        Batal
      </a>
      <button type="submit" class="btn btn-success">
        <i class="bi bi-save me-1"></i> Simpan Data
      </button>
    </div>

  </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAnak = document.getElementById('anak_select');
    const jkInput    = document.getElementById('anak_jk');
    const tglInput   = document.getElementById('anak_tanggal_lahir');
    const ibuInput   = document.getElementById('anak_nama_ibu');

    function formatDate(isoDate) {
        if (!isoDate) return '';
        const parts = isoDate.split('-'); // YYYY-MM-DD
        if (parts.length !== 3) return isoDate;
        return parts[2] + '/' + parts[1] + '/' + parts[0]; // dd/mm/yyyy
    }

    function updateAnakInfo() {
        const opt = selectAnak.options[selectAnak.selectedIndex];
        if (!opt || !opt.value) {
            jkInput.value  = '—';
            tglInput.value = '';
            ibuInput.value = '—';
            return;
        }

        const jk  = opt.dataset.jk || '';
        const tgl = opt.dataset.tgllahir || '';
        const ibu = opt.dataset.ibu || '';

        // Ubah L/P jadi teks lengkap
        jkInput.value = jk === 'L'
            ? 'Laki-laki'
            : jk === 'P'
                ? 'Perempuan'
                : (jk || '—');

        tglInput.value = formatDate(tgl);
        ibuInput.value = ibu || '—';
    }

    selectAnak.addEventListener('change', updateAnakInfo);

    // Kalau ada old('anak_id'), isi otomatis ketika halaman pertama kali dibuka
    updateAnakInfo();
});
</script>
@endpush
