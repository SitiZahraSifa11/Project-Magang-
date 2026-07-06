<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $data = [
            'totalPelanggan'   => Pelanggan::count(),
            'pelangganAktif'   => Pelanggan::where('status', 'Aktif')->count(),
            'belumBayar'       => Tagihan::where('status', 'Belum Bayar')->count(),
            'totalPembayaran'  => Pembayaran::sum('jumlah_bayar'),
            'activityLogs'     => ActivityLog::latest()->take(10)->get(),
            'role'             => $user->role->nama_role,
        ];

        return view('dashboard', $data);
    }
}