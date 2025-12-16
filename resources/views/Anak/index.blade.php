@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
  .table-hover tbody tr:hover { background:#fafcff; }
  .table thead th { font-weight:700; }

  .badge-gender-l { background:#e0f2fe; color:#075985; }
  .badge-gender-p { background:#fce7f3; color:#9d174d; }

  .badge-umur {
    background:#d1fae5; color:#065f46;
    border:1px solid #10b981; font-weight:600;
  }

  /* ========= TOMBOL AKSI PASTEL ========= */
  .btn-action-soft {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 38px;
      height: 38px;
      border-radius: 12px;
      border: 1px solid #e5e7eb;
      transition: .15s;
  }
  .btn-action-soft:hover {
      transform: scale(1.08);
      cursor: pointer;
  }

  .btn-view-soft { background:#e0f2fe; color:#0369a1; }
  .btn-edit-soft { background:#fef9c3; color:#b45309; }
  .btn-delete-soft { background:#fee2e2; color:#b91c1c; }

  /* ========= Summary ========= */
  .summary-colored{ border-radius:14px; padding:16px; border:0; }
  .summary-total{ background:linear-gradient(135deg,#e0f2fe,#bfdbfe); color:#0b3b6f; }
  .summary-l{ background:linear-gradient(135deg,#dcfce7,#bbf7d0); color:#064e3b; }
  .summary-p{ background:linear-gradient(135deg,#fde7f3,#fbcfe8); color:#831843; }
  .summary-update{ background:linear-gradient(135deg,#fef9c3,#fde68a); color:#713f12; }
</style>
@endpush


@section('content')
<div class="container-fluid">

  {{-- ====================== HEADER ====================== --}}
  <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
    <div>
      <h2 class="mb-0 fw-bold">Data Anak Posyandu</h2>
      <div class="text-muted small">Kelola data anak & balita</div>
    </div>
  </div>

  {{-- ====================== NOTIF ====================== --}}
  @if (session('success'))
    <div class="alert alert-success">
      <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
    </div>
  @endif


  {{-- ====================== SUMMARY ====================== --}}
  @php
    $total = $anaks->total();
    $laki  = $anaks->where('jenis_kelamin','L')->count();
    $perem = $anaks->where('jenis_kelamin','P')->count();
  @endphp

  <div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
      <div class="summary-colored summary-total">
        <div class="label">Total Anak</div>
        <h4>{{ $total }}</h4>
      </div>
    </div>

    <div class="col-6 col-xl-3">
      <div class="summary-colored summary-l">
        <div class="label">Laki-laki</div>
        <h4>{{ $laki }}</h4>
      </div>
    </div>

    <div class="col-6 col-xl-3">
      <div class="summary-colored summary-p">
        <div class="label">Perempuan</div>
        <h4>{{ $perem }}</h4>
      </div>
    </div>

    <div class="col-6 col-xl-3">
      <div class="summary-colored summary-update">
        <div class="label">Terakhir Diperbarui</div>

        {{-- gunakan lastUpdated dari Controller --}}
        <h6>
          {{ $lastUpdated ? \Carbon\Carbon::parse($lastUpdated)->diffForHumans() : '—' }}
        </h6>
      </div>
    </div>
  </div>


  {{-- ====================== FILTER SECTION ====================== --}}
  <div class="card border-0 shadow-sm mb-3">
    <div class="card-body">

      <h5 class="mb-3">
        <i class="bi bi-funnel me-1"></i> Filter Data Anak
      </h5>

      <form method="GET" action="{{ route('anak.index') }}" class="row g-3">

        {{-- Cari --}}
        <div class="col-md-6">
          <label class="small mb-1 text-muted">Pencarian</label>
          <input type="text" name="q" class="form-control"
                 placeholder="NIK / Nama Anak / Nama Ibu..."
                 value="{{ request('q') }}">
        </div>

        {{-- Gender --}}
        <div class="col-md-3">
          <label class="small mb-1 text-muted">Jenis Kelamin</label>
          <select name="jk" class="form-select">
            <option value="">Semua</option>
            <option value="L" {{ request('jk')=='L' ? 'selected':'' }}>Laki-laki</option>
            <option value="P" {{ request('jk')=='P' ? 'selected':'' }}>Perempuan</option>
          </select>
        </div>

        {{-- Usia Min --}}
        <div class="col-md-3">
          <label class="small mb-1 text-muted">Usia Minimum</label>
          <input type="number" name="umin" class="form-control" value="{{ request('umin') }}">
        </div>

        {{-- Usia Max --}}
        <div class="col-md-3">
          <label class="small mb-1 text-muted">Usia Maksimum</label>
          <input type="number" name="umax" class="form-control" value="{{ request('umax') }}">
        </div>

        {{-- Sort --}}
        <div class="col-md-3">
          <label class="small mb-1 text-muted">Urutkan Berdasarkan</label>
          <select name="sort" class="form-select">
            <option value="">Default</option>
            <option value="nama_asc"  {{ request('sort')=='nama_asc' ? 'selected':'' }}>Nama A–Z</option>
            <option value="nama_desc" {{ request('sort')=='nama_desc' ? 'selected':'' }}>Nama Z–A</option>
            <option value="umur_desc" {{ request('sort')=='umur_desc' ? 'selected':'' }}>Umur Tertua</option>
            <option value="umur_asc"  {{ request('sort')=='umur_asc' ? 'selected':'' }}>Umur Termuda</option>
          </select>
        </div>


        {{-- BUTTONS --}}
        <div class="col-12 d-flex justify-content-between align-items-center mt-2">

          {{-- Left Buttons --}}
          <div class="d-flex gap-2">
            <button class="btn btn-primary">
              <i class="bi bi-funnel me-1"></i> Filter
            </button>

            <a href="{{ route('anak.index') }}" class="btn btn-outline-secondary">
              <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
            </a>
          </div>

          {{-- Right Buttons --}}
          <div class="d-flex gap-2">

            <a href="{{ route('anak.export', request()->query()) }}"
               class="btn btn-warning">
              <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>

            <a href="{{ route('anak.create') }}" class="btn btn-success">
              <i class="bi bi-plus-lg me-1"></i> Tambah Data Anak
            </a>

          </div>

        </div>

      </form>

    </div>
  </div>



  {{-- ====================== TABEL DATA ====================== --}}
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>NIK</th>
              <th>Nama</th>
              <th>Tanggal Lahir</th>
              <th>Umur</th>
              <th>Jenis Kelamin</th>
              <th>Ibu</th>
              <th>Ayah</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>

          <tbody>
            @forelse($anaks as $anak)
              <tr>
                <td>{{ ($anaks->currentPage()-1)*$anaks->perPage() + $loop->iteration }}</td>
                <td>{{ $anak->nik }}</td>

                <td>
                  <a href="{{ route('anak.show',$anak->id) }}" class="fw-semibold text-decoration-none">
                    {{ $anak->nama_lengkap }}
                  </a>
                </td>

                <td>{{ optional($anak->tanggal_lahir)->format('d-m-Y') }}</td>

                <td><span class="badge badge-umur">{{ $anak->umur }}</span></td>

                <td>
                  @if($anak->jenis_kelamin=='L')
                    <span class="badge badge-gender-l">Laki-laki</span>
                  @else
                    <span class="badge badge-gender-p">Perempuan</span>
                  @endif
                </td>

                <td>{{ $anak->nama_ibu }}</td>
                <td>{{ $anak->nama_ayah }}</td>

                <td class="text-end">

                  {{-- VIEW --}}
                  <a href="{{ route('anak.show',$anak->id) }}"
                     class="btn-action-soft btn-view-soft" title="Lihat Data">
                    <i class="bi bi-eye-fill"></i>
                  </a>

                  {{-- EDIT --}}
                  <a href="{{ route('anak.edit',$anak->id) }}"
                     class="btn-action-soft btn-edit-soft" title="Edit Data">
                    <i class="bi bi-pencil-fill"></i>
                  </a>

                  {{-- DELETE --}}
                  <form action="{{ route('anak.destroy',$anak->id) }}"
                        method="POST" class="d-inline"
                        onsubmit="return confirm('Hapus data anak ini?')">
                    @csrf @method('DELETE')
                    <button class="btn-action-soft btn-delete-soft" title="Hapus">
                      <i class="bi bi-trash-fill"></i>
                    </button>
                  </form>

                </td>
              </tr>

            @empty
              <tr>
                <td colspan="9" class="text-center py-4 text-muted">
                  Tidak ada data
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- Pagination --}}
    <div class="card-footer bg-white">
      <div class="d-flex justify-content-between">
        <div class="text-muted small">
          Menampilkan {{ $anaks->firstItem() }}–{{ $anaks->lastItem() }} dari {{ $anaks->total() }}
        </div>
        {{ $anaks->withQueryString()->links() }}
      </div>
    </div>

  </div>

</div>
@endsection
