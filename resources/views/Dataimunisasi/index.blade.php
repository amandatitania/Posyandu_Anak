@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
  /* ===== Kartu & Elemen Umum ===== */
  .summary-card {
    border-radius: 14px;
    background: #fff;
    border: 1px solid #e5e7eb;
    padding: 16px;
  }

  .btn-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: inline-grid;
    place-items: center;
  }

  /* ===== Tabel ===== */
  .table-sm td, .table-sm th {
    padding: .45rem .6rem;
  }

  .table-hover tbody tr:hover {
    background: #f8fafc;
  }

  /* ===== Badge ===== */
  .badge-wajib {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #f59e0b;
  }

  /* ===== Pagination (kecil & proporsional) ===== */
  .card-footer .pagination {
    gap: .25rem;
    margin-bottom: 0;
  }

  .card-footer .page-link {
    padding: .25rem .55rem;
    font-size: .78rem;
    line-height: 1.2;
    border-radius: .4rem;
    color: #475569; /* abu-abu elegan */
    border: 1px solid #e5e7eb;
  }

  .card-footer .page-item.active .page-link {
    background-color: #10b981; /* hijau brand */
    border-color: #059669;
    color: #fff;
  }

  .card-footer .page-item.disabled .page-link {
    color: #94a3b8;
    background-color: #f8fafc;
  }

  .card-footer .page-link:hover {
    background-color: #f1f5f9;
    color: #0f172a;
  }

  .card-footer .page-item:first-child .page-link,
  .card-footer .page-item:last-child .page-link {
    border-radius: .4rem;
  }

  /* ===== Input Group (Search) ===== */
  .input-group.input-group-sm .form-control,
  .input-group.input-group-sm .input-group-text {
    padding: .35rem .5rem;
    font-size: .85rem;
    border-radius: .5rem;
  }
</style>
@endpush

@section('content')
<div class="container-fluid">

  {{-- ===== Header ===== --}}
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
      <h2 class="fw-bold mb-0">Master Data Imunisasi</h2>
      <div class="text-muted small">Daftar jenis imunisasi yang digunakan posyandu</div>
    </div>

    <div class="d-flex gap-2">
      <form action="{{ route('dataimunisasi.index') }}" method="GET" class="d-none d-md-flex">
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / kode…">
        </div>
      </form>

      <a href="{{ route('dataimunisasi.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah
      </a>
    </div>
  </div>

  {{-- ===== Notifikasi ===== --}}
  @if(session('success'))
    <div class="alert alert-success py-2 px-3 small mb-3">
      <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger py-2 px-3 small mb-3">
      <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
    </div>
  @endif

  {{-- ===== Table Data ===== --}}
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">

      <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
          <thead class="table-light">
            <tr class="text-muted">
              <th style="width:50px">No</th>
              <th>Kode</th>
              <th>Nama Imunisasi</th>
              <th>Jenis Vaksin</th>
              <th>Usia Anjuran</th>
              <th>Dosis</th>
              <th>Wajib</th>
              <th style="width:150px" class="text-end">Aksi</th>
            </tr>
          </thead>

          <tbody>
          @forelse($dataImunisasis as $imun)
            <tr>
              <td>
                {{ $dataImunisasis instanceof \Illuminate\Pagination\LengthAwarePaginator
                    ? ($dataImunisasis->firstItem() + $loop->index)
                    : $loop->iteration
                }}
              </td>

              <td class="fw-semibold">{{ $imun->kode_imunisasi }}</td>

              <td>
                <a href="{{ route('dataimunisasi.show', $imun->id) }}" class="text-decoration-none fw-semibold">
                  {{ $imun->nama_imunisasi }}
                </a>
              </td>

              <td>{{ $imun->jenis_vaksin ?? '—' }}</td>
              <td>{{ $imun->usia_anjuran ?? '—' }}</td>
              <td>{{ $imun->dosis ?? '—' }}</td>

              <td>
                @if($imun->wajib)
                  <span class="badge badge-wajib">Wajib</span>
                @else
                  <span class="badge text-bg-secondary">Opsional</span>
                @endif
              </td>

              <td class="text-end">
                <a href="{{ route('dataimunisasi.show', $imun->id) }}"
                   class="btn btn-light border btn-icon btn-sm text-primary"
                   data-bs-toggle="tooltip" title="Detail">
                  <i class="bi bi-eye"></i>
                </a>

                <a href="{{ route('dataimunisasi.edit', $imun->id) }}"
                   class="btn btn-light border btn-icon btn-sm text-warning"
                   data-bs-toggle="tooltip" title="Edit">
                  <i class="bi bi-pencil-square"></i>
                </a>

                <form action="{{ route('dataimunisasi.destroy', $imun->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus data imunisasi ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-light border btn-icon btn-sm text-danger" data-bs-toggle="tooltip" title="Hapus">
                    <i class="bi bi-trash3"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8">
                <div class="text-center text-muted py-5">
                  <i class="bi bi-archive" style="font-size:34px"></i>
                  <p class="mt-2 mb-0">Belum ada data imunisasi.</p>
                  <a href="{{ route('dataimunisasi.create') }}" class="btn btn-success btn-sm mt-2">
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

    {{-- ===== Pagination ===== --}}
    @if($dataImunisasis instanceof \Illuminate\Pagination\LengthAwarePaginator)
      <div class="card-footer bg-white border-0">
        <div class="d-flex justify-content-between align-items-center text-muted small flex-wrap gap-2">
          <div>
            Menampilkan {{ $dataImunisasis->firstItem() }}–{{ $dataImunisasis->lastItem() }}
            dari {{ $dataImunisasis->total() }} data
          </div>
          {{-- Gunakan Bootstrap pagination (hilangkan dobel Previous/Next) --}}
          {{ $dataImunisasis->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
      </div>
    @endif
  </div>

</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(t => new bootstrap.Tooltip(t));
  });
</script>
@endpush
