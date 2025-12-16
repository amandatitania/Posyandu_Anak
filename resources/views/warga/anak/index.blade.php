{{-- resources/views/warga/anak/index.blade.php --}}
@extends('layouts.warga')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <div>
            <h4 class="fw-bold mb-0">
                <i class="bi bi-people text-success me-1"></i> Data Anak Saya
            </h4>
            <div class="text-muted small">
                Daftar anak yang terdaftar pada akun Anda di Posyandu Anak & Balita Mugi Lestari.
            </div>
        </div>
    </div>

    {{-- Ringkasan singkat --}}
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="border rounded-3 p-2 bg-white shadow-sm small">
                <div class="text-muted">Total Anak</div>
                <div class="fw-bold fs-5">{{ $totalAnak }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="border rounded-3 p-2 bg-white shadow-sm small">
                <div class="text-muted">Laki-laki</div>
                <div class="fw-bold fs-5">{{ $totalLaki }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="border rounded-3 p-2 bg-white shadow-sm small">
                <div class="text-muted">Perempuan</div>
                <div class="fw-bold fs-5">{{ $totalPerem }}</div>
            </div>
        </div>
    </div>

    @if($anaks->isEmpty())
        <div class="alert alert-light border small">
            Belum ada data anak yang terdaftar. Silakan hubungi petugas Posyandu untuk pendaftaran data anak.
        </div>
    @else
        <div class="row g-3">
            @foreach($anaks as $anak)
                @php
                    $jkText = $anak->jenis_kelamin === 'L' ? 'Laki-laki' : ($anak->jenis_kelamin === 'P' ? 'Perempuan' : '-');

                    $umurText = '-';
                    if (!empty($anak->tanggal_lahir)) {
                        try {
                            $umur = \Illuminate\Support\Carbon::parse($anak->tanggal_lahir)->age;
                            $umurText = $umur . ' tahun';
                        } catch (\Exception $e) {
                            $umurText = '-';
                        }
                    }
                @endphp

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width:44px;height:44px;border-radius:14px;background:#ecfdf5;display:grid;place-items:center">
                                    <i class="bi bi-person-fill text-success fs-4"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">{{ $anak->nama_lengkap ?? '-' }}</div>
                                    <div class="small text-muted">
                                        {{ $jkText }} • Umur: {{ $umurText }}
                                    </div>
                                    @if(!empty($anak->nik))
                                        <div class="small text-muted mt-1">
                                            NIK: {{ $anak->nik }}
                                        </div>
                                    @endif

                                    @if(!empty($anak->alamat))
                                        <div class="small text-muted mt-1">
                                            <i class="bi bi-geo-alt-fill me-1"></i>{{ $anak->alamat }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @if(!empty($anak->keterangan))
                            <div class="card-footer small text-muted">
                                Catatan: {{ $anak->keterangan }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
