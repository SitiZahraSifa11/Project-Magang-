<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
class PendapatanController extends Controller
{
    public function index()
    {
        $tahuns = range(2024, 2040);

        return view('pendapatan.index', compact('tahuns'));
    }

    public function bulan($tahun)
    {
        return view('pendapatan.bulan', compact('tahun'));
    }

    public function wilayah($tahun, $bulan)
    {
        $wilayahs = Wilayah::orderBy('nama_wilayah')->get();

        return view('pendapatan.wilayah', compact(
            'tahun',
            'bulan',
            'wilayahs'
        ));
    }

    public function daftar($tahun, $bulan, $wilayah)
    {
        $wilayahData = Wilayah::findOrFail($wilayah);

        $pembayarans = Pembayaran::with([
                'pelanggan',
                'pelanggan.paket'
            ])
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->whereHas('pelanggan', function ($q) use ($wilayah) {
                $q->where('wilayah_id', $wilayah);
            })
            ->orderBy('tanggal_bayar', 'desc')
            ->get();

        $totalPendapatan = $pembayarans->sum('jumlah_bayar');

        return view('pendapatan.daftar', compact(
            'tahun',
            'bulan',
            'wilayahData',
            'pembayarans',
            'totalPendapatan'
        ));
        
    }
    public function exportPdf($tahun,$bulan,$wilayah)
{
    $wilayahData = Wilayah::findOrFail($wilayah);

    $pembayarans = Pembayaran::with([
            'pelanggan',
            'pelanggan.paket'
        ])
        ->where('tahun',$tahun)
        ->where('bulan',$bulan)
        ->whereHas('pelanggan',function($q) use($wilayah){

            $q->where('wilayah_id',$wilayah);

        })
        ->orderBy('tanggal_bayar')
        ->get();

    $totalPendapatan = $pembayarans->sum('jumlah_bayar');

    $pdf = Pdf::loadView('pdf.pendapatan',[
        'pembayarans'=>$pembayarans,
        'wilayahData'=>$wilayahData,
        'tahun'=>$tahun,
        'bulan'=>$bulan,
        'totalPendapatan'=>$totalPendapatan
    ])->setPaper('A4','landscape');

    return $pdf->download(
        'Pendapatan_'.$wilayahData->nama_wilayah.'_'.$bulan.'_'.$tahun.'.pdf'
    );
}
}