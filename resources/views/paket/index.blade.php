@extends('adminlte::page')

@section('title', 'Paket Internet')

@section('plugins.Datatables', true)

@section('content_header')
<h3>Master Paket Internet</h3>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">

    <div class="card-header">

        <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Paket
        </button>

    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
        <table id="paketTable" class="table table-bordered table-striped mb-0">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Paket</th>
                    <th>Bandwidth</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th width="170">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($pakets as $paket)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $paket->kode_paket }}</td>

                    <td>{{ $paket->nama_paket }}</td>

                    <td>{{ $paket->bandwidth }} Mbps</td>

                    <td>
                        Rp {{ number_format($paket->harga,0,',','.') }}
                    </td>

                    <td>

                        @if($paket->status=='Aktif')

                        <span class="badge badge-success">
                            Aktif
                        </span>

                        @else

                        <span class="badge badge-danger">
                            Nonaktif
                        </span>

                        @endif

                    </td>

                    <td>
                        <div class="d-flex flex-wrap" style="gap: 0.35rem;">
                        <button
                            type="button"
                            class="btn btn-warning btn-sm"
                            data-toggle="modal"
                            data-target="#edit{{ $paket->id }}"
                            aria-label="Edit paket {{ $paket->nama_paket }}">
                            <i class="fas fa-edit" aria-hidden="true"></i>
                            <span>Edit</span>
                        </button>

                        <form
                            action="{{ route('paket.destroy',$paket->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                                class="btn btn-danger btn-sm"
                                aria-label="Hapus paket {{ $paket->nama_paket }}">
                                <i class="fas fa-trash" aria-hidden="true"></i>
                                <span>Hapus</span>
                            </button>

                        </form>
                        </div>
                    </td>

                </tr>
                <div class="modal fade" id="edit{{ $paket->id }}">

<div class="modal-dialog">

<div class="modal-content">

<form action="{{ route('paket.update',$paket->id) }}" method="POST">

@csrf
@method('PUT')

<div class="modal-header">

<h5>Edit Paket Internet</h5>

<button class="close" data-dismiss="modal">

<span>&times;</span>

</button>

</div>

<div class="modal-body">

<div class="form-group">

<label>Kode Paket</label>

<input
type="text"
name="kode_paket"
class="form-control"
value="{{ $paket->kode_paket }}"
required>

</div>

<div class="form-group">

<label>Nama Paket</label>

<input
type="text"
name="nama_paket"
class="form-control"
value="{{ $paket->nama_paket }}"
required>

</div>

<div class="form-group">

<label>Bandwidth</label>

<input
type="number"
name="bandwidth"
class="form-control"
value="{{ $paket->bandwidth }}"
required>

</div>

<div class="form-group">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
value="{{ $paket->harga }}"
required>

</div>

<div class="form-group">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Aktif"
{{ $paket->status=='Aktif' ? 'selected' : '' }}>
Aktif
</option>

<option value="Nonaktif"
{{ $paket->status=='Nonaktif' ? 'selected' : '' }}>
Nonaktif
</option>

</select>

</div>

<div class="form-group">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control">{{ $paket->deskripsi }}</textarea>

</div>

</div>

<div class="modal-footer">

<button class="btn btn-success">

Update

</button>

</div>

</form>

</div>

</div>

</div>

                @endforeach

            </tbody>

        </table>
        </div>
    </div>

</div>

<!-- Modal Tambah -->

<div class="modal fade" id="modalTambah">

<div class="modal-dialog">

<div class="modal-content">

<form action="{{ route('paket.store') }}" method="POST">

@csrf

<div class="modal-header">

<h5>Tambah Paket Internet</h5>

<button class="close" data-dismiss="modal">

<span>&times;</span>

</button>

</div>

<div class="modal-body">

<div class="form-group">

<label>Kode Paket</label>

<input
type="text"
name="kode_paket"
class="form-control"
required>

</div>

<div class="form-group">

<label>Nama Paket</label>

<input
type="text"
name="nama_paket"
class="form-control"
required>

</div>

<div class="form-group">

<label>Bandwidth (Mbps)</label>

<input
type="number"
name="bandwidth"
class="form-control"
required>

</div>

<div class="form-group">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
required>

</div>

<div class="form-group">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Aktif">
Aktif
</option>

<option value="Nonaktif">
Nonaktif
</option>

</select>

</div>

<div class="form-group">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"></textarea>

</div>

</div>

<div class="modal-footer">

<button class="btn btn-success">

<i class="fas fa-save"></i>

Simpan

</button>

</div>

</form>

</div>

</div>

</div>

@stop

@section('js')

<script>

$(function(){

    $('#paketTable').DataTable({

        responsive:true,

        autoWidth:false,

    });

});

</script>

@stop