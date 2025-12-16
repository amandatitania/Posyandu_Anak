@extends('layouts.app')

@push('styles')
<style>
  .cardish { background:var(--card); border:1px solid var(--line); border-radius:18px; padding:20px; }
  .muted { color:var(--muted); }
  .btn-brand { background:var(--brand); color:#fff; border:none; border-radius:10px; padding:8px 16px; font-weight:600; }
  .btn-brand:hover { background:var(--brand-2); color:#fff; }
  .section-title { font-weight:700; font-size:1.1rem; }
  .help { font-size:.875rem; color:var(--muted); }
  .mode-pill input[type="radio"]{ display:none; }
  .mode-pill label{
    cursor:pointer; padding:8px 12px; border:1px solid var(--line); border-radius:999px; margin-right:6px;
    background:var(--card); user-select:none;
  }
  .mode-pill input:checked + label{ background:var(--brand); color:#fff; border-color:var(--brand-2); }
  .field-group { border:1px dashed var(--line); border-radius:14px; padding:14px; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h2 class="mb-0" style="font-weight:700">Upload / Buat Laporan</h2>
    <div class="muted">Pilih mode pembuatan laporan: <strong>Otomatis</strong> atau <strong>Manual</strong></div>
  </div>
  <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

{{-- Alert error --}}
@if ($errors->any())
  <div class="alert alert-danger">
    <div class="fw-semibold mb-1">Terjadi kesalahan:</div>
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" class="cardish">
  @csrf

  {{-- ========== PILIH MODE ========== --}}
  <div class="mb-3">
    <div class="section-title mb-2">Pilih Mode Laporan</div>
    <div class="mode-pill d-inline-flex align-items-center">
      <input type="radio" name="tipe" id="tipe_auto" value="auto" {{ old('tipe','manual') === 'auto' ? 'checked' : '' }}>
      <label for="tipe_auto"><i class="bi bi-gear-wide-connected me-1"></i> Otomatis</label>

      <input type="radio" name="tipe" id="tipe_manual" value="manual" class="ms-2" {{ old('tipe','manual') === 'manual' ? 'checked' : '' }}>
      <label for="tipe_manual"><i class="bi bi-upload me-1"></i> Manual</label>
    </div>
    <div class="help mt-1">Mode <b>Otomatis</b> akan menarik data dari sistem; Mode <b>Manual</b> untuk unggah file Anda.</div>
  </div>

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Judul Laporan <span class="text-danger">*</span></label>
      <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required placeholder="Contoh: Laporan Posyandu Bulan November 2025">
    </div>
    <div class="col-md-3">
      <label class="form-label">Kategori</label>
      <select name="kategori" class="form-select">
        @php
          $opsiKategori = ['Bulanan','Triwulan','Semester','Tahunan','Insidentil'];
        @endphp
        @foreach($opsiKategori as $opt)
          <option value="{{ $opt }}" {{ old('kategori')===$opt ? 'selected' : '' }}>{{ $opt }}</option>
        @endforeach
      </select>
      <div class="help">Opsional, memudahkan pengelompokan arsip.</div>
    </div>
    <div class="col-md-3">
      <label class="form-label">Periode (opsional)</label>
      <div class="d-flex gap-2">
        <input type="month" name="periode_mulai" class="form-control" value="{{ old('periode_mulai') }}">
        <input type="month" name="periode_selesai" class="form-control" value="{{ old('periode_selesai') }}">
      </div>
      <div class="help">Isi jika laporan mencakup rentang tertentu (mis. Jan–Mar).</div>
    </div>
  </div>

  {{-- ========== BAGIAN OTOMATIS ========== --}}
  <div id="blok_otomatis" class="mt-3" style="display: none;">
    <div class="field-group">
      <div class="fw-semibold mb-2"><i class="bi bi-magic"></i> Pengaturan Rekap Otomatis</div>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Bulan (awal)</label>
          <select name="auto_bulan_awal" class="form-select">
            @foreach(range(1,12) as $m)
              <option value="{{ $m }}" {{ old('auto_bulan_awal', now()->month) == $m ? 'selected' : '' }}>
                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Tahun</label>
          <select name="auto_tahun" class="form-select">
            @foreach(range(now()->year-2, now()->year+1) as $y)
              <option value="{{ $y }}" {{ old('auto_tahun', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Komponen Rekap</label>
          <div class="row g-2">
            <div class="col-6">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="auto_components[]" value="anak" id="c_anak"
                       {{ in_array('anak', old('auto_components', ['anak','penimbangan','imunisasi','event'])) ? 'checked' : '' }}>
                <label class="form-check-label" for="c_anak">Data Anak</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="auto_components[]" value="penimbangan" id="c_penimbangan"
                       {{ in_array('penimbangan', old('auto_components', ['anak','penimbangan','imunisasi','event'])) ? 'checked' : '' }}>
                <label class="form-check-label" for="c_penimbangan">Penimbangan</label>
              </div>
            </div>
            <div class="col-6">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="auto_components[]" value="imunisasi" id="c_imunisasi"
                       {{ in_array('imunisasi', old('auto_components', ['anak','penimbangan','imunisasi','event'])) ? 'checked' : '' }}>
                <label class="form-check-label" for="c_imunisasi">Imunisasi</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="auto_components[]" value="event" id="c_event"
                       {{ in_array('event', old('auto_components', ['anak','penimbangan','imunisasi','event'])) ? 'checked' : '' }}>
                <label class="form-check-label" for="c_event">Event</label>
              </div>
            </div>
          </div>
          <div class="help mt-1">Centang komponen yang ingin disertakan dalam rekap otomatis.</div>
        </div>
      </div>
      <div class="form-text mt-2">Rekap otomatis akan mengisi ringkasan & metrik berdasarkan data live.</div>
    </div>
  </div>

  {{-- ========== BAGIAN MANUAL ========== --}}
  <div id="blok_manual" class="mt-3" style="display: none;">
    <div class="field-group">
      <div class="fw-semibold mb-2"><i class="bi bi-file-earmark-arrow-up"></i> Unggah Laporan Manual</div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">File Laporan</label>
          <input type="file" name="file" id="fileInput" class="form-control" accept=".pdf,.doc,.docx,.xlsx,.xls">
          <div class="help">Format: PDF/DOC/DOCX/XLS/XLSX. Maks 5 MB.</div>
          <div id="fileInfo" class="small text-muted mt-1" style="display:none;"></div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Ringkasan Singkat</label>
          <textarea name="ringkasan" rows="4" class="form-control" placeholder="Tuliskan ringkasan atau catatan penting">{{ old('ringkasan') }}</textarea>
        </div>
        <div class="col-12">
          <label class="form-label">Catatan / Keterangan</label>
          <textarea name="catatan" rows="3" class="form-control" placeholder="Opsional">{{ old('catatan') }}</textarea>
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex align-items-center gap-2 mt-4">
    <button type="submit" class="btn-brand"><i class="bi bi-save me-1"></i> Simpan</button>
    <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">Batal</a>
  </div>
</form>

@push('scripts')
<script>
  (function(){
    const tipeAuto   = document.getElementById('tipe_auto');
    const tipeManual = document.getElementById('tipe_manual');
    const blokAuto   = document.getElementById('blok_otomatis');
    const blokManual = document.getElementById('blok_manual');
    const fileInput  = document.getElementById('fileInput');
    const fileInfo   = document.getElementById('fileInfo');

    function syncMode(){
      const mode = document.querySelector('input[name="tipe"]:checked')?.value || 'manual';
      if(mode === 'auto'){
        blokAuto.style.display   = '';
        blokManual.style.display = 'none';
      }else{
        blokAuto.style.display   = 'none';
        blokManual.style.display = '';
      }
    }

    tipeAuto?.addEventListener('change', syncMode);
    tipeManual?.addEventListener('change', syncMode);
    syncMode(); // init

    // Preview nama file
    fileInput?.addEventListener('change', function(){
      if(this.files && this.files.length){
        const f = this.files[0];
        fileInfo.style.display = 'block';
        fileInfo.textContent = `File dipilih: ${f.name} (${(f.size/1024/1024).toFixed(2)} MB)`;
      }else{
        fileInfo.style.display = 'none';
        fileInfo.textContent = '';
      }
    });
  })();
</script>
@endpush
@endsection
