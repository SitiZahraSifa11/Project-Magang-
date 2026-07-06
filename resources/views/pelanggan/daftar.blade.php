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

                    <input
                        type="text"
                        class="form-control"
                        value="Otomatis"
                        readonly>

                </div>

                <div class="col-md-5">

                    <label>Nama</label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        required>

                </div>

                <div class="col-md-4">

                    <label>No WA</label>

                    <input
                        type="text"
                        name="telepon"
                        class="form-control">

                </div>

            </div>

            <br>

            <div class="row">

                <div class="col-md-3">

                    <label>Sektor</label>

                    <input
                        type="text"
                        name="sektor"
                        class="form-control"
                        required>

                </div>

                <div class="col-md-5">

                    <label>Alamat</label>

                    <textarea
                        name="alamat"
                        class="form-control"
                        required></textarea>

                </div>

                <div class="col-md-4">

                    <label>Paket Internet</label>

                    <select
                        name="paket_internet_id"
                        class="form-control">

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
                        class="form-control"
                        placeholder="OFF, Cabut, Pindah Rumah, dll"></textarea>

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

<div class="card">

    <div class="card-header">

        <h5>Daftar Pelanggan</h5>

    </div>

    <div class="card-body">

        <table id="tbl" class="table table-bordered table-striped">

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
                    <th width="120">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($pelanggans as $item)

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

                        <span class="badge badge-success">

                            Aktif

                        </span>

                        @else

                        <span class="badge badge-danger">

                            Nonaktif

                        </span>

                        @endif

                    </td>

<td>

@php
$pembayaran = \App\Models\Pembayaran::where('pelanggan_id', $item->id)
    ->where('tahun', $tahun)
    ->where('bulan', $bulan)
    ->first();
@endphp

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

                        {{ $item->keterangan }}

                    </td>

                 <td>

    <!-- Tombol Edit -->
    <a href="{{ route('pelanggan.edit',$item->id) }}"
        class="btn btn-warning btn-sm">

        <i class="fas fa-edit"></i>

    </a>

    <!-- Tombol Hapus -->
    <form
        action="{{ route('pelanggan.destroy',$item->id) }}"
        method="POST"
        style="display:inline;">

        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">

            <i class="fas fa-trash"></i>

        </button>

    </form>

</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@stop

@section('js')

<script>

$(function(){

    $('#tbl').DataTable({

        responsive:true,

        autoWidth:false,

    });

});

</script>

@stop