@extends('adminlte::page')

@section('title','Pembayaran')

@section('content_header')
<h3>Pembayaran Pelanggan</h3>
@stop

@section('content')

<div class="card card-success">

    <div class="card-header">
        <h3 class="card-title">Form Pembayaran</h3>
    </div>

    <form action="{{ route('pembayaran.store') }}" method="POST">
        @csrf

        <input type="hidden" name="pelanggan_id" value="{{ $pelanggan->id }}">
        <input type="hidden" name="tahun" value="{{ $tahun }}">
        <input type="hidden" name="bulan" value="{{ $bulan }}">

        <div class="card-body">

            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text"
                       class="form-control"
                       value="{{ $pelanggan->nama }}"
                       readonly>
            </div>

            <div class="form-group">
                <label>Paket Internet</label>
                <input type="text"
                       class="form-control"
                       value="{{ $pelanggan->paket->nama_paket }}"
                       readonly>
            </div>

            <div class="form-group">
                <label>Total Bayar</label>
                <input type="text"
                       class="form-control"
                       value="Rp {{ number_format($pelanggan->paket->harga,0,',','.') }}"
                       readonly>
            </div>

            <div class="form-group">
                <label>Tanggal Bayar</label>
                <input type="date"
                       name="tanggal_bayar"
                       class="form-control"
                       value="{{ date('Y-m-d') }}"
                       required>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="metode_bayar" class="form-control">
                    <option value="Cash">Cash</option>
                    <option value="Transfer">Transfer</option>
                    <option value="QRIS">QRIS</option>
                    <option value="Billing">Billing</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Pembayaran
            </button>

            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

</div>

@stop