@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.75rem;">
    <div>
        <h1 class="h4 font-weight-bold mb-1" style="color: var(--text-primary);">Dashboard PayNet</h1>
        <p class="text-muted mb-0" style="font-size: 0.875rem;">Selamat datang, {{ auth()->user()->name }}</p>
    </div>
</div>
@stop

@section('content')

<div class="row mb-3">
    <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
        <div class="paynet-kpi-card">
            <div class="paynet-kpi-icon">
                <i class="fas fa-users" aria-hidden="true"></i>
            </div>
            <div>
                <div class="paynet-kpi-label">Total Pelanggan</div>
                <div class="paynet-kpi-value">{{ number_format($totalPelanggan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
        <div class="paynet-kpi-card">
            <div class="paynet-kpi-icon" style="background-color: var(--success-bg); color: var(--success-text);">
                <i class="fas fa-user-check" aria-hidden="true"></i>
            </div>
            <div>
                <div class="paynet-kpi-label">Pelanggan Aktif</div>
                <div class="paynet-kpi-value">{{ number_format($pelangganAktif, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-sm-0">
        <div class="paynet-kpi-card paynet-kpi-card--accent">
            <div class="paynet-kpi-icon">
                <i class="fas fa-wallet" aria-hidden="true"></i>
            </div>
            <div>
                <div class="paynet-kpi-label">Total Pendapatan</div>
                <div class="paynet-kpi-value">Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="paynet-kpi-card">
            <div class="paynet-kpi-icon" style="background-color: var(--warning-bg); color: var(--warning-text);">
                <i class="fas fa-file-invoice-dollar" aria-hidden="true"></i>
            </div>
            <div>
                <div class="paynet-kpi-label">Tagihan Belum Bayar</div>
                <div class="paynet-kpi-value">Rp {{ number_format($belumBayar, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 mb-3 mb-lg-0">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title h6 mb-0 font-weight-bold">
                    Rekapitulasi Pembayaran per Wilayah
                </h2>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Wilayah</th>
                                <th class="text-center">Aktif</th>
                                <th class="text-center">Nonaktif</th>
                                <th class="text-center">Total BW</th>
                                <th class="text-center">BW Aktif</th>
                                <th class="text-right">Omset</th>
                                <th class="text-right">Pemasukan</th>
                                <th class="text-right">Piutang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rekapWilayah as $item)
                            <tr>
                                <td class="tabular-nums">{{ $loop->iteration }}</td>
                                <td class="font-weight-bold">{{ $item['wilayah'] }}</td>
                                <td class="text-center tabular-nums">{{ $item['aktif'] }}</td>
                                <td class="text-center tabular-nums">{{ $item['nonaktif'] }}</td>
                                <td class="text-center tabular-nums">{{ $item['total_bw'] }} Mbps</td>
                                <td class="text-center tabular-nums">{{ $item['bw_aktif'] }} Mbps</td>
                                <td class="text-right tabular-nums">Rp {{ number_format($item['omset'], 0, ',', '.') }}</td>
                                <td class="text-right tabular-nums">Rp {{ number_format($item['pemasukan'], 0, ',', '.') }}</td>
                                <td class="text-right tabular-nums">Rp {{ number_format($item['piutang'], 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    Belum ada data rekap wilayah untuk ditampilkan. Tambahkan wilayah atau pelanggan terlebih dahulu.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title h6 mb-0 font-weight-bold">
                    Ringkasan Keseluruhan
                </h2>
            </div>

            <div class="card-body p-0">
                <table class="table mb-0">
                    <tbody>
                        <tr>
                            <th class="font-weight-normal text-muted">Total Pelanggan Aktif</th>
                            <td class="text-right tabular-nums font-weight-bold">{{ number_format($grandAktif, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th class="font-weight-normal text-muted">Total Pelanggan Nonaktif</th>
                            <td class="text-right tabular-nums">{{ number_format($grandNonaktif, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th class="font-weight-normal text-muted">Total BW Keseluruhan</th>
                            <td class="text-right tabular-nums">{{ number_format($grandBw, 0, ',', '.') }} Mbps</td>
                        </tr>
                        <tr>
                            <th class="font-weight-normal text-muted">Total BW Aktif</th>
                            <td class="text-right tabular-nums">{{ number_format($grandBwAktif, 0, ',', '.') }} Mbps</td>
                        </tr>
                        <tr>
                            <th class="font-weight-normal text-muted">Total Omset</th>
                            <td class="text-right tabular-nums">Rp {{ number_format($grandOmset, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th class="font-weight-normal text-muted">Total Pemasukan</th>
                            <td class="text-right tabular-nums font-weight-bold" style="color: var(--success-text);">Rp {{ number_format($grandPemasukan, 0, ',', '.') }}</td>
                        </tr>
                        <tr style="background-color: var(--warning-bg);">
                            <th style="color: var(--warning-text);">Outstanding / Piutang</th>
                            <td class="text-right tabular-nums font-weight-bold" style="color: var(--warning-text);">Rp {{ number_format($grandPiutang, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@stop
