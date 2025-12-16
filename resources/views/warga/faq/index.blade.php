@extends('layouts.warga')

@section('content')
<div class="container-fluid">

    <div class="mb-3">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-question-circle text-success me-1"></i> FAQ & Bantuan
        </h4>
        <div class="text-muted small">
            Pertanyaan yang sering diajukan seputar layanan Posyandu Anak & Balita Mugi Lestari.
        </div>
    </div>

    @if($faq->isEmpty())
        <div class="alert alert-light border">
            Belum ada FAQ yang tersedia. Silakan hubungi petugas Posyandu jika membutuhkan bantuan.
        </div>
    @else
        <div class="accordion" id="faqAccordion">
            @foreach($faq as $index => $item)
                @php
                    $headingId = 'faqHeading'.$index;
                    $collapseId = 'faqCollapse'.$index;
                @endphp

                <div class="accordion-item">
                    <h2 class="accordion-header" id="{{ $headingId }}">
                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#{{ $collapseId }}"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-controls="{{ $collapseId }}">
                            {{ $item->pertanyaan ?? $item->judul ?? 'Pertanyaan' }}
                        </button>
                    </h2>
                    <div id="{{ $collapseId }}"
                         class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                         aria-labelledby="{{ $headingId }}"
                         data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            {!! nl2br(e($item->jawaban ?? $item->isi ?? '')) !!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
