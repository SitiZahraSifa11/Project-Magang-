<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Wilayah;
use App\Models\PaketInternet;
use Illuminate\Http\Request;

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
    public function index()
{
    $tahuns = range(2024, 2040);

    return view('pelanggan.index', compact('tahuns'));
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
    $request->validate([

        'wilayah_id'=>'required',

        'sektor'=>'required',

        'nama'=>'required',

        'alamat'=>'required',

        'paket_internet_id'=>'required',

        'tahun'=>'required',

        'bulan'=>'required',

        'tanggal_daftar'=>'required',

        'status'=>'required',

    ]);

    $last = Pelanggan::latest()->first();

    if($last){

        $nomor = (int) substr($last->kode_pelanggan,3)+1;

    }else{

        $nomor = 1;

    }

    $kode = 'PLG'.str_pad($nomor,4,'0',STR_PAD_LEFT);

    Pelanggan::create([

        'kode_pelanggan'=>$kode,

        'wilayah_id'=>$request->wilayah_id,

        'sektor'=>$request->sektor,

        'nama'=>$request->nama,

        'alamat'=>$request->alamat,

        'telepon'=>$request->telepon,

        'paket_internet_id'=>$request->paket_internet_id,

        'tahun'=>$request->tahun,

        'bulan'=>$request->bulan,

        'tanggal_daftar'=>$request->tanggal_daftar,

        'status'=>$request->status,

        'keterangan'=>$request->keterangan,

    ]);
    

    return back()->with('success','Pelanggan berhasil ditambahkan');
}
public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required',
        'sektor' => 'required',
        'alamat' => 'required',
        'paket_internet_id' => 'required',
        'status' => 'required',
    ]);

    $pelanggan = Pelanggan::findOrFail($id);

    $pelanggan->update([
        'nama' => $request->nama,
        'sektor' => $request->sektor,
        'alamat' => $request->alamat,
        'telepon' => $request->telepon,
        'paket_internet_id' => $request->paket_internet_id,
        'status' => $request->status,
        'keterangan' => $request->keterangan,
    ]);

    return redirect()->route(
        'pelanggan.daftar',
        [
            $pelanggan->tahun,
            $pelanggan->bulan,
            $pelanggan->wilayah_id
        ]
    )->with('success', 'Data pelanggan berhasil diubah');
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

}


