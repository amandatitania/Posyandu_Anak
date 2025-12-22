@extends('layouts.app')

@push('styles')
<style>
  .cardish{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:16px;
  }
  .table-hover tbody tr:hover{
    background:#f8fafc;
  }
  .pagination { margin-bottom: 0; }
  .page-link{ padding:.25rem .5rem; font-size:.875rem; }
  .page-item{ margin:0 1px; }
</style>
@endpush

@section('content')
<div class="container-fluid">

  {{-- Header --}}
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
    <div>
      <h2 class="fw-bold mb-0">Data Penimbangan</h2>
      <small class="text-muted">Catatan hasil penimbangan anak & balita</small>
    </div>

    <a href="{{ route('penimbangan.create') }}" class="btn btn-success shadow-sm">
      <i class="bi bi-plus-lg me-1"></i> Tambah Penimbangan
    </a>
  </div>

  {{-- Notifikasi --}}
  @if(session('success'))
    <div class="alert alert-success shadow-sm">
      <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
    </div>
  @endif

  {{-- Filter --}}
  <form method="GET" class="cardish p-3 mb-3 shadow-sm">
    <div class="row g-3">

      <div class="col-md-4">
        <label class="form-label fw-semibold">Anak</label>
        <select name="anak_id" class="form-select">
          <option value="">-- Semua Anak --</option>
          @foreach($anakList as $a)
            <option value="{{ $a->id }}" {{ request('anak_id')==$a->id ? 'selected':'' }}>
              {{ $a->nama_lengkap }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label fw-semibold">Dari Tanggal</label>
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-control">
      </div>

      <div class="col-md-3">
        <label class="form-label fw-semibold">Sampai Tanggal</label>
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
      </div>

      <div class="col-md-2 d-flex align-items-end gap-2">
        <button class="btn btn-outline-primary w-100 shadow-sm">
          <i class="bi bi-funnel me-1"></i> Filter
        </button>
        <a href="{{ route('penimbangan.index') }}" class="btn btn-light border shadow-sm">
          <i class="bi bi-arrow-counterclockwise"></i>
        </a>
      </div>

    </div>
  </form>

  {{-- TABEL PENIMBANGAN --}}
  <div class="cardish p-0 shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr class="text-center">
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Anak</th>
            <th>Usia (bln)</th>
            <th>Berat Badan</th>
            <th>Tinggi Badan</th>
            <th>LK</th>
            <th>LILA</th>
            <th>Suhu</th>
            <th>Status Gizi</th>
            <th>Petugas</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
        @forelse($penimbangans as $row)
          <tr class="text-center">
            <td>{{ $penimbangans->firstItem() + $loop->index }}</td>

            <td>{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y') }}</td>

            <td class="fw-semibold">
              {{ optional($row->anak)->nama_lengkap ?? '—' }}
            </td>

            <td>{{ $row->usia_bulan ? $row->usia_bulan.' bln' : '—' }}</td>

            <td>{{ $row->berat_badan ?? '—' }}</td>
            <td>{{ $row->tinggi_badan ?? '—' }}</td>
            <td>{{ $row->lingkar_kepala ?? '—' }}</td>
            <td>{{ $row->lila ?? '—' }}</td>
            <td>{{ $row->suhu_tubuh ?? '—' }}</td>

            <td>
              @php
                $badge = [
                  'Normal' => 'success',
                  'Gizi Kurang' => 'warning',
                  'Gizi Buruk' => 'danger',
                  'Stunting' => 'danger',
                  'Risiko Stunting' => 'warning'
                ][$row->status_gizi] ?? 'secondary';
              @endphp

              <span class="badge bg-{{ $badge }}">
                {{ $row->status_gizi ?? '—' }}
              </span>
            </td>

            <td>{{ $row->petugas ?? '—' }}</td>

            <td>
              <div class="btn-group">
                <a href="{{ route('penimbangan.show', $row->id) }}"
                   class="btn btn-sm btn-light border" title="Detail">
                  <i class="bi bi-eye"></i>
                </a>

                <a href="{{ route('penimbangan.edit', $row->id) }}"
                   class="btn btn-sm btn-warning text-white" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>

                <form action="{{ route('penimbangan.destroy', $row->id) }}"
                      method="POST"
                      onsubmit="return confirm('Hapus data ini?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger" title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </td>

          </tr>
        @empty
          <tr>
            <td colspan="12" class="text-center py-5 text-muted">
              <i class="bi bi-inboxes" style="font-size:40px"></i>
              <p class="mt-2 mb-0">Belum ada data penimbangan</p>
              <a href="{{ route('penimbangan.create') }}" class="btn btn-success btn-sm mt-2">
                Tambah Sekarang
              </a>
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>

    {{-- Pagination --}}
    @if($penimbangans->hasPages())
      <div class="p-3 d-flex justify-content-between align-items-center small text-muted">
        <div>
          Menampilkan {{ $penimbangans->firstItem() }}–{{ $penimbangans->lastItem() }}
          dari {{ $penimbangans->total() }} data
        </div>
        <div class="pagination-sm">
          {{ $penimbangans->onEachSide(1)->links() }}
        </div>
      </div>
    @endif
  </div>

</div>
@endsection
