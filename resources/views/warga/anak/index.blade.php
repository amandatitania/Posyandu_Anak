
@extends('layouts.warga')

@section('content')

<style>
    body {
        background: #f4f6fa;
    }

    /* ===== SUMMARY ===== */
    .summary-card {
        border-radius: 14px;
        background: #ffffff;
        border-left: 5px solid #198754;
        box-shadow: 0 6px 18px rgba(0,0,0,.06);
    }

    /* ===== CARD ANAK ===== */
    .anak-card {
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        transition: all .25s ease;
    }

    .anak-card:hover {
        border-color: #198754;
        box-shadow: 0 14px 36px rgba(0,0,0,.12);
        transform: translateY(-3px);
    }

    /* ===== AVATAR ===== */
    .avatar-anak {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: 22px;
        color: #fff;
        flex-shrink: 0;
    }

    .avatar-l { background: linear-gradient(135deg, #2563eb, #1d4ed8); }
    .avatar-p { background: linear-gradient(135deg, #db2777, #be185d); }
    .avatar-u { background: #9ca3af; }

    /* ===== BADGE ===== */
    .badge-soft {
        background: #ecfdf5;
        color: #065f46;
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        margin-top: 6px;
    }

    /* ===== MODAL ===== */
    .modal-content {
        border-radius: 18px;
    }

    .modal-header {
        background: #f0fdf4;
        border-bottom: 1px solid #d1fae5;
    }

    .modal-title {
        color: #065f46;
    }
</style>

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1 text-success">
            <i class="bi bi-people-fill me-1"></i>
            Data Anak Saya
        </h4>
        <div class="text-muted small">
            Informasi data anak yang terdaftar pada akun Anda di Posyandu Anak & Balita Mugi Lestari
        </div>
    </div>

    {{-- SUMMARY --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="summary-card p-3">
                <div class="text-muted small">Total Anak</div>
                <div class="fw-bold fs-4">{{ $totalAnak }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="summary-card p-3">
                <div class="text-muted small">Laki-laki</div>
                <div class="fw-bold fs-4 text-primary">{{ $totalLaki }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="summary-card p-3">
                <div class="text-muted small">Perempuan</div>
                <div class="fw-bold fs-4 text-danger">{{ $totalPerem }}</div>
            </div>
        </div>
    </div>

    {{-- DATA --}}
    @if($anaks->isEmpty())
        <div class="alert alert-light border-start border-success border-4 small">
            Belum terdapat data anak yang terdaftar pada akun ini.
            Silakan menghubungi petugas Posyandu untuk proses pendaftaran.
        </div>
    @else
        <div class="row g-4">
            @foreach($anaks as $anak)
                @php
                    $jkText = $anak->jenis_kelamin === 'L'
                        ? 'Laki-laki'
                        : ($anak->jenis_kelamin === 'P' ? 'Perempuan' : '-');

                    $avatarClass = $anak->jenis_kelamin === 'L'
                        ? 'avatar-l'
                        : ($anak->jenis_kelamin === 'P' ? 'avatar-p' : 'avatar-u');

                   $umurText = '-';
if (!empty($anak->tanggal_lahir)) {
    try {
        $diff = \Carbon\Carbon::parse($anak->tanggal_lahir)->diff(now());
        $umurText = trim(
            ($diff->y ? $diff->y . ' tahun ' : '') .
            ($diff->m ? $diff->m . ' bulan' : '')
        );
    } catch (\Exception $e) {
        $umurText = '-';
    }
}

                @endphp

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card anak-card h-100">
                        <div class="card-body">
                            <div class="d-flex gap-3 align-items-start">
                                <div class="avatar-anak {{ $avatarClass }}">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div class="flex-grow-1">
                                    <div class="fw-bold fs-6">
                                        {{ $anak->nama_lengkap ?? '-' }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ $jkText }} • {{ $umurText }}
                                    </div>

                                    <span class="badge-soft">
                                        NIK: {{ $anak->nik ?? '-' }}
                                    </span>

                                    @if(!empty($anak->alamat))
                                        <div class="text-muted small mt-2">
                                            <i class="bi bi-geo-alt-fill me-1"></i>
                                            {{ $anak->alamat }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0">
                            <button
                                class="btn btn-success btn-sm w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#detailAnak{{ $anak->id }}">
                                <i class="bi bi-clipboard-data me-1"></i>
                                Lihat Detail Anak
                            </button>
                        </div>
                    </div>
                </div>

                {{-- MODAL --}}
                <div class="modal fade" id="detailAnak{{ $anak->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-md">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">
                                    Detail Data Anak
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body small">
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td class="text-muted">Nama Lengkap</td>
                                        <td class="fw-semibold">{{ $anak->nama_lengkap }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">NIK</td>
                                        <td>{{ $anak->nik ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Jenis Kelamin</td>
                                        <td>{{ $jkText }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Tanggal Lahir</td>
                                        <td>{{ $anak->tanggal_lahir ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Umur</td>
                                        <td>{{ $umurText }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Alamat</td>
                                        <td>{{ $anak->alamat ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Catatan</td>
                                        <td>{{ $anak->keterangan ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- END MODAL --}}
            @endforeach
        </div>
    @endif

</div>
@endsection
