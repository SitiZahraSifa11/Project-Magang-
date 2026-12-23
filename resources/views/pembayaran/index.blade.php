
@extends('adminlte::page')

@section('title', 'Pembayaran Pelanggan')

@section('content_header')
    <h1>Pembayaran Pelanggan</h1>
@stop

@section('content')

{{-- Notifikasi --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-1"></i>
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle mr-1"></i>
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
@endif


@if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


{{-- FILTER PERIODE --}}
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-calendar-alt mr-1"></i>
            Filter Periode Pembayaran
        </h3>
    </div>

    <div class="card-body">
        <form action="{{ route('pembayaran.index') }}" method="GET">
            <div class="row">

                <div class="col-md-3">
                    <label>Tahun</label>
                    <select name="tahun" class="form-control">
                        @foreach($tahuns as $th)
                            <option value="{{ $th }}"
                                {{ $tahun == $th ? 'selected' : '' }}>
                                {{ $th }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Bulan</label>
                    <select name="bulan" class="form-control">
                        @foreach($bulans as $nomor => $nama)
                            <option value="{{ $nomor }}"
                                {{ $bulan == $nomor ? 'selected' : '' }}>
                                {{ $nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Wilayah</label>
                    <select name="wilayah" class="form-control">
                        <option value="">Semua Wilayah</option>

                        @foreach($wilayahs as $wilayah)
                            <option value="{{ $wilayah->id }}"
                                {{ request('wilayah') == $wilayah->id ? 'selected' : '' }}>
                                {{ $wilayah->nama_wilayah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-filter mr-1"></i>
                        Tampilkan
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>


{{-- RINGKASAN PEMBAYARAN --}}
<div class="row">

    <div class="col-lg-4 col-12">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalPelanggan }}</h3>
                <p>Total Pelanggan</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalLunas }}</h3>
                <p>Sudah Membayar</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalBelumLunas }}</h3>
                <p>Belum Membayar</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
        </div>
    </div>

</div>

{{-- RINGKASAN NOMINAL KEUANGAN --}}
<div class="row">

    {{-- TOTAL TAGIHAN --}}
    <div class="col-lg-4 col-12">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>
                    Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                </h3>
                <p>Total Tagihan</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
        </div>
    </div>

    {{-- SUDAH DIBAYAR --}}
    <div class="col-lg-4 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>
                    Rp {{ number_format($totalSudahDibayar, 0, ',', '.') }}
                </h3>
                <p>Total Sudah Dibayar</p>
            </div>
            <div class="icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
    </div>

    {{-- TUNGGAKAN --}}
    <div class="col-lg-4 col-12">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>
                    Rp {{ number_format($totalTunggakan, 0, ',', '.') }}
                </h3>
                <p>Total Belum Dibayar (Tunggakan)</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
        </div>
    </div>

</div>

{{-- DAFTAR PELANGGAN --}}
<div class="card card-outline card-primary">

    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.75rem;">
        <h3 class="card-title mb-0">
            <i class="fas fa-file-invoice-dollar mr-1" aria-hidden="true"></i>
            Daftar Pembayaran
        </h3>

        <div class="card-tools d-flex align-items-center ml-auto" style="gap: 0.5rem;">
            <span class="badge badge-primary">
                {{ $pelanggans->count() }} Pelanggan
            </span>

            <a href="{{ route('pembayaran.export', request()->query()) }}"
               class="btn btn-success btn-sm"
               data-no-pjax>
                <i class="fas fa-file-excel" aria-hidden="true"></i>
                <span>Export Excel</span>
            </a>
        </div>
    </div>

    <div class="card-body">

        {{-- FILTER TAMBAHAN --}}
        <form action="{{ route('pembayaran.index') }}" method="GET" class="mb-3">

            <input type="hidden" name="tahun" value="{{ $tahun }}">
            <input type="hidden" name="bulan" value="{{ $bulan }}">
            <input type="hidden" name="wilayah" value="{{ request('wilayah') }}">

            <div class="row align-items-end">

                <div class="col-12 col-md-6 col-lg-3 mb-2">
                    <label for="pembayaranSearch">Pencarian</label>
                    <input type="text"
                        id="pembayaranSearch"
                        name="search"
                        class="form-control"
                        placeholder="Kode atau nama pelanggan..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-6 col-md-3 col-lg-2 mb-2">
                    <label for="pembayaranStatusPelanggan">Status Pelanggan</label>
                    <select id="pembayaranStatusPelanggan" name="status_pelanggan" class="form-control">
                        <option value="">Semua</option>
                        <option value="aktif"
                            {{ request('status_pelanggan') == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif"
                            {{ request('status_pelanggan') == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="col-6 col-md-3 col-lg-2 mb-2">
                    <label for="pembayaranStatusBayar">Status Pembayaran</label>
                    <select id="pembayaranStatusBayar" name="status_pembayaran" class="form-control">
                        <option value="">Semua</option>
                        <option value="lunas"
                            {{ request('status_pembayaran') == 'lunas' ? 'selected' : '' }}>
                            Lunas
                        </option>
                        <option value="belum_lunas"
                            {{ request('status_pembayaran') == 'belum_lunas' ? 'selected' : '' }}>
                            Belum Lunas
                        </option>
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2 mb-2">
                    <label for="pembayaranPaket">Paket Internet</label>
                    <select id="pembayaranPaket" name="paket" class="form-control">
                        <option value="">Semua Paket</option>
                        @foreach($pakets as $paket)
                            <option value="{{ $paket->id }}"
                                {{ request('paket') == $paket->id ? 'selected' : '' }}>
                                {{ $paket->nama_paket }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2 mb-2">
                    <label for="pembayaranSektor">Sektor</label>
                    <select id="pembayaranSektor" name="sektor" class="form-control">
                        <option value="">Semua Sektor</option>
                        @foreach($sektors as $sektor)
                            <option value="{{ $sektor }}"
                                {{ request('sektor') == $sektor ? 'selected' : '' }}>
                                {{ $sektor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4 col-lg-1 mb-2">
                    <button type="submit"
                            class="btn btn-primary btn-block"
                            aria-label="Terapkan filter"
                            title="Terapkan filter">
                        <i class="fas fa-search" aria-hidden="true"></i>
                    </button>
                </div>

            </div>

            <div class="mt-1">
                <a href="{{ route('pembayaran.index', [
                    'tahun' => $tahun,
                    'bulan' => $bulan,
                    'wilayah' => request('wilayah')
                ]) }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-sync-alt" aria-hidden="true"></i>
                    <span>Reset Filter</span>
                </a>
            </div>

        </form>


        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="table table-bordered table-hover table-striped">

                <thead class="bg-light">
                    <tr>
                        <th width="45">No</th>
                        <th>Kode Pelanggan</th>
                        <th>Nama Pelanggan</th>
                        <th>Paket Internet</th>
                        <th>Harga</th>
                        <th>Status Pelanggan</th>
                        <th>Status Pembayaran</th>
                        <th width="110">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pelanggans as $index => $pelanggan)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $pelanggan->kode_pelanggan }}
                            </td>

                            <td>
                                <strong>{{ $pelanggan->nama }}</strong>
                            </td>

                            <td>
                                {{ $pelanggan->paket->nama_paket ?? '-' }}
                            </td>

                            <td>
                                @if($pelanggan->paket)
                                    Rp {{ number_format($pelanggan->paket->harga, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($pelanggan->status == 'Aktif')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                @if($pelanggan->status_pembayaran == 'Lunas')
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Lunas
                                    </span>
                                @else
                                    <span class="badge badge-danger">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Belum Lunas
                                    </span>
                                @endif
                            </td>

                            <td>

@if($pelanggan->status_pembayaran == 'Lunas')

    <a href="{{ route('pembayaran.show', $pelanggan->pembayaran_id) }}?{{ http_build_query(request()->query()) }}"
       class="btn btn-info btn-sm">
        <i class="fas fa-eye mr-1"></i>
        Detail
    </a>

                                @elseif(!$pelanggan->paket)

                                    <button type="button"
                                        class="btn btn-secondary btn-sm"
                                        disabled>
                                        Paket Tidak Ada
                                    </button>

                                @else

                                    <button type="button"
                                        class="btn btn-primary btn-sm btn-bayar"

                                        data-id="{{ $pelanggan->id }}"
                                        data-kode="{{ $pelanggan->kode_pelanggan }}"
                                        data-nama="{{ $pelanggan->nama }}"
                                        data-paket="{{ $pelanggan->paket->nama_paket }}"
                                        data-harga="{{ $pelanggan->paket->harga }}"

                                        data-toggle="modal"
                                        data-target="#modalBayar">

                                        <i class="fas fa-money-bill-wave mr-1"></i>
                                        Bayar

                                    </button>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-folder-open fa-2x text-muted mb-2"></i>
                                <p class="mb-0">
                                    Tidak ada data pelanggan pada filter yang dipilih.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="card-footer text-muted">
        Periode pembayaran:
        <strong>{{ $bulans[$bulan] }} {{ $tahun }}</strong>
    </div>

</div>


{{-- MODAL PEMBAYARAN --}}
<div class="modal fade" id="modalBayar" tabindex="-1" role="dialog">

    <div class="modal-dialog modal-md" role="document">

        <div class="modal-content">

            <form action="{{ route('pembayaran.store') }}"
      method="POST"
      id="formPembayaran">

                @csrf

                <div class="modal-header bg-primary">
                    <h5 class="modal-title">
                        <i class="fas fa-money-bill-wave mr-1"></i>
                        Form Pembayaran
                    </h5>

                    <button type="button" class="close text-white"
                        data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="pelanggan_id" id="bayar_pelanggan_id">

                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <input type="hidden" name="bulan" value="{{ $bulan }}">

                    <div class="form-group">
                        <label>Kode Pelanggan</label>
                        <input type="text" id="bayar_kode"
                            class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label>Nama Pelanggan</label>
                        <input type="text" id="bayar_nama"
                            class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label>Paket Internet</label>
                        <input type="text" id="bayar_paket"
                            class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label>Total Pembayaran</label>
                        <input type="text" id="bayar_harga_tampil"
                            class="form-control font-weight-bold text-success"
                            readonly>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Bayar <span class="text-danger">*</span></label>
                        <input type="date"
                            name="tanggal_bayar"
                            class="form-control"
                            value="{{ date('Y-m-d') }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Metode Pembayaran <span class="text-danger">*</span></label>

                        <select name="metode_bayar" class="form-control" required>
                            <option value="">Pilih Metode Pembayaran</option>
                            <option value="Cash">Cash</option>
                            <option value="Transfer">Transfer</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Billing">Billing</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan"
                            class="form-control"
                            rows="3"
                            placeholder="Tambahkan keterangan jika diperlukan..."></textarea>
                    </div>

                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle mr-1"></i>
                        Pastikan data pelanggan dan nominal pembayaran sudah benar.
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary" id="btnKonfirmasiBayar">
                     <i class="fas fa-check-circle mr-1"></i>
                    Konfirmasi Pembayaran
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@stop


@section('js')

<script>
    $(document).ready(function () {

        // Mengambil data pelanggan ketika tombol Bayar diklik
        $('.btn-bayar').on('click', function () {

            let id = $(this).data('id');
            let kode = $(this).data('kode');
            let nama = $(this).data('nama');
            let paket = $(this).data('paket');
            let harga = $(this).data('harga');

            $('#bayar_pelanggan_id').val(id);
            $('#bayar_kode').val(kode);
            $('#bayar_nama').val(nama);
            $('#bayar_paket').val(paket);

            $('#bayar_harga_tampil').val(
                'Rp ' + Number(harga).toLocaleString('id-ID')
            );

        });

        // Konfirmasi sebelum pembayaran disimpan
$('#formPembayaran').on('submit', function (e) {

    let konfirmasi = confirm(
        'Apakah Anda yakin ingin menyimpan pembayaran ini?\n\n' +
        'Pastikan data pelanggan, periode, dan nominal pembayaran sudah benar.'
    );

    if (!konfirmasi) {
        e.preventDefault();
        return false;
    }

    // Mencegah klik tombol berulang
    $('#btnKonfirmasiBayar')
        .prop('disabled', true)
        .html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

});

    });
</script>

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
        padding: 20px;
    }

    .small-box {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,.06);
        transition: transform .2s ease;
    }

    .small-box:hover {
        transform: translateY(-3px);
    }

    .small-box .inner {
        padding: 22px;
    }

    .small-box h3 {
        font-size: 29px;
        font-weight: 700;
    }

    .small-box p {
        font-size: 14px;
        font-weight: 500;
    }

    .small-box .icon {
        top: 10px;
        right: 15px;
    }

    .small-box .icon i {
        font-size: 55px;
        opacity: .25;
    }

    .form-control {
        border-radius: 7px;
        border-color: #dce2e9;
        height: 39px;
    }

    .form-control:focus {
        border-color: #3984dc;
        box-shadow: 0 0 0 2px rgba(57,132,220,.12);
    }

    .btn {
        border-radius: 7px;
        font-weight: 500;
    }

    .table {
        color: #344054;
        font-size: 13px;
    }

    .table thead th {
        background: #f5f7fa;
        color: #344054;
        font-weight: 700;
        border-bottom: 1px solid #e5e9ef;
        border-top: none;
        white-space: nowrap;
        padding: 13px 10px;
    }

    .table tbody td {
        vertical-align: middle;
        padding: 13px 10px;
    }

    .table tbody tr:hover {
        background: #f8faff;
    }

    .badge {
        padding: 7px 10px;
        border-radius: 5px;
        font-weight: 600;
    }

    .modal-content {
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .modal-header {
        border-bottom: none;
    }

    .modal-footer {
