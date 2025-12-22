@extends('layouts.warga')

@section('content')

<style>
    body {
        background: linear-gradient(180deg, #f1f5f9, #eef2f7);
    }

    /* ================= HEADER ================= */
    .page-header {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border-radius: 18px;
        padding: 22px 26px;
        color: #ffffff;
        box-shadow: 0 10px 26px rgba(0,0,0,.12);
    }

    .page-header .icon {
        background: rgba(255,255,255,.25);
        padding: 12px;
        border-radius: 14px;
        font-size: 20px;
        margin-right: 10px;
    }

    /* ================= SELECT ================= */
    .select-wrapper {
        background: #ffffff;
        padding: 18px;
        border-radius: 16px;
        box-shadow: 0 6px 18px rgba(0,0,0,.08);
    }

    .select-modern {
        border-radius: 12px;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        font-size: 14px;
    }

    /* ================= ANAK CARD ================= */
    .anak-active-card {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #ffffff;
        border-radius: 18px;
        padding: 18px;
        display: flex;
        align-items: center;
        box-shadow: 0 10px 26px rgba(0,0,0,.18);
    }

    .anak-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(255,255,255,.25);
        display: grid;
        place-items: center;
        font-size: 22px;
        margin-right: 14px;
    }

    /* ================= GLASS CARD ================= */
    .glass-card {
        border-radius: 20px;
        padding: 22px;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(8px);
        box-shadow: 0 10px 28px rgba(0,0,0,.10);
        transition: .25s ease;
    }

    .glass-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 36px rgba(0,0,0,.16);
    }

    /* ================= SECTION HEADER ================= */
    .section-header {
        display: flex;
        align-items: center;
        font-weight: 700;
        margin-bottom: 14px;
        font-size: 16px;
    }

    .section-header i {
        font-size: 22px;
        margin-right: 10px;
    }

    /* ================= PENIMBANGAN ================= */
    .card-penimbangan {
        background: linear-gradient(145deg, #eef4ff, #ffffff);
        border-left: 6px solid #3b82f6;
    }

    /* ================= IMUNISASI ================= */
    .card-imunisasi {
        background: linear-gradient(145deg, #ecfdf5, #ffffff);
        border-left: 6px solid #22c55e;
    }

    /* ================= TABLE ================= */
    .table thead {
        background: #f1f5f9;
        border-bottom: 1px solid #d9e3ee;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

</style>

<div class="container-fluid py-4">

    {{-- ================= HEADER ================= --}}
    <div class="page-header mb-4">
        <div class="d-flex align-items-center">
            <div class="icon">
                <i class="bi bi-activity"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1">Riwayat Pemeriksaan Anak</h5>
                <div class="small opacity-75">
                    Riwayat penimbangan dan imunisasi anak
                </div>
            </div>
        </div>
    </div>


    @if($anaks->isEmpty())
        <div class="alert alert-light border-start border-success border-4 small">
            Belum ada anak yang terdaftar.
        </div>

    @else

        {{-- ================= DROPDOWN PILIH ANAK ================= --}}
        <div class="select-wrapper mb-3">
            <form method="GET">
                <label class="form-label small text-muted mb-1">
                    Pilih Anak
                </label>
                <select name="anak_id" class="form-select select-modern" onchange="this.form.submit()">
                    @foreach($anaks as $anak)
                        <option value="{{ $anak->id }}"
                            {{ $anakAktif && $anakAktif->id == $anak->id ? 'selected' : '' }}>
                            {{ $anak->nama_lengkap ?? 'Tanpa Nama' }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- ================= CARD ANAK AKTIF ================= --}}
        @if($anakAktif)
            <div class="anak-active-card mb-4">
                <div class="anak-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="fw-bold">
                        {{ $anakAktif->nama_lengkap }}
                    </div>
                    <div class="small opacity-75">
                        NIK: {{ $anakAktif->nik ?? '-' }}
                    </div>
                </div>
            </div>
        @endif

        {{-- ================= DATA ================= --}}
        <div class="row g-4">

            {{-- PENIMBANGAN --}}
            <div class="col-12 col-lg-6">
                <div class="glass-card card-penimbangan h-100">
                    <div class="section-header">
                        <i class="bi bi-clipboard-pulse"></i>
                        Riwayat Penimbangan
                    </div>

                    @if($riwayatPenimbangan->isEmpty())
                        <div class="text-muted small">Belum tersedia data.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle">
                                <thead>
                                    <tr class="small">
                                        <th>Tanggal</th>
                                        <th>BB</th>
                                        <th>TB</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    @foreach($riwayatPenimbangan as $row)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y') }}</td>
                                            <td>{{ $row->bb ?? '-' }}</td>
                                            <td>{{ $row->tb ?? '-' }}</td>
                                            <td>{{ $row->status_gizi ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- IMUNISASI --}}
            <div class="col-12 col-lg-6">
                <div class="glass-card card-imunisasi h-100">
                    <div class="section-header">
                        <i class="bi bi-syringe"></i>
                        Riwayat Imunisasi
                    </div>

                    @if($riwayatImunisasi->isEmpty())
                        <div class="text-muted small">Belum tersedia data.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle">
                                <thead>
                                    <tr class="small">
                                        <th>Tanggal</th>
                                        <th>Imunisasi</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    @foreach($riwayatImunisasi as $row)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y') }}</td>
                                            <td>{{ $row->jenis_imunisasi ?? '-' }}</td>
                                            <td>{{ $row->keterangan ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    @endif

</div>

@endsection
