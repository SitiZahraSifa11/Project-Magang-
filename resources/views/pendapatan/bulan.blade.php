@extends('adminlte::page')

@section('title','Pendapatan')

@section('content_header')

<h3>Pilih Bulan Tahun {{ $tahun }}</h3>

@stop

@section('content')

<div class="row">

@for($i=1;$i<=12;$i++)

<div class="col-md-3">

    <div class="small-box bg-info">

        <div class="inner">

            <h4>{{ DateTime::createFromFormat('!m',$i)->format('F') }}</h4>

            <p>Bulan {{ $i }}</p>

        </div>

        <a href="{{ route('pendapatan.wilayah',[$tahun,$i]) }}"
           class="small-box-footer">

            Masuk
            <i class="fas fa-arrow-circle-right"></i>

        </a>

    </div>

</div>

@endfor

</div>

@stop