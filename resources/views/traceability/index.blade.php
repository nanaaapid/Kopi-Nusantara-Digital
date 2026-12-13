@extends('layouts.app')
@section('title', 'Traceability Kopi')
@section('content')

<div class="mb-4">
    <h2 class="page-title">Coffee Traceability</h2>

    <p class="page-subtitle">
        Telusuri asal kopi berdasarkan kode batch.
    </p>
</div>

<div class="card mb-4">
    <div class="card-body">

        <form method="GET"
              action="{{ route('traceability.index') }}"
              class="d-flex gap-2">

            <input type="text"
                   name="code"
                   class="form-control"
                   value="{{ request('code') }}"
                   placeholder="Masukkan kode batch kopi">

            <button class="btn btn-coffee">
                <i class="bi bi-search me-1"></i>
                Cari
            </button>

        </form>

    </div>
</div>

<div class="row g-3">

    @forelse($batches as $item)

    <div class="col-md-6 col-xl-4">

        <div class="card h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <span class="badge bg-light text-dark">
                        {{ $item->batch_code }}
                    </span>

                    <i class="bi bi-qr-code fs-4 text-secondary"></i>

                </div>

                <h5 class="fw-bold mt-3">
                    {{ $item->farmer->name }}
                </h5>

                <p class="text-muted small">
                    {{ $item->farmer->village }},
                    {{ $item->farmer->region }}
                </p>

                <div class="row g-2 mb-3">

                    <div class="col-6">
                        <div class="bg-light rounded-3 p-2">
                            <small class="text-muted">Berat</small>
                            <div class="fw-semibold">
                                {{ $item->weight_kg }} kg
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="bg-light rounded-3 p-2">
                            <small class="text-muted">Grade</small>
                            <div class="fw-semibold">
                                {{ $item->qualityCheck?->grade ?? '-' }}
                            </div>
                        </div>
                    </div>

                </div>

                <a href="{{ route('traceability.public', $item->batch_code) }}"
                   target="_blank"
                   class="btn btn-coffee w-100">

                    Lihat Detail dan QR
                    <i class="bi bi-arrow-up-right ms-1"></i>

                </a>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                Belum ada batch kopi yang tersedia.
            </div>
        </div>
    </div>

    @endforelse

</div>

@endsection
