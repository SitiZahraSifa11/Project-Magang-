@extends('adminlte::page')

@section('title','Pilih Bulan')

@section('content_header')

<h3>Tahun {{ $tahun }}</h3>

@stop

@section('content')

<div class="row">

@php

$bulan = [
1=>"Januari",
2=>"Februari",
3=>"Maret",
4=>"April",
5=>"Mei",
6=>"Juni",
7=>"Juli",
8=>"Agustus",
9=>"September",
10=>"Oktober",
11=>"November",
12=>"Desember"
];

@endphp

@foreach($bulan as $key=>$value)

<div class="col-md-3 mb-3">

<a href="{{ route('pelanggan.wilayah',[$tahun,$key]) }}">

<div class="small-box bg-info">

<div class="inner">

<h4>{{ $value }}</h4>

<p>{{ $tahun }}</p>

</div>

<div class="icon">

<i class="fas fa-calendar"></i>

</div>

</div>

</a>

</div>

@endforeach

</div>

@stop