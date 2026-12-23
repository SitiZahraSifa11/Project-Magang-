@extends('adminlte::page')

@section('title','Data Pelanggan')

@section('plugins.Datatables',true)

@section('content_header')

<h3>
    {{ $wilayahData->nama_wilayah }}
    <small>
        Tahun {{ $tahun }} -
        {{ DateTime::createFromFormat('!m',$bulan)->format('F') }}
    </small>
</h3>

@stop

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(in_array(auth()->user()->role->nama_role,['Administrator','Finance']))

<div class="card">

<div class="card-header">
<h5>Tambah Pelanggan</h5>
</div>

<div class="card-body">

<form action="{{ route('pelanggan.store') }}" method="POST">

@csrf

<input type="hidden" name="tahun" value="{{ $tahun }}">
<input type="hidden" name="bulan" value="{{ $bulan }}">
<input type="hidden" name="wilayah_id" value="{{ $wilayahData->id }}">

<div class="row">

<div class="col-md-3">
<label>Kode Pelanggan</label>
<input class="form-control" value="Otomatis" readonly>
</div>

<div class="col-md-5">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="col-md-4">
<label>No WA</label>
<input type="text" name="telepon" class="form-control">
</div>

</div>

<br>

<div class="row">

<div class="col-md-3">
<label>Sektor</label>
<input type="text" name="sektor" class="form-control" required>
</div>

<div class="col-md-5">
<label>Alamat</label>
<textarea name="alamat" class="form-control" required></textarea>
</div>

<div class="col-md-4">
<label>Paket Internet</label>

<select name="paket_internet_id" class="form-control">

@foreach($pakets as $paket)

<option value="{{ $paket->id }}">
{{ $paket->nama_paket }}
</option>

@endforeach

</select>

</div>

</div>

<br>

<div class="row">

<div class="col-md-3">

<label>Tanggal Daftar</label>

<input
type="date"
name="tanggal_daftar"
class="form-control"
required>

</div>

<div class="col-md-3">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Aktif">Aktif</option>
<option value="Nonaktif">Nonaktif</option>

</select>

</div>

<div class="col-md-6">

<label>Keterangan</label>

<textarea
name="keterangan"
class="form-control"></textarea>

</div>

</div>

<br>

<button class="btn btn-success">
<i class="fas fa-save"></i>
Simpan
</button>

</form>

</div>

</div>

@endif


<div class="card">

    <div class="card-header">
        <h5>Daftar Pelanggan</h5>
    </div>

    <div class="card-body">

<div class="mb-3">
    <a href="{{ route('pelanggan.export.pdf',[$tahun,$bulan,$wilayahData->id]) }}"
       class="btn btn-danger">
        <i class="fas fa-file-pdf"></i> Export PDF
    </a>

    @if(in_array(auth()->user()->role->nama_role,['Administrator','Finance']))
        <a href="{{ route('pelanggan.sampah') }}"
           class="btn btn-secondary">
            <i class="fas fa-trash-alt"></i> Sampah Pelanggan
        </a>
    @endif
</div>

        <div class="row mb-3">

            <div class="col-md-3">
                <input type="text"
                       id="searchNama"
                       class="form-control"
                       placeholder="Cari nama / kode pelanggan">
            </div>

            <div class="col-md-2">
                <select id="filterStatus" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>

            <div class="col-md-2">
                <select id="filterBayar" class="form-control">
                    <option value="">Semua Pembayaran</option>
                    <option value="Lunas">Lunas</option>
                    <option value="Belum Lunas">Belum Lunas</option>
                </select>
            </div>

            <div class="col-md-2">
                <select id="filterPaket" class="form-control">
                    <option value="">Semua Paket</option>

                    @foreach($pakets as $paket)
                        <option value="{{ $paket->nama_paket }}">
                            {{ $paket->nama_paket }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-2">
                <select id="filterSektor" class="form-control">

                    <option value="">Semua Sektor</option>

                    @foreach($pelanggans->unique('sektor') as $plg)
                        <option value="{{ $plg->sektor }}">
                            {{ $plg->sektor }}
                        </option>
                    @endforeach

                </select>
            </div>

        </div>

        <div class="table-responsive">
        <table id="tbl" class="table table-bordered table-striped mb-0">

<thead>

<tr>

<th>No</th>
<th>Kode</th>
<th>Nama</th>
<th>Sektor</th>
<th>Alamat</th>
<th>BW</th>
<th>Paket</th>
<th>Harga</th>
<th>Status</th>
<th>Status Pembayaran</th>
<th>Keterangan</th>
@if(in_array(auth()->user()->role->nama_role,['Administrator','Finance']))
<th>Aksi</th>
@endif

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

<td>{{ $item->sektor }}</td>

<td>{{ $item->alamat }}</td>

<td>{{ $item->paket->bandwidth }} Mbps</td>

<td>{{ $item->paket->nama_paket }}</td>

<td>
Rp {{ number_format($item->paket->harga,0,',','.') }}
</td>

<td>
@if($item->status=='Aktif')
<span class="badge badge-success">Aktif</span>
@else
<span class="badge badge-danger">Nonaktif</span>
@endif
</td>

<td>
@if($pembayaran)
<span class="badge badge-success">Lunas</span>
@else
<span class="badge badge-danger">Belum Lunas</span>
@endif
</td>

<td>{{ $item->keterangan }}</td>

@if(in_array(auth()->user()->role->nama_role,['Administrator','Finance']))
<td>
<div class="d-flex flex-wrap" style="gap: 0.35rem;">
<a href="{{ route('pelanggan.edit',$item->id) }}"
class="btn btn-warning btn-sm"
aria-label="Edit pelanggan {{ $item->nama }}">
<i class="fas fa-edit" aria-hidden="true"></i>
</a>

<form
action="{{ route('pelanggan.destroy',$item->id) }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button
type="submit"
class="btn btn-danger btn-sm"
aria-label="Hapus pelanggan {{ $item->nama }}"
onclick="return confirm('Hapus pelanggan?')">

<i class="fas fa-trash" aria-hidden="true"></i>

</button>

</form>
</div>
</td>
@endif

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
$(function () {

    var table = $('#tbl').DataTable({
        responsive: false,
        autoWidth: false,
        pageLength: 25,
        language:{
            search:"",
            lengthMenu:"Tampilkan _MENU_ data",
            zeroRecords:"Data tidak ditemukan",
            info:"Menampilkan _START_ - _END_ dari _TOTAL_ pelanggan"
        }
    });

    // SEARCH NAMA
    $('#searchNama').keyup(function(){
        table.search($(this).val()).draw();
    });

    // FILTER CUSTOM
    $.fn.dataTable.ext.search.push(function(settings, data){

        var status = $('#filterStatus').val();
        var bayar  = $('#filterBayar').val();
        var paket  = $('#filterPaket').val();
        var sektor = $('#filterSektor').val();

        var colStatus = data[8].trim();
        var colBayar  = data[9].trim();
        var colPaket  = data[6].trim();
        var colSektor = data[3].trim();

        if(status && colStatus != status)
            return false;

        if(bayar && colBayar != bayar)
            return false;

        if(paket && colPaket != paket)
            return false;

        if(sektor && colSektor != sektor)
            return false;

        return true;
    });

    $('#filterStatus,#filterBayar,#filterPaket,#filterSektor').change(function(){
        table.draw();
    });

});
</script>

@stop