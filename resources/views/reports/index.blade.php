
@extends('layouts.app')

@section('title', 'Laporan - KopiNusantara')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="page-title">Laporan KopiNusantara</h2>

        <p class="page-subtitle">
            Ringkasan aktivitas dan performa pengelolaan kopi.
        </p>
    </div>

    <button onclick="window.print()" class="btn btn-soft">
        <i class="bi bi-printer me-1"></i> Cetak Laporan
    </button>

</div>


<!-- STATISTIK -->
<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon icon-brown">
                <i class="bi bi-people"></i>
            </div>

            <div class="stat-label">Total Petani</div>

            <div class="stat-value">
                {{ number_format($totalFarmers) }}
            </div>
        </div>
    </div>


    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon icon-green">
                <i class="bi bi-receipt"></i>
            </div>

            <div class="stat-label">Total Transaksi</div>

            <div class="stat-value">
                {{ number_format($totalTransactions) }}
            </div>
        </div>
    </div>


    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon icon-yellow">
                <i class="bi bi-box-seam"></i>
            </div>

            <div class="stat-label">Total Berat Kopi</div>

            <div class="stat-value">
                {{ number_format($totalWeight,1,',','.') }}
                <span style="font-size:13px;">kg</span>
            </div>
        </div>
    </div>


    <div class="col-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-icon icon-purple">
                <i class="bi bi-wallet2"></i>
            </div>

            <div class="stat-label">Nilai Transaksi</div>

            <div class="stat-value" style="font-size:19px;">
                Rp {{ number_format($totalValue,0,',','.') }}
            </div>
        </div>
    </div>

</div>


<!-- GRAFIK -->
<div class="row g-3 mb-4">

    <div class="col-lg-8">

        <div class="card h-100">

            <div class="card-header">
                <div class="section-heading">
                    Perkembangan Nilai Transaksi
                </div>

                <div class="section-description">
                    Nilai pembelian kopi selama enam bulan terakhir
                </div>
            </div>

            <div class="card-body">
                <canvas id="reportMonthlyChart" height="115"></canvas>
            </div>

        </div>

    </div>


    <div class="col-lg-4">

        <div class="card h-100">

            <div class="card-header">
                <div class="section-heading">
                    Status Pembayaran
                </div>

                <div class="section-description">
                    Perbandingan transaksi lunas dan belum dibayar
                </div>
            </div>

            <div class="card-body">
                <canvas id="reportPaymentChart"></canvas>
            </div>

        </div>

    </div>

</div>


<!-- GRADE KOPI -->
<div class="row g-3 mb-4">

    <div class="col-lg-5">

        <div class="card h-100">

            <div class="card-header">
                <div class="section-heading">
                    Hasil Pemeriksaan Mutu
                </div>

                <div class="section-description">
                    Jumlah batch berdasarkan grade
                </div>
            </div>

            <div class="card-body">
                <canvas id="qualityChart"></canvas>
            </div>

        </div>

    </div>


    <div class="col-lg-7">

        <div class="card h-100">

            <div class="card-header">
                <div class="section-heading">
                    Ringkasan Wilayah
                </div>

                <div class="section-description">
                    Perbandingan kegiatan pembelian kopi
                </div>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Wilayah</th>
                                <th>Transaksi</th>
                                <th>Berat</th>
                                <th>Nilai</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($regions as $region)

                            <tr>
                                <td class="fw-semibold">
                                    {{ $region->region }}
                                </td>

                                <td>
                                    {{ $region->total_transactions }}
                                </td>

                                <td>
                                    {{ number_format($region->total_weight,1,',','.') }} kg
                                </td>

                                <td>
                                    Rp {{ number_format($region->total_value,0,',','.') }}
                                </td>
                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>


<div class="text-center text-muted small mt-4">
    <i class="bi bi-info-circle me-1"></i>
    Data laporan diperbarui berdasarkan transaksi yang tersimpan di database.
</div>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// NILAI TRANSAKSI
new Chart(document.getElementById('reportMonthlyChart'), {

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
            pointRadius: 4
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

                ticks: {
                    callback: value => 'Rp ' + value.toLocaleString('id-ID')
                }
            },

            x: {
                grid: { display: false }
            }
        }
    }

});


// PEMBAYARAN
new Chart(document.getElementById('reportPaymentChart'), {

    type: 'doughnut',

    data: {
        labels: ['Lunas', 'Belum Dibayar'],

        datasets: [{
            data: [{{ $paidCount }}, {{ $unpaidCount }}],

            backgroundColor: ['#829777','#dfb978'],
            borderWidth: 0
        }]
    },

    options: {
        cutout: '70%',

        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }

});


// GRADE KOPI
new Chart(document.getElementById('qualityChart'), {

    type: 'doughnut',

    data: {
        labels: @json($gradeLabels),

        datasets: [{
            data: @json($gradeValues),

            backgroundColor: ['#829777','#d4ad79','#b87865','#a7a0b7'],
            borderWidth: 0
        }]
    },

    options: {
        cutout: '65%',

        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }

});

</script>

@endpush
