@extends('adminlte::page')

@section('title','Pembayaran')

@section('content_header')

<h3>

Pembayaran

{{ $wilayahData->nama_wilayah }}

</h3>

@stop

@section('content')

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

@if(session('error'))

<div class="alert alert-danger">

{{ session('error') }}

</div>

@endif

<div class="card">

<div class="card-body">

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>

<th>Kode</th>

<th>Nama</th>

<th>Paket</th>

<th>Harga</th>

<th>Status</th>

<th width="120">Aksi</th>

</tr>

</thead>

<tbody>

@foreach($pelanggans as $item)

@php
$pembayaran = \App\Models\Pembayaran::where('pelanggan_id', $item->id)
    ->where('tahun', $tahun)
    ->where('bulan', $bulan)
    ->first();
@endphp

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->kode_pelanggan }}</td>

<td>{{ $item->nama }}</td>

<td>{{ $item->paket->nama_paket }}</td>

<td>

Rp {{ number_format($item->paket->harga,0,',','.') }}

</td>

<td>

@if($pembayaran)

<span class="badge badge-success">

Lunas

</span>

@else

<span class="badge badge-danger">

Belum Lunas

</span>

@endif

</td>

<td>

@if(!$pembayaran)

<a href="{{ route('pembayaran.bayar',$item->id) }}?tahun={{ $tahun }}&bulan={{ $bulan }}"
class="btn btn-success btn-sm">

Bayar

</a>

@else

<button class="btn btn-secondary btn-sm" disabled>

Sudah

</button>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@stop