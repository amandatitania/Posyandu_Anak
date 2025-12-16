@extends('layouts.warga')

@push('styles')
<style>
    .announcement-card{
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        transition: box-shadow .2s ease, transform .15s ease, border-color .2s ease;
    }
    .announcement-card:hover{
        box-shadow: 0 10px 24px rgba(15,23,42,0.08);
        border-color: #bbf7d0;
        transform: translateY(-2px);
    }

    .announcement-date{
        font-size: .78rem;
        padding: 3px 10px;
        border-radius: 999px;
        background: #ecfdf5;
        color: #047857;
        display: inline-flex;
        align-items: center;
        gap: .35rem;
    }

    .announcement-title{
        font-size: 1.05rem;
        font-weight: 700;
        color: #111827;
    }

    .announcement-preview{
        font-size: .86rem;
        color: #4b5563;
    }

    .announcement-badge{
        font-size: .75rem;
        border-radius: 999px;
    }

    .announcement-toggle{
        font-size: .8rem;
        font-weight: 500;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <div>
            <h4 class="fw-bold mb-0">
                <i class="bi bi-megaphone text-success me-1"></i> Pengumuman Posyandu
            </h4>
            <div class="text-muted small">
                Informasi resmi dari pengurus Posyandu Anak &amp; Balita Mugi Lestari.
            </div>
        </div>
    </div>

    @if($pengumuman->isEmpty())
        <div class="alert alert-light border mb-0">
            Belum ada pengumuman yang dipublikasikan.
        </div>
    @else
        <div class="row g-3">
            @foreach($pengumuman as $item)
                @php
                    // Pakai kolom tanggal_publikasi, fallback ke created_at
                    if (!empty($item->tanggal_publikasi)) {
                        if ($item->tanggal_publikasi instanceof \Carbon\Carbon) {
                            $tanggalText = $item->tanggal_publikasi->translatedFormat('d F Y');
                        } else {
                            $tanggalText = \Illuminate\Support\Carbon::parse($item->tanggal_publikasi)
                                ->translatedFormat('d F Y');
                        }
                    } else {
                        $tanggalText = $item->created_at->translatedFormat('d F Y');
                    }

                    // Preview singkat
                    $isiSingkat = \Illuminate\Support\Str::limit(
                        strip_tags($item->isi ?? ''),
                        180
                    );

                    $collapseId = 'pengumuman-'. $item->id;

                    // Tandai pengumuman baru (misal 7 hari terakhir)
                    $isBaru = $item->created_at->gt(now()->subDays(7));
                @endphp

                <div class="col-12">
                    <div class="announcement-card card border-0 shadow-sm">
                        <div class="card-body">

                            {{-- Header judul + tanggal + kategori --}}
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="announcement-date mb-2">
                                        <i class="bi bi-calendar-event"></i> {{ $tanggalText }}
                                    </span>

                                    <h5 class="announcement-title mb-1 mt-2">
                                        {{ $item->judul ?? 'Pengumuman' }}
                                    </h5>
                                </div>

                                <div class="text-end">
                                    @if(!empty($item->kategori))
                                        <div>
                                            <span class="badge announcement-badge bg-success-subtle text-success border">
                                                {{ $item->kategori }}
                                            </span>
                                        </div>
                                    @endif

                                    @if($isBaru)
                                        <div class="mt-1">
                                            <span class="badge announcement-badge bg-primary-subtle text-primary border">
                                                Baru
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Preview singkat --}}
                            @if(!empty($isiSingkat))
                                <p class="announcement-preview mb-2">
                                    {{ $isiSingkat }}
                                </p>
                            @endif

                            {{-- Tombol untuk buka detail & konten lengkap --}}
                            @if(!empty($item->isi))
                                <a class="announcement-toggle text-success d-inline-flex align-items-center"
                                   data-bs-toggle="collapse"
                                   href="#{{ $collapseId }}"
                                   role="button"
                                   aria-expanded="false"
                                   aria-controls="{{ $collapseId }}">
                                    Baca selengkapnya
                                    <i class="bi bi-chevron-down ms-1 small"></i>
                                </a>

                                <div class="collapse mt-2" id="{{ $collapseId }}">
                                    <hr class="my-2">
                                    <div class="small text-body">
                                        {!! nl2br(e($item->isi)) !!}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $pengumuman->links() }}
        </div>
    @endif

</div>
@endsection
