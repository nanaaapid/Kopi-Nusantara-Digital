
@extends('layouts.app')

@section('title', 'Edit Petani')

@section('content')

<h3>Edit Data Petani</h3>

<div class="card">
    <div class="card-body">

        <form method="POST" action="{{ route('farmers.update',$farmer) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Petani</label>
                <input name="farmer_code" class="form-control"
                       value="{{ $farmer->farmer_code }}" required>
            </div>

            <div class="mb-3">
                <label>Nama</label>
                <input name="name" class="form-control"
                       value="{{ $farmer->name }}" required>
            </div>

            <div class="mb-3">
                <label>Nomor HP</label>
                <input name="phone" class="form-control"
                       value="{{ $farmer->phone }}">
            </div>

            <div class="mb-3">
                <label>Desa</label>
                <input name="village" class="form-control"
                       value="{{ $farmer->village }}">
            </div>

            <div class="mb-3">
                <label>Wilayah</label>
                <select name="region" class="form-select">
                    @foreach(['Aceh','Toraja','Flores'] as $region)
                        <option value="{{ $region }}"
                            @selected($farmer->region === $region)>
                            {{ $region }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-dark">Simpan Perubahan</button>
            <a href="{{ route('farmers.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@endsection
