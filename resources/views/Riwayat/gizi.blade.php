@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Pantau Gizi Anak</h4>
</div>

@if($gizi && count($gizi))
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-success">
                <tr>
                    <th>Nama Anak</th>
                    <th>Umur</th>
                    <th>BB (kg)</th>
                    <th>TB (cm)</th>
                    <th>Status Gizi (BB/U)</th>
                    <th>Status Gizi (TB/U)</th>
                    <th>Status Gizi (BB/TB)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gizi as $g)
                    <tr>
                        {{-- NAMA ANAK --}}
                        <td>{{ $g->nama_anak ?? '-' }}</td>

                        {{-- UMUR: kalau numeric → hitung tahun/bulan, kalau bukan → tampilkan apa adanya --}}
                        <td>
                            @php $usiaVal = $g->usia; @endphp

                            @if(is_null($usiaVal))
                                -
                            @elseif(is_numeric($usiaVal))
                                @php
                                    $totalBulan = (int) $usiaVal;
                                    $tahun = intdiv($totalBulan, 12);
                                    $bulan = $totalBulan % 12;
                                @endphp

                                @if($tahun > 0)
                                    {{ $tahun }} tahun
                                @endif

                                @if($bulan > 0)
                                    {{ $tahun > 0 ? ' ' : '' }}{{ $bulan }} bulan
                                @endif

                                @if($tahun === 0 && $bulan === 0)
                                    0 bulan
                                @endif
                            @else
                                {{ $usiaVal }} {{-- misal: "2 tahun 3 bulan" dari kolom umur --}}
                            @endif
                        </td>

                        {{-- BB & TB --}}
                        <td>{{ $g->bb !== null ? number_format($g->bb, 1) : '-' }}</td>
                        <td>{{ $g->tb !== null ? number_format($g->tb, 1) : '-' }}</td>

                        {{-- STATUS GIZI (pakai badge biar cepat kebaca) --}}
                        <td>
                            @php $sbbu = $g->status_bbu ?? '-'; @endphp
                            @if(str_contains($sbbu, 'Baik'))
                                <span class="badge bg-success">{{ $sbbu }}</span>
                            @elseif(str_contains($sbbu, 'Kurang') || str_contains($sbbu, 'Buruk'))
                                <span class="badge bg-danger">{{ $sbbu }}</span>
                            @elseif(str_contains($sbbu, 'Lebih'))
                                <span class="badge bg-warning text-dark">{{ $sbbu }}</span>
                            @else
                                {{ $sbbu }}
                            @endif
                        </td>

                        <td>
                            @php $stbu = $g->status_tbu ?? '-'; @endphp
                            @if(str_contains($stbu, 'Normal'))
                                <span class="badge bg-success">{{ $stbu }}</span>
                            @elseif(str_contains($stbu, 'Pendek') || str_contains($stbu, 'Sangat'))
                                <span class="badge bg-danger">{{ $stbu }}</span>
                            @else
                                {{ $stbu }}
                            @endif
                        </td>

                        <td>
                            @php $sbbtb = $g->status_bbtb ?? '-'; @endphp
                            @if(str_contains($sbbtb, 'Baik') || str_contains($sbbtb, 'Normal'))
                                <span class="badge bg-success">{{ $sbbtb }}</span>
                            @elseif(str_contains($sbbtb, 'Kurang') || str_contains($sbbtb, 'Buruk'))
                                <span class="badge bg-danger">{{ $sbbtb }}</span>
                            @elseif(str_contains($sbbtb, 'Lebih'))
                                <span class="badge bg-warning text-dark">{{ $sbbtb }}</span>
                            @else
                                {{ $sbbtb }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="alert alert-info">
        Belum ada data pantau gizi yang dapat ditampilkan.
    </div>
@endif
@endsection
