{{-- resources/views/pengumuman/index.blade.php --}}
@extends('layouts.app')

@push('styles')
<style>
    .card-soft {
        border-radius: 14px;
        border: 1px solid #d4d4d8;
        box-shadow: 0 4px 14px rgba(0, 0, 0, .06);
    }

    /* ===== HEADER TABEL BOLD SOFT ===== */
    .table thead th {
        background: #e2e8f0 !important;      /* soft-blue bold */
        color: #1e293b !important;            /* teks lebih tegas */
        font-weight: 800 !important;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: .6px;
        padding-top: 14px;
        padding-bottom: 14px;
        border-bottom: 2px solid #cbd5e1 !important;
    }

    /* Hover row */
    .table tbody tr:hover {
        background: #f8fafc !important;
        transition: .2s;
    }

    /* Badge soft rounded */
    .badge-soft {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    /* Button soft outline */
    .btn-soft {
        border-radius: 8px !important;
        padding: 5px 10px !important;
    }

    .title-text {
        font-weight: 700;
        font-size: 22px;
        margin-bottom: 6px;
    }

    .small-desc {
        color: #6b7280;
        margin-bottom: 14px;
    }
</style>
@endpush



@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <h4 class="title-text">📢 Pengumuman Posyandu</h4>
    <div class="small-desc">Kelola seluruh pengumuman untuk warga dan kader posyandu.</div>

    {{-- Tombol tambah --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('pengumuman.create') }}" class="btn btn-success btn-sm shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Pengumuman
        </a>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close small" data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- Jika tidak ada data --}}
    @if($pengumuman->isEmpty())
        <div class="alert alert-info small shadow-sm">
            Belum ada pengumuman. Klik <strong>Tambah Pengumuman</strong> untuk mulai membuat.
        </div>

    @else

        <div class="card card-soft border-0 shadow-sm">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead>
                            <tr>
                                <th style="width: 50px" class="text-center">No</th>
                                <th>Judul</th>
                                <th style="width: 160px;" class="text-center">Tanggal Publikasi</th>
                                <th style="width: 120px;" class="text-center">Status</th>
                                <th style="width: 150px;" class="text-end">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pengumuman as $idx => $item)
                                <tr>
                                    <td class="text-center fw-semibold">
                                        {{ $pengumuman->firstItem() + $idx }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">{{ $item->judul }}</div>
                                        <div class="text-muted small">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 70) }}
                                        </div>
                                    </td>

                                    <td class="text-center small">
                                        {{ $item->tanggal_publikasi ? $item->tanggal_publikasi->format('d M Y') : '-' }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge-soft {{ $item->is_published ? 'bg-success text-white' : 'bg-secondary text-white' }}">
                                            {{ $item->is_published ? 'Tayang' : 'Draft' }}
                                        </span>
                                    </td>

                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('pengumuman.edit', $item) }}"
                                               class="btn btn-outline-primary btn-soft">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="{{ route('pengumuman.destroy', $item) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-soft">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>

            {{-- Pagination --}}
            <div class="card-footer py-2 small bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        Menampilkan {{ $pengumuman->firstItem() }}–{{ $pengumuman->lastItem() }}
                        dari {{ $pengumuman->total() }} data
                    </div>
                    <div>
                        {{ $pengumuman->links() }}
                    </div>
                </div>
            </div>

        </div>

    @endif

</div>
@endsection
