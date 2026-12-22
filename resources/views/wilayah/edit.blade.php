@extends('adminlte::page')

@section('title','Edit Wilayah')

@section('content_header')
<h1>Edit Wilayah</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('wilayah.update',$wilayah->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Wilayah</label>
                <input type="text"
                       name="kode_wilayah"
                       value="{{ $wilayah->kode_wilayah }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Nama Wilayah</label>
                <input type="text"
                       name="nama_wilayah"
                       value="{{ $wilayah->nama_wilayah }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <input type="text"
                       name="keterangan"
                       value="{{ $wilayah->keterangan }}"
                       class="form-control">
            </div>

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('wilayah.index') }}"
               class="btn btn-secondary">
               Kembali
            </a>

        </form>

    </div>

</div>

@stop