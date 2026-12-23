<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Wilayah;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PiutangController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = max(1, min(12, (int) $request->input('bulan', now()->month)));
        $wilayahId = $request->input('wilayah_id');

        $tahuns = range(2010, 2040);
        $wilayahs = Wilayah::orderBy('nama_wilayah')->get();
        $wilayahData = $wilayahId ? $wilayahs->firstWhere('id', (int) $wilayahId) : null;

        $query = Pelanggan::with(['paket', 'wilayah'])
            ->where('status', 'Aktif')
            ->orderBy('nama');

        if ($wilayahData) {
            $query->where('wilayah_id', $wilayahData->id);
        }

        $pelanggans = $query->get();

        // Preload pembayaran records in one query to avoid N+1 queries per customer/month.
        $pembayaranMap = [];
        if ($pelanggans->isNotEmpty()) {
            $pembayarans = Pembayaran::whereIn('pelanggan_id', $pelanggans->pluck('id'))
                ->get(['pelanggan_id', 'tahun', 'bulan']);

            foreach ($pembayarans as $p) {
                $pembayaranMap[$p->pelanggan_id][(int) $p->tahun][(int) $p->bulan] = true;
            }
        }

        $akhir = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $totalPiutangKeseluruhan = 0;
        $totalPelangganMenunggak = 0;

        foreach ($pelanggans as $pelanggan) {
            $totalPiutang = 0;
            $bulanNunggak = [];

            $mulai = Carbon::parse($pelanggan->tanggal_daftar)->startOfMonth();

            while ($mulai->lte($akhir)) {
                $lunas = isset($pembayaranMap[$pelanggan->id][$mulai->year][$mulai->month]);

                if (!$lunas && $pelanggan->paket) {
                    $totalPiutang += $pelanggan->paket->harga;
                    $bulanNunggak[] = $mulai->translatedFormat('F Y');
                }

                $mulai->addMonth();
            }

            $pelanggan->setAttribute('total_piutang', $totalPiutang);
            $pelanggan->setAttribute('bulan_nunggak', $bulanNunggak);

            if ($totalPiutang > 0) {
                $totalPiutangKeseluruhan += $totalPiutang;
                $totalPelangganMenunggak++;
            }
        }

        $pelanggansMenunggak = $pelanggans->filter(fn ($p) => $p->total_piutang > 0)->values();

        return view('piutang.index', [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'tahuns' => $tahuns,
            'wilayahs' => $wilayahs,
            'wilayahData' => $wilayahData,
            'pelanggans' => $pelanggansMenunggak,
            'totalPiutangKeseluruhan' => $totalPiutangKeseluruhan,
            'totalPelangganMenunggak' => $totalPelangganMenunggak,
        ]);
    }

    public function bulan($tahun)
    {
        return redirect()->route('piutang.index', ['tahun' => $tahun]);
    }

    public function wilayah($tahun, $bulan)
    {
        return redirect()->route('piutang.index', [
            'tahun' => $tahun,
            'bulan' => $bulan,
        ]);
    }

    public function daftar($tahun, $bulan, $wilayah)
    {
        return redirect()->route('piutang.index', [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'wilayah_id' => $wilayah,
        ]);
    }
}
