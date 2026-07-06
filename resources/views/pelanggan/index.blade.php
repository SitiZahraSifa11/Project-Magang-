@extends('adminlte::page')

@section('title','Data Pelanggan')

@section('content_header')

<h3>Data Pelanggan</h3>

@stop

@section('content')

<div class="row">

@foreach($tahuns as $tahun)

<div class="col-md-3">

    <div class="small-box bg-primary">

        <div class="inner">

            <h3>{{ $tahun }}</h3>

            <p>Tahun</p>

        </div>

        <a href="{{ route('pelanggan.bulan',$tahun) }}"
           class="small-box-footer">

            Masuk
            <i class="fas fa-arrow-circle-right"></i>

        </a>

    </div>

</div>

@endforeach

</div>

@stop