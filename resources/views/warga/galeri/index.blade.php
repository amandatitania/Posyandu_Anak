{{-- resources/views/warga/galeri/index.blade.php --}}
@extends('layouts.warga')

@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <div>
            <h4 class="fw-bold mb-0">
                <i class="bi bi-images text-success me-1"></i> Galeri Foto Posyandu
            </h4>
            <div class="text-muted small">
                Dokumentasi kegiatan Posyandu Anak & Balita Mugi Lestari – Desa Candirenggo.
            </div>
        </div>
    </div>

    @if($galeri->isEmpty())
        <div class="alert alert-light border small mb-0">
            Belum ada foto di galeri yang bisa ditampilkan.
        </div>
    @else
        {{-- Grid kartu foto (hanya tampilan, tanpa tombol CRUD) --}}
        <div class="row g-3">
            @foreach($galeri as $item)
                @php
                    // Pastikan pakai kolom path_foto
                    $img = $item->path_foto
                        ? asset('storage/' . $item->path_foto)
                        : 'https://via.placeholder.com/400x300?text=No+Image';

                    // Amankan format tanggal (bisa Carbon / string)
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
                    <div class="card h-100 shadow-sm border-0">

                        {{-- Thumbnail --}}
                        <div class="ratio ratio-4x3">
                            <img
                                src="{{ $img }}"
                                class="card-img-top"
                                alt="{{ $item->judul ?? 'Foto Galeri Posyandu' }}"
                                onerror="this.src='https://via.placeholder.com/400x300?text=No+Image';"
                                style="object-fit:cover;"
                            >
                        </div>

                        <div class="card-body p-2 d-flex flex-column">

                            {{-- Judul + tanggal --}}
                            <div class="mb-1">
                                @if($item->judul)
                                    <div class="fw-semibold small mb-0">
                                        {{ $item->judul }}
                                    </div>
                                @endif

                                @if($tanggalText)
                                    <div class="text-muted small">
                                        {{ $tanggalText }}
                                    </div>
                                @endif
                            </div>

                            {{-- Deskripsi singkat --}}
                            @if($item->deskripsi)
                                <p class="small text-muted mb-0">
                                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 70) }}
                                </p>
                            @endif

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $galeri->links() }}
        </div>
    @endif

</div>
@endsection
