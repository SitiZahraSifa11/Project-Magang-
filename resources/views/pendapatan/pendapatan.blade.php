<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<style>

body{
font-family: DejaVu Sans;
font-size:12px;
}

table{

width:100%;
border-collapse:collapse;

}

table,th,td{

border:1px solid #000;

}

th{

background:#eee;

}

th,td{

padding:6px;

}

h2,h4{

text-align:center;

margin:0;

}

</style>

</head>

<body>

<h2>LAPORAN PENDAPATAN</h2>

<h4>

Wilayah :

{{ $wilayahData->nama_wilayah }}

<br>

Periode :

{{ DateTime::createFromFormat('!m',$bulan)->format('F') }}

{{ $tahun }}

</h4>

<br>

<table>

<thead>

<tr>

<th>No</th>

<th>Tanggal</th>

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

<td>{{ date('d-m-Y',strtotime($item->tanggal_bayar)) }}</td>

<td>{{ $item->pelanggan->nama }}</td>

<td>{{ $item->pelanggan->paket->nama_paket }}</td>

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

<tr>

<td colspan="4">

<b>Total Pendapatan</b>

</td>

<td colspan="3">

<b>

Rp {{ number_format($totalPendapatan,0,',','.') }}

</b>

</td>

</tr>

</tbody>

</table>

</body>

</html>