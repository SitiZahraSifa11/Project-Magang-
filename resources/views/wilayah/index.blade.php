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

    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0">

            <thead class="thead-light">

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
                        <div class="d-flex flex-wrap" style="gap: 0.35rem;">
                        <a href="{{ route('wilayah.edit', $wilayah->id) }}"
                           class="btn btn-warning btn-sm"
                           aria-label="Edit wilayah {{ $wilayah->nama_wilayah }}">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                        </a>

                        <form action="{{ route('wilayah.destroy',$wilayah->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    aria-label="Hapus wilayah {{ $wilayah->nama_wilayah }}"
                                    onclick="return confirm('Yakin ingin menghapus?')">

                                <i class="fas fa-trash" aria-hidden="true"></i>

                            </button>

                        </form>
                        </div>
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5" class="text-center py-4 text-muted">
                        Belum ada data wilayah. Tambahkan wilayah baru menggunakan formulir di atas.
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>
        </div>
    </div>

</div>

@stop