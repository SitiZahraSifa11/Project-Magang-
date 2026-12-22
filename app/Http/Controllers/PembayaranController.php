<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Wilayah;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\PaketInternet;
use Carbon\Carbon;

class PembayaranController extends Controller
{
    /**
     * Halaman utama pembayaran.
     */
    public function index(Request $request)
    {
        // Filter tahun dan bulan
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = (int) $request->input('bulan', now()->month);

        $request->validate([
            'tahun' => 'sometimes|integer|min:2024|max:' . max(2040, now()->year),
            'bulan' => 'sometimes|integer|min:1|max:12',
            'wilayah' => 'nullable|exists:wilayahs,id',
            'status_pelanggan' => 'nullable|in:aktif,nonaktif',
            'status_pembayaran' => 'nullable|in:lunas,belum_lunas',
            'paket' => 'nullable|integer',
            'sektor' => 'nullable|string',
            'search' => 'nullable|string|max:100',
        ]);

        // Akhir periode pembayaran
        $periode = Carbon::create($tahun, $bulan, 1)
            ->endOfMonth()
            ->toDateString();

        // Data untuk dropdown
        $tahuns = range(2024, max(2040, now()->year));
        $bulans = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $wilayahs = Wilayah::orderBy('nama_wilayah')->get();

        $pakets = PaketInternet::orderBy('nama_paket')->get();

        $sektors = Pelanggan::whereNotNull('sektor')
            ->where('sektor', '<>', '')
            ->distinct()
            ->orderBy('sektor')
            ->pluck('sektor');

        // Query utama pelanggan
        $query = Pelanggan::with([
            'paket',
            'pembayaran' => function ($q) use ($tahun, $bulan) {
                $q->where('tahun', $tahun)
                    ->where('bulan', $bulan);
            }
        ])
        ->whereDate('tanggal_daftar', '<=', $periode)
        ->orderBy('nama');

        // Filter wilayah
        if ($request->filled('wilayah')) {
            $query->where('wilayah_id', $request->wilayah);
        }

        // Filter status pelanggan
        if ($request->filled('status_pelanggan')) {
            $query->where(
                'status',
                $request->status_pelanggan === 'aktif'
                    ? 'Aktif'
                    : 'Nonaktif'
            );
        }

        // Filter paket internet
        if ($request->filled('paket')) {
            $query->where('paket_internet_id', $request->paket);
        }

        // Filter sektor
        if ($request->filled('sektor')) {
            $query->where('sektor', $request->sektor);
        }

        // Pencarian kode atau nama pelanggan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_pelanggan', 'ILIKE', "%{$search}%")
                    ->orWhere('nama', 'ILIKE', "%{$search}%");
            });
        }

        // Filter status pembayaran
        if ($request->status_pembayaran === 'lunas') {
            $query->whereHas('pembayaran', function ($q) use ($tahun, $bulan) {
                $q->where('tahun', $tahun)
                    ->where('bulan', $bulan);
            });
        } elseif ($request->status_pembayaran === 'belum_lunas') {
            $query->whereDoesntHave('pembayaran', function ($q) use ($tahun, $bulan) {
                $q->where('tahun', $tahun)
                    ->where('bulan', $bulan);
            });
        }

        $pelanggans = $query->get();

foreach ($pelanggans as $pelanggan) {
    $pembayaran = $pelanggan->pembayaran->first();

    $pelanggan->setAttribute(
        'status_pembayaran',
        $pembayaran ? 'Lunas' : 'Belum Lunas'
    );

    $pelanggan->setAttribute(
        'pembayaran_id',
        $pembayaran?->id
    );
}

                // Ringkasan pembayaran berdasarkan periode dan wilayah
        $queryRingkasan = Pelanggan::with([
            'paket',
            'pembayaran' => function ($q) use ($tahun, $bulan) {
                $q->where('tahun', $tahun)
                    ->where('bulan', $bulan);
            }
        ])
        ->whereDate('tanggal_daftar', '<=', $periode);

        // Filter wilayah
        if ($request->filled('wilayah')) {
            $queryRingkasan->where('wilayah_id', $request->wilayah);
        }

        $ringkasan = $queryRingkasan->get();

        // Total pelanggan
        $totalPelanggan = $ringkasan->count();

        // Jumlah pelanggan yang sudah membayar
        $totalLunas = $ringkasan->filter(function ($item) {
            return $item->pembayaran->isNotEmpty();
        })->count();

        // Jumlah pelanggan belum membayar
        $totalBelumLunas = $totalPelanggan - $totalLunas;

        // Total tagihan seluruh pelanggan
        $totalTagihan = $ringkasan->sum(function ($item) {
            return $item->paket->harga ?? 0;
        });

        // Total uang yang sudah diterima
        $totalSudahDibayar = $ringkasan->sum(function ($item) {
            return $item->pembayaran
                ->where('status', 'Lunas')
                ->sum('jumlah_bayar');
        });

        // Total tagihan yang belum dibayar
        $totalTunggakan = max(0, $totalTagihan - $totalSudahDibayar);

        return view('pembayaran.index', compact(
            'tahun',
            'bulan',
            'tahuns',
            'bulans',
            'wilayahs',
            'pakets',
            'sektors',
            'pelanggans',
            'totalPelanggan',
            'totalLunas',
            'totalBelumLunas',
            'totalTagihan',
            'totalSudahDibayar',
            'totalTunggakan'
        ));

        return view('pembayaran.index', compact(
            'tahun',
            'bulan',
            'tahuns',
            'bulans',
            'wilayahs',
            'pakets',
            'sektors',
            'pelanggans',
            'totalPelanggan',
            'totalLunas',
            'totalBelumLunas'
        ));
    }

    /**
     * Menyimpan transaksi pembayaran.
     */
public function store(Request $request)
{
    $request->validate([
        'pelanggan_id' => 'required|exists:pelanggans,id',
        'tahun' => 'required|integer|min:2024|max:' . max(2040, now()->year),
        'bulan' => 'required|integer|min:1|max:12',
        'tanggal_bayar' => 'required|date',
        'metode_bayar' => 'required|in:Cash,Transfer,QRIS,Billing',
        'keterangan' => 'nullable|string',
    ]);

    try {

        DB::transaction(function () use ($request) {

            $pelanggan = Pelanggan::with('paket')
                ->lockForUpdate()
                ->findOrFail($request->pelanggan_id);

            if (!$pelanggan->paket) {
                throw new \Exception(
                    'Paket internet pelanggan tidak ditemukan.'
                );
            }

            // Cek pembayaran pada periode yang sama
            $cek = Pembayaran::where('pelanggan_id', $pelanggan->id)
                ->where('tahun', $request->tahun)
                ->where('bulan', $request->bulan)
                ->exists();

            if ($cek) {
                throw new \Exception(
                    'Pelanggan sudah melakukan pembayaran.'
                );
            }

            // Simpan pembayaran
            Pembayaran::create([
                'pelanggan_id' => $pelanggan->id,
                'tahun' => $request->tahun,
                'bulan' => $request->bulan,
                'tanggal_bayar' => $request->tanggal_bayar,
                'jumlah_bayar' => $pelanggan->paket->harga,
                'metode_bayar' => $request->metode_bayar,
                'status' => 'Lunas',
                'keterangan' => $request->keterangan,
            ]);

        });

        return redirect()->route('pembayaran.index', [
            'tahun' => $request->tahun,
            'bulan' => $request->bulan,
        ])->with('success', 'Pembayaran berhasil disimpan.');

} catch (\Illuminate\Database\QueryException $e) {

    return redirect()->route('pembayaran.index', [
        'tahun' => $request->tahun,
        'bulan' => $request->bulan,
    ])->with(
        'error',
        'Pembayaran gagal disimpan. Pelanggan kemungkinan sudah memiliki pembayaran pada periode tersebut.'
    );

} catch (\Exception $e) {

    return redirect()->route('pembayaran.index', [
        'tahun' => $request->tahun,
        'bulan' => $request->bulan,
    ])->with('error', $e->getMessage());

}
}


/**
 * Menampilkan detail pembayaran dan riwayat transaksi pelanggan.
 */
public function show($id)
{
    $pembayaran = Pembayaran::with([
        'pelanggan.paket',
        'pelanggan.wilayah',
        'pelanggan.pembayaran' => function ($query) {
            $query->orderByDesc('tahun')
                  ->orderByDesc('bulan')
                  ->orderByDesc('tanggal_bayar');
        }
    ])->findOrFail($id);

    // Nama bulan
    $namaBulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    // Ambil seluruh riwayat pembayaran pelanggan
    $riwayatPembayaran = $pembayaran->pelanggan->pembayaran
    ->sortByDesc(function ($item) {
        return sprintf(
            '%04d-%02d-%02d',
            $item->tahun,
            $item->bulan,
            $item->tanggal_bayar
                ? \Carbon\Carbon::parse($item->tanggal_bayar)->day
                : 0
        );
    })
    ->values();

    // Hitung total nominal pembayaran
    $totalPembayaran = $riwayatPembayaran->sum('jumlah_bayar');

    // Hitung jumlah bulan yang sudah lunas
    $jumlahBulanLunas = $riwayatPembayaran
        ->where('status', 'Lunas')
        ->count();

    return view('pembayaran.detail', compact(
        'pembayaran',
        'namaBulan',
        'riwayatPembayaran',
        'totalPembayaran',
        'jumlahBulanLunas'
    ));
}


/**
 * Export laporan pembayaran ke Excel-compatible CSV.
 */
public function export(Request $request)
{
    $request->validate([
        'tahun' => 'required|integer|min:2024|max:' . max(2040, now()->year),
        'bulan' => 'required|integer|min:1|max:12',
        'wilayah' => 'nullable|exists:wilayahs,id',
        'status_pelanggan' => 'nullable|in:aktif,nonaktif',
        'status_pembayaran' => 'nullable|in:lunas,belum_lunas',
        'paket' => 'nullable|integer',
        'sektor' => 'nullable|string',
        'search' => 'nullable|string|max:100',
    ]);

    $tahun = (int) $request->tahun;
    $bulan = (int) $request->bulan;

    $periode = Carbon::create($tahun, $bulan, 1)
        ->endOfMonth()
        ->toDateString();

    $query = Pelanggan::with([
        'paket',
        'pembayaran' => function ($q) use ($tahun, $bulan) {
            $q->where('tahun', $tahun)
                ->where('bulan', $bulan);
        }
    ])
    ->whereDate('tanggal_daftar', '<=', $periode)
    ->orderBy('nama');

    if ($request->filled('wilayah')) {
        $query->where('wilayah_id', $request->wilayah);
    }

    if ($request->filled('status_pelanggan')) {
        $query->where(
            'status',
            $request->status_pelanggan === 'aktif'
                ? 'Aktif'
                : 'Nonaktif'
        );
    }

    if ($request->filled('paket')) {
        $query->where('paket_internet_id', $request->paket);
    }

    if ($request->filled('sektor')) {
        $query->where('sektor', $request->sektor);
    }

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('kode_pelanggan', 'ILIKE', "%{$search}%")
                ->orWhere('nama', 'ILIKE', "%{$search}%");
        });
    }

    if ($request->status_pembayaran === 'lunas') {
        $query->whereHas('pembayaran', function ($q) use ($tahun, $bulan) {
            $q->where('tahun', $tahun)
                ->where('bulan', $bulan);
        });
    } elseif ($request->status_pembayaran === 'belum_lunas') {
        $query->whereDoesntHave('pembayaran', function ($q) use ($tahun, $bulan) {
            $q->where('tahun', $tahun)
                ->where('bulan', $bulan);
        });
    }

    $pelanggans = $query->get();

    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $filename = 'Laporan_Pembayaran_' .
        $namaBulan[$bulan] . '_' . $tahun . '.csv';

    return response()->streamDownload(function () use ($pelanggans, $tahun, $bulan, $namaBulan) {

        $handle = fopen('php://output', 'w');

        // BOM agar karakter Indonesia terbaca benar di Excel
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'LAPORAN PEMBAYARAN PELANGGAN PAYNET'
        ], ';');

        fputcsv($handle, [
            'Periode',
            $namaBulan[$bulan] . ' ' . $tahun
        ], ';');

        fputcsv($handle, [], ';');

        fputcsv($handle, [
            'No',
            'Kode Pelanggan',
            'Nama Pelanggan',
            'Sektor',
            'Paket Internet',
            'Harga Paket',
            'Status Pelanggan',
            'Status Pembayaran',
            'Tanggal Bayar',
            'Metode Pembayaran',
            'Nominal Dibayar'
        ], ';');

        foreach ($pelanggans as $index => $pelanggan) {

            $pembayaran = $pelanggan->pembayaran->first();

            fputcsv($handle, [
                $index + 1,
                $pelanggan->kode_pelanggan,
                $pelanggan->nama,
                $pelanggan->sektor,
                $pelanggan->paket->nama_paket ?? '-',
                $pelanggan->paket->harga ?? 0,
                $pelanggan->status,
                $pembayaran ? 'Lunas' : 'Belum Lunas',
                $pembayaran?->tanggal_bayar,
                $pembayaran?->metode_bayar,
                $pembayaran?->jumlah_bayar ?? 0,
            ], ';');
        }

        fclose($handle);

    }, $filename, [
        'Content-Type' => 'text/csv; charset=UTF-8',
    ]);
}

    
}