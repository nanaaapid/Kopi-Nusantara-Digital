
@extends('layouts.app')

@section('title', 'Data Petani')

@section('content')

<h3>Data Petani</h3>
<p class="text-muted">Kelola data petani KopiNusantara.</p>

<div class="card mb-4">
    <div class="card-header bg-white">Tambah Petani</div>
    <div class="card-body">

        <form method="POST" action="{{ route('farmers.store') }}">
            @csrf

            <div class="row g-3">

                <div class="col-md-3">
                    <label>Kode Petani</label>
                    <input name="farmer_code" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label>Nama</label>
                    <input name="name" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label>Nomor HP</label>
                    <input name="phone" class="form-control">
                </div>

                <div class="col-md-2">
                    <label>Desa</label>
                    <input name="village" class="form-control">
                </div>

                <div class="col-md-2">
                    <label>Wilayah</label>
                    <select name="region" class="form-select" required>
                        <option value="Aceh">Aceh</option>
                        <option value="Toraja">Toraja</option>
                        <option value="Flores">Flores</option>
                    </select>
                </div>

            </div>

            <button class="btn btn-dark mt-3">Tambah Petani</button>

        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">Daftar Petani</div>

    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Nomor HP</th>
                    <th>Desa</th>
                    <th>Wilayah</th>
                    <th>Panen</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($farmers as $farmer)
                <tr>
                    <td>{{ $farmer->farmer_code }}</td>
                    <td>{{ $farmer->name }}</td>
                    <td>{{ $farmer->phone }}</td>
                    <td>{{ $farmer->village }}</td>
                    <td>{{ $farmer->region }}</td>
                    <td>{{ $farmer->harvests_count }}</td>
                    <td>
                        <a href="{{ route('farmers.edit',$farmer) }}"
                           class="btn btn-sm btn-warning">Edit</a>

                        <form method="POST"
                              action="{{ route('farmers.destroy',$farmer) }}"
                              class="d-inline"
                              onsubmit="return confirm('Hapus petani?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection
