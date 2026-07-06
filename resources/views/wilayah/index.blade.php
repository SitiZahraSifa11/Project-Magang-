@extends('adminlte::page')

@section('title', 'Master Wilayah')

@section('content_header')
    <h1><i class="fas fa-map-marked-alt"></i> Master Wilayah</h1>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">Tambah Wilayah</h3>
    </div>

    <form action="{{ route('wilayah.store') }}" method="POST">
        @csrf

        <div class="card-body">

            <div class="row">

                <div class="col-md-3">
                    <label>Kode Wilayah</label>
                    <input type="text"
                           name="kode_wilayah"
                           class="form-control"
                           placeholder="Contoh : W001"
                           required>
                </div>

                <div class="col-md-4">
                    <label>Nama Wilayah</label>
                    <input type="text"
                           name="nama_wilayah"
                           class="form-control"
                           placeholder="Nama Wilayah"
                           required>
                </div>

                <div class="col-md-5">
                    <label>Keterangan</label>
                    <input type="text"
                           name="keterangan"
                           class="form-control"
                           placeholder="Keterangan">
                </div>

            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-primary">
                <i class="fas fa-save"></i>
                Simpan
            </button>

        </div>

    </form>

</div>

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            Daftar Wilayah
        </h3>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

            <tr>

                <th width="50">No</th>
                <th width="120">Kode</th>
                <th>Nama Wilayah</th>
                <th>Keterangan</th>
                <th width="150">Aksi</th>

            </tr>

            </thead>

            <tbody>

            @forelse($wilayahs as $wilayah)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $wilayah->kode_wilayah }}</td>

                    <td>{{ $wilayah->nama_wilayah }}</td>

                    <td>{{ $wilayah->keterangan }}</td>

                    <td>

                        <button class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </button>

                        <form action="{{ route('wilayah.destroy',$wilayah->id) }}"
                              method="POST"
                              style="display:inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus?')">

                                <i class="fas fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5" class="text-center">

                        Belum ada data wilayah.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop