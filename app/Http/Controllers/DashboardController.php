<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Wilayah;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $bulan = now()->month;
        $tahun = now()->year;

        /*
        |--------------------------------------------------------------------------
        | CARD DASHBOARD
        |--------------------------------------------------------------------------
        */

        $totalPelanggan = Pelanggan::count();

        $pelangganAktif = Pelanggan::where('status', 'Aktif')->count();

        $totalPiutang = 0;

        $pelanggans = Pelanggan::with('paket')
            ->where('status', 'Aktif')
            ->get();

        foreach ($pelanggans as $pelanggan) {

            $mulai = Carbon::parse($pelanggan->tanggal_daftar)->startOfMonth();
            $akhir = Carbon::now()->startOfMonth();

            while ($mulai->lte($akhir)) {

                $lunas = Pembayaran::where('pelanggan_id', $pelanggan->id)
                    ->where('tahun', $mulai->year)
                    ->where('bulan', $mulai->month)
                    ->exists();

                if (!$lunas) {
                    $totalPiutang += $pelanggan->paket->harga;
                }

                $mulai->addMonth();
            }
        }

        $totalPembayaran = Pembayaran::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->sum('jumlah_bayar');

        /*
        |--------------------------------------------------------------------------
        | REKAP WILAYAH
        |--------------------------------------------------------------------------
        */

        $rekapWilayah = [];

        $grandPelanggan = 0;

$grandAktif = 0;
$grandNonaktif = 0;

$grandBw = 0;
$grandBwAktif = 0;

$grandOmset = 0;
$grandPemasukan = 0;
$grandPiutang = 0;

        $wilayahs = Wilayah::orderBy('nama_wilayah')->get();

        foreach ($wilayahs as $wilayah) {

            $pelangganAktifWilayah = Pelanggan::with('paket')
                ->where('wilayah_id', $wilayah->id)
                ->where('status', 'Aktif')
                ->get();

            $pelangganNonAktifWilayah = Pelanggan::with('paket')
                ->where('wilayah_id', $wilayah->id)
                ->where('status', '!=', 'Aktif')
                ->get();

            $aktif = $pelangganAktifWilayah->count();
            $nonaktif = $pelangganNonAktifWilayah->count();

            $totalBw = 0;
            $bwAktif = 0;
            $omset = 0;
            $pemasukan = 0;
            $piutang = 0;

            // Pelanggan aktif
            foreach ($pelangganAktifWilayah as $item) {

                $bandwidth = (int) preg_replace('/[^0-9]/', '', $item->paket->bandwidth);

                $bwAktif += $bandwidth;
                $totalBw += $bandwidth;

                $omset += $item->paket->harga;

                $pemasukan += Pembayaran::where('pelanggan_id', $item->id)
                    ->sum('jumlah_bayar');

                $mulai = Carbon::parse($item->tanggal_daftar)->startOfMonth();
                $akhir = Carbon::now()->startOfMonth();

                while ($mulai->lte($akhir)) {

                    $lunas = Pembayaran::where('pelanggan_id', $item->id)
                        ->where('tahun', $mulai->year)
                        ->where('bulan', $mulai->month)
                        ->exists();

                    if (!$lunas) {
                        $piutang += $item->paket->harga;
                    }

                    $mulai->addMonth();
                }
            }

            // Tambah BW pelanggan non aktif
            foreach ($pelangganNonAktifWilayah as $item) {

                $bandwidth = (int) preg_replace('/[^0-9]/', '', $item->paket->bandwidth);

                $totalBw += $bandwidth;
            }

           $grandPelanggan += ($aktif + $nonaktif);

$grandAktif += $aktif;
$grandNonaktif += $nonaktif;

$grandBw += $totalBw;
$grandBwAktif += $bwAktif;

$grandOmset += $omset;
$grandPemasukan += $pemasukan;
$grandPiutang += $piutang;
            $rekapWilayah[] = [

                'wilayah'    => $wilayah->nama_wilayah,
                'aktif'      => $aktif,
                'nonaktif'   => $nonaktif,
                'total_bw'   => $totalBw,
                'bw_aktif'   => $bwAktif,
                'omset'      => $omset,
                'pemasukan'  => $pemasukan,
                'piutang'    => $piutang,
            ];
        }

        return view('dashboard', [

            'totalPelanggan'  => $totalPelanggan,
            'pelangganAktif'  => $pelangganAktif,
            'belumBayar'      => $totalPiutang,
            'totalPembayaran' => $totalPembayaran,

            'rekapWilayah'    => $rekapWilayah,

           'grandPelanggan'  => $grandPelanggan,

'grandAktif'      => $grandAktif,
'grandNonaktif'   => $grandNonaktif,

'grandBw'         => $grandBw,
'grandBwAktif'    => $grandBwAktif,

'grandOmset'      => $grandOmset,
'grandPemasukan'  => $grandPemasukan,
'grandPiutang'    => $grandPiutang,

            'activityLogs'    => ActivityLog::latest()->take(10)->get(),
            'role'            => $user->role->nama_role,
        ]);
    }
}