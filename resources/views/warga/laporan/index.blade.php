@extends('layouts.warga')

@section('content')

<style>
    /* ===== GLOBAL STYLE ===== */
    body {
        background: #f3f7fa;
    }

    h4.fw-bold {
        color: #1d3557;
    }

    /* ===== CARD MODERN ===== */
    .laporan-card {
        border-radius: 18px;
        background: #ffffff;
        padding: 22px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        transition: 0.25s ease-in-out;
        border: 1px solid #eef2f5;
    }

    .laporan-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }

    /* ICON WRAPPER */
    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, #e7f9f0, #e2fff6);
        display: grid;
        place-items: center;
    }

    .text-green {
        color: #2b8a3e;
    }

    /* BADGE GIZI */
    .badge-status {
        background: #e8f8f0;
        color: #2b8a3e;
        border: 1px solid #c4efd8;
        padding: 6px 10px;
        border-radius: 12px;
        font-size: 13px;
    }

    .child-name {
        font-weight: 700;
        font-size: 16px;
        color: #1d3557;
    }

    .child-meta {
        font-size: 13px;
        color: #65738a;
    }

    .stat-label {
        color: #7a889c;
    }

    .stat-value {
        font-weight: 600;
        color: #1d3557;
    }

    /* GRID SPACING */
    .laporan-grid {
        row-gap: 20px;
    }

</style>


<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <div>
            <h4 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-bar-graph text-success me-1"></i>
                Laporan Perkembangan Anak
            </h4>
            <div class="text-muted small">
                Ringkasan perkembangan tiap anak berdasarkan riwayat penimbangan & imunisasi.
            </div>
        </div>
    </div>


    {{-- == JIKA TIDAK ADA DATA == --}}
    @if(empty($ringkasan) || count($ringkasan) === 0)
        <div class="alert alert-light border small">
            Belum ada data laporan yang dapat ditampilkan.
        </div>
    @else

        {{-- ===== GRID CARD ===== --}}
        <div class="row laporan-grid">

            @foreach($ringkasan as $row)

                @php
                    /** @var \App\Models\Anak $anak */
                    $anak             = $row['anak'] ?? null;
                    $lastCheck        = $row['lastCheck'] ?? null;
                    $totalPenimbangan = $row['totalPenimbangan'] ?? 0;
                    $totalImunisasi   = $row['totalImunisasi'] ?? 0;

                    // Jenis kelamin
                    $jkText = $anak?->jenis_kelamin === 'L' ? 'Laki-laki' :
                              ($anak?->jenis_kelamin === 'P' ? 'Perempuan' : '-');

                    // Hitung umur
                    $umurText = '-';
                    if ($anak && $anak->tanggal_lahir) {
                        try {
                            $diff = \Carbon\Carbon::parse($anak->tanggal_lahir)->diff(now());
                            $umurText = trim(($diff->y ? $diff->y . ' tahun ' : '') . ($diff->m ? $diff->m . ' bulan' : ''));
                        } catch (\Exception $e) { $umurText = '-'; }
                    }

                    // Tanggal pemeriksaan
                    $lastTanggal = $lastCheck?->tanggal
                        ? \Carbon\Carbon::parse($lastCheck->tanggal)->translatedFormat('d M Y')
                        : null;

                    // Berat & tinggi
                    $lastBB = $lastCheck->berat_badan ?? null;
                    $lastTB = $lastCheck->tinggi_badan ?? null;
                @endphp


                <div class="col-12 col-md-6 col-lg-4">
                    <div class="laporan-card h-100 d-flex flex-column">

                        {{-- HEADER ANAK --}}
                        <div class="d-flex align-items-start gap-3 mb-3">

                            <div class="icon-box">
                                <i class="bi bi-person-badge text-green fs-4"></i>
                            </div>

                            <div>
                                <div class="child-name">
                                    {{ $anak->nama_lengkap ?? '-' }}
                                </div>

                                <div class="child-meta">
                                    {{ $jkText }} • Umur: {{ $umurText }}
                                </div>
                            </div>

                        </div>


                        {{-- STATISTIK --}}
                        <div class="small mb-1">
                            <span class="stat-label">Total Penimbangan:</span>
                            <span class="stat-value">{{ $totalPenimbangan }}</span>
                        </div>

                        <div class="small mb-1">
                            <span class="stat-label">Total Imunisasi:</span>
                            <span class="stat-value">{{ $totalImunisasi }}</span>
                        </div>

                        <div class="small mb-3">
                            <span class="stat-label">Pemeriksaan Terakhir:</span>

                            @if($lastCheck)
                                <span class="stat-value">
                                    {{ $lastTanggal }}
                                    @if($lastBB || $lastTB)
                                        • {{ $lastBB ?? '-' }} kg / {{ $lastTB ?? '-' }} cm
                                    @endif
                                </span>
                            @else
                                <span class="text-danger fw-semibold">
                                    Belum pernah diperiksa
                                </span>
                            @endif
                        </div>


                        {{-- STATUS GIZI --}}
                        @if($lastCheck && $lastCheck->status_gizi)
                            <div class="mt-auto">
                                <span class="badge-status">
                                    Status gizi terakhir: {{ $lastCheck->status_gizi }}
                                </span>
                            </div>
                        @endif

                    </div>
                </div>

            @endforeach

        </div>
    @endif

</div>

@endsection
