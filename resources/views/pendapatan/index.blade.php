@extends('adminlte::page')

@section('title', 'Pendapatan')

@section('plugins.Datatables', true)

@section('content_header')
@php
    $namaBulan = DateTime::createFromFormat('!m', $bulan)->format('F');
@endphp
<div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.75rem;">
    <div>
        <h1 class="h4 font-weight-bold mb-1" style="color: var(--text-primary);">Laporan Pendapatan</h1>
        <p class="text-muted mb-0" style="font-size: 0.875rem;">
            Periode {{ $namaBulan }} {{ $tahun }} &middot; {{ $wilayahData ? $wilayahData->nama_wilayah : 'Semua Wilayah' }}
        </p>
    </div>

    <a href="{{ route('pendapatan.export.pdf', ['tahun' => $tahun, 'bulan' => $bulan, 'wilayah_id' => $wilayahData?->id]) }}"
       class="btn btn-danger"
       data-no-pjax>
        <i class="fas fa-file-pdf" aria-hidden="true"></i>
        <span>Export PDF</span>
    </a>
</div>
@stop

@section('content')

<div class="row mb-3">
    <div class="col-12 col-sm-6 mb-3 mb-sm-0">
        <div class="paynet-kpi-card">
            <div class="paynet-kpi-icon">
                <i class="fas fa-receipt" aria-hidden="true"></i>
            </div>
            <div>
                <div class="paynet-kpi-label">Total Transaksi</div>
                <div class="paynet-kpi-value">{{ number_format($pembayarans->count(), 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6">
        <div class="paynet-kpi-card paynet-kpi-card--accent">
            <div class="paynet-kpi-icon">
                <i class="fas fa-wallet" aria-hidden="true"></i>
            </div>
            <div>
                <div class="paynet-kpi-label">Total Pendapatan</div>
                <div class="paynet-kpi-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('pendapatan.index') }}" method="GET" id="formFilterPendapatan">
            <div class="row align-items-end">
                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <label for="filterTahunBtn">Tahun</label>
                    <input type="hidden" id="filterTahun" name="tahun" value="{{ $tahun }}">
                    <div class="dropdown">
                        <button
                            type="button"
                            id="filterTahunBtn"
                            class="form-control text-left d-flex justify-content-between align-items-center"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false">
                            <span>{{ $tahun }}</span>
                            <i class="fas fa-chevron-down text-muted" aria-hidden="true" style="font-size: 0.75rem;"></i>
                        </button>
                        <div class="dropdown-menu w-100"
                             aria-labelledby="filterTahunBtn"
                             style="max-height: 240px; overflow-y: auto; border-radius: 11px; box-shadow: var(--shadow-overlay);">
                            @foreach($tahuns as $th)
                                <button
                                    type="button"
                                    class="dropdown-item js-tahun-option {{ (int) $tahun === (int) $th ? 'active font-weight-bold' : '' }}"
                                    data-tahun="{{ $th }}">
                                    {{ $th }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <label for="filterBulan">Bulan</label>
                    <select id="filterBulan" name="bulan" class="form-control">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ (int) $bulan === $m ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-12 col-md-3 mb-2 mb-md-0">
                    <label for="filterWilayah">Wilayah</label>
                    <select id="filterWilayah" name="wilayah_id" class="form-control">
                        <option value="">Semua Wilayah</option>
                        @foreach($wilayahs as $w)
                            <option value="{{ $w->id }}" {{ $wilayahData && $wilayahData->id === $w->id ? 'selected' : '' }}>
                                {{ $w->nama_wilayah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3 d-flex" style="gap: 0.5rem;">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-filter" aria-hidden="true"></i>
                        <span>Terapkan</span>
                    </button>
                    <a href="{{ route('pendapatan.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title h6 mb-0 font-weight-bold">Riwayat Pembayaran Masuk</h2>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tblPendapatan" class="table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Bayar</th>
                        <th>Nama</th>
                        <th>Wilayah</th>
                        <th>Paket</th>
                        <th class="text-right">Nominal</th>
                        <th class="text-center">Metode</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $item)
                    <tr>
                        <td class="tabular-nums">{{ $loop->iteration }}</td>
                        <td class="tabular-nums">{{ $item->tanggal_bayar ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y') : '-' }}</td>
                        <td class="font-weight-bold">{{ $item->pelanggan->nama ?? '-' }}</td>
                        <td>{{ $item->pelanggan->wilayah->nama_wilayah ?? '-' }}</td>
                        <td>{{ $item->pelanggan->paket->nama_paket ?? '-' }}</td>
                        <td class="text-right tabular-nums font-weight-bold" style="color: var(--success-text);">
                            Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <span class="badge badge-info">{{ $item->metode_bayar ?? '-' }}</span>
                        </td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            Belum ada transaksi pembayaran pada periode {{ $namaBulan }} {{ $tahun }}
                            {{ $wilayahData ? 'di wilayah ' . $wilayahData->nama_wilayah : '' }}.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@stop

@section('js')
<script>
    $(function () {
        function submitPendapatanFilter() {
            var form = document.getElementById('formFilterPendapatan');
            if (form) {
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            }
        }

        $(document).off('click.paynetPendapatanTahun').on('click.paynetPendapatanTahun', '.js-tahun-option', function () {
            var val = $(this).data('tahun');
            $('#filterTahun').val(val);
            $('#filterTahunBtn span').text(val);
            submitPendapatanFilter();
        });

        $(document).off('change.paynetPendapatan').on('change.paynetPendapatan', '#filterBulan, #filterWilayah', function () {
            submitPendapatanFilter();
        });

        if ($('#tblPendapatan tbody tr').length > 1 || ($('#tblPendapatan tbody tr').length === 1 && $('#tblPendapatan tbody tr td').length > 1)) {
            if (!$.fn.DataTable.isDataTable('#tblPendapatan')) {
                $('#tblPendapatan').DataTable({
                    responsive: true,
                    autoWidth: false,
                    pageLength: 25,
                    language: {
                        search: 'Cari:',
                        zeroRecords: 'Data tidak ditemukan',
                        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data',
                        paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                    }
                });
            }
        }
    });
</script>
@stop
