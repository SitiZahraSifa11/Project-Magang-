<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use Carbon\Carbon;

class PiutangController extends Controller
{
    public function index()
    {
        $tahuns = range(2024, 2040);

        return view('piutang.index', compact('tahuns'));
    }

    public function bulan($tahun)
    {
        return view('piutang.bulan', compact('tahun'));
    }

    public function wilayah($tahun, $bulan)
    {
        $wilayahs = Wilayah::orderBy('nama_wilayah')->get();

        return view('piutang.wilayah', compact(
            'tahun',
            'bulan',
            'wilayahs'
        ));
    }

    public function daftar($tahun, $bulan, $wilayah)
    {
        $wilayahData = Wilayah::findOrFail($wilayah);

        $pelanggans = Pelanggan::with('paket')
            ->where('wilayah_id', $wilayah)
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get();

        foreach ($pelanggans as $pelanggan) {

            $totalPiutang = 0;
            $bulanNunggak = [];

            $mulai = Carbon::parse($pelanggan->tanggal_daftar)
                ->startOfMonth();

            $akhir = Carbon::create($tahun, $bulan, 1)
                ->startOfMonth();

            while ($mulai->lte($akhir)) {

                $lunas = Pembayaran::where('pelanggan_id', $pelanggan->id)
                    ->where('tahun', $mulai->year)
                    ->where('bulan', $mulai->month)
                    ->exists();

                if (!$lunas) {

                    $totalPiutang += $pelanggan->paket->harga;

                    $bulanNunggak[] = $mulai->translatedFormat('F Y');
                }

                $mulai->addMonth();
            }

            // Tambahkan atribut sementara ke object
            $pelanggan->setAttribute('total_piutang', $totalPiutang);
            $pelanggan->setAttribute('bulan_nunggak', $bulanNunggak);
        }

        return view('piutang.daftar', compact(
            'tahun',
            'bulan',
            'wilayahData',
            'pelanggans'
        ));
    }
}