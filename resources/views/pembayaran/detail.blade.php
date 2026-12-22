
@extends('adminlte::page')

@section('title', 'Detail Pembayaran')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Detail Pembayaran</h1>
        <a href="{{ route('pembayaran.index', request()->query()) }}"
           class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali
        </a>
    </div>
@stop

@section('content')

{{-- STATUS PEMBAYARAN --}}
<div class="card card-outline card-success">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h4 class="font-weight-bold mb-1">
                    <i class="fas fa-file-invoice-dollar text-success mr-2"></i>
                    Detail Pembayaran
                </h4>
                <p class="text-muted mb-0">
                    Informasi lengkap transaksi pelanggan PayNet
                </p>
            </div>

            <span class="badge badge-success status-badge">
                <i class="fas fa-check-circle mr-1"></i>
                {{ $pembayaran->status }}
            </span>

        </div>
    </div>
</div>


{{-- INFORMASI PELANGGAN --}}
<div class="card card-outline card-primary">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-user mr-2"></i>
            Informasi Pelanggan
        </h3>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Kode Pelanggan</label>
                    <p>{{ $pembayaran->pelanggan->kode_pelanggan }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Nama Pelanggan</label>
                    <p>{{ $pembayaran->pelanggan->nama }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Paket Internet</label>
                    <p>
                        {{ $pembayaran->pelanggan->paket->nama_paket ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Sektor</label>
                    <p>{{ $pembayaran->pelanggan->sektor ?? '-' }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Nomor WhatsApp</label>
                    <p>{{ $pembayaran->pelanggan->telepon ?? '-' }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Alamat</label>
                    <p>{{ $pembayaran->pelanggan->alamat ?? '-' }}</p>
                </div>
            </div>

        </div>

    </div>
</div>


{{-- INFORMASI TRANSAKSI --}}
<div class="card card-outline card-primary">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-receipt mr-2"></i>
            Informasi Transaksi
        </h3>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">
                <div class="detail-item">
                    <label>ID Transaksi</label>
                    <p>#{{ $pembayaran->id }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Periode Pembayaran</label>
                    <p>
                        {{ $namaBulan[$pembayaran->bulan] ?? '-' }}
                        {{ $pembayaran->tahun }}
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Tanggal Bayar</label>
                    <p>
                        {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Metode Pembayaran</label>
                    <p>{{ $pembayaran->metode_bayar }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Nominal Pembayaran</label>
                    <p class="text-success font-weight-bold nominal">
                        Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <label>Status Transaksi</label>
                    <p>
                        @if($pembayaran->status == 'Lunas')
                            <span class="badge badge-success">
                                <i class="fas fa-check-circle mr-1"></i>
                                Lunas
                            </span>
                        @else
                            <span class="badge badge-danger">
                                {{ $pembayaran->status }}
                            </span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="col-md-12">
                <div class="detail-item">
                    <label>Keterangan</label>
                    <p>{{ $pembayaran->keterangan ?: 'Tidak ada keterangan.' }}</p>
                </div>
            </div>

        </div>

    </div>
</div>
{{-- RINGKASAN RIWAYAT PEMBAYARAN --}}
<div class="row">

    {{-- TOTAL PEMBAYARAN --}}
    <div class="col-md-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>
                    Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
                </h3>
                <p>Total Pembayaran Seluruh Periode</p>
            </div>
            <div class="icon">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>

    {{-- JUMLAH BULAN LUNAS --}}
    <div class="col-md-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $jumlahBulanLunas }} Bulan</h3>
                <p>Jumlah Periode Sudah Lunas</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>
    </div>

</div>

{{-- RIWAYAT PEMBAYARAN --}}
<div class="card card-outline card-primary">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-history mr-2"></i>
            Riwayat Pembayaran Pelanggan
        </h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead class="bg-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Periode</th>
<th>Tanggal Bayar</th>
<th>Waktu Transaksi</th>
<th>Metode Pembayaran</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayatPembayaran as $riwayat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="font-weight-bold">
                                {{ $namaBulan[$riwayat->bulan] ?? '-' }}
                                {{ $riwayat->tahun }}
                            </td>

                            <td>
                                {{ $riwayat->tanggal_bayar
                                    ? \Carbon\Carbon::parse($riwayat->tanggal_bayar)->translatedFormat('d F Y')
                                    : '-' }}
                            </td>
                            <td>
    {{ $riwayat->created_at
        ? $riwayat->created_at->format('H:i')
        : '-' }}
</td>

                            <td>
                                {{ $riwayat->metode_bayar ?? '-' }}
                            </td>

                            <td class="text-right font-weight-bold">
                                Rp {{ number_format($riwayat->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($riwayat->status == 'Lunas')
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Lunas
                                    </span>
                                @else
                                    <span class="badge badge-danger">
                                        {{ $riwayat->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot class="bg-light">
                    <tr>
                        <th colspan="5" class="text-right">
                            TOTAL SELURUH PEMBAYARAN
                        </th>

                        <th class="text-right text-success">
                            Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
                        </th>

                        <th></th>
                    </tr>
                </tfoot>

            </table>
        </div>

    </div>
</div>

{{-- INFORMASI SISTEM --}}
<div class="card">
    <div class="card-body text-muted">
        <small>
            <i class="fas fa-clock mr-1"></i>
            Data transaksi dibuat pada:
            {{ $pembayaran->created_at->translatedFormat('d F Y H:i') }}
        </small>
    </div>
</div>

@stop


@section('css')
<style>
    .content-header h1 {
        font-size: 25px;
        font-weight: 700;
        color: #243247;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,.045);
        margin-bottom: 22px;
    }

    .card-header {
        background: #fff;
        border-bottom: 1px solid #edf0f4;
        padding: 18px 20px;
    }

    .card-title {
        font-weight: 700;
        color: #25344a;
    }

    .card-body {
        padding: 22px;
    }

    .detail-item {
        padding: 12px 15px;
        background: #f8faff;
        border-radius: 8px;
        margin-bottom: 15px;
        min-height: 75px;
    }

    .detail-item label {
        display: block;
        color: #7b8798;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .detail-item p {
        color: #25344a;
        font-weight: 600;
        margin-bottom: 0;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .nominal {
        font-size: 19px !important;
    }

    .status-badge {
        font-size: 14px;
        padding: 10px 16px;
        border-radius: 7px;
    }

    .btn {
        border-radius: 7px;
        font-weight: 500;
    }
</style>
@stop
