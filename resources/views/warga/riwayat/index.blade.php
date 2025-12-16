@extends('layouts.warga')

@section('content')

<style>

    body {
        background: #f1f5f9;
    }

    /* ==== PAGE TITLE ICON ==== */
    .title-icon {
        font-size: 20px;
        background: #dff8e8;
        color: #2a8a3e;
        padding: 10px;
        border-radius: 12px;
        margin-right: 8px;
    }

    /* ==== GENERIC GLASS CARD ==== */
    .glass-card {
        border-radius: 18px;
        padding: 22px;
        background: rgba(255,255,255,0.90);
        backdrop-filter: blur(8px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.07);
        transition: 0.25s ease;
        border: none;
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.12);
    }

    /* ==== CARD STYLE PENIMBANGAN (BLUE) ==== */
    .card-penimbangan {
        background: linear-gradient(145deg, #e8f1ff, #f4f8ff);
        border-left: 6px solid #3b82f6;
    }

    .card-penimbangan .section-title {
        color: #1d4ed8 !important;
        display: flex;
        align-items: center;
    }

    .card-penimbangan .section-title i {
        font-size: 20px;
        margin-right: 8px;
        color: #3b82f6;
    }

    /* ==== CARD STYLE IMUNISASI (GREEN) ==== */
    .card-imunisasi {
        background: linear-gradient(145deg, #e8fff0, #f5fff9);
        border-left: 6px solid #22c55e;
    }

    .card-imunisasi .section-title {
        color: #15803d !important;
        display: flex;
        align-items: center;
    }

    .card-imunisasi .section-title i {
        font-size: 20px;
        margin-right: 8px;
        color: #22c55e;
    }

    /* ===== TABLE STYLE ===== */
    .table thead {
        background: #f1f5f9;
        border-bottom: 1px solid #d9e3ee;
    }

    .table tbody tr:hover {
        background: #eef6ff;
    }

    /* === SELECT STYLE === */
    .select-modern {
        border-radius: 12px;
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 14px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

</style>


<div class="container-fluid py-3">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h4 class="fw-bold mb-1">
                <span class="title-icon"><i class="bi bi-activity"></i></span>
                Riwayat Pemeriksaan Anak
            </h4>
            <div class="text-muted small">
                Riwayat penimbangan & imunisasi dari anak-anak yang terdaftar.
            </div>
        </div>
    </div>

    {{-- Jika tidak ada anak --}}
    @if($anaks->isEmpty())
        <div class="alert alert-light border small">
            Belum ada anak yang terdaftar.
        </div>

    @else

        {{-- PILIH ANAK --}}
        <form method="GET" class="mb-4">
            <label class="form-label text-muted small mb-1">Pilih Anak</label>
            <select name="anak_id" class="form-select select-modern" onchange="this.form.submit()">
                @foreach($anaks as $anak)
                    <option value="{{ $anak->id }}"
                        {{ $anakAktif && $anakAktif->id == $anak->id ? 'selected' : '' }}>
                        {{ $anak->nama_lengkap ?? 'Tanpa Nama' }}
                    </option>
                @endforeach
            </select>
        </form>

        {{-- Jika anak tidak ditemukan --}}
        @if(!$anakAktif)
            <div class="alert alert-warning small">
                Anak tidak ditemukan.
            </div>

        @else

            <div class="row g-4">

                {{-- ===================== PENIMBANGAN (BLUE CARD) ===================== --}}
                <div class="col-12 col-lg-6">
                    <div class="glass-card card-penimbangan h-100">

                        <div class="section-title">
                            <i class="bi bi-clipboard-pulse"></i> Riwayat Penimbangan
                        </div>

                        @if($riwayatPenimbangan->isEmpty())
                            <div class="text-muted small">Belum ada riwayat penimbangan.</div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr class="small">
                                            <th>Tanggal</th>
                                            <th>BB (kg)</th>
                                            <th>TB (cm)</th>
                                            <th>Status Gizi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="small">
                                        @foreach($riwayatPenimbangan as $row)
                                            @php
                                                try {
                                                    $tgl = \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y');
                                                } catch (\Exception $e) { $tgl = $row->tanggal; }
                                            @endphp
                                            <tr>
                                                <td>{{ $tgl }}</td>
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

                {{-- ===================== IMUNISASI (GREEN CARD) ===================== --}}
                <div class="col-12 col-lg-6">
                    <div class="glass-card card-imunisasi h-100">

                        <div class="section-title">
                            <i class="bi bi-syringe"></i> Riwayat Imunisasi
                        </div>

                        @if($riwayatImunisasi->isEmpty())
                            <div class="text-muted small">Belum ada riwayat imunisasi.</div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr class="small">
                                            <th>Tanggal</th>
                                            <th>Jenis Imunisasi</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="small">
                                        @foreach($riwayatImunisasi as $row)
                                            @php
                                                try {
                                                    $tgl = \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d M Y');
                                                } catch (\Exception $e) { $tgl = $row->tanggal; }
                                            @endphp
                                            <tr>
                                                <td>{{ $tgl }}</td>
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

    @endif

</div>

@endsection
