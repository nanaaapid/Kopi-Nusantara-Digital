
@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')

<h3>Pembayaran Petani</h3>

@if(in_array(auth()->user()->role,['admin','petugas']))
<div class="card mb-4">
    <div class="card-header bg-white">Catat Pembayaran</div>
    <div class="card-body">

        <form method="POST" action="{{ route('payments.store') }}">
            @csrf

            <div class="row g-3">

                <div class="col-md-5">
                    <label>Transaksi</label>
                    <select name="transaction_id" class="form-select" required>
                        @foreach($transactions as $transaction)
                            @php
                                $remaining = $transaction->total_amount -
                                    $transaction->payments->sum('amount');
                            @endphp

                            @if($remaining > 0)
                            <option value="{{ $transaction->id }}">
                                {{ $transaction->batch_code }}
                                - {{ $transaction->farmer->name }}
                                - Sisa Rp {{ number_format($remaining,0,',','.') }}
                            </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Jumlah Pembayaran</label>
                    <input type="number" name="amount"
                           class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label>Tanggal</label>
                    <input type="date" name="payment_date"
                           class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label>Metode</label>
                    <select name="method" class="form-select">
                        <option>Transfer</option>
                        <option>Tunai</option>
                    </select>
                </div>

            </div>

            <button class="btn btn-dark mt-3">Simpan Pembayaran</button>

        </form>
    </div>
</div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Batch</th>
                    <th>Petani</th>
                    <th>Total</th>
                    <th>Sudah Dibayar</th>
                    <th>Sisa</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach($transactions as $item)
                    @php
                        $paid = $item->payments->sum('amount');
                        $remaining = $item->total_amount - $paid;
                    @endphp

                    <tr>
                        <td>{{ $item->batch_code }}</td>
                        <td>{{ $item->farmer->name }}</td>
                        <td>Rp {{ number_format($item->total_amount,0,',','.') }}</td>
                        <td>Rp {{ number_format($paid,0,',','.') }}</td>
                        <td>Rp {{ number_format($remaining,0,',','.') }}</td>
                        <td>{{ $item->status }}</td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection
