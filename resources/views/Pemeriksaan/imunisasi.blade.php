@extends('layouts.app')

@push('styles')
<style>
    .cardish {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 18px;
    }
    .table-hover tbody tr:hover {
        background: rgba(16,185,129,0.05);
    }
    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: grid;
        place-items: center;
    }
    .status-badge {
        padding: 4px 10px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .status-diberikan { background: #d1fae5; color: #065f46; }
    .status-ditunda   { background: #fef9c3; color: #854d0e; }
    .status-terlewat  { background: #fee2e2; color: #991b1b; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-0">Pemeriksaan Imunisasi</h2>
            <div class="text-muted small">Form pencatatan & monitoring imunisasi anak posyandu</div>
        </div>
    </div>

    {{-- Notif --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-x-circle me-1"></i>{{ session('error') }}
        </div>
    @endif

    {{-- 🔹 Form Pemeriksaan Baru --}}
    <div class="cardish mb-4">
        <h5 class="fw-semibold mb-3">
            <i class="bi bi-file-earmark-plus me-2 text-success"></i>
            Tambah Pemeriksaan Baru
        </h5>

        <form action="{{ route('imunisasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                {{-- Anak --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Anak</label>
                    <select name="anak_id" class="form-select" required>
                        <option value="">-- Pilih Anak --</option>
                        @foreach(\App\Models\Anak::orderBy('nama_lengkap')->get() as $anak)
                            <option value="{{ $anak->id }}">
                                {{ $anak->nama_lengkap }} ({{ $anak->nik }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Jenis Imunisasi (ambil dari master, tapi disimpan ke kolom "jenis") --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jenis Imunisasi</label>
                    <select name="data_imunisasi_id" class="form-select" required>
                        <option value="">-- Pilih Jenis --</option>
                        @foreach(\App\Models\DataImunisasi::orderBy('usia_anjuran')->orderBy('nama_imunisasi')->get() as $imun)
                            <option value="{{ $imun->id }}">
                                {{ $imun->nama_imunisasi }} ({{ $imun->usia_anjuran ?? 'Usia tidak ditentukan' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Imunisasi</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                {{-- Petugas --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Petugas</label>
                    <input type="text" name="petugas" class="form-control" placeholder="Nama petugas pemeriksa">
                </div>

                {{-- Status --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="diberikan">Diberikan</option>
                        <option value="ditunda">Ditunda</option>
                        <option value="terlewat">Terlewat</option>
                    </select>
                </div>

                {{-- Keterangan --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">Keterangan Tambahan</label>
                    <textarea name="keterangan" class="form-control" rows="2"
                              placeholder="Contoh: anak sedang batuk, ditunda 1 minggu"></textarea>
                </div>

                {{-- Foto Bukti --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">Foto Bukti (Opsional)</label>
                    <input type="file" name="foto_bukti" class="form-control" accept="image/*">
                    <small class="text-muted">Format: JPG, PNG — maksimal 2MB</small>
                </div>

                <div class="col-12 mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i> Simpan Pemeriksaan
                    </button>
                    <button type="reset" class="btn btn-outline-secondary">Reset</button>
                </div>
            </div>
        </form>
    </div>

    {{-- 🔹 Filter & Riwayat --}}
    <div class="cardish">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-clock-history me-2 text-primary"></i>
                Riwayat Imunisasi
            </h5>

            {{-- Form filter: tetap ke route pemeriksaan.imunisasi --}}
            <form method="GET" action="{{ route('pemeriksaan.imunisasi') }}" class="d-flex gap-2 flex-wrap">
                <input type="month" name="bulan"
                       value="{{ request('bulan') ?? now()->format('Y-m') }}"
                       class="form-control form-control-sm">
                <input type="text" name="cari"
                       value="{{ request('cari') }}"
                       class="form-control form-control-sm"
                       placeholder="Cari anak / imunisasi…">
                <button class="btn btn-outline-primary btn-sm" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>

        @php
            use App\Models\Imunisasi;
            use Carbon\Carbon;

            $query = Imunisasi::with('anak')
                ->when(request('bulan'), function($q) {
                    try {
                        $date = Carbon::parse(request('bulan') . '-01');
                        $q->whereMonth('tanggal', $date->month)
                          ->whereYear('tanggal', $date->year);
                    } catch (\Exception $e) {
                        // kalau value bulan tidak valid, di-skip saja
                    }
                })
                ->when(request('cari'), function($q) {
                    $term = '%' . request('cari') . '%';
                    $q->where(function($inner) use ($term) {
                        $inner->whereHas('anak', function($a) use ($term) {
                                $a->where('nama_lengkap', 'like', $term);
                            })
                            ->orWhere('jenis', 'like', $term);
                    });
                })
                ->orderBy('tanggal','desc')
                ->paginate(10)
                ->withQueryString();
        @endphp

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Anak</th>
                        <th>Jenis Imunisasi</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Foto Bukti</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($query as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($query->firstItem() - 1) }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</td>
                            <td>{{ $item->anak->nama_lengkap ?? '-' }}</td>
                            {{-- jenis langsung dari kolom "jenis" --}}
                            <td>{{ $item->jenis ?? '-' }}</td>
                            <td>{{ $item->petugas ?? '-' }}</td>
                            <td>
                                <span class="status-badge status-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                @if($item->foto_bukti)
                                    <a href="{{ asset('storage/'.$item->foto_bukti) }}" target="_blank">
                                        <img src="{{ asset('storage/'.$item->foto_bukti) }}"
                                             width="40" height="40" class="rounded" alt="Bukti">
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-end">
                                {{-- Tombol Show --}}
                                <a href="{{ route('imunisasi.show', $item) }}"
                                   class="btn btn-light border btn-icon text-primary"
                                   data-bs-toggle="tooltip" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Tombol Edit --}}
                                <a href="{{ route('imunisasi.edit', $item) }}"
                                   class="btn btn-light border btn-icon text-warning"
                                   data-bs-toggle="tooltip" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol Delete --}}
                                <form action="{{ route('imunisasi.destroy', $item) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-light border btn-icon text-danger" type="submit"
                                            data-bs-toggle="tooltip" title="Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                Belum ada data imunisasi bulan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $query->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tips.forEach(t => new bootstrap.Tooltip(t));
    });
</script>
@endpush
