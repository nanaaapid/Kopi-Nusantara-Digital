@extends('layouts.app')
@section('title', 'Stok dan Distribusi')
@section('content')

<div class="mb-4">
    <h2 class="page-title">Stok dan Distribusi Kopi</h2>
    <p class="page-subtitle">
        Pantau persediaan kopi dan aktivitas pengiriman berdasarkan batch.
    </p>
</div>

@php
    $totalStock = $inventories->sum('quantity_available_kg');
    $totalIncoming = $inventories->sum('quantity_in_kg');
    $totalSent = $totalIncoming - $totalStock;
@endphp

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card stat-card">
            <div class="stat-icon icon-brown">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-label">Total Stok Masuk</div>
            <div class="stat-value">
                {{ number_format($totalIncoming,1) }} kg
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card">
            <div class="stat-icon icon-green">
                <i class="bi bi-boxes"></i>
            </div>
            <div class="stat-label">Stok Tersedia</div>
            <div class="stat-value">
                {{ number_format($totalStock,1) }} kg
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card">
            <div class="stat-icon icon-yellow">
                <i class="bi bi-truck"></i>
            </div>
            <div class="stat-label">Total Didistribusikan</div>
            <div class="stat-value">
                {{ number_format($totalSent,1) }} kg
            </div>
        </div>
    </div>

</div>

@if(in_array(auth()->user()->role,['admin','petugas']))

<div class="card mb-4">

    <div class="card-header">
        <div class="section-heading">Catat Distribusi</div>
        <div class="section-description">
            Pengiriman kopi kepada eksportir atau tujuan distribusi.
        </div>
    </div>

    <div class="card-body">

        <form action="{{ route('distributions.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Batch Kopi</label>

                    <select name="inventory_id" class="form-select" required>
                        @foreach($inventories as $item)
                            @if($item->quantity_available_kg > 0)
                            <option value="{{ $item->id }}">
                                {{ $item->transaction->batch_code }}
                                - {{ $item->quantity_available_kg }} kg tersedia
                            </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tujuan Distribusi</label>
                    <input type="text" name="destination"
                           class="form-control"
                           placeholder="Contoh: Gudang Ekspor Surabaya"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Penerima</label>
                    <input type="text" name="recipient"
                           class="form-control"
                           placeholder="Nama penerima"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Pengiriman</label>
                    <input type="date" name="dispatch_date"
                           class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jumlah (kg)</label>
                    <input type="number" step="0.01"
                           min="0.01" name="quantity_kg"
                           class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Catatan</label>
                    <input type="text" name="notes"
                           class="form-control"
                           placeholder="Keterangan tambahan">
                </div>

            </div>

            <button class="btn btn-coffee mt-3">
                <i class="bi bi-truck me-1"></i>
                Simpan Distribusi
            </button>

        </form>

    </div>

</div>

@endif

<div class="card">

    <div class="card-header">
        <div class="section-heading">Persediaan Berdasarkan Batch</div>
    </div>

    <div class="table-responsive">

        <table class="table table-hover">

            <thead>
                <tr>
                    <th>Kode Batch</th>
                    <th>Petani</th>
                    <th>Wilayah</th>
                    <th>Stok Masuk</th>
                    <th>Stok Tersedia</th>
                    <th>Grade</th>
                </tr>
            </thead>

            <tbody>

                @forelse($inventories as $item)

                <tr>
                    <td class="fw-semibold">
                        {{ $item->transaction->batch_code }}
                    </td>

                    <td>
                        {{ $item->transaction->farmer->name }}
                    </td>

                    <td>
                        {{ $item->transaction->farmer->region }}
                    </td>

                    <td>
                        {{ number_format($item->quantity_in_kg,1) }} kg
                    </td>

                    <td>
                        <span class="badge bg-success">
                            {{ number_format($item->quantity_available_kg,1) }} kg
                        </span>
                    </td>

                    <td>
                        {{ $item->transaction->qualityCheck?->grade ?? 'Belum diperiksa' }}
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        Belum ada data stok.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
