@extends('adminlte::page')

@section('title','Bayar')

@section('content_header')

<h3>Pembayaran</h3>

@stop

@section('content')

<div class="card">

<div class="card-body">

<form action="{{ route('pembayaran.store') }}" method="POST">

@csrf

<input type="hidden"
name="pelanggan_id"
value="{{ $pelanggan->id }}">

<input type="hidden"
name="tahun"
value="{{ request('tahun') }}">

<input type="hidden"
name="bulan"
value="{{ request('bulan') }}">

<div class="form-group">

<label>Nama</label>

<input
class="form-control"
value="{{ $pelanggan->nama }}"
readonly>

</div>

<div class="form-group">

<label>Paket</label>

<input
class="form-control"
value="{{ $pelanggan->paket->nama_paket }}"
readonly>

</div>

<div class="form-group">

<label>Total Bayar</label>

<input
class="form-control"
value="Rp {{ number_format($pelanggan->paket->harga,0,',','.') }}"
readonly>

</div>

<div class="form-group">

<label>Tanggal Bayar</label>

<input
type="date"
name="tanggal_bayar"
class="form-control"
value="{{ date('Y-m-d') }}"
required>

</div>

<div class="form-group">

<label>Metode Bayar</label>

<select
name="metode_bayar"
class="form-control">

<option value="Cash">Cash</option>

<option value="Transfer">Transfer</option>

<option value="QRIS">QRIS</option>
<option value="Billing">Billing</option>

</select>

</div>

<div class="form-group">

<label>Keterangan</label>

<textarea
name="keterangan"
class="form-control"></textarea>

</div>

<button class="btn btn-success">

Simpan Pembayaran

</button>

<a
href="javascript:history.back()"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@stop