@extends('adminlte::page')

@section('title','Pilih Wilayah')

@section('content_header')

<h3>
Tahun {{ $tahun }} - Bulan {{ DateTime::createFromFormat('!m',$bulan)->format('F') }}
</h3>

@stop

@section('content')

<div class="row">

@foreach($wilayahs as $wilayah)

<div class="col-md-4">

<div class="card">

<div class="card-body text-center">

<h4>{{ $wilayah->nama_wilayah }}</h4>

<a href="{{ route('pelanggan.daftar',[$tahun,$bulan,$wilayah->id]) }}"
class="btn btn-primary">

Masuk

</a>

</div>

</div>

</div>

@endforeach

</div>

@stop