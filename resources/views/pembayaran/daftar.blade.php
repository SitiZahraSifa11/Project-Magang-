@extends('adminlte::page')

@section('title','Pembayaran')

@section('plugins.Datatables', true)

@section('content_header')

<h3>
    Pembayaran
    <small>{{ $wilayahData->nama_wilayah }}</small>
</h3>

@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="card">

    <div class="card-header">

        <div class="row align-items-end">

            <div class="col-12 col-md-4 mb-2 mb-md-0">
                <label for="searchNama" class="small text-muted mb-1">Cari Pelanggan</label>
                <input
                    type="text"
                    id="searchNama"
                    class="form-control"
                    placeholder="Nama atau kode pelanggan...">

            </div>

            <div class="col-6 col-md-2 mb-2 mb-md-0">
                <label for="filterStatus" class="small text-muted mb-1">Status</label>
                <select id="filterStatus" class="form-control">

                    <option value="">Semua Status</option>
                    <option value="Lunas">Lunas</option>
                    <option value="Belum Lunas">Belum Lunas</option>

                </select>

            </div>

            <div class="col-6 col-md-3 mb-2 mb-md-0">
                <label for="filterPaket" class="small text-muted mb-1">Paket</label>
                <select id="filterPaket" class="form-control">

                    <option value="">Semua Paket</option>

                    @foreach($pelanggans->pluck('paket.nama_paket')->unique() as $paket)

                        <option value="{{ $paket }}">
                            {{ $paket }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-12 col-md-3">

                <button
                    type="button"
                    id="resetFilter"
                    class="btn btn-secondary btn-block">

                    Reset Filter

                </button>

            </div>

        </div>

    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
        <table id="tblPembayaran" class="table table-bordered table-striped mb-0">

            <thead>

            <tr>

                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Paket</th>
                <th>Harga</th>
                <th>Status</th>
                <th width="120">Aksi</th>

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

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->kode_pelanggan }}</td>

                <td>{{ $item->nama }}</td>

                <td>{{ $item->paket->nama_paket }}</td>

                <td>

                    Rp {{ number_format($item->paket->harga,0,',','.') }}

                </td>

                <td>

                    @if($pembayaran)

                        <span class="badge badge-success">

                            Lunas

                        </span>

                    @else

                        <span class="badge badge-danger">

                            Belum Lunas

                        </span>

                    @endif

                </td>

                <td>

                    @if(!$pembayaran)

                        <a
                            href="{{ route('pembayaran.bayar',$item->id) }}?tahun={{ $tahun }}&bulan={{ $bulan }}"
                            class="btn btn-success btn-sm">

                            Bayar

                        </a>

                    @else

                        <button
                            class="btn btn-secondary btn-sm"
                            disabled>

                            Sudah

                        </button>

                    @endif

                </td>

            </tr>

            @endforeach

            </tbody>

        </table>
        </div>
    </div>

</div>

@stop

@section('js')

<script>

$(function(){

    var table = $('#tblPembayaran').DataTable({

        responsive:true,

        autoWidth:false,

        pageLength:25,

        language:{

            search:"",
            zeroRecords:"Data tidak ditemukan",
            info:"Menampilkan _START_ - _END_ dari _TOTAL_ data"

        }

    });

    // Search realtime
    $('#searchNama').keyup(function(){

        table.search($(this).val()).draw();

    });

    // Filter Status
    $('#filterStatus').change(function(){

        table.column(5).search($(this).val()).draw();

    });

    // Filter Paket
    $('#filterPaket').change(function(){

        table.column(3).search($(this).val()).draw();

    });

    // Reset
    $('#resetFilter').click(function(){

        $('#searchNama').val('');
        $('#filterStatus').val('');
        $('#filterPaket').val('');

        table.search('').columns().search('').draw();

    });

});

</script>

@stop