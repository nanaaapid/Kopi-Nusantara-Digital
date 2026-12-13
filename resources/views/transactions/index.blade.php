
@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')

<h3>Transaksi Pembelian Kopi</h3>

@if(in_array(auth()->user()->role,['admin','petugas']))
<div class="card mb-4">
    <div class="card-header bg-white">Tambah Transaksi</div>
    <div class="card-body">

        <form method="POST" action="{{ route('transactions.store') }}">
            @csrf

            <div class="row g-3">

                <div class="col-md-5">
                    <label>Data Panen</label>
                    <select name="harvest_id" class="form-select" required>
                        @foreach($harvests as $harvest)
                            <option value="{{ $harvest->id }}">
                                {{ $harvest->farmer->name }}
                                - {{ $harvest->weight_kg }} kg
                                - {{ $harvest->harvest_date }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Tanggal Transaksi</label>
                    <input type="date" name="transaction_date"
                           class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Harga per kg</label>
                    <input type="number" name="price_per_kg"
                           class="form-control" required>
                </div>

            </div>

            <button class="btn btn-dark mt-3">Simpan Transaksi</button>

        </form>

    </div>
</div>
@endif

<div class="card">
    <div class="card-header bg-white">Daftar Transaksi</div>

    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Batch</th>
                    <th>Petani</th>
                    <th>Tanggal</th>
                    <th>Berat</th>
                    <th>Harga/kg</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach($transactions as $item)
                <tr>
                    <td>{{ $item->batch_code }}</td>
                    <td>{{ $item->farmer->name }}</td>
                    <td>{{ $item->transaction_date }}</td>
                    <td>{{ $item->weight_kg }} kg</td>
                    <td>Rp {{ number_format($item->price_per_kg,0,',','.') }}</td>
                    <td>Rp {{ number_format($item->total_amount,0,',','.') }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection
