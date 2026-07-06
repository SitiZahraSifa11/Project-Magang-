<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wilayah;
use App\Models\Pelanggan;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
    // ==========================
    // PILIH TAHUN
    // ==========================
    public function index()
    {
        $tahuns = range(2024, 2040);

        return view('pembayaran.index', compact('tahuns'));
    }

    // ==========================
    // PILIH BULAN
    // ==========================
    public function bulan($tahun)
    {
        return view('pembayaran.bulan', compact('tahun'));
    }

    // ==========================
    // PILIH WILAYAH
    // ==========================
    public function wilayah($tahun, $bulan)
    {
        $periode = date('Y-m-t', strtotime($tahun.'-'.$bulan.'-01'));

        $wilayahs = Wilayah::whereHas('pelanggans', function ($q) use ($periode) {

            $q->whereDate('tanggal_daftar', '<=', $periode);

        })
        ->orderBy('nama_wilayah')
        ->get();

        return view('pembayaran.wilayah', compact(
            'tahun',
            'bulan',
            'wilayahs'
        ));
    }

    // ==========================
    // DAFTAR PELANGGAN
    // ==========================
    public function daftar($tahun, $bulan, $wilayah)
    {
        $wilayahData = Wilayah::findOrFail($wilayah);

        $periode = date('Y-m-t', strtotime($tahun.'-'.$bulan.'-01'));

        $pelanggans = Pelanggan::with('paket')
            ->where('wilayah_id', $wilayah)
            ->whereDate('tanggal_daftar', '<=', $periode)
            ->orderBy('nama')
            ->get();

        return view('pembayaran.daftar', compact(
            'tahun',
            'bulan',
            'wilayahData',
            'pelanggans'
        ));
    }

    // ==========================
    // FORM BAYAR
    // ==========================
   public function bayar(Request $request, $id)
{
    $pelanggan = Pelanggan::with('paket')->findOrFail($id);

    $tahun = $request->tahun;
    $bulan = $request->bulan;

    return view('pembayaran.bayar', compact(
        'pelanggan',
        'tahun',
        'bulan'
    ));
}

    // ==========================
    // SIMPAN PEMBAYARAN
    // ==========================
public function store(Request $request)
{
    try {

        $request->validate([
            'pelanggan_id' => 'required',
            'tahun' => 'required',
            'bulan' => 'required',
            'tanggal_bayar' => 'required',
        ]);

        $pelanggan = Pelanggan::with('paket')->findOrFail($request->pelanggan_id);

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

        return redirect()->route('pembayaran.daftar', [
            'tahun' => $request->tahun,
            'bulan' => $request->bulan,
            'wilayah' => $pelanggan->wilayah_id,
        ])->with('success', 'Pembayaran berhasil disimpan.');

    } catch (\Throwable $e) {

        dd($e->getMessage(), $e->getFile(), $e->getLine());

    }
}
}