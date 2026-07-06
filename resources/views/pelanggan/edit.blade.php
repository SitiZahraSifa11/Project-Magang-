@extends('adminlte::page')

@section('title','Edit Pelanggan')

@section('content_header')

<h3>Edit Data Pelanggan</h3>

@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('pelanggan.update',$pelanggan->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-3">

                    <label>Kode Pelanggan</label>

                    <input type="text"
                           class="form-control"
                           value="{{ $pelanggan->kode_pelanggan }}"
                           readonly>

                </div>

                <div class="col-md-5">

                    <label>Nama</label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ $pelanggan->nama }}"
                           required>

                </div>

                <div class="col-md-4">

                    <label>No WA</label>

                    <input type="text"
                           name="telepon"
                           class="form-control"
                           value="{{ $pelanggan->telepon }}">

                </div>

            </div>

            <br>

            <div class="row">

                <div class="col-md-3">

                    <label>Sektor</label>

                    <input type="text"
                           name="sektor"
                           class="form-control"
                           value="{{ $pelanggan->sektor }}"
                           required>

                </div>

                <div class="col-md-5">

                    <label>Alamat</label>

                    <textarea
                        name="alamat"
                        class="form-control"
                        required>{{ $pelanggan->alamat }}</textarea>

                </div>

                <div class="col-md-4">

                    <label>Paket Internet</label>

                    <select
                        name="paket_internet_id"
                        class="form-control">

                        @foreach($pakets as $paket)

                        <option
                            value="{{ $paket->id }}"
                            {{ $pelanggan->paket_internet_id==$paket->id ? 'selected':'' }}>

                            {{ $paket->nama_paket }}

                        </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <br>

            <div class="row">

                <div class="col-md-3">

                    <label>Status</label>

                    <select
                        name="status"
                        class="form-control">

                        <option value="Aktif"
                            {{ $pelanggan->status=='Aktif'?'selected':'' }}>
                            Aktif
                        </option>

                        <option value="Nonaktif"
                            {{ $pelanggan->status=='Nonaktif'?'selected':'' }}>
                            Nonaktif
                        </option>

                    </select>

                </div>

                <div class="col-md-9">

                    <label>Keterangan</label>

                    <textarea
                        name="keterangan"
                        class="form-control">{{ $pelanggan->keterangan }}</textarea>

                </div>

            </div>

            <br>
           @if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
            @error('*')
<div class="alert alert-danger">
    {{ $message }}
</div>
@enderror

            <button class="btn btn-success">

                <i class="fas fa-save"></i>

                Update

            </button>

            <a href="javascript:history.back()"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@stop