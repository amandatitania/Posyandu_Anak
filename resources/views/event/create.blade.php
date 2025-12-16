@extends('layouts.app')

@push('styles')
<style>
  /* Wrapper card yang bersih */
  .card-clean{ border:1px solid #e5e7eb; border-radius:14px; }
  .section-title{ font-weight:700; margin-bottom:.25rem; }
  .section-sub{ color:#6b7280; font-size:.9rem; margin-bottom:1rem; }
  .req::after{ content:" *"; color:#dc2626; }
  .hr-soft{ border:0; border-top:1px solid #e5e7eb; opacity:1; margin:16px 0; }
  .help{ font-size:.8rem; color:#6b7280; }
  .preview-img{ display:none; max-width:220px; border-radius:10px; border:1px solid #e5e7eb }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h2 class="mb-0" style="font-weight:700">Tambah Event Baru</h2>
    <div class="muted">Isi form di bawah untuk menambahkan kegiatan Posyandu</div>
  </div>
  {{-- Kembali di atas DIHILANGKAN --}}
</div>

<div class="card card-clean shadow-sm">
  <div class="card-body p-4">

    {{-- Alert error --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data" novalidate>
      @csrf

      {{-- Bagian 1: Informasi Utama --}}
      <div class="section-title">Informasi Utama</div>
      <div class="section-sub">Nama kegiatan, kategori, dan deskripsi singkat</div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label req">Nama Kegiatan</label>
          <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}"
                 class="form-control @error('nama_kegiatan') is-invalid @enderror" required>
          @error('nama_kegiatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Kategori</label>
          <input type="text" name="kategori" value="{{ old('kategori') }}"
                 class="form-control @error('kategori') is-invalid @enderror" placeholder="Contoh: Imunisasi, Penimbangan">
          @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12">
          <label class="form-label">Deskripsi</label>
          <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror"
                    placeholder="Tuliskan deskripsi kegiatan">{{ old('deskripsi') }}</textarea>
          @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <hr class="hr-soft">

      {{-- Bagian 2: Waktu Pelaksanaan --}}
      <div class="section-title">Waktu Pelaksanaan</div>
      <div class="section-sub">Tanggal dan rentang waktu kegiatan</div>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label req">Tanggal Pelaksanaan</label>
          <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                 class="form-control @error('tanggal') is-invalid @enderror" required>
          @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
          <label class="form-label">Waktu Mulai</label>
          <input type="time" id="waktu_mulai" name="waktu_mulai" value="{{ old('waktu_mulai') }}"
                 class="form-control @error('waktu_mulai') is-invalid @enderror">
          @error('waktu_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
          <label class="form-label">Waktu Selesai</label>
          <input type="time" id="waktu_selesai" name="waktu_selesai" value="{{ old('waktu_selesai') }}"
                 class="form-control @error('waktu_selesai') is-invalid @enderror">
          @error('waktu_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
          <div class="help">Opsional. Akan divalidasi tidak lebih awal dari waktu mulai.</div>
        </div>
      </div>

      <hr class="hr-soft">

      {{-- Bagian 3: Lokasi & Sasaran --}}
      <div class="section-title">Lokasi & Sasaran</div>
      <div class="section-sub">Tempat kegiatan dan target peserta</div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Lokasi</label>
          <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                 class="form-control @error('lokasi') is-invalid @enderror" placeholder="Contoh: Posyandu RW 03">
          @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Sasaran</label>
          <input type="text" name="sasaran" value="{{ old('sasaran') }}"
                 class="form-control @error('sasaran') is-invalid @enderror" placeholder="Contoh: Balita usia 0–5 tahun">
          @error('sasaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <hr class="hr-soft">

      {{-- Bagian 4: Pengaturan Peserta & Status --}}
      <div class="section-title">Peserta & Status</div>
      <div class="section-sub">Kapasitas, pendaftaran, dan status kegiatan</div>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Kapasitas Peserta</label>
          <input type="number" name="kapasitas" value="{{ old('kapasitas') }}"
                 class="form-control @error('kapasitas') is-invalid @enderror" min="1" placeholder="Contoh: 50">
          @error('kapasitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
          <label class="form-label">Butuh Pendaftaran?</label>
          <select name="butuh_pendaftaran" class="form-select @error('butuh_pendaftaran') is-invalid @enderror">
            <option value="0" {{ old('butuh_pendaftaran') == '0' ? 'selected' : '' }}>Tidak</option>
            <option value="1" {{ old('butuh_pendaftaran') == '1' ? 'selected' : '' }}>Ya</option>
          </select>
          @error('butuh_pendaftaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="planned" {{ old('status','planned')=='planned'?'selected':'' }}>Direncanakan</option>
            <option value="ongoing" {{ old('status')=='ongoing'?'selected':'' }}>Berlangsung</option>
            <option value="done" {{ old('status')=='done'?'selected':'' }}>Selesai</option>
            <option value="cancelled" {{ old('status')=='cancelled'?'selected':'' }}>Dibatalkan</option>
          </select>
          @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <hr class="hr-soft">

      {{-- Bagian 5: Notifikasi & Foto --}}
      <div class="section-title">Pengingat & Foto</div>
      <div class="section-sub">Atur pengingat dan unggah gambar pendukung (opsional)</div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Tanggal & Waktu Pengingat</label>
          <input type="datetime-local" name="reminder_at" value="{{ old('reminder_at') }}"
                 class="form-control @error('reminder_at') is-invalid @enderror">
          @error('reminder_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
          <div class="help">Opsional. Misal: H-1 pukul 07:00.</div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Foto Event (Opsional)</label>
          <input type="file" name="foto" id="fotoInput" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
          @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
          <div class="mt-2">
            <img id="fotoPreview" class="preview-img" alt="Preview Foto">
          </div>
        </div>
      </div>

      <hr class="hr-soft">

      {{-- Footer aksi --}}
      <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('event.index') }}" class="btn btn-outline-secondary">Batal</a>
        <button type="submit" class="btn btn-success">
          <i class="bi bi-save me-1"></i> Simpan Event
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Preview foto saat upload
  (function(){
    const input = document.getElementById('fotoInput');
    const preview = document.getElementById('fotoPreview');
    if(input){
      input.addEventListener('change', (e)=>{
        const [file] = e.target.files || [];
        if(file){
          preview.src = URL.createObjectURL(file);
          preview.style.display = 'block';
        }else{
          preview.src = '';
          preview.style.display = 'none';
        }
      });
    }
  })();

  // Validasi sederhana: waktu selesai tidak boleh lebih awal dari mulai
  (function(){
    const start = document.getElementById('waktu_mulai');
    const end   = document.getElementById('waktu_selesai');
    function validateTime(){
      if(!start || !end) return;
      if(start.value && end.value && end.value < start.value){
        end.setCustomValidity('Waktu selesai tidak boleh lebih awal dari waktu mulai.');
      }else{
        end.setCustomValidity('');
      }
    }
    start?.addEventListener('change', validateTime);
    end?.addEventListener('change', validateTime);
  })();
</script>
@endpush
