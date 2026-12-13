
@extends('layouts.app')

@section('title', 'Dashboard - KopiNusantara')

@section('content')

<!-- HERO SECTION -->
<div class="hero-section mb-4">

    <div class="hero-decoration"></div>

    <div class="position-relative" style="z-index:2; max-width:700px;">

        <span class="hero-tag">
            <i class="bi bi-stars me-1"></i>
            COFFEE MANAGEMENT PLATFORM
        </span>

        <h1 class="hero-title mt-4">
            Mengelola Kopi,<br>
            dari Kebun hingga Ekspor.
        </h1>

        <p class="hero-description mt-3">
            Halo, {{ auth()->user()->name }}!
            Pantau aktivitas petani, hasil panen, transaksi,
            dan kualitas kopi KopiNusantara dalam satu platform.
        </p>

        @if(in_array(auth()->user()->role,['admin','petugas']))
            <a href="{{ route('farmers.index') }}" class="btn btn-coffee mt-2">
                Kelola Petani <i class="bi bi-arrow-right ms-2"></i>
            </a>
        @endif

    </div>

    <i class="bi bi-cup-hot-fill hero-coffee"></i>

</div>


<!-- STATISTIK -->
<div class="row g-3 mb-4">

    @if(in_array(auth()->user()->role,['admin','petugas']))
    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div class="d-flex justify-content-between">
                <div class="stat-icon icon-brown">
                    <i class="bi bi-people"></i>
                </div>
                <span class="text-muted small">Petani</span>
            </div>

            <div class="stat-label">Total Petani</div>
            <div class="stat-value">{{ number_format($totalFarmers) }}</div>
        </div>
    </div>
    @endif

    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div class="d-flex justify-content-between">
                <div class="stat-icon icon-green">
                    <i class="bi bi-basket"></i>
                </div>
                <span class="text-muted small">Panen</span>
            </div>

            <div class="stat-label">Catatan Panen</div>
            <div class="stat-value">{{ number_format($totalHarvests) }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div class="d-flex justify-content-between">
                <div class="stat-icon icon-yellow">
                    <i class="bi bi-receipt"></i>
                </div>
                <span class="text-muted small">Pembelian</span>
            </div>

            <div class="stat-label">Total Transaksi</div>
            <div class="stat-value">{{ number_format($totalTransactions) }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div class="d-flex justify-content-between">
                <div class="stat-icon icon-purple">
                    <i class="bi bi-box-seam"></i>
                </div>
                <span class="text-muted small">Produksi</span>
            </div>

            <div class="stat-label">Total Berat Kopi</div>
            <div class="stat-value">
                {{ number_format($totalWeight,1,',','.') }}
                <span style="font-size:13px;">kg</span>
            </div>
        </div>
    </div>

</div>


@if(in_array(auth()->user()->role,['admin','petugas']))

<!-- GRAFIK -->
<div class="row g-3 mb-4">

    <div class="col-lg-8">

        <div class="card h-100">

            <div class="card-header">
                <div class="section-heading">Perkembangan Transaksi</div>
                <div class="section-description">
                    Nilai transaksi selama enam bulan terakhir
                </div>
            </div>

            <div class="card-body">
                <canvas id="monthlyChart" height="115"></canvas>
            </div>

        </div>

    </div>


    <div class="col-lg-4">

        <div class="card h-100">

            <div class="card-header">
                <div class="section-heading">Status Pembayaran</div>
                <div class="section-description">
                    Ringkasan status transaksi
                </div>
            </div>

            <div class="card-body d-flex justify-content-center">
                <div style="width:100%;max-width:260px;">
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>

            <div class="text-center pb-3">
                <span class="badge bg-success me-2">
                    Lunas: {{ $paidCount }}
                </span>

                <span class="badge bg-warning text-dark">
                    Belum: {{ $unpaidCount }}
                </span>
            </div>

        </div>

    </div>

</div>


<!-- GRAFIK WILAYAH -->
<div class="card mb-4">

    <div class="card-header">
        <div class="section-heading">Distribusi Transaksi Wilayah</div>
        <div class="section-description">
            Perbandingan jumlah transaksi berdasarkan daerah asal petani
        </div>
    </div>

    <div class="card-body">
        <canvas id="regionChart" height="90"></canvas>
    </div>

</div>

@endif


<!-- TRANSAKSI TERBARU -->
<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <div>
            <div class="section-heading">Transaksi Terbaru</div>
            <div class="section-description">
                Aktivitas pembelian kopi yang terakhir dicatat
            </div>
        </div>

        <a href="{{ route('transactions.index') }}" class="btn btn-soft">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>

    </div>


    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Kode Batch</th>
                    <th>Nama Petani</th>
                    <th>Tanggal</th>
                    <th>Berat</th>
                    <th>Nilai Transaksi</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recent as $item)

                <tr>

                    <td>
                        <span class="fw-semibold text-dark">
                            {{ $item->batch_code }}
                        </span>
                    </td>

                    <td>{{ $item->farmer->name }}</td>

                    <td>{{ $item->transaction_date }}</td>

                    <td>{{ number_format($item->weight_kg,1,',','.') }} kg</td>

                    <td>
                        Rp {{ number_format($item->total_amount,0,',','.') }}
                    </td>

                    <td>
                        @if($item->status === 'Lunas')
                            <span class="badge bg-success">Lunas</span>
                        @else
                            <span class="badge bg-warning text-dark">
                                Belum Dibayar
                            </span>
                        @endif
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Belum ada transaksi.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection


@if(in_array(auth()->user()->role,['admin','petugas']))

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// GRAFIK TRANSAKSI BULANAN
new Chart(document.getElementById('monthlyChart'), {

    type: 'line',

    data: {
        labels: @json($monthlyLabels),

        datasets: [{
            label: 'Nilai Transaksi',
            data: @json($monthlyValues),

            borderColor: '#79583b',
            backgroundColor: 'rgba(121,88,59,.10)',

            fill: true,
            tension: .4,
            borderWidth: 3,

            pointBackgroundColor: '#79583b',
            pointRadius: 4
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: true,

        plugins: {
            legend: { display: false }
        },

        scales: {
            y: {
                beginAtZero: true,

                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                },

                grid: {
                    color: '#f1eee9'
                }
            },

            x: {
                grid: { display: false }
            }
        }
    }

});


// GRAFIK PEMBAYARAN
new Chart(document.getElementById('paymentChart'), {

    type: 'doughnut',

    data: {
        labels: ['Lunas', 'Belum Dibayar'],

        datasets: [{
            data: [{{ $paidCount }}, {{ $unpaidCount }}],

            backgroundColor: ['#829777', '#dfb978'],
            borderWidth: 0,
            hoverOffset: 5
        }]
    },

    options: {
        cutout: '72%',

        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }

});


// GRAFIK WILAYAH
new Chart(document.getElementById('regionChart'), {

    type: 'bar',

    data: {
        labels: @json($regionData->pluck('region')),

        datasets: [{
            label: 'Jumlah Transaksi',
            data: @json($regionData->pluck('total')),

            backgroundColor: ['#987657','#829777','#d4ad79'],
            borderRadius: 8,
            maxBarThickness: 65
        }]
    },

    options: {
        responsive: true,

        plugins: {
            legend: { display: false }
        },

        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            },

            x: {
                grid: { display: false }
            }
        }
    }

});

</script>

@endpush

@endif
