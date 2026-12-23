@extends('adminlte::page')

@section('title','Piutang')

@section('content_header')

<h3>

Piutang

{{ $wilayahData->nama_wilayah }}

</h3>

@stop

@section('content')

<div class="card">

<div class="card-body p-0">
<div class="table-responsive">
<table class="table table-bordered table-striped mb-0">

<thead>

<tr>

<th>No</th>

<th>Nama</th>

<th>Paket</th>

<th>Total Piutang</th>

<th>Jumlah Bulan</th>

<th>Detail</th>

</tr>

</thead>

<tbody>

@foreach($pelanggans as $item)

@if($item->total_piutang>0)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->nama }}</td>

<td>{{ $item->paket->nama_paket }}</td>

<td>

Rp {{ number_format($item->total_piutang,0,',','.') }}

</td>

<td>

{{ count($item->bulan_nunggak) }} Bulan

</td>

<td>

{{ implode(', ', $item->bulan_nunggak) }}

</td>

</tr>

@endif

@endforeach

</tbody>

</table>
</div>

</div>

</div>

@stop