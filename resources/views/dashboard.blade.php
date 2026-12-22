@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h2><b>Dashboard PayNet</b></h2>
        <small>Selamat Datang, {{ auth()->user()->name }}</small>
    </div>
</div>
@stop

@section('content')

<div class="row">

    <!-- Total Pelanggan -->
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $totalPelanggan }}</h3>
                <p>Total Pelanggan</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Pelanggan Aktif -->
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $pelangganAktif }}</h3>
                <p>Pelanggan Aktif</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-check"></i>
            </div>
        </div>
    </div>

    <!-- Pendapatan -->
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>Rp {{ number_format($totalPembayaran,0,',','.') }}</h3>
                <p>Total Pendapatan</p>
            </div>
            <div class="icon">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
    </div>

    <!-- Piutang -->
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>Rp {{ number_format($belumBayar,0,',','.') }}</h3>
                <p>Tagihan Belum Bayar</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <!-- Rekapitulasi -->
    <div class="col-md-8">

        <div class="card card-outline card-primary">

            <div class="card-header">
                <h3 class="card-title">
                    Rekapitulasi Pembayaran
                </h3>
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="bg-warning text-center">

                        <tr>
                            <th>No</th>
                            <th>Wilayah</th>
                            <th>Aktif</th>
                            <th>Nonaktif</th>
                            <th>Total BW</th>
                            <th>BW Aktif</th>
                            <th>Omset</th>
                            <th>Pemasukan</th>
                            <th>Piutang</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($rekapWilayah as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item['wilayah'] }}</td>

                            <td class="text-center">
                                {{ $item['aktif'] }}
                            </td>

                            <td class="text-center">
                                {{ $item['nonaktif'] }}
                            </td>

                            <td class="text-center">
                                {{ $item['total_bw'] }} Mbps
                            </td>

                            <td class="text-center">
                                {{ $item['bw_aktif'] }} Mbps
                            </td>

                            <td>
                                Rp {{ number_format($item['omset'],0,',','.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item['pemasukan'],0,',','.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item['piutang'],0,',','.') }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="9" class="text-center">
                                Tidak ada data.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

                <table class="table table-bordered mt-3">

                    <tr>
                        <th width="45%">Total Pelanggan Aktif</th>
                        <td>{{ $grandAktif }}</td>
                    </tr>

                    <tr>
                        <th>Total Pelanggan Nonaktif</th>
                        <td>{{ $grandNonaktif }}</td>
                    </tr>

                    <tr>
                        <th>Total BW Keseluruhan</th>
                        <td>{{ $grandBw }} Mbps</td>
                    </tr>

                    <tr>
                        <th>Total BW Aktif</th>
                        <td>{{ $grandBwAktif }} Mbps</td>
                    </tr>

                    <tr>
                        <th>Total Omset</th>
                        <td>Rp {{ number_format($grandOmset,0,',','.') }}</td>
                    </tr>

                    <tr>
                        <th>Total Pemasukan</th>
                        <td>Rp {{ number_format($grandPemasukan,0,',','.') }}</td>
                    </tr>

                    <tr class="bg-warning">
                        <th>Outstanding / Piutang</th>
                        <td>
                            <b>Rp {{ number_format($grandPiutang,0,',','.') }}</b>
                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

 

</div>

@stop