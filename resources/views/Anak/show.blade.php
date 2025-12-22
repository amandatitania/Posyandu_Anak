@extends('layouts.app')

@push('styles')
<style>
  /* ===== Minimal + rapi ===== */
  .card-clean{ border:1px solid #e5e7eb; border-radius:12px; }
  .page-title{ font-weight:800; margin:0 }
  .subtle{ color:#64748b }
  .kv .label{ font-size:.85rem; color:#64748b; margin-bottom:.2rem }
  .kv .value{ font-weight:700; color:#0f172a }
  .hr-soft{ border:0; border-top:1px solid #e5e7eb; opacity:1; margin:16px 0 }
  .btn-icon-sm{ width:34px; height:34px; display:inline-grid; place-items:center; border-radius:10px; border:1px solid #e5e7eb; background:#fff }
  .btn-icon-sm:hover{ background:#f8fafc }
  @media (max-width:576px){
    .kv .item{ padding:10px 0; border-bottom:1px dashed #e5e7eb }
    .kv .item:last-child{ border-bottom:0 }
  }
</style>
@endpush

@section('content')
<div class="container py-4">

  {{-- Header --}}
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h2 class="page-title">Detail Data Anak</h2>
      <div class="subtle small">Ringkasan identitas dan orang tua</div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('anak.edit', $anak->id) }}" class="btn btn-success">
        <i class="bi bi-pencil-square"></i> Edit
      </a>
      <a href="{{ route('anak.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>
  </div>

  {{-- Card --}}
  <div class="card card-clean shadow-sm border-0">
    <div class="card-body p-4">

      {{-- Nama + NIK (rapi, satu garis) --}}
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
        <div>
          <div class="h4 m-0 fw-bold">{{ $anak->nama_lengkap ?? '—' }}</div>
          <div class="subtle small">ID: {{ $anak->id }} •
            Terdaftar: {{ $anak->created_at ? $anak->created_at->format('d M Y') : '—' }}
          </div>
        </div>
        @if($anak->nik)
          <div class="d-flex align-items-center gap-2">
            <span class="subtle small">NIK</span>
            <span class="fw-semibold">{{ $anak->nik }}</span>
            <button id="copyNikBtn" class="btn-icon-sm" title="Salin NIK" data-nik="{{ $anak->nik }}">
              <i class="bi bi-clipboard-check"></i>
            </button>
          </div>
        @endif
      </div>

      <hr class="hr-soft">

      {{-- Grid info utama (2 kolom desktop, 1 kolom mobile) --}}
      <div class="kv">
        <div class="row g-3">
          <div class="col-md-6 item">
            <div class="label">Tempat Lahir</div>
            <div class="value">{{ $anak->tempat_lahir ?? '—' }}</div>
          </div>
          <div class="col-md-6 item">
            <div class="label">Tanggal Lahir</div>
            <div class="value">{{ $anak->tanggal_lahir ? $anak->tanggal_lahir->format('d F Y') : '—' }}</div>
          </div>

          <div class="col-md-6 item">
            <div class="label">Umur</div>
            <div class="value">{{ $anak->umur ?? '—' }}{{ $anak->umur ? ' tahun' : '' }}</div>
          </div>
          <div class="col-md-6 item">
            <div class="label">Jenis Kelamin</div>
            <div class="value">{{ $anak->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
          </div>

          <div class="col-md-6 item">
            <div class="label">Anak Ke</div>
            <div class="value">{{ $anak->anak_ke ?? '—' }}</div>
          </div>
          <div class="col-md-6 item">
            <div class="label">NIK</div>
            <div class="value">{{ $anak->nik ?? '—' }}</div>
          </div>
        </div>
      </div>

      <hr class="hr-soft">

      {{-- Orang Tua (rapi dua kolom) --}}
      <div class="row g-3">
        <div class="col-md-6">
          <div class="label">Nama Ibu</div>
          <div class="value">{{ $anak->nama_ibu ?? '—' }}</div>
        </div>
        <div class="col-md-6">
          <div class="label">Nama Ayah</div>
          <div class="value">{{ $anak->nama_ayah ?? '—' }}</div>
        </div>
      </div>

      {{-- NIK IBU / WARGA --}}
  @if(auth()->user()->role !== 'warga' || auth()->user()->nik_warga === $anak->nik_ibu)
  <div class="col-md-4">
    <div class="label">NIK Ibu / Warga</div>
    <div class="value d-flex align-items-center gap-2">
      <span>{{ $anak->nik_ibu ?? '—' }}</span>

      @if($anak->nik_ibu)
        <button
          class="btn-icon-sm"
          title="Salin NIK Ibu"
          onclick="navigator.clipboard.writeText('{{ $anak->nik_ibu }}')">
          <i class="bi bi-clipboard"></i>
        </button>
      @endif
    </div>
  </div>
  @endif
</div>

      <hr class="hr-soft">

      {{-- Metadata --}}
      <div class="row g-3">
        <div class="col-md-6">
          <div class="label">Tanggal Input</div>
          <div class="value">{{ $anak->created_at ? $anak->created_at->format('d F Y, H:i') : '—' }}</div>
        </div>
        <div class="col-md-6">
          <div class="label">Terakhir Diperbarui</div>
          <div class="value">{{ $anak->updated_at ? $anak->updated_at->diffForHumans() : '—' }}</div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Salin NIK (tanpa efek berlebihan)
  document.addEventListener('DOMContentLoaded', function(){
    const btn = document.getElementById('copyNikBtn');
    if(!btn) return;
    btn.addEventListener('click', function(){
      const nik = this.getAttribute('data-nik') || '';
      if(!nik) return;
      navigator.clipboard.writeText(nik).then(()=>{
        const old = this.innerHTML;
        this.innerHTML = '<i class="bi bi-clipboard-check-fill"></i>';
        setTimeout(()=>{ this.innerHTML = old; }, 1200);
      });
    });
  });
</script>
@endpush
