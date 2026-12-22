<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Wilayah;
use App\Models\PaketInternet;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{

    // // Halaman Tahun
    // public function index()
    // {
    //     $tahuns = Pelanggan::select('tahun')
    //                 ->distinct()
    //                 ->orderBy('tahun','desc')
    //                 ->get();

    //     return view('pelanggan.index', compact('tahuns'));
    // }

public function index(Request $request)
{
    // Daftar tahun
    $tahuns = range(2024, 2040);

    // Daftar bulan
    $bulans = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    // Ambil filter tahun dan bulan
    $tahun = (int) $request->query('tahun', now()->year);
    $bulan = (int) $request->query('bulan', now()->month);

    // Validasi periode
    if (!in_array($tahun, $tahuns)) {
        $tahun = now()->year;
    }

    if ($bulan < 1 || $bulan > 12) {
        $bulan = now()->month;
    }

    // Ambil seluruh wilayah
    $wilayahs = Wilayah::orderBy('nama_wilayah')->get();

    // Ambil paket internet aktif
    $pakets = PaketInternet::where('status', 'Aktif')->get();

    // Batas akhir periode
    $periode = date(
        'Y-m-t',
        strtotime($tahun . '-' . $bulan . '-01')
    );

    // Query pelanggan
    $query = Pelanggan::with(['wilayah', 'paket'])
        ->whereDate('tanggal_daftar', '<=', $periode);

    // Filter wilayah jika dipilih
    if ($request->filled('wilayah')) {
        $query->where('wilayah_id', $request->wilayah);
    }

    // Ambil data pelanggan
    $pelanggans = $query
        ->orderBy('nama')
        ->get();

    // Total pelanggan sesuai filter
    $totalPelanggan = $pelanggans->count();

    return view('pelanggan.index', compact(
        'tahuns',
        'bulans',
        'tahun',
        'bulan',
        'wilayahs',
        'pakets',
        'pelanggans',
        'totalPelanggan'
    ));
}


    // Halaman Bulan
    public function bulan($tahun)
    {
        return view('pelanggan.bulan', compact('tahun'));
    }

    // Halaman Wilayah
    // public function wilayah($tahun,$bulan)
    // {
    //     $wilayahs = Wilayah::orderBy('nama_wilayah')->get();

    //     return view('pelanggan.wilayah', compact(
    //         'tahun',
    //         'bulan',
    //         'wilayahs'
    //     ));
    // }
 public function wilayah($tahun, $bulan)
{
    $wilayahs = Wilayah::orderBy('nama_wilayah')->get();

    return view('pelanggan.wilayah', compact(
        'tahun',
        'bulan',
        'wilayahs'
    ));
}

    // Daftar pelanggan
    public function daftar($tahun,$bulan,$wilayah)
    {

        // $wilayahData = Wilayah::findOrFail($wilayah);

        // $pakets = PaketInternet::where('status','Aktif')->get();

        // $pelanggans = Pelanggan::where('tahun',$tahun)
        //                 ->where('bulan',$bulan)
        //                 ->where('wilayah_id',$wilayah)
        //                 ->get();

        // return view('pelanggan.daftar', compact(
        //     'tahun',
        //     'bulan',
        //     'wilayahData',
        //     'pelanggans',
        //     'pakets'
        // ));
        $wilayahData = Wilayah::findOrFail($wilayah);

$pakets = PaketInternet::where('status','Aktif')->get();

$periode = date('Y-m-t', strtotime($tahun.'-'.$bulan.'-01'));

$pelanggans = Pelanggan::with('paket')
    ->where('wilayah_id',$wilayah)
    ->whereDate('tanggal_daftar','<=',$periode)
    ->orderBy('nama')
    ->get();

return view('pelanggan.daftar', compact(
    'tahun',
    'bulan',
    'wilayahData',
    'pelanggans',
    'pakets'
));
    }

public function store(Request $request)
{
    // Validasi periode tahun dan bulan terlebih dahulu
    $periode = $request->validate([
        'tahun' => 'required|integer|min:2000|max:2100',
        'bulan' => 'required|integer|between:1,12',
    ]);

    // Tentukan batas tanggal sesuai periode
    $tanggalAwal = sprintf(
        '%04d-%02d-01',
        $periode['tahun'],
        $periode['bulan']
    );

    $tanggalAkhir = date(
        'Y-m-t',
        strtotime($tanggalAwal)
    );

    $request->validate(
    [
        'tanggal_daftar' => [
            'required',
            'date',
            'after_or_equal:' . $tanggalAwal,
            'before_or_equal:' . $tanggalAkhir,
        ],
    ],
    [
        'tanggal_daftar.after_or_equal' =>
            'Tanggal pendaftaran tidak boleh sebelum periode yang dipilih.',

        'tanggal_daftar.before_or_equal' =>
            'Tanggal pendaftaran tidak boleh melewati akhir periode yang dipilih.',
    ]
);

    // Validasi data pelanggan
    $validated = $request->validate([
        'wilayah_id' => 'required|exists:wilayahs,id',
        'sektor' => 'required|string|max:100',
        'nama' => 'required|string|max:255',
        'alamat' => 'required|string',
        'telepon' => 'nullable|string|max:20',
        'paket_internet_id' => 'required|exists:paket_internets,id',

        'tanggal_daftar' => [
    'required',
    'date',
    'after_or_equal:' . $tanggalAwal,
    'before_or_equal:' . $tanggalAkhir,
],

        'status' => 'required|in:Aktif,Nonaktif',
        'keterangan' => 'nullable|string',
    ]);

    // Gabungkan data periode dengan hasil validasi
    $validated = array_merge($validated, $periode);

    try {
        DB::transaction(function () use ($validated) {

            // Ambil kode pelanggan terakhir,
            // termasuk data yang sudah dihapus
            $pelangganTerakhir = Pelanggan::withTrashed()
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if ($pelangganTerakhir) {
                $nomor = (int) substr(
                    $pelangganTerakhir->kode_pelanggan,
                    3
                ) + 1;
            } else {
                $nomor = 1;
            }

            $kode = 'PLG' . str_pad(
                $nomor,
                4,
                '0',
                STR_PAD_LEFT
            );

            // Simpan pelanggan
            Pelanggan::create([
                'kode_pelanggan' => $kode,
                'wilayah_id' => $validated['wilayah_id'],
                'sektor' => $validated['sektor'],
                'nama' => $validated['nama'],
                'alamat' => $validated['alamat'],
                'telepon' => $validated['telepon'] ?? null,
                'paket_internet_id' => $validated['paket_internet_id'],
                'tahun' => $validated['tahun'],
                'bulan' => $validated['bulan'],
                'tanggal_daftar' => $validated['tanggal_daftar'],
                'status' => $validated['status'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return back()->with(
            'success',
            'Pelanggan berhasil ditambahkan'
        );

    } catch (\Illuminate\Database\QueryException $e) {

        return back()
            ->withInput()
            ->with('error', 'Gagal menyimpan pelanggan. Silakan coba kembali.');

    } catch (\Exception $e) {

        return back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan saat menyimpan pelanggan.');
    }
}


public function update(Request $request, $id)
{
    // Ambil pelanggan yang masih aktif
    $pelanggan = Pelanggan::findOrFail($id);

    // Validasi data
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'sektor' => 'required|string|max:100',
        'alamat' => 'required|string',
        'telepon' => 'nullable|string|max:20',
        'paket_internet_id' => 'required|exists:paket_internets,id',
        'status' => 'required|in:Aktif,Nonaktif',
        'keterangan' => 'nullable|string',
    ]);

    try {
        DB::transaction(function () use ($pelanggan, $validated) {

            $pelanggan->update([
                'nama' => $validated['nama'],
                'sektor' => $validated['sektor'],
                'alamat' => $validated['alamat'],
                'telepon' => $validated['telepon'] ?? null,
                'paket_internet_id' => $validated['paket_internet_id'],
                'status' => $validated['status'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

        });

       return redirect()->route('pelanggan.index', [
    'tahun' => $pelanggan->tahun,
    'bulan' => $pelanggan->bulan,
    'wilayah' => $pelanggan->wilayah_id
])->with('success', 'Data pelanggan berhasil diubah');

    } catch (\Exception $e) {

        return back()
            ->withInput()
            ->with('error', 'Gagal mengubah data pelanggan. Silakan coba kembali.');
    }
}


public function destroy($id)
{
    $pelanggan = Pelanggan::findOrFail($id);

    $pelanggan->delete();

    return back()->with(
        'success',
        'Data pelanggan berhasil dihapus'
    );
}
public function edit($id)
{
    $pelanggan = Pelanggan::findOrFail($id);

    $pakets = PaketInternet::where('status','Aktif')->get();

    return view('pelanggan.edit', compact(
        'pelanggan',
        'pakets'
    ));
    
}

public function restore($id)
{
    // Cari pelanggan yang sudah dihapus
    $pelanggan = Pelanggan::onlyTrashed()->findOrFail($id);

    // Pulihkan pelanggan
    $pelanggan->restore();

    return back()->with(
        'success',
        'Data pelanggan berhasil dipulihkan'
    );
}


public function sampah()
{
    $pelanggans = Pelanggan::onlyTrashed()
        ->with(['wilayah', 'paket'])
        ->latest('deleted_at')
        ->paginate(10);

    return view('pelanggan.sampah', compact('pelanggans'));
}


public function exportPdf($tahun,$bulan,$wilayah)
{
    $wilayahData = Wilayah::findOrFail($wilayah);

    $periode = date('Y-m-t', strtotime($tahun.'-'.$bulan.'-01'));

    $pelanggans = Pelanggan::with('paket')
        ->where('wilayah_id',$wilayah)
        ->whereDate('tanggal_daftar','<=',$periode)
        ->orderBy('nama')
        ->get();

    $pdf = Pdf::loadView('pdf.pelanggan',[
        'pelanggans'=>$pelanggans,
        'wilayahData'=>$wilayahData,
        'tahun'=>$tahun,
        'bulan'=>$bulan
    ])->setPaper('A4','landscape');

    return $pdf->download(
        'Pelanggan_'.$wilayahData->nama_wilayah.'_'.$bulan.'_'.$tahun.'.pdf'
    );
}

}

