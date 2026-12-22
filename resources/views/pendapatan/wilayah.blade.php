@extends('adminlte::page')

@section('title','Pendapatan')

@section('content_header')

<h3>Pilih Wilayah</h3>

@stop

@section('content')

<div class="row">

@foreach($wilayahs as $wilayah)

<div class="col-md-3">

    <div class="small-box bg-primary">

        <div class="inner">

            <h4>{{ $wilayah->nama_wilayah }}</h4>

            <p>Wilayah</p>

        </div>

        <a href="{{ route('pendapatan.daftar',[$tahun,$bulan,$wilayah->id]) }}"
           class="small-box-footer">

            Masuk
            <i class="fas fa-arrow-circle-right"></i>

        </a>

    </div>

</div>

@endforeach

</div>

@stop