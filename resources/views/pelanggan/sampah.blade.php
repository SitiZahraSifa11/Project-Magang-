
@extends('adminlte::page')

@section('title', 'Sampah Pelanggan')

@section('plugins.Datatables', true)

@section('content_header')
    <h1>
        <i class="fas fa-trash-alt mr-2"></i>
        Sampah Pelanggan
    </h1>
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-1"></i>
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
@endif

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-users mr-1"></i>
            Daftar Pelanggan Terhapus
        </h3>

        <div class="card-tools">
            <a href="{{ url('/pelanggan') }}"
               class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="card-body">

        <div class="alert alert-warning">
            <i class="fas fa-info-circle mr-1"></i>
            Data pelanggan yang berada di halaman ini belum dihapus
            secara permanen dan masih dapat dipulihkan.
        </div>

        <div class="row mb-3">

            <div class="col-md-4">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ $pelanggans->total() }}</h3>
                        <p>Total Pelanggan Terhapus</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-trash-alt"></i>
                    </div>
                </div>
            </div>

        </div>

        <div class="table-responsive">

            <table id="tabelSampah"
                   class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Pelanggan</th>
                        <th>Wilayah</th>
                        <th>Paket Internet</th>
                        <th>Tanggal Dihapus</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pelanggans as $index => $pelanggan)

                        <tr>
                            <td>{{ $pelanggans->firstItem() + $index }}</td>

                            <td>{{ $pelanggan->kode_pelanggan }}</td>

                            <td>{{ $pelanggan->nama }}</td>

                            <td>
                                {{ $pelanggan->wilayah->nama_wilayah ?? '-' }}
                            </td>

                            <td>
                                {{ $pelanggan->paket->nama_paket ?? '-' }}
                            </td>

                            <td>
                                {{ $pelanggan->deleted_at
                                    ? $pelanggan->deleted_at->format('d-m-Y H:i')
                                    : '-' }}
                            </td>

                          <td class="text-center">
    @if(in_array(auth()->user()->role->nama_role ?? '', ['Administrator', 'Finance']))
        <form action="{{ route('pelanggan.restore', $pelanggan->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin memulihkan pelanggan {{ $pelanggan->nama }}?')">

            @csrf

            <button type="submit" class="btn btn-success btn-sm">
                <i class="fas fa-undo"></i>
                Pulihkan
            </button>

        </form>
    @endif
</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                <i class="fas fa-trash fa-2x text-muted mb-2"></i>
                                <p class="mb-0">
                                    Tidak ada pelanggan terhapus.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $pelanggans->links() }}
        </div>

    </div>
</div>

@stop
