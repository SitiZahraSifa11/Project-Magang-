<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<style>

body{
    font-family:DejaVu Sans;
    font-size:11px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #000;
    padding:5px;
}

h2,h4{
    margin:0;
    text-align:center;
}

</style>

</head>

<body>

<h2>PT. MAINTEK JUARA INTISOLUSI</h2>

<h4>Laporan Data Pelanggan</h4>

<p>

<b>Wilayah :</b>
{{ $wilayahData->nama_wilayah }}

<br>

<b>Periode :</b>

{{ DateTime::createFromFormat('!m',$bulan)->format('F') }}
{{ $tahun }}

</p>

<table>

<thead>

<tr>

<th>No</th>
<th>Nama</th>
<th>Sektor</th>
<th>Alamat</th>
<th>BW</th>
<th>Paket</th>
<th>Harga</th>
<th>Status</th>
<th>Pembayaran</th>
<th>Keterangan</th>

</tr>

</thead>

<tbody>

@foreach($pelanggans as $item)

@php

$pembayaran = App\Models\Pembayaran::where('pelanggan_id',$item->id)
->where('tahun',$tahun)
->where('bulan',$bulan)
->first();

@endphp

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->nama }}</td>

<td>{{ $item->sektor }}</td>

<td>{{ $item->alamat }}</td>

<td>{{ $item->paket->bandwidth }} Mbps</td>

<td>{{ $item->paket->nama_paket }}</td>

<td>
Rp {{ number_format($item->paket->harga,0,',','.') }}
</td>

<td>{{ $item->status }}</td>

<td>

{{ $pembayaran ? 'Lunas' : 'Belum Lunas' }}

</td>

<td>{{ $item->keterangan }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>
</html>