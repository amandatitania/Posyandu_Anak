@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .table-hover tbody tr:hover { background: #f8fafc; }
    .badge-wajib {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #10b981;
        font-weight: 600;
    }
    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-grid;
        place-items: center;
    }
    .pagination .page-link {
        padding: 4px 10px;
        font-size: 13px;
        border-radius: 8px !important;
    }
    h2 { color: #0f172a; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h2 class="fw-bold mb-0">Master Data Penimbangan</h2>
            <div class="text-muted small">
                Daftar indikator / parameter pengukuran yang digunakan pada penimbangan anak & balita.
            </div>
        </div>


        <div class="d-flex gap-2 mt-3 mt-md-0">

            {{-- Form Search --}}
            <form action="{{ route('datapenimbangan.index') }}" method="GET" class="d-none d-md-flex">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Cari kode atau nama indikator…">
                </div>
            </form>

            {{-- Tambah --}}
            <a href="{{ route('datapenimbangan.create') }}" class="btn btn-success">
                <i class="bi bi-plus-lg me-1"></i> Tambah
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Kode</th>
                            <th>Nama Penimbangan</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Batas Normal</th>
                            <th>Wajib</th>
                            <th class="text-end" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($dataPenimbangans as $row)
                        <tr>
                            <td>{{ $dataPenimbangans->firstItem() + $loop->index }}</td>

                            <td class="fw-semibold">{{ $row->kode_penimbangan }}</td>

                            <td>
                                <a href="{{ route('datapenimbangan.show', $row->id) }}"
                                   class="fw-semibold text-dark text-decoration-none">
                                   {{ $row->nama_penimbangan }}
                                </a>
                            </td>

                            <td>{{ $row->kategori ?: '—' }}</td>

                            <td>{{ $row->satuan ?: '—' }}</td>

                            <td>{{ $row->batas_normal_label }}</td>

                            <td>
                                @if($row->wajib)
                                    <span class="badge badge-wajib">Wajib</span>
                                @else
                                    <span class="badge text-bg-secondary">Opsional</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a href="{{ route('datapenimbangan.show', $row->id) }}"
                                   class="btn btn-light border btn-icon text-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('datapenimbangan.edit', $row->id) }}"
                                   class="btn btn-light border btn-icon text-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('datapenimbangan.destroy', $row->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus indikator ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-light border btn-icon text-danger" title="Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">
                                <div class="text-center text-muted py-5">
                                    <i class="bi bi-clipboard-x" style="font-size:36px"></i>
                                    <p class="mt-2 mb-0">Belum ada data indikator penimbangan.</p>
                                    <a href="{{ route('datapenimbangan.create') }}"
                                       class="btn btn-success btn-sm mt-2">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($dataPenimbangans instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="card-footer bg-white border-0">
            <div class="d-flex justify-content-between align-items-center small text-muted flex-wrap">
                <div>
                    Menampilkan {{ $dataPenimbangans->firstItem() }}–{{ $dataPenimbangans->lastItem() }}
                    dari {{ $dataPenimbangans->total() }} data
                </div>
                <div>
                    {{ $dataPenimbangans->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tips = document.querySelectorAll('[title]');
        tips.forEach(el => new bootstrap.Tooltip(el));
    });
</script>
@endpush
