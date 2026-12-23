<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pendapatan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #171717;
        }
        h1 {
            font-size: 16px;
            margin: 0 0 4px 0;
        }
        .meta {
            color: #595959;
            margin-bottom: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #D4D4D4;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #F3F3F3;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-row th, .total-row td {
            background-color: #F8F8F8;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Laporan Pendapatan PayNet</h1>
    <div class="meta">
        Periode: {{ DateTime::createFromFormat('!m', $bulan)->format('F') }} {{ $tahun }}
        &middot; Wilayah: {{ $wilayahData ? $wilayahData->nama_wilayah : 'Semua Wilayah' }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="35">No</th>
                <th width="85">Tanggal Bayar</th>
                <th>Nama Pelanggan</th>
                <th>Wilayah</th>
                <th>Paket</th>
                <th class="text-right" width="110">Nominal</th>
                <th class="text-center" width="75">Metode</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pembayarans as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->tanggal_bayar ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y') : '-' }}</td>
                <td>{{ $item->pelanggan->nama ?? '-' }}</td>
                <td>{{ $item->pelanggan->wilayah->nama_wilayah ?? '-' }}</td>
                <td>{{ $item->pelanggan->paket->nama_paket ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                <td class="text-center">{{ $item->metode_bayar ?? '-' }}</td>
                <td>{{ $item->keterangan ?: '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Belum ada transaksi pembayaran pada periode ini.</td>
            </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="5" class="text-right">Total Pendapatan</td>
                <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
