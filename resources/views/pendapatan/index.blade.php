@extends('adminlte::page')

@section('title','Pendapatan')

@section('content_header')

<h3>Pilih Tahun</h3>

@stop

@section('content')

<div class="row">

@foreach($tahuns as $tahun)

<div class="col-md-3">

    <div class="small-box bg-success">

        <div class="inner">

            <h3>{{ $tahun }}</h3>

            <p>Tahun</p>

        </div>

        <a href="{{ route('pendapatan.bulan',$tahun) }}"
           class="small-box-footer">

            Masuk
            <i class="fas fa-arrow-circle-right"></i>

        </a>

    </div>

</div>

@endforeach

</div>

@stop