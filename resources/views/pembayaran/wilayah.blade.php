@extends('adminlte::page')

@section('title','Pembayaran')

@section('content_header')

<h3>Pilih Wilayah</h3>

@stop

@section('content')

<div class="row">

@forelse($wilayahs as $wilayah)

<div class="col-md-3">

    <div class="small-box bg-primary">

        <div class="inner">

            <h4>{{ $wilayah->nama_wilayah }}</h4>

            <p>Wilayah</p>

        </div>

        <a href="{{ route('pembayaran.daftar',[$tahun,$bulan,$wilayah->id]) }}"
           class="small-box-footer">

            Masuk
            <i class="fas fa-arrow-circle-right"></i>

        </a>

    </div>

</div>

@empty

<div class="col-md-12">

<div class="alert alert-warning">

Belum ada pelanggan pada periode ini.

</div>

</div>

@endforelse

</div>

@stop