@extends('adminlte::page')

@section('title','Pendapatan')

@section('plugins.Datatables',true)

@section('content_header')

<h3>

Pendapatan

{{ $wilayahData->nama_wilayah }}

<small>

Tahun {{ $tahun }} -
{{ DateTime::createFromFormat('!m',$bulan)->format('F') }}

</small>

</h3>

@stop

@section('content')

<div class="card">

<div class="card-body">

<div class="row mb-3">

<div class="col-md-6">

<h5>
    <div class="mb-3">

<a href="{{ route('pendapatan.pdf',[$tahun,$bulan,$wilayahData->id]) }}"
   class="btn btn-danger">

<i class="fas fa-file-pdf"></i>

Export PDF

</a>

</div>

Total Transaksi :
<b>{{ count($pembayarans) }}</b>

</h5>

</div>

<div class="col-md-6 text-right">

<h5>

Total Pendapatan :

<b>

Rp {{ number_format($totalPendapatan,0,',','.') }}

</b>

</h5>

</div>

</div>

<div class="table-responsive">
<table id="tbl" class="table table-bordered table-striped mb-0">

<thead>

<tr>

<th>No</th>

<th>Tanggal Bayar</th>

<th>Nama</th>

<th>Paket</th>

<th>Nominal</th>

<th>Metode</th>

<th>Keterangan</th>

</tr>

</thead>

<tbody>

@foreach($pembayarans as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>
{{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d-m-Y') }}
</td>

<td>
{{ $item->pelanggan->nama }}
</td>

<td>
{{ $item->pelanggan->paket->nama_paket }}
</td>

<td>

Rp {{ number_format($item->jumlah_bayar,0,',','.') }}

</td>

<td>
    {{ $item->metode_bayar }}
</td>

<td>

{{ $item->keterangan }}

</td>

</tr>

@endforeach

</tbody>

</table>
</div>

</div>

</div>

@stop

@section('js')

<script>

$('#tbl').DataTable({
    responsive:true,
    autoWidth:false,
    pageLength:25
});

</script>

@stop