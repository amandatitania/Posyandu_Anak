@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h2 class="mb-0" style="font-weight:700">Detail Event</h2>
    <div class="muted">Informasi lengkap kegiatan Posyandu</div>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('event.index') }}" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <a href="{{ route('event.edit', $event->id) }}" class="btn btn-primary">
      <i class="bi bi-pencil-square"></i> Edit
    </a>
    <form action="{{ route('event.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Hapus event ini?')" class="d-inline">
      @csrf @method('DELETE')
      <button class="btn btn-danger">
        <i class="bi bi-trash3"></i> Hapus
      </button>
    </form>
  </div>
</div>

<div class="cardish p-4">
  {{-- Header + Foto --}}
  <div class="row g-4">
    <div class="col-12 col-lg-4">
      <div class="ratio ratio-4x3 rounded" style="overflow:hidden; background:#f8fafc; border:1px solid var(--card-border);">
        @if ($event->foto)
          <img src="{{ $event->foto_url }}" alt="Foto Event" style="object-fit:cover;">
        @else
          <div class="d-flex align-items-center justify-content-center h-100 muted">
            <i class="bi bi-image me-2"></i> Tidak ada foto
          </div>
        @endif
      </div>
      <div class="mt-3">
        {{-- Badges --}}
        @php
          $statusMap = [
            'planned' => ['label' => 'Direncanakan', 'class' => 'bg-secondary'],
            'ongoing' => ['label' => 'Berlangsung',  'class' => 'bg-info'],
            'done'    => ['label' => 'Selesai',      'class' => 'bg-success'],
            'cancelled'=>['label' => 'Dibatalkan',   'class' => 'bg-danger'],
          ];
          $st = $statusMap[$event->status] ?? $statusMap['planned'];
        @endphp

        <span class="badge {{ $st['class'] }} me-1">{{ $st['label'] }}</span>

        @if($event->butuh_pendaftaran)
          <span class="badge bg-primary"><i class="bi bi-clipboard-check me-1"></i>Butuh pendaftaran</span>
        @else
          <span class="badge bg-dark"><i class="bi bi-box-arrow-in-right me-1"></i>Tanpa pendaftaran</span>
        @endif
      </div>
    </div>

    <div class="col-12 col-lg-8">
      <h3 class="mb-1">{{ $event->nama_kegiatan }}</h3>
      <div class="muted mb-3">
        @if($event->kategori)
          <i class="bi bi-tag"></i> {{ $event->kategori }}
        @endif
      </div>

      @if($event->deskripsi)
        <p class="mb-4">{{ $event->deskripsi }}</p>
      @else
        <p class="mb-4 muted">Tidak ada deskripsi.</p>
      @endif

      <div class="row g-3">
        <div class="col-md-6">
          <div class="d-flex gap-3">
            <div class="text-success"><i class="bi bi-calendar3 fs-4"></i></div>
            <div>
              <div class="fw-semibold">Tanggal</div>
              <div>
                {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('l, d F Y') }}
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="d-flex gap-3">
            <div class="text-success"><i class="bi bi-clock fs-4"></i></div>
            <div>
              <div class="fw-semibold">Waktu</div>
              <div>
                @php
                  $mulai = $event->waktu_mulai ? \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') : null;
                  $selesai = $event->waktu_selesai ? \Carbon\Carbon::parse($event->waktu_selesai)->format('H:i') : null;
                @endphp
                @if($mulai && $selesai)
                  {{ $mulai }} – {{ $selesai }} WIB
                @elseif($mulai)
                  Mulai {{ $mulai }} WIB
                @else
                  —
                @endif
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="d-flex gap-3">
            <div class="text-success"><i class="bi bi-geo-alt fs-4"></i></div>
            <div>
              <div class="fw-semibold">Lokasi</div>
              <div>{{ $event->lokasi ?? '—' }}</div>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="d-flex gap-3">
            <div class="text-success"><i class="bi bi-people fs-4"></i></div>
            <div>
              <div class="fw-semibold">Sasaran & Kapasitas</div>
              <div>
                {{ $event->sasaran ?? '—' }}
                @if(!is_null($event->kapasitas))
                  · Kapasitas {{ number_format($event->kapasitas) }} orang
                @endif
              </div>
            </div>
          </div>
        </div>

        @if($event->reminder_at)
        <div class="col-md-6">
          <div class="d-flex gap-3">
            <div class="text-success"><i class="bi bi-bell fs-4"></i></div>
            <div>
              <div class="fw-semibold">Pengingat</div>
              <div>{{ \Carbon\Carbon::parse($event->reminder_at)->translatedFormat('d F Y H:i') }} WIB</div>
            </div>
          </div>
        </div>
        @endif
      </div>

      <div class="divider"></div>

      <div class="row g-3">
        <div class="col-md-6">
          <div class="muted small">Dibuat</div>
          <div>{{ $event->created_at?->translatedFormat('d F Y H:i') ?? '—' }} WIB</div>
        </div>
        <div class="col-md-6">
          <div class="muted small">Diperbarui</div>
          <div>{{ $event->updated_at?->diffForHumans() ?? '—' }}</div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
