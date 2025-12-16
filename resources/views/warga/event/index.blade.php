{{-- resources/views/warga/event/index.blade.php --}}
@extends('layouts.warga')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <div>
            <h4 class="fw-bold mb-0">
                <i class="bi bi-calendar-event text-success me-1"></i> Jadwal & Kegiatan Posyandu
            </h4>
            <div class="text-muted small">
                Informasi kegiatan Posyandu Anak & Balita Mugi Lestari – Desa Candirenggo.
            </div>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- Kegiatan Mendatang --}}
    {{-- ===================================================== --}}
    <div class="mb-3">
        <h6 class="fw-semibold mb-2">
            <i class="bi bi-calendar-check text-success me-1"></i> Kegiatan Mendatang
        </h6>

        @if($upcomingEvents->isEmpty())
            <div class="alert alert-light border small mb-0">
                Belum ada kegiatan Posyandu yang terjadwal dalam waktu dekat.
            </div>
        @else
            <div class="row g-3">
                @foreach($upcomingEvents as $event)
                    @php
                        // Tanggal
                        $tgl = null;
                        if (!empty($event->tanggal)) {
                            try {
                                $tgl = \Illuminate\Support\Carbon::parse($event->tanggal)
                                    ->translatedFormat('l, d F Y');
                            } catch (\Exception $e) {
                                $tgl = $event->tanggal;
                            }
                        }

                        // Judul, lokasi, deskripsi
                        $judul  = $event->nama_kegiatan ?? $event->judul ?? 'Kegiatan Posyandu';
                        $lokasi = $event->lokasi ?? null;
                        $desc   = $event->deskripsi ?? $event->keterangan ?? null;

                        // Foto kegiatan (silakan sesuaikan field & path sesuai model Event-mu)
                        if (!empty($event->foto)) {
                            $imgUrl = asset('storage/'.$event->foto);
                        } elseif (!empty($event->gambar)) {
                            $imgUrl = asset('storage/'.$event->gambar);
                        } elseif (!empty($event->image_url)) {
                            $imgUrl = $event->image_url;
                        } else {
                            // fallback: gunakan gambar default di public/images/event-default.jpg
                            $imgUrl = asset('images/event-default.jpg');
                        }

                        $hasLongDesc = $desc && \Illuminate\Support\Str::length($desc) > 120;
                        $modalId = 'eventDetail-upcoming-'.$event->id;
                    @endphp

                    {{-- ==> di sini: col-12 col-md-4 (3 kolom mulai layar md) --}}
                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm h-100">

                            {{-- Foto kegiatan --}}
                            <img src="{{ $imgUrl }}"
                                 alt="Foto kegiatan {{ $judul }}"
                                 style="width:100%;height:180px;object-fit:cover;border-top-left-radius:.5rem;border-top-right-radius:.5rem;">

                            <div class="card-body d-flex flex-column">

                                {{-- Judul + tanggal + lokasi --}}
                                <div class="mb-2">
                                    <div class="fw-semibold">{{ $judul }}</div>

                                    @if($tgl)
                                        <div class="small text-muted">
                                            <i class="bi bi-clock me-1"></i>{{ $tgl }}
                                        </div>
                                    @endif

                                    @if($lokasi)
                                        <div class="small text-muted">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $lokasi }}
                                        </div>
                                    @endif
                                </div>

                                {{-- Deskripsi ringkas + Lihat selengkapnya --}}
                                @if($desc)
                                    <div class="small text-muted mb-2">
                                        {{ \Illuminate\Support\Str::limit($desc, 120) }}
                                        @if($hasLongDesc)
                                            <button type="button"
                                                    class="btn btn-link p-0 ms-1 align-baseline small"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#{{ $modalId }}">
                                                Lihat selengkapnya
                                            </button>
                                        @endif
                                    </div>
                                @endif

                                {{-- Badge status --}}
                                <div class="mt-auto">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle small">
                                        Akan Datang
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Modal detail deskripsi --}}
                    @if($hasLongDesc)
                        <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title">{{ $judul }}</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body small">
                                        @if($tgl)
                                            <p class="text-muted mb-1">
                                                <i class="bi bi-clock me-1"></i>{{ $tgl }}
                                            </p>
                                        @endif
                                        @if($lokasi)
                                            <p class="text-muted mb-2">
                                                <i class="bi bi-geo-alt me-1"></i>{{ $lokasi }}
                                            </p>
                                        @endif
                                        {!! nl2br(e($desc)) !!}
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                @endforeach
            </div>
        @endif
    </div>

    <hr>

    {{-- ===================================================== --}}
    {{-- Kegiatan yang Sudah Berjalan --}}
    {{-- ===================================================== --}}
    <div class="mt-3">
        <h6 class="fw-semibold mb-2">
            <i class="bi bi-clock-history text-muted me-1"></i> Kegiatan yang Sudah Berjalan
        </h6>

        @if($pastEvents->isEmpty())
            <div class="alert alert-light border small mb-0">
                Belum ada riwayat kegiatan Posyandu yang tercatat.
            </div>
        @else
            <div class="row g-3">
                @foreach($pastEvents as $event)
                    @php
                        $tgl = null;
                        if (!empty($event->tanggal)) {
                            try {
                                $tgl = \Illuminate\Support\Carbon::parse($event->tanggal)
                                    ->translatedFormat('l, d F Y');
                            } catch (\Exception $e) {
                                $tgl = $event->tanggal;
                            }
                        }

                        $judul  = $event->nama_kegiatan ?? $event->judul ?? 'Kegiatan Posyandu';
                        $lokasi = $event->lokasi ?? null;
                        $desc   = $event->deskripsi ?? $event->keterangan ?? null;

                        // Foto kegiatan (pakai rule yang sama)
                        if (!empty($event->foto)) {
                            $imgUrl = asset('storage/'.$event->foto);
                        } elseif (!empty($event->gambar)) {
                            $imgUrl = asset('storage/'.$event->gambar);
                        } elseif (!empty($event->image_url)) {
                            $imgUrl = $event->image_url;
                        } else {
                            $imgUrl = asset('images/event-default.jpg');
                        }

                        $hasLongDesc = $desc && \Illuminate\Support\Str::length($desc) > 120;
                        $modalId = 'eventDetail-past-'.$event->id;
                    @endphp

                    {{-- ==> di sini juga: col-12 col-md-4 --}}
                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm h-100">

                            {{-- Foto kegiatan --}}
                            <img src="{{ $imgUrl }}"
                                 alt="Foto kegiatan {{ $judul }}"
                                 style="width:100%;height:180px;object-fit:cover;border-top-left-radius:.5rem;border-top-right-radius:.5rem;">

                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <div class="fw-semibold">{{ $judul }}</div>

                                    @if($tgl)
                                        <div class="small text-muted">
                                            <i class="bi bi-clock me-1"></i>{{ $tgl }}
                                        </div>
                                    @endif

                                    @if($lokasi)
                                        <div class="small text-muted">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $lokasi }}
                                        </div>
                                    @endif
                                </div>

                                @if($desc)
                                    <div class="small text-muted mb-2">
                                        {{ \Illuminate\Support\Str::limit($desc, 120) }}
                                        @if($hasLongDesc)
                                            <button type="button"
                                                    class="btn btn-link p-0 ms-1 align-baseline small"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#{{ $modalId }}">
                                                Lihat selengkapnya
                                            </button>
                                        @endif
                                    </div>
                                @endif

                                <div class="mt-auto">
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle small">
                                        Selesai
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Modal detail deskripsi --}}
                    @if($hasLongDesc)
                        <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title">{{ $judul }}</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body small">
                                        @if($tgl)
                                            <p class="text-muted mb-1">
                                                <i class="bi bi-clock me-1"></i>{{ $tgl }}
                                            </p>
                                        @endif
                                        @if($lokasi)
                                            <p class="text-muted mb-2">
                                                <i class="bi bi-geo-alt me-1"></i>{{ $lokasi }}
                                            </p>
                                        @endif
                                        {!! nl2br(e($desc)) !!}
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
