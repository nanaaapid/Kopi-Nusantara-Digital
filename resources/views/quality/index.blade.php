
@extends('layouts.app')

@section('title', 'Pemeriksaan Mutu')

@section('content')

<h3>Pemeriksaan Mutu Kopi</h3>

<div class="card mb-4">
    <div class="card-body">

        <form method="POST" action="{{ route('quality.store') }}">
            @csrf

            <div class="row g-3">

                <div class="col-md-5">
                    <label>Transaksi</label>
                    <select name="transaction_id" class="form-select" required>
                        @foreach($transactions as $transaction)
                            <option value="{{ $transaction->id }}">
                                {{ $transaction->batch_code }}
                                - {{ $transaction->farmer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Kadar Air (%)</label>
                    <input type="number" step="0.01"
                           name="moisture_percent" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label>Cacat (%)</label>
                    <input type="number" step="0.01"
                           name="defect_percent" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label>Grade</label>
                    <select name="grade" class="form-select">
                        <option>Grade A</option>
                        <option>Grade B</option>
                        <option>Grade C</option>
                    </select>
                </div>

            </div>

            <button class="btn btn-dark mt-3">Simpan Pemeriksaan</button>

        </form>

    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Batch</th>
                    <th>Petani</th>
                    <th>Kadar Air</th>
                    <th>Cacat</th>
                    <th>Grade</th>
                </tr>
            </thead>

            <tbody>
                @foreach($checks as $item)
                <tr>
                    <td>{{ $item->transaction->batch_code }}</td>
                    <td>{{ $item->transaction->farmer->name }}</td>
                    <td>{{ $item->moisture_percent }}%</td>
                    <td>{{ $item->defect_percent }}%</td>
                    <td>{{ $item->grade }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
