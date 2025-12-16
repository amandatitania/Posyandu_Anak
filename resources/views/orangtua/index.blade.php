@extends('layouts.app')

@push('styles')
  {{-- Bootstrap Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .table-hover tbody tr:hover { background:#fafcff; }
    .table thead th { font-weight:700; letter-spacing:.02em; }
    .btn-icon { width:36px; height:36px; display:inline-grid; place-items:center; border-radius:10px; border:0; }
    .btn-eye { background:#dbeafe; color:#1d4ed8; }
    .btn-edit { background:#fef3c7; color:#b45309; }
    .btn-trash { background:#fee2e2; color:#b91c1c; }
    .btn-icon + .btn-icon { margin-left:6px; }
  </style>
@endpush

@section('content')
<div class="container-fluid">

  {{-- Header / Toolbar --}}
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <h2 class="mb-0 fw-bold">Data Orang Tua</h2>
      <div class="text-muted small">Kelola data orang tua atau wali anak</div>
    </div>
    <div class="d-flex align-items-center gap-2">
      {{-- Search --}}
      <form action="{{ route('orangtua.index') }}" method="GET" class="d-none d-md-flex">
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari No KK / Nama Ibu / Nama Ayah / Alamat…">
        </div>
      </form>
      <a href="{{ route('orangtua.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i> Tambah Data
      </a>
    </div>
  </div>

  {{-- Notifikasi --}}
  @if(session('success'))
    <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i>{{ session('success') }}</div>
  @endif

  {{-- Tabel --}}
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width:70px">No</th>
              <th>No KK</th>
              <th>Nama Ibu</th>
              <th>Nama Ayah</th>
              <th>Alamat</th>
              <th>No. Telp</th>
              <th class="text-end" style="width:160px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orangTuas as $index => $orangTua)
              <tr>
                <td>{{ $index + $orangTuas->firstItem() }}</td>
                <td class="fw-semibold">{{ $orangTua->no_kk }}</td>
                <td>
                  <a href="{{ route('orangtua.show', $orangTua) }}" class="text-decoration-none fw-semibold">
                    {{ $orangTua->nama_ibu }}
                  </a>
                </td>
                <td>{{ $orangTua->nama_ayah }}</td>
                <td>{{ $orangTua->alamat }}</td>
                <td>{{ $orangTua->no_telp }}</td>

                <td class="text-end">
                  {{-- Detail --}}
                  <a href="{{ route('orangtua.show', $orangTua) }}"
                     class="btn-icon btn-eye"
                     data-bs-toggle="tooltip" data-bs-placement="top" title="Detail">
                    <i class="bi bi-eye"></i>
                  </a>

                  {{-- Edit --}}
                  <a href="{{ route('orangtua.edit', $orangTua) }}"
                     class="btn-icon btn-edit"
                     data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                    <i class="bi bi-pencil-square"></i>
                  </a>

                  {{-- Hapus --}}
                  <form action="{{ route('orangtua.destroy', $orangTua) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn-icon btn-trash" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus">
                      <i class="bi bi-trash3"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7">
                  <div class="py-5 text-center text-muted">
                    <div class="mb-2" style="font-size:32px"><i class="bi bi-archive"></i></div>
                    Tidak ada data orang tua.
                    <div class="mt-2">
                      <a href="{{ route('orangtua.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-lg me-1"></i>Tambah pertama
                      </a>
                    </div>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- Pagination --}}
    <div class="card-footer bg-white border-0">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="text-muted small">
          Menampilkan {{ $orangTuas->firstItem() }}–{{ $orangTuas->lastItem() }} dari {{ $orangTuas->total() }} data
        </div>
        {{ $orangTuas->withQueryString()->links() }}
      </div>
    </div>
  </div>

</div>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(el => new bootstrap.Tooltip(el))
  })
</script>
@endpush
@endsection
