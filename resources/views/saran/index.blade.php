{{-- resources/views/saran/index.blade.php --}}
@extends('layouts.app')

@push('styles')
<style>
    .card-soft {
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 18px rgba(0,0,0,.06);
    }

    /* HEADER TABEL soft-bold */
    .table thead th {
        background: #e2e8f0 !important;
        color: #1e293b !important;
        font-weight: 800 !important;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: .5px;
        border-bottom: 2px solid #cbd5e1 !important;
        padding-top: 12px;
        padding-bottom: 12px;
    }

    .table tbody tr:hover {
        background: #f8fafc !important;
        transition: .15s;
    }

    .table td {
        padding-top: 12px;
        padding-bottom: 12px;
        vertical-align: middle;
    }

    /* Badge status modern */
    .badge-status {
        padding: 6px 12px;
        font-size: 11px;
        border-radius: 20px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .badge-baru     { background:#fee2e2; color:#b91c1c; }
    .badge-diproses { background:#fef3c7; color:#92400e; }
    .badge-selesai  { background:#dcfce7; color:#166534; }

    .title-text { font-size: 22px; font-weight: 700; margin-bottom: 4px; }
    .subtitle-text { font-size: 14px; color: #6b7280; }

    /* Filter active */
    .filter-btn.active {
        background:#3b82f6 !important;
        color:white !important;
        border-color:#3b82f6 !important;
    }

    /* Tombol status */
    .btn-status {
        padding: 4px 10px;
        font-size: 11px;
        border-radius: 6px;
        font-weight: 600;
    }
</style>
@endpush


@section('content')
<div class="container-fluid py-3">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="title-text">📮 Kotak Saran</h4>
            <div class="subtitle-text">Daftar saran, kritik, dan masukan dari warga.</div>
        </div>
    </div>

    <!-- Filter status -->
    <div class="mb-3">
        <div class="btn-group btn-group-sm" role="group">
            <a href="{{ route('saran.index') }}"
               class="btn btn-outline-secondary filter-btn {{ $status == null ? 'active' : '' }}">
                Semua
            </a>

            <a href="{{ route('saran.index', ['status' => 'baru']) }}"
               class="btn btn-outline-secondary filter-btn {{ $status == 'baru' ? 'active' : '' }}">
                Baru
            </a>

            <a href="{{ route('saran.index', ['status' => 'diproses']) }}"
               class="btn btn-outline-secondary filter-btn {{ $status == 'diproses' ? 'active' : '' }}">
                Diproses
            </a>

            <a href="{{ route('saran.index', ['status' => 'selesai']) }}"
               class="btn btn-outline-secondary filter-btn {{ $status == 'selesai' ? 'active' : '' }}">
                Selesai
            </a>
        </div>
    </div>

    <!-- Success message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small shadow-sm">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close"></button>
        </div>
    @endif

    <!-- Jika kosong -->
    @if($sarans->isEmpty())
        <div class="alert alert-info small shadow-sm">
            Belum ada saran {{ $status ? 'dengan status ' . $status : '' }}.
        </div>

    @else

    <div class="card card-soft border-0 shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 40px;" class="text-center">No</th>
                            <th style="width: 180px;">Pengirim</th>
                            <th>Saran</th>
                            <th style="width: 130px;" class="text-center">Status</th>
                            <th style="width: 150px;">Tanggal</th>
                            <th style="width: 180px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($sarans as $idx => $item)
                        <tr>

                            <!-- No -->
                            <td class="text-center fw-semibold">
                                {{ $sarans->firstItem() + $idx }}
                            </td>

                            <!-- Pengirim -->
                            <td class="small">
                                @php
                                    $namaPengirim = $item->nama
                                        ?? optional($item->user)->name
                                        ?? 'Tidak diketahui';
                                @endphp
                                <div class="fw-semibold">{{ $namaPengirim }}</div>
                                @if($item->user)
                                <div class="text-muted small">User ID: {{ $item->user_id }}</div>
                                @endif
                            </td>

                            <!-- Isi -->
                            <td class="small">
                                {{ Str::limit($item->isi, 120) }}
                            </td>

                            <!-- Status badge -->
                            <td class="text-center">
                                <span class="badge-status
                                    @if($item->status=='baru') badge-baru
                                    @elseif($item->status=='diproses') badge-diproses
                                    @elseif($item->status=='selesai') badge-selesai
                                    @endif">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <!-- Tanggal -->
                            <td class="small">
                                {{ $item->created_at->format('d M Y H:i') }}
                            </td>

                            <!-- Aksi -->
                            <td class="text-end">

                                <div class="btn-group btn-group-sm">

                                    {{-- Tombol Status Otomatis --}}
                                    @if($item->status == 'baru')
                                        <form action="{{ route('saran.update', $item) }}"
                                              method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="nama" value="{{ $item->nama }}">
                                            <input type="hidden" name="isi" value="{{ $item->isi }}">
                                            <input type="hidden" name="status" value="diproses">
                                            <button class="btn btn-warning btn-status">
                                                Proses
                                            </button>
                                        </form>
                                    @elseif($item->status == 'diproses')
                                        <form action="{{ route('saran.update', $item) }}"
                                              method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="nama" value="{{ $item->nama }}">
                                            <input type="hidden" name="isi" value="{{ $item->isi }}">
                                            <input type="hidden" name="status" value="selesai">
                                            <button class="btn btn-success btn-status">
                                                Selesaikan
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Edit --}}
                                    <a href="{{ route('saran.edit', $item) }}"
                                       class="btn btn-outline-primary">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('saran.destroy', $item) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus saran ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">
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

        <!-- Pagination -->
        <div class="card-footer py-2 small bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    Menampilkan {{ $sarans->firstItem() }}–{{ $sarans->lastItem() }}
                    dari {{ $sarans->total() }} data
                </div>

                <div>
                    {{ $sarans->appends(['status' => $status])->links() }}
                </div>
            </div>
        </div>

    </div>

    @endif

</div>
@endsection
