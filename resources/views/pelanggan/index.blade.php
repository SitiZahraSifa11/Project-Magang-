
@extends('adminlte::page')

@section('title', 'Data Pelanggan')

@section('plugins.Datatables', true)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3>Data Pelanggan</h3>
            <small class="text-muted">
                Periode {{ $bulans[$bulan] }} {{ $tahun }}
            </small>
        </div>

        @if(in_array(auth()->user()->role->nama_role ?? '', ['Administrator', 'Finance']))
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahPelanggan">
                <i class="fas fa-plus mr-1"></i> Tambah Pelanggan
            </button>
        @endif
    </div>
@stop

@section('content')
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>
            <i class="fas fa-exclamation-circle"></i>
            Data belum dapat disimpan!
        </strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
@endif

{{-- FILTER PERIODE --}}
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter mr-1"></i> Filter Data Pelanggan
        </h3>
    </div>

    <div class="card-body">
        <form action="{{ route('pelanggan.index') }}" method="GET">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label>Tahun</label>
                    <select name="tahun" class="form-control">
                        @foreach($tahuns as $item)
                            <option value="{{ $item }}" {{ $tahun == $item ? 'selected' : '' }}>
                                {{ $item }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Bulan</label>
                    <select name="bulan" class="form-control">
                        @foreach($bulans as $nomor => $nama)
                            <option value="{{ $nomor }}" {{ $bulan == $nomor ? 'selected' : '' }}>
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

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-search mr-1"></i> Tampilkan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- RINGKASAN --}}
<div class="row">
    <div class="col-md-4">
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

    <div class="col-md-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $pelanggans->where('status', 'Aktif')->count() }}</h3>
                <p>Pelanggan Aktif</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-check"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $pelanggans->where('status', 'Nonaktif')->count() }}</h3>
                <p>Pelanggan Nonaktif</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-times"></i>
            </div>
        </div>
    </div>
</div>

{{-- TABEL PELANGGAN --}}
<div class="card">
<div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title">Daftar Pelanggan</h3>

    <div class="card-tools d-flex align-items-center">

        @if(request()->filled('wilayah'))
<a href="{{ route('pelanggan.export.pdf', [
    'tahun' => $tahun,
    'bulan' => $bulan,
    'wilayah' => request('wilayah') ?? 'semua'
]) }}" class="btn btn-danger btn-sm mr-2" target="_blank">
    <i class="fas fa-file-pdf mr-1"></i> Export PDF
</a>
        @endif

        @if(in_array(auth()->user()->role->nama_role ?? '', ['Administrator', 'Finance']))
            <a href="{{ route('pelanggan.sampah') }}"
               class="btn btn-secondary btn-sm">
                <i class="fas fa-trash mr-1"></i> Sampah Pelanggan
            </a>
        @endif

    </div>
</div>

    <div class="card-body table-responsive">
        <table id="tabelPelanggan" class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Pelanggan</th>
                    <th>Wilayah</th>
                    <th>Sektor</th>
                    <th>Alamat</th>
                    <th>Bandwidth</th>
                    <th>Paket</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Keterangan</th>
<th width="110" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pelanggans as $pelanggan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pelanggan->kode_pelanggan }}</td>
                        <td>{{ $pelanggan->nama }}</td>
                        <td>{{ $pelanggan->wilayah->nama_wilayah ?? '-' }}</td>
                        <td>{{ $pelanggan->sektor }}</td>
                        <td>{{ $pelanggan->alamat }}</td>
                        <td>{{ $pelanggan->paket->bandwidth ?? '-' }}</td>
                        <td>{{ $pelanggan->paket->nama_paket ?? '-' }}</td>
                        <td>
                            Rp {{ number_format($pelanggan->paket->harga ?? 0, 0, ',', '.') }}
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
                                <span class="badge badge-success">Lunas</span>
                            @else
                                <span class="badge badge-danger">Belum Lunas</span>
                            @endif
                        </td>
<td>{{ $pelanggan->keterangan ?? '-' }}</td>

<td class="text-center">
    <a href="{{ route('pelanggan.edit', $pelanggan->id) }}"
       class="btn btn-warning btn-xs" title="Edit">
        <i class="fas fa-edit"></i>
    </a>

    <form action="{{ route('pelanggan.destroy', $pelanggan->id) }}"
          method="POST" class="d-inline"
          onsubmit="return confirm('Yakin ingin memindahkan pelanggan ini ke sampah?')">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger btn-xs" title="Hapus">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</td>

</tr>                @empty
                    <tr>
                        <td colspan="{{ in_array(auth()->user()->role, ['Administrator', 'Finance']) ? 13 : 12 }}"
                            class="text-center text-muted">
                            Belum ada data pelanggan pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH PELANGGAN --}}
@if(in_array(auth()->user()->role->nama_role ?? '', ['Administrator', 'Finance']))
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('pelanggan.store') }}" method="POST">
                @csrf

                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pelanggan</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Wilayah <span class="text-danger">*</span></label>
                            <select name="wilayah_id" class="form-control" required>
                                <option value="">Pilih Wilayah</option>
                                @foreach($wilayahs as $wilayah)
                                    <option value="{{ $wilayah->id }}"
                                        {{ old('wilayah_id', request('wilayah')) == $wilayah->id ? 'selected' : '' }}>
                                        {{ $wilayah->nama_wilayah }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Nama Pelanggan <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control"
                                   value="{{ old('nama') }}" required>
                        </div>


<div class="col-md-6 form-group">
    <label>No. WhatsApp</label>
    <input type="tel"
           name="telepon"
           class="form-control"
           placeholder="Contoh: 081234567890"
           value="{{ old('telepon') }}">
    <small class="text-muted">
        Masukkan nomor WhatsApp yang aktif.
    </small>
</div>


<div class="col-md-6 form-group">
    <label>Sektor <span class="text-danger">*</span></label>
    <input type="text"
           name="sektor"
           class="form-control"
           placeholder="Contoh: Sektor 1, Sektor A, atau Cibadak"
           value="{{ old('sektor') }}"
           required>
    <small class="text-muted">
        Masukkan nama sektor sesuai lokasi pelanggan.
    </small>
</div>

                        <div class="col-md-12 form-group">
                            <label>Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat') }}</textarea>
                        </div>

                       <div class="col-md-6 form-group">
    <label>Paket Internet <span class="text-danger">*</span></label>

    <select name="paket_internet_id" class="form-control" required>
        <option value="">Pilih Paket</option>

        @foreach($pakets as $paket)
            <option value="{{ $paket->id }}"
                {{ old('paket_internet_id') == $paket->id ? 'selected' : '' }}>
                {{ $paket->nama_paket }}
                - {{ $paket->bandwidth }}
                - Rp {{ number_format($paket->harga, 0, ',', '.') }}
            </option>
        @endforeach
    </select>
</div>

                        <div class="col-md-6 form-group">
                            <label>Tanggal Daftar <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_daftar" class="form-control"
                                   value="{{ old('tanggal_daftar', now()->toDateString()) }}" required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Keterangan</label>
                            <input type="text" name="keterangan" class="form-control"
                                   value="{{ old('keterangan') }}">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan Pelanggan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@stop

@section('js')
<script>
    $(function () {
        $('#tabelPelanggan').DataTable({
            responsive: true,
            autoWidth: false,
            ordering: true,
            pageLength: 10,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data pelanggan",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>
@stop
