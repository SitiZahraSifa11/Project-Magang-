<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Wilayah;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = max(1, min(12, (int) $request->input('bulan', now()->month)));
        $wilayahId = $request->input('wilayah_id');

        $tahuns = range(2010, 2040);
        $wilayahs = Wilayah::orderBy('nama_wilayah')->get();
        $wilayahData = $wilayahId ? $wilayahs->firstWhere('id', (int) $wilayahId) : null;

        $pembayarans = $this->queryPembayarans($tahun, $bulan, $wilayahData?->id, 'desc');
        $totalPendapatan = $pembayarans->sum('jumlah_bayar');

        return view('pendapatan.index', [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'tahuns' => $tahuns,
            'wilayahs' => $wilayahs,
            'wilayahData' => $wilayahData,
            'pembayarans' => $pembayarans,
            'totalPendapatan' => $totalPendapatan,
        ]);
    }

    public function bulan($tahun)
    {
        return redirect()->route('pendapatan.index', ['tahun' => $tahun]);
    }

    public function wilayah($tahun, $bulan)
    {
        return redirect()->route('pendapatan.index', [
            'tahun' => $tahun,
            'bulan' => $bulan,
        ]);
    }

    public function daftar($tahun, $bulan, $wilayah)
    {
        return redirect()->route('pendapatan.index', [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'wilayah_id' => $wilayah,
        ]);
    }

    public function exportPdfQuery(Request $request)
    {
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = max(1, min(12, (int) $request->input('bulan', now()->month)));
        $wilayahId = $request->input('wilayah_id');

        return $this->buildPdfResponse($tahun, $bulan, $wilayahId ? (int) $wilayahId : null);
    }

    public function exportPdf($tahun, $bulan, $wilayah)
    {
        return $this->buildPdfResponse((int) $tahun, (int) $bulan, (int) $wilayah);
    }

    private function queryPembayarans(int $tahun, int $bulan, ?int $wilayahId, string $direction = 'desc')
    {
        $query = Pembayaran::with(['pelanggan.paket', 'pelanggan.wilayah'])
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->orderBy('tanggal_bayar', $direction);

        if ($wilayahId) {
            $query->whereHas('pelanggan', function ($q) use ($wilayahId) {
                $q->where('wilayah_id', $wilayahId);
            });
        }

        return $query->get();
    }

    private function buildPdfResponse(int $tahun, int $bulan, ?int $wilayahId)
    {
        $wilayahData = $wilayahId ? Wilayah::findOrFail($wilayahId) : null;
        $pembayarans = $this->queryPembayarans($tahun, $bulan, $wilayahData?->id, 'asc');
        $totalPendapatan = $pembayarans->sum('jumlah_bayar');

        $pdf = Pdf::loadView('pdf.pendapatan', [
            'pembayarans' => $pembayarans,
            'wilayahData' => $wilayahData,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'totalPendapatan' => $totalPendapatan,
        ])->setPaper('A4', 'landscape');

        $wilayahSlug = $wilayahData ? str_replace(' ', '_', $wilayahData->nama_wilayah) : 'Semua_Wilayah';

        return $pdf->download("Pendapatan_{$wilayahSlug}_{$bulan}_{$tahun}.pdf");
    }
}
