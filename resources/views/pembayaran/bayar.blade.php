@extends('adminlte::page')

@section('title', 'Pembayaran')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.75rem;">
    <div>
        <h1 class="h3 font-weight-bold mb-1">Pembayaran Pelanggan</h1>
        <p class="text-muted mb-0">
            Periode {{ DateTime::createFromFormat('!m', $bulan)->format('F') }} {{ $tahun }}
        </p>
    </div>
    <a href="{{ route('pembayaran.daftar', ['tahun' => $tahun, 'bulan' => $bulan, 'wilayah' => $pelanggan->wilayah_id]) }}"
       class="btn btn-secondary">
        <i class="fas fa-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Daftar</span>
    </a>
</div>
@stop

@section('content')

@if($errors->any())
<div class="alert alert-danger" role="alert">
    <strong>Periksa kembali isian formulir:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
    <div class="col-12 col-lg-5 mb-3 mb-lg-0">
        <div class="card card-outline card-primary h-100">
            <div class="card-header">
                <h2 class="card-title h5 mb-0 font-weight-bold">Ringkasan Tagihan</h2>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5 text-muted">Kode Pelanggan</dt>
                    <dd class="col-sm-7 font-weight-bold tabular-nums">{{ $pelanggan->kode_pelanggan ?? '-' }}</dd>

                    <dt class="col-sm-5 text-muted">Nama Pelanggan</dt>
                    <dd class="col-sm-7 font-weight-bold">{{ $pelanggan->nama }}</dd>

                    <dt class="col-sm-5 text-muted">Paket Internet</dt>
                    <dd class="col-sm-7">{{ $pelanggan->paket->nama_paket }}</dd>

                    <dt class="col-sm-5 text-muted">Bandwidth</dt>
                    <dd class="col-sm-7 tabular-nums">{{ $pelanggan->paket->bandwidth ?? '-' }} Mbps</dd>

                    <dt class="col-sm-5 text-muted mb-0">Total Tagihan</dt>
                    <dd class="col-sm-7 mb-0 h4 font-weight-bold tabular-nums" style="color: var(--text-primary);">
                        Rp {{ number_format($pelanggan->paket->harga, 0, ',', '.') }}
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <h2 class="card-title h5 mb-0 font-weight-bold">Form Input Pembayaran</h2>
            </div>

            <form action="{{ route('pembayaran.store') }}" method="POST" id="formPembayaran">
                @csrf

                <input type="hidden" name="pelanggan_id" value="{{ $pelanggan->id }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">

                <div class="card-body">
                    <div class="form-group">
                        <label for="tanggal_bayar">Tanggal Bayar</label>
                        <input
                            type="date"
                            id="tanggal_bayar"
                            name="tanggal_bayar"
                            class="form-control @error('tanggal_bayar') is-invalid @enderror"
                            value="{{ old('tanggal_bayar', date('Y-m-d')) }}"
                            required>
                        @error('tanggal_bayar')
                            <div class="invalid-feedback" role="alert">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="metode_bayar">Metode Pembayaran</label>
                        <select
                            id="metode_bayar"
                            name="metode_bayar"
                            class="form-control @error('metode_bayar') is-invalid @enderror"
                            required>
                            @foreach(['Cash', 'Transfer', 'QRIS', 'Billing'] as $metode)
                                <option value="{{ $metode }}" {{ old('metode_bayar') === $metode ? 'selected' : '' }}>
                                    {{ $metode }}
                                </option>
                            @endforeach
                        </select>
                        @error('metode_bayar')
                            <div class="invalid-feedback" role="alert">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label for="keterangan">Keterangan <span class="text-muted font-weight-normal">(opsional)</span></label>
                        <textarea
                            id="keterangan"
                            name="keterangan"
                            rows="3"
                            class="form-control @error('keterangan') is-invalid @enderror"
                            placeholder="Catatan tambahan pembayaran...">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback" role="alert">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="card-footer d-flex flex-wrap justify-content-end" style="gap: 0.5rem;">
                    <a href="{{ route('pembayaran.daftar', ['tahun' => $tahun, 'bulan' => $bulan, 'wilayah' => $pelanggan->wilayah_id]) }}"
                       class="btn btn-secondary">
                        Batal
                    </a>
                    <button type="submit" id="btnSimpanPembayaran" class="btn btn-success">
                        <i class="fas fa-save" aria-hidden="true"></i>
                        <span>Simpan Pembayaran</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@stop

@section('js')
<script>
    (function () {
        var form = document.getElementById('formPembayaran');
        var btn = document.getElementById('btnSimpanPembayaran');
        if (form && btn) {
            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Menyimpan...</span>';
            });
        }
    })();
</script>
@stop
