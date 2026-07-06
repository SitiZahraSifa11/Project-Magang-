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

    <!-- Tagihan -->
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $belumBayar }}</h3>
                <p>Tagihan Belum Bayar</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
        </div>
    </div>

</div>


<div class="row">

    <!-- Activity -->
    <div class="col-md-8">

        <div class="card card-outline card-primary">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history"></i>
                    Activity Log
                </h3>
            </div>

            <div class="card-body p-0">

                <table class="table table-hover">

                    <thead>

                    <tr>

                        <th>User</th>
                        <th>Aktivitas</th>
                        <th>Waktu</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($activityLogs as $log)

                        <tr>

                            <td>
                                {{ $log->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $log->aktivitas }}
                            </td>

                            <td>
                                {{ $log->created_at->format('d M Y H:i') }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="3" class="text-center">

                                Belum ada aktivitas.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Ringkasan -->
    <div class="col-md-4">

        <div class="card card-outline card-success">

            <div class="card-header">

                <h3 class="card-title">

                    Ringkasan Sistem

                </h3>

            </div>

            <div class="card-body">

                <p>
                    <b>Role Login :</b><br>
                    {{ $role }}
                </p>

                <hr>

                <p>
                    <b>Total Pelanggan :</b><br>
                    {{ $totalPelanggan }}
                </p>

                <hr>

                <p>
                    <b>Belum Bayar :</b><br>
                    {{ $belumBayar }}
                </p>

                <hr>

                <p>
                    <b>Total Pendapatan :</b><br>
                    Rp {{ number_format($totalPembayaran,0,',','.') }}
                </p>

            </div>

        </div>

    </div>

</div>

@stop