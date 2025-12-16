@extends('layouts.app')

@push('styles')
<style>
    .event-card {
        border-radius: 18px;
        overflow: hidden;
        transition: .25s ease;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.10);
    }

    .event-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    }

    .event-thumb {
        height: 160px;
        width: 100%;
        object-fit: cover;
        border-bottom: 1px solid rgba(0,0,0,0.08);
    }

    .event-body {
        padding: 16px;
    }

    .event-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #0f172a;
    }

    .event-meta {
        font-size: .9rem;
        color: #394457;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 50px;
        font-size: .75rem;
        font-weight: 600;
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="fw-bold mb-0">Daftar Event Posyandu</h2>
        <div class="muted">Kelola kegiatan dan jadwal Posyandu Anak & Balita</div>
    </div>

    <a href="{{ route('event.create') }}" class="btn btn-success rounded-pill px-4">
        <i class="bi bi-plus-circle me-1"></i> Tambah Event
    </a>
</div>

{{-- FILTER --}}
<div class="cardish p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Cari Event</label>
            <input type="text" name="q" class="form-control rounded-pill"
                   placeholder="Nama, lokasi, kategori..." value="{{ request('q') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Status</label>
            <select name="status" class="form-select rounded-pill">
                <option value="">Semua</option>
                <option value="planned" {{ request('status')=='planned'?'selected':'' }}>Direncanakan</option>
                <option value="ongoing" {{ request('status')=='ongoing'?'selected':'' }}>Berlangsung</option>
                <option value="done" {{ request('status')=='done'?'selected':'' }}>Selesai</option>
                <option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Dari</label>
            <input type="date" name="from" class="form-control rounded-pill" value="{{ request('from') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Sampai</label>
            <input type="date" name="to" class="form-control rounded-pill" value="{{ request('to') }}">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary rounded-pill flex-fill">Filter</button>
            <a href="{{ route('event.index') }}" class="btn btn-outline-secondary rounded-pill flex-fill">Reset</a>
        </div>
    </form>
</div>

{{-- EVENT LIST GRID --}}
@if($events->isEmpty())

    <div class="text-center py-5 muted">Belum ada event yang terdaftar.</div>

@else

    <div class="row g-4">
        @foreach ($events as $i => $event)

        @php
            // Warna pastel biar card hidup (soft and clean)
            $bgColors = [
                '#D9FBE8', // mint green
                '#DDF1FF', // soft baby blue
                '#FFE8F5', // soft pink
                '#FFF2D9', // soft orange
                '#EFE5FF', // lavender soft purple
            ];

            $bgColor = $bgColors[$i % count($bgColors)];
        @endphp

        <div class="col-12 col-md-6 col-xl-4">

            <div class="event-card" style="background: {{ $bgColor }}">

                {{-- FOTO --}}
                <img src="{{ $event->foto_url }}" class="event-thumb">

                {{-- BODY --}}
                <div class="event-body">

                    <span class="badge-status
                        @switch($event->status)
                            @case('planned') bg-secondary @break
                            @case('ongoing') bg-info @break
                            @case('done') bg-success @break
                            @case('cancelled') bg-danger @break
                        @endswitch
                    ">
                        {{ ucfirst($event->status) }}
                    </span>

                    <div class="event-title mt-2">{{ $event->nama_kegiatan }}</div>

                    <div class="event-meta mt-2">
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ $event->tanggal->translatedFormat('d F Y') }}
                    </div>

                    <div class="event-meta">
                        <i class="bi bi-geo-alt me-1"></i>
                        {{ $event->lokasi ?? 'Lokasi belum diisi' }}
                    </div>

                    <div class="event-meta">
                        <i class="bi bi-person-circle me-1"></i>
                        Dibuat oleh: <strong>{{ $event->creator->name ?? '-' }}</strong>
                    </div>

                    <div class="event-actions d-flex gap-2 mt-3">
                        <a href="{{ route('event.show', $event) }}"
                           class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="bi bi-eye"></i> Detail
                        </a>

                        <a href="{{ route('event.edit', $event) }}"
                           class="btn btn-sm btn-outline-success rounded-pill px-3">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <form action="{{ route('event.destroy', $event) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
        @endforeach
    </div>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="small text-muted">
            Menampilkan {{ $events->firstItem() }}–{{ $events->lastItem() }} dari {{ $events->total() }} data
        </div>
        <div>{{ $events->links() }}</div>
    </div>

@endif

@endsection
