@extends('layouts.app')
@section('title', 'Monitoring MOV')
@section('content')

<div class="mb-4">
    <h2 class="page-title">MOV Performance</h2>
    <p class="page-subtitle">
        Monitoring pencapaian manfaat organisasi KopiNusantara.
    </p>
</div>

<div class="row g-3">

@foreach($indicators as $item)

@php
    $measured = !is_null($item->actual_value);

    $achieved = $measured && (
        $item->target_operator === '<='
            ? $item->actual_value <= $item->target_value
            : $item->actual_value >= $item->target_value
    );
@endphp

<div class="col-lg-6">

    <div class="card h-100">

        <div class="card-body">

            <div class="d-flex justify-content-between gap-2">

                <div>
                    <div class="section-heading">
                        {{ $item->indicator_name }}
                    </div>

                    <div class="section-description">
                        {{ $item->measurement_period }}
                    </div>
                </div>

                @if(!$measured)
                    <span class="badge bg-secondary align-self-start">
                        Belum diukur
                    </span>
                @elseif($achieved)
                    <span class="badge bg-success align-self-start">
                        Tercapai
                    </span>
                @else
                    <span class="badge bg-warning text-dark align-self-start">
                        Belum tercapai
                    </span>
                @endif

            </div>

            <div class="row mt-4">

                <div class="col-4">
                    <div class="text-muted small">Baseline</div>

                    <h5 class="fw-bold mt-2">
                        {{ $item->baseline_value !== null
                            ? number_format($item->baseline_value,2)
                            : '-' }}
                        <small>{{ $item->unit }}</small>
                    </h5>
                </div>

                <div class="col-4">
                    <div class="text-muted small">Target</div>

                    <h5 class="fw-bold mt-2 text-success">
                        {{ $item->target_operator }}
                        {{ number_format($item->target_value,2) }}
                        <small>{{ $item->unit }}</small>
                    </h5>
                </div>

                <div class="col-4">
                    <div class="text-muted small">Realisasi</div>

                    <h5 class="fw-bold mt-2">
                        {{ $measured
                            ? number_format($item->actual_value,2)
                            : '-' }}
                        <small>{{ $item->unit }}</small>
                    </h5>
                </div>

            </div>

            @if(auth()->user()->role === 'admin')

            <hr>

            <form method="POST"
                  action="{{ route('mov.update',$item) }}">

                @csrf
                @method('PUT')

                <label class="form-label">
                    Input Realisasi Pengukuran
                </label>

                <div class="input-group">

                    <input type="number" step="0.01"
                           name="actual_value"
                           class="form-control"
                           value="{{ $item->actual_value }}"
                           placeholder="Masukkan hasil pengukuran"
                           required>

                    <button class="btn btn-coffee">
                        Simpan
                    </button>

                </div>

            </form>

            @endif

            @if($item->notes)
                <p class="text-muted small mt-3 mb-0">
                    {{ $item->notes }}
                </p>
            @endif

        </div>

    </div>

</div>

@endforeach

</div>

<div class="alert alert-info mt-4">
    <i class="bi bi-info-circle me-1"></i>
    Nilai realisasi harus berasal dari hasil pengukuran dan evaluasi.
    Data yang belum diukur tidak dianggap sebagai pencapaian MOV.
</div>

@endsection
