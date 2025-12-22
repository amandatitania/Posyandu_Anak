@extends('layouts.warga')

@push('styles')
<style>
    /* ==========================
       CARD DASAR
    ========================== */
    .announcement-card{
        border-radius: 18px;
        border-left: 8px solid transparent;
        transition: box-shadow .25s ease, transform .18s ease;
    }

    .announcement-card:hover{
        box-shadow: 0 16px 34px rgba(15,23,42,.18);
        transform: translateY(-4px);
    }

    /* ==========================
       WARNA BOLD PER CARD
    ========================== */
    .card-green{
        background: linear-gradient(135deg,#bbf7d0,#ecfdf5);
        border-left-color: #059669;
    }

    .card-blue{
        background: linear-gradient(135deg,#bfdbfe,#eff6ff);
        border-left-color: #2563eb;
    }

    .card-yellow{
        background: linear-gradient(135deg,#fde68a,#fffbeb);
        border-left-color: #d97706;
    }

    .card-purple{
        background: linear-gradient(135deg,#ddd6fe,#f5f3ff);
        border-left-color: #7c3aed;
    }

    /* ==========================
       KONTEN
    ========================== */
    .announcement-date{
        font-size: .8rem;
        padding: 5px 14px;
        border-radius: 999px;
        background: rgba(255,255,255,.65);
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
    }

    .announcement-title{
        font-size: 1.08rem;
        font-weight: 800;
        color: #0f172a;
    }

    .announcement-preview{
        font-size: .9rem;
        color: #334155;
    }

    .announcement-badge{
        font-size: .75rem;
        border-radius: 999px;
        font-weight: 600;
    }

    .announcement-toggle{
        font-size: .85rem;
        font-weight: 700;
        text-decoration: none;
    }

    .announcement-toggle:hover{
        text-decoration: underline;
    }
</style>
@endpush


@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="mb-3">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-megaphone-fill text-success me-1"></i>
            Pengumuman Posyandu
        </h4>
        <div class="text-muted small">
            Informasi resmi dari pengurus Posyandu Anak &amp; Balita Mugi Lestari.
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
                    // ===== TANGGAL =====
                    if (!empty($item->tanggal_publikasi)) {
                        $tanggalText = \Illuminate\Support\Carbon::parse($item->tanggal_publikasi)
                            ->translatedFormat('d F Y');
                    } else {
                        $tanggalText = $item->created_at->translatedFormat('d F Y');
                    }

                    // ===== PREVIEW =====
                    $isiSingkat = \Illuminate\Support\Str::limit(
                        strip_tags($item->isi ?? ''),
                        180
                    );

                    $collapseId = 'pengumuman-'.$item->id;

                    // ===== BARU =====
                    $isBaru = $item->created_at->gt(now()->subDays(7));

                    // ===== ROTASI WARNA CARD =====
                    $warnaList = ['card-green','card-blue','card-yellow','card-purple'];
                    $warnaCard = $warnaList[$loop->index % count($warnaList)];
                @endphp

                <div class="col-12">
                    <div class="card announcement-card {{ $warnaCard }} shadow-sm border-0">
                        <div class="card-body">

                            {{-- Header --}}
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="announcement-date mb-2">
                                        <i class="bi bi-calendar-event"></i>
                                        {{ $tanggalText }}
                                    </span>

                                    <h5 class="announcement-title mt-2 mb-1">
                                        {{ $item->judul ?? 'Pengumuman' }}
                                    </h5>
                                </div>

                                <div class="text-end">
                                    @if(!empty($item->kategori))
                                        <span class="badge bg-light text-dark border announcement-badge">
                                            {{ $item->kategori }}
                                        </span>
                                    @endif

                                    @if($isBaru)
                                        <div class="mt-1">
                                            <span class="badge bg-primary-subtle text-primary border announcement-badge">
                                                Baru
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Preview --}}
                            @if(!empty($isiSingkat))
                                <p class="announcement-preview mb-2">
                                    {{ $isiSingkat }}
                                </p>
                            @endif

                            {{-- Detail --}}
                            @if(!empty($item->isi))
                                <a class="announcement-toggle text-success"
                                   data-bs-toggle="collapse"
                                   href="#{{ $collapseId }}"
                                   role="button">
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
        <div class="mt-4">
            {{ $pengumuman->links() }}
        </div>
    @endif

</div>
@endsection
