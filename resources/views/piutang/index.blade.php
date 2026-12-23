@extends('adminlte::page')

@section('title', 'Piutang')

@section('plugins.Datatables', true)

@section('content_header')
@php
    $namaBulan = DateTime::createFromFormat('!m', $bulan)->format('F');
@endphp
<div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.75rem;">
    <div>
        <h1 class="h4 font-weight-bold mb-1" style="color: var(--text-primary);">Piutang Pelanggan</h1>
        <p class="text-muted mb-0" style="font-size: 0.875rem;">
            Periode {{ $namaBulan }} {{ $tahun }} &middot; {{ $wilayahData ? $wilayahData->nama_wilayah : 'Semua Wilayah' }}
        </p>
    </div>
</div>
@stop

@section('content')

<div class="row mb-3">
    <div class="col-12 col-sm-6 mb-3 mb-sm-0">
        <div class="paynet-kpi-card">
            <div class="paynet-kpi-icon" style="background-color: var(--warning-bg); color: var(--warning-text);">
                <i class="fas fa-user-clock" aria-hidden="true"></i>
            </div>
            <div>
                <div class="paynet-kpi-label">Pelanggan Menunggak</div>
                <div class="paynet-kpi-value">{{ number_format($totalPelangganMenunggak, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6">
        <div class="paynet-kpi-card paynet-kpi-card--accent">
            <div class="paynet-kpi-icon">
                <i class="fas fa-file-invoice-dollar" aria-hidden="true"></i>
            </div>
            <div>
                <div class="paynet-kpi-label">Total Piutang</div>
                <div class="paynet-kpi-value">Rp {{ number_format($totalPiutangKeseluruhan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('piutang.index') }}" method="GET" id="formFilterPiutang">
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
                    <a href="{{ route('piutang.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title h6 mb-0 font-weight-bold">Daftar Piutang</h2>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tblPiutang" class="table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Wilayah</th>
                        <th>Paket</th>
                        <th class="text-right">Total Piutang</th>
                        <th class="text-center">Jumlah Bulan</th>
                        <th class="text-center">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggans as $item)
                    <tr>
                        <td class="tabular-nums">{{ $loop->iteration }}</td>
                        <td class="font-weight-bold">{{ $item->nama }}</td>
                        <td>{{ $item->wilayah->nama_wilayah ?? '-' }}</td>
                        <td>{{ $item->paket->nama_paket ?? '-' }}</td>
                        <td class="text-right tabular-nums font-weight-bold" style="color: var(--danger-text);">
                            Rp {{ number_format($item->total_piutang, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <span class="badge badge-danger tabular-nums">
                                {{ count($item->bulan_nunggak) }} Bulan
                            </span>
                        </td>
                        <td class="text-center">
                            <button
                                type="button"
                                class="btn btn-secondary btn-sm"
                                data-toggle="modal"
                                data-target="#detailPiutang{{ $item->id }}"
                                aria-label="Lihat detail tunggakan {{ $item->nama }}">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                                <span>Detail</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Tidak ada pelanggan yang menunggak pada periode {{ $namaBulan }} {{ $tahun }}
                            {{ $wilayahData ? 'di wilayah ' . $wilayahData->nama_wilayah : '' }}.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($pelanggans as $item)
<div class="modal fade" id="detailPiutang{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="detailPiutangTitle{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title h6 font-weight-bold mb-0" id="detailPiutangTitle{{ $item->id }}">
                    Detail Tunggakan &middot; {{ $item->nama }}
                </h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" style="font-size: 0.875rem;">
                    Bulan yang belum dibayar hingga {{ $namaBulan }} {{ $tahun }}:
                </p>
                <ul class="list-group list-group-flush">
                    @foreach($item->bulan_nunggak as $bln)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span>{{ $bln }}</span>
                            <span class="badge badge-danger">Belum Lunas</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@stop

@section('js')
<script>
    $(function () {
        function submitPiutangFilter() {
            var form = document.getElementById('formFilterPiutang');
            if (form) {
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            }
        }

        $(document).off('click.paynetPiutangTahun').on('click.paynetPiutangTahun', '.js-tahun-option', function () {
            var val = $(this).data('tahun');
            $('#filterTahun').val(val);
            $('#filterTahunBtn span').text(val);
            submitPiutangFilter();
        });

        $(document).off('change.paynetPiutang').on('change.paynetPiutang', '#filterBulan, #filterWilayah', function () {
            submitPiutangFilter();
        });

        if ($('#tblPiutang tbody tr').length > 1 || ($('#tblPiutang tbody tr').length === 1 && $('#tblPiutang tbody tr td').length > 1)) {
            if (!$.fn.DataTable.isDataTable('#tblPiutang')) {
                $('#tblPiutang').DataTable({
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
