@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h2 class="mb-0" style="font-weight:700">Edit Event</h2>
    <div class="muted">Perbarui data kegiatan Posyandu berikut</div>
  </div>
  <a href="{{ route('event.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="cardish p-4">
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

  <form action="{{ route('event.update', $event->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Nama & kategori --}}
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
        <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan', $event->nama_kegiatan) }}" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori', $event->kategori) }}" class="form-control" placeholder="Contoh: Imunisasi, Penimbangan">
      </div>
    </div>

    {{-- Deskripsi --}}
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan deskripsi kegiatan">{{ old('deskripsi', $event->deskripsi) }}</textarea>
    </div>

    {{-- Tanggal & Waktu --}}
    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
        <input type="date" name="tanggal" value="{{ old('tanggal', $event->tanggal) }}" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Waktu Mulai</label>
        <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', $event->waktu_mulai) }}" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label">Waktu Selesai</label>
        <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', $event->waktu_selesai) }}" class="form-control">
      </div>
    </div>

    {{-- Lokasi & Sasaran --}}
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Lokasi</label>
        <input type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}" class="form-control" placeholder="Contoh: Posyandu RW 03">
      </div>
      <div class="col-md-6">
        <label class="form-label">Sasaran</label>
        <input type="text" name="sasaran" value="{{ old('sasaran', $event->sasaran) }}" class="form-control" placeholder="Contoh: Balita usia 0–5 tahun">
      </div>
    </div>

    {{-- Kapasitas & Pendaftaran --}}
    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">Kapasitas Peserta</label>
        <input type="number" name="kapasitas" value="{{ old('kapasitas', $event->kapasitas) }}" class="form-control" min="1">
      </div>
      <div class="col-md-4">
        <label class="form-label">Butuh Pendaftaran?</label>
        <select name="butuh_pendaftaran" class="form-select">
          <option value="0" {{ old('butuh_pendaftaran', $event->butuh_pendaftaran) == 0 ? 'selected' : '' }}>Tidak</option>
          <option value="1" {{ old('butuh_pendaftaran', $event->butuh_pendaftaran) == 1 ? 'selected' : '' }}>Ya</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="planned" {{ old('status', $event->status) == 'planned' ? 'selected' : '' }}>Direncanakan</option>
          <option value="ongoing" {{ old('status', $event->status) == 'ongoing' ? 'selected' : '' }}>Berlangsung</option>
          <option value="done" {{ old('status', $event->status) == 'done' ? 'selected' : '' }}>Selesai</option>
          <option value="cancelled" {{ old('status', $event->status) == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
      </div>
    </div>

    {{-- Reminder --}}
    <div class="mb-3">
      <label class="form-label">Tanggal & Waktu Pengingat</label>
      <input type="datetime-local" name="reminder_at" value="{{ old('reminder_at', $event->reminder_at ? \Carbon\Carbon::parse($event->reminder_at)->format('Y-m-d\TH:i') : '') }}" class="form-control">
    </div>

    {{-- Upload foto --}}
    <div class="mb-3">
      <label class="form-label">Foto Event</label>
      @if ($event->foto)
        <div class="mb-2">
          <img src="{{ $event->foto_url }}" alt="Foto Event Lama" style="max-width:200px;border-radius:10px">
        </div>
      @endif
      <input type="file" name="foto" class="form-control" accept="image/*" id="fotoInput">
      <div class="mt-2">
        <img id="fotoPreview" src="#" alt="Preview Foto Baru" style="display:none;max-width:200px;border-radius:10px;">
      </div>
      <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
    </div>

    <div class="d-flex justify-content-end gap-2">
      <a href="{{ route('event.index') }}" class="btn btn-outline-secondary">Batal</a>
      <button type="submit" class="btn btn-success">
        <i class="bi bi-save me-1"></i> Perbarui Event
      </button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  // Preview foto baru saat upload
  document.getElementById('fotoInput').addEventListener('change', function(event) {
    const [file] = event.target.files;
    const preview = document.getElementById('fotoPreview');
    if (file) {
      preview.src = URL.createObjectURL(file);
      preview.style.display = 'block';
    } else {
      preview.src = '#';
      preview.style.display = 'none';
    }
  });
</script>
@endpush
