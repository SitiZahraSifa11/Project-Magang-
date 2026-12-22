<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">

    <title>Daftar Pelanggan</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
        }

        h2,h3,p{
            margin:0;
            padding:0;
        }

        .center{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
        }

        table th,
        table td{
            border:1px solid #000;
            padding:6px;
            font-size:11px;
        }

        table th{
            background:#f2f2f2;
        }

        .info{
            margin-top:10px;
            margin-bottom:15px;
        }

        .footer{
            margin-top:25px;
            text-align:right;
            font-size:11px;
        }

    </style>

</head>

<body>

<div class="center">

    <h2>PAYNET</h2>

    <h3>DAFTAR PELANGGAN INTERNET</h3>

</div>

<div class="info">

    <table style="border:none">

        <tr>

            <td style="border:none;width:100px;">
                Wilayah
            </td>

            <td style="border:none">
                : {{ $wilayah->nama_wilayah }}
            </td>

        </tr>

        <tr>

            <td style="border:none">
                Periode
            </td>

            <td style="border:none">
                : {{ DateTime::createFromFormat('!m',$bulan)->format('F') }} {{ $tahun }}
            </td>

        </tr>

        <tr>

            <td style="border:none">
                Dicetak
            </td>

            <td style="border:none">
                : {{ date('d-m-Y H:i') }}
            </td>

        </tr>

    </table>

</div>

<table>

<thead>

<tr>

<th>No</th>
<th>Nama</th>
<th>Sektor</th>
<th>Alamat</th>
<th>Paket</th>
<th>Bandwidth</th>
<th>Harga</th>
<th>Status</th>
<th>Pembayaran</th>

</tr>

</thead>

<tbody>

@foreach($pelanggans as $item)

@php

$pembayaran = \App\Models\Pembayaran::where('pelanggan_id',$item->id)
    ->where('tahun',$tahun)
    ->where('bulan',$bulan)
    ->first();

@endphp

<tr>

<td align="center">
{{ $loop->iteration }}
</td>

<td>
{{ $item->nama }}
</td>

<td>
{{ $item->sektor }}
</td>

<td>
{{ $item->alamat }}
</td>

<td>
{{ $item->paket->nama_paket }}
</td>

<td align="center">
{{ $item->paket->bandwidth }} Mbps
</td>

<td align="right">
Rp {{ number_format($item->paket->harga,0,',','.') }}
</td>

<td align="center">
{{ $item->status }}
</td>

<td align="center">

@if($pembayaran)

Lunas

@else

Belum Lunas

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

<div class="footer">

Total Pelanggan :
<strong>{{ $pelanggans->count() }}</strong>

</div>

</body>

</html>