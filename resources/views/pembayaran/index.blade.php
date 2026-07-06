@extends('adminlte::page')

@section('title','Pembayaran')

@section('content_header')

<h3>Data Pembayaran</h3>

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

            <a href="{{ route('pembayaran.bulan',$tahun) }}"
               class="small-box-footer">

                Masuk
                <i class="fas fa-arrow-circle-right"></i>

            </a>

        </div>

    </div>

    @endforeach

</div>

@stop