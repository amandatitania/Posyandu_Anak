{{-- resources/views/faq/index.blade.php --}}
@extends('layouts.app')

@push('styles')
<style>
    .card-soft {
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 18px rgba(0,0,0,.06);
    }

    /* HEADER TABEL BOLD SOFT */
    .table thead th {
        background: #e2e8f0 !important;   /* soft-blue bold */
        color: #1e293b !important;         /* teks tegas */
        font-weight: 800 !important;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: .5px;
        border-bottom: 2px solid #cbd5e1 !important;
        padding-top: 12px;
        padding-bottom: 12px;
    }

    .table tbody tr:hover {
        background: #f8fafc !important;    /* hover soft */
        transition: .15s;
    }

    .table td {
        padding-top: 12px;
        padding-bottom: 12px;
        vertical-align: middle;
    }

    .badge-soft {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-soft {
        border-radius: 8px !important;
        padding: 5px 10px !important;
    }

    .title-text {
        font-weight: 700;
        font-size: 22px;
    }

    .subtitle-text {
        color: #6b7280;
        font-size: 14px;
        margin-bottom: 12px;
    }
</style>
@endpush


@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <h4 class="title-text">❓ Frequently Asked Questions (FAQ)</h4>
    <div class="subtitle-text">Kelola daftar pertanyaan yang sering ditanyakan oleh warga posyandu.</div>

    {{-- Tombol tambah --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('faq.create') }}" class="btn btn-success btn-sm shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah FAQ
        </a>
    </div>

    {{-- Flash pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close"></button>
        </div>
    @endif


    {{-- Jika belum ada data --}}
    @if($faqItems->isEmpty())
        <div class="alert alert-info small shadow-sm">
            Belum ada data FAQ. Klik <strong>Tambah FAQ</strong> untuk menambahkan pertanyaan dan jawaban.
        </div>

    @else

        <div class="card card-soft border-0 shadow-sm">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;" class="text-center">No</th>
                                <th style="width: 100px;" class="text-center">Urutan</th>
                                <th>Pertanyaan</th>
                                <th style="width: 120px;" class="text-center">Status</th>
                                <th style="width: 150px;" class="text-end">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($faqItems as $idx => $item)
                                <tr>
                                    <td class="text-center fw-semibold">
                                        {{ $faqItems->firstItem() + $idx }}
                                    </td>

                                    <td class="text-center fw-semibold">
                                        {{ $item->urutan }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">{{ $item->pertanyaan }}</div>
                                        <div class="text-muted small">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->jawaban), 90) }}
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge-soft {{ $item->is_active ? 'bg-success text-white' : 'bg-secondary text-white' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>

                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">

                                            {{-- Edit --}}
                                            <a href="{{ route('faq.edit', $item) }}"
                                               class="btn btn-outline-primary btn-soft">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ route('faq.destroy', $item) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus FAQ ini?');">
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
                        Menampilkan {{ $faqItems->firstItem() }}–{{ $faqItems->lastItem() }}
                        dari {{ $faqItems->total() }} data
                    </div>
                    <div>
                        {{ $faqItems->links() }}
                    </div>
                </div>
            </div>

        </div>

    @endif

</div>
@endsection
