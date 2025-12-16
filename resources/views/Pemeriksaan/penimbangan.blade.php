@extends('layouts.app')

@push('styles')
<style>
    :root {
        --emerald: #10b981;
        --emerald-dark: #059669;
        --card-border: #e5e7eb;
        --shadow: 0 6px 20px rgba(0,0,0,0.06);
    }

    body { background: #f3f4f6; }

    .page-wrapper {
        width: 100%;
        padding-left: 32px;
        padding-right: 32px;
    }

    .cardish {
        background: white;
        border-radius: 14px;
        border: 1px solid var(--card-border);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .card-header-green {
        background: linear-gradient(135deg, #059669, #10b981);
        padding: 18px 26px;
        color: white;
    }

    .card-body-custom { padding: 26px 28px; }

    .form-control, .form-select {
        border-radius: 10px;
        border: 1.2px solid #d1d5db !important;
        height: 44px;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--emerald);
        box-shadow: 0 0 0 3px rgba(16,185,129,0.25);
    }

    textarea.form-control {
        min-height: 95px;
        height: auto;
    }

    .btn-green {
        background: var(--emerald);
        border: none;
        padding: 10px 28px;
        border-radius: 10px;
        color: white;
        font-weight: 600;
    }

    .btn-green:hover { background: var(--emerald-dark); }

    /* TAB NAV */
    .nav-tabs .nav-link {
        border: none !important;
        color: #374151;
        font-weight: 500;
        padding: 12px 22px;
    }
    .nav-tabs .nav-link.active {
        border-bottom: 3px solid var(--emerald) !important;
        color: var(--emerald-dark) !important;
        font-weight: 700;
    }

    /* TABEL HEADER HIJAU */
    thead.green-head {
        background: var(--emerald) !important;
        color: white !important;
        font-weight: 600 !important;
    }

    .table-hover tbody tr:hover {
        background: #f8fafc !important;
    }

    .text-muted-sm { font-size: .78rem; color: #6b7280; }
</style>
@endpush



@section('content')
<div class="container-fluid page-wrapper">

    {{-- ============================ --}}
    {{--  JUDUL HALAMAN --}}
    {{-- ============================ --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Pemeriksaan Penimbangan</h3>
        <div class="text-muted">Kelola data penimbangan & tambahkan data baru</div>
    </div>

    {{-- Tampilkan error validasi (jika ada) --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- ============================ --}}
    {{-- TAB NAV --}}
    {{-- ============================ --}}
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#panel-data">
                📊 Tabel Penimbangan
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#panel-form">
                ➕ Input Penimbangan
            </button>
        </li>
    </ul>


    <div class="tab-content">

        {{-- ============================ --}}
        {{-- TAB 1 — TABEL DATA --}}
        {{-- ============================ --}}
        <div class="tab-pane fade show active" id="panel-data">

            <div class="cardish mb-4">

                <div class="card-header-green">
                    <h5 class="fw-bold mb-0">Tabel Data Penimbangan</h5>
                    <small class="opacity-75">Daftar lengkap penimbangan anak</small>
                </div>

                <div class="card-body-custom p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">

                            <thead class="green-head text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Nama Anak</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Usia</th>
                                    <th>BB</th>
                                    <th>TB</th>
                                    <th>Status Gizi</th>
                                    <th>Petugas</th>
                                </tr>
                            </thead>

                            <tbody class="text-center">
                                @forelse($penimbangans as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y') }}</td>
                                    <td>{{ $row->anak->nama_lengkap ?? '—' }}</td>
                                    <td>{{ $row->anak->tanggal_lahir ?? '—' }}</td>
                                    <td>{{ $row->usia_bulan ? $row->usia_bulan . ' bln' : '—' }}</td>
                                    <td>{{ $row->berat_badan ?? '—' }}</td>
                                    <td>{{ $row->tinggi_badan ?? '—' }}</td>

                                    <td>
                                        @php
                                            $badge = match($row->status_gizi){
                                                'Normal'      => 'success',
                                                'Gizi Kurang' => 'warning',
                                                'Gizi Buruk'  => 'danger',
                                                default       => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badge }}">{{ $row->status_gizi ?? '—' }}</span>
                                    </td>

                                    <td>{{ $row->petugas ?? '—' }}</td>
                                </tr>

                                @empty
                                <tr>
                                    <td colspan="9" class="py-4 text-muted">Belum ada data penimbangan.</td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>
        </div>


        {{-- ============================ --}}
        {{-- TAB 2 — FORM PENIMBANGAN --}}
        {{-- ============================ --}}
        <div class="tab-pane fade" id="panel-form">

            <div class="cardish mb-4">

                <div class="card-header-green">
                    <h5 class="fw-bold mb-0">Input Penimbangan Baru</h5>
                    <small class="opacity-75">Isi hasil penimbangan lengkap</small>
                </div>

                <div class="card-body-custom">

                    <form action="{{ route('penimbangan.store') }}" method="POST">
                        @csrf

                        {{-- ========================= --}}
                        {{-- DATA ANAK --}}
                        {{-- ========================= --}}
                        <h6 class="fw-bold mb-3">Data Anak</h6>

                        <div class="row g-3 mb-4">

                            {{-- PILIH ANAK --}}
                            <div class="col-md-6">
                                <label class="form-label">Nama Anak *</label>
                                <select name="anak_id" id="anakSelect" class="form-select" required>
                                    <option value="">Pilih Anak</option>

                                    @foreach($anakList as $anak)
                                    <option
                                        value="{{ $anak->id }}"
                                        data-tgllahir="{{ $anak->tanggal_lahir }}"
                                        data-nama="{{ $anak->nama_lengkap }}"
                                        {{ old('anak_id') == $anak->id ? 'selected' : '' }}
                                    >
                                        {{ $anak->nama_lengkap }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- TANGGAL LAHIR --}}
                            <div class="col-md-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="text" id="tanggalLahir" class="form-control" readonly>
                            </div>

                            {{-- USIA --}}
                            <div class="col-md-3">
                                <label class="form-label">Usia (bulan)</label>
                                <input type="text" id="usiaBulan" class="form-control" readonly>
                            </div>
                        </div>


                        {{-- ========================= --}}
                        {{-- TANGGAL PENIMBANGAN --}}
                        {{-- ========================= --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Penimbangan *</label>
                                <input type="date"
                                    name="tanggal"
                                    value="{{ old('tanggal', now()->toDateString()) }}"
                                    class="form-control"
                                    required>
                            </div>
                        </div>


                        {{-- ========================= --}}
                        {{-- HASIL PENIMBANGAN --}}
                        {{-- ========================= --}}
                        <h6 class="fw-bold mb-3">Hasil Penimbangan</h6>

                        <div class="row g-3 mb-4">

                            <div class="col-md-4">
                                <label class="form-label">Berat Badan (kg)</label>
                                <input type="number" name="berat_badan" step="0.01"
                                       value="{{ old('berat_badan') }}"
                                       class="form-control">
                                <div class="text-muted-sm mt-1">contoh: 12.4 kg</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Tinggi Badan (cm)</label>
                                <input type="number" name="tinggi_badan" step="0.1"
                                       value="{{ old('tinggi_badan') }}"
                                       class="form-control">
                                <div class="text-muted-sm mt-1">contoh: 87 cm</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Lingkar Kepala (cm)</label>
                                <input type="number" name="lingkar_kepala" step="0.1"
                                       value="{{ old('lingkar_kepala') }}"
                                       class="form-control">
                                <div class="text-muted-sm mt-1">contoh: 48 cm</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">

                            <div class="col-md-4">
                                <label class="form-label">LILA (cm)</label>
                                <input type="number" name="lila" step="0.1"
                                       value="{{ old('lila') }}"
                                       class="form-control">
                                <div class="text-muted-sm mt-1">contoh: 15.2 cm</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Suhu Tubuh (°C)</label>
                                <input type="number" name="suhu_tubuh" step="0.1"
                                       value="{{ old('suhu_tubuh') }}"
                                       class="form-control">
                                <div class="text-muted-sm mt-1">contoh: 36.7°C</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Status Gizi</label>
                                <select name="status_gizi" class="form-select">
                                    <option value="">Pilih Status</option>
                                    @foreach($statusOptions as $status)
                                        <option value="{{ $status }}" {{ old('status_gizi') == $status ? 'selected' : '' }}>
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>


                        {{-- ========================= --}}
                        {{-- PERKEMBANGAN ANAK (SDIDTK) --}}
                        {{-- ========================= --}}
                        <h6 class="fw-bold mb-3">Perkembangan Anak (SDIDTK)</h6>

                        @php
                            // fallback kalau controller belum kirim $sdidtkOptions
                            $sdidtk = $sdidtkOptions ?? [
                                'S' => 'Sesuai',
                                'M' => 'Meragukan',
                                'P' => 'Penyimpangan',
                            ];
                        @endphp

                        {{-- pilihan S/M/P --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label">Motorik Kasar</label>
                                <select name="motorik_kasar" class="form-select">
                                    <option value="">Pilih</option>
                                    @foreach($sdidtk as $kode => $label)
                                        <option value="{{ $kode }}" {{ old('motorik_kasar') == $kode ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Motorik Halus</label>
                                <select name="motorik_halus" class="form-select">
                                    <option value="">Pilih</option>
                                    @foreach($sdidtk as $kode => $label)
                                        <option value="{{ $kode }}" {{ old('motorik_halus') == $kode ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Bahasa</label>
                                <select name="bahasa" class="form-select">
                                    <option value="">Pilih</option>
                                    @foreach($sdidtk as $kode => $label)
                                        <option value="{{ $kode }}" {{ old('bahasa') == $kode ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Sosial & Kemandirian</label>
                                <select name="sosial" class="form-select">
                                    <option value="">Pilih</option>
                                    @foreach($sdidtk as $kode => $label)
                                        <option value="{{ $kode }}" {{ old('sosial') == $kode ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label class="form-label">Keterangan Motorik Kasar</label>
                                <textarea name="ket_motorik_kasar" class="form-control"
                                          placeholder="Contoh: belum bisa duduk sendiri, sering jatuh saat berdiri">{{ old('ket_motorik_kasar') }}</textarea>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Keterangan Motorik Halus</label>
                                <textarea name="ket_motorik_halus" class="form-control"
                                          placeholder="Contoh: belum bisa memegang benda kecil dengan tepat">{{ old('ket_motorik_halus') }}</textarea>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Keterangan Bahasa</label>
                                <textarea name="ket_bahasa" class="form-control"
                                          placeholder="Contoh: kosakata sedikit, jarang merespon panggilan">{{ old('ket_bahasa') }}</textarea>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Keterangan Sosial & Kemandirian</label>
                                <textarea name="ket_sosial" class="form-control"
                                          placeholder="Contoh: jarang kontak mata, sulit berinteraksi dengan teman">{{ old('ket_sosial') }}</textarea>
                            </div>

                            <div class="col-12">
                                <div class="text-muted-sm mt-1">
                                    Keterangan kode: <strong>S</strong> = Sesuai, <strong>M</strong> = Meragukan, <strong>P</strong> = Penyimpangan.
                                </div>
                            </div>
                        </div>


                        {{-- ========================= --}}
                        {{-- PETUGAS --}}
                        {{-- ========================= --}}
                        <h6 class="fw-bold mb-3">Petugas & Catatan</h6>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nama Petugas</label>
                                <input type="text" name="petugas" class="form-control"
                                       value="{{ old('petugas') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Catatan Umum</label>
                                <textarea name="catatan" class="form-control"
                                          placeholder="Catatan tambahan pemeriksaan">{{ old('catatan') }}</textarea>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn-green">Simpan Data Penimbangan</button>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const select = document.getElementById('anakSelect');
    const tgl = document.getElementById('tanggalLahir');
    const usia = document.getElementById('usiaBulan');

    function hitungUsia(dateStr) {
        if (!dateStr) return '';
        const lahir = new Date(dateStr);
        const sekarang = new Date();

        let bulan =
            (sekarang.getFullYear() - lahir.getFullYear()) * 12 +
            (sekarang.getMonth() - lahir.getMonth());

        return bulan < 0 ? 0 : bulan;
    }

    select.addEventListener('change', function () {
        const option = this.options[this.selectedIndex];
        const tgllahir = option.dataset.tgllahir;

        tgl.value = tgllahir ? tgllahir : '';
        usia.value = tgllahir ? hitungUsia(tgllahir) + ' bln' : '';
    });

});
</script>
@endpush
