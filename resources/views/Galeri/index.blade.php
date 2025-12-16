{{-- resources/views/galeri/index.blade.php --}}
@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    :root{
        --page-bg:#f5f7fb;
        --card-bg:#ffffff;
        --card-border:#e5e7eb;
        --muted:#6b7280;
        --title:#0f172a;

        --emerald:#10b981;
        --emerald-soft:#ecfdf5;

        --radius:18px;
        --shadow:0 10px 30px rgba(15,23,42,.08);
    }

    body{ background:var(--page-bg); }

    .gallery-header-title{
        font-size:1.35rem;
        font-weight:700;
        color:var(--title);
    }
    .gallery-header-subtitle{
        font-size:.85rem;
        color:var(--muted);
    }

    .gallery-card{
        background:var(--card-bg);
        border-radius:var(--radius);
        border:1px solid var(--card-border);
        box-shadow:var(--shadow);
        overflow:hidden;
        transition:transform .25s ease, box-shadow .25s ease;
    }
    .gallery-card:hover{
        transform:translateY(-4px);
        box-shadow:0 18px 45px rgba(15,23,42,.12);
    }

    .gallery-image-wrapper{
        position:relative;
        overflow:hidden;
        border-bottom:1px solid rgba(148,163,184,.35);
    }
    .gallery-image-wrapper img{
        width:100%;
        height:100%;
        object-fit:cover;
        transition:transform .45s ease;
    }
    .gallery-card:hover .gallery-image-wrapper img{
        transform:scale(1.05);
    }

    .gallery-status-badge{
        position:absolute;
        top:8px;
        left:8px;
        padding:4px 10px;
        border-radius:999px;
        font-size:.7rem;
        display:inline-flex;
        align-items:center;
        gap:4px;
    }

    .gallery-date-badge{
        position:absolute;
        bottom:8px;
        left:8px;
        padding:3px 10px;
        border-radius:999px;
        font-size:.7rem;
        background:rgba(15,23,42,.75);
        color:#f9fafb;
        display:inline-flex;
        align-items:center;
        gap:4px;
    }

    .gallery-body{
        padding:12px 14px 10px;
    }
    .gallery-title{
        font-size:.9rem;
        font-weight:600;
        color:var(--title);
        margin-bottom:2px;
    }
    .gallery-desc{
        font-size:.8rem;
        color:var(--muted);
        min-height:32px;
    }

    .gallery-action{
        border-top:1px solid #e5e7eb;
        padding:10px 14px 12px;
        display:flex;
        justify-content:space-between;
        gap:8px;
    }

    .btn-soft{
        border-radius:999px;
        font-size:.8rem;
        padding:4px 10px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">

    {{-- HEADER + TOMBOL TAMBAH --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <div class="gallery-header-title">
                <i class="bi bi-images text-success me-1"></i> Galeri Foto
            </div>
            <div class="gallery-header-subtitle">
                Kelola dokumentasi kegiatan Posyandu Anak &amp; Balita Mugi Lestari.
            </div>
        </div>

        <a href="{{ route('galeri-foto.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Foto
        </a>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- JIKA BELUM ADA DATA --}}
    @if($galeri->isEmpty())
        <div class="alert alert-info small mb-0">
            Belum ada foto di galeri. Silakan klik <strong>Tambah Foto</strong> untuk menambahkan.
        </div>
    @else

        {{-- GRID GALERI --}}
        <div class="row g-3">
            @foreach($galeri as $item)
                @php
                    $imgUrl = $item->path_foto
                        ? asset('storage/'.$item->path_foto)
                        : 'https://via.placeholder.com/600x400?text=No+Image';

                    $tanggalText = null;
                    if (!empty($item->tanggal)) {
                        if ($item->tanggal instanceof \Carbon\Carbon) {
                            $tanggalText = $item->tanggal->translatedFormat('d M Y');
                        } else {
                            $tanggalText = \Illuminate\Support\Carbon::parse($item->tanggal)->translatedFormat('d M Y');
                        }
                    }
                @endphp

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="gallery-card h-100">

                        {{-- FOTO --}}
                        <div class="gallery-image-wrapper ratio ratio-4x3">
                            {{-- Badge status tayang/draft --}}
                            <span class="gallery-status-badge
                                {{ $item->is_published ? 'bg-success bg-opacity-90 text-white' : 'bg-secondary bg-opacity-75 text-white' }}">
                                <i class="bi {{ $item->is_published ? 'bi-eye-fill' : 'bi-eye-slash' }} me-1"></i>
                                {{ $item->is_published ? 'Tayang' : 'Draft' }}
                            </span>

                            {{-- Badge tanggal --}}
                            @if($tanggalText)
                                <span class="gallery-date-badge">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    {{ $tanggalText }}
                                </span>
                            @endif

                            <img
                                src="{{ $imgUrl }}"
                                alt="{{ $item->judul }}"
                                onerror="this.src='https://via.placeholder.com/600x400?text=No+Image';">
                        </div>

                        {{-- TEKS --}}
                        <div class="gallery-body">
                            <div class="gallery-title">
                                {{ $item->judul ?: 'Tanpa Judul' }}
                            </div>
                            @if($item->deskripsi)
                                <div class="gallery-desc">
                                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 70) }}
                                </div>
                            @endif
                        </div>

                        {{-- AKSI --}}
                        <div class="gallery-action">
                            <a href="{{ route('galeri-foto.edit', $item) }}"
                               class="btn btn-outline-primary btn-soft">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </a>

                            <form action="{{ route('galeri-foto.destroy', $item) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-soft">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        <div class="mt-3">
            {{ $galeri->links() }}
        </div>
    @endif

</div>
@endsection
