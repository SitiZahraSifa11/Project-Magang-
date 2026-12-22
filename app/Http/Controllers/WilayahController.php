<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;

class WilayahController extends Controller
{

    public function index()
    {
        $wilayahs = Wilayah::orderBy('nama_wilayah')->get();

        return view('wilayah.index', compact('wilayahs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_wilayah' => 'required|max:20|unique:wilayahs',
            'nama_wilayah' => 'required|max:100',
            'keterangan'   => 'nullable'
        ]);

        Wilayah::create([
            'kode_wilayah' => $request->kode_wilayah,
            'nama_wilayah' => $request->nama_wilayah,
            'keterangan'   => $request->keterangan
        ]);

        return redirect()->route('wilayah.index')
            ->with('success', 'Wilayah berhasil ditambahkan.');
    }

    public function update(Request $request, Wilayah $wilayah)
    {
        $request->validate([
            'kode_wilayah' => 'required|max:20|unique:wilayahs,kode_wilayah,' . $wilayah->id,
            'nama_wilayah' => 'required|max:100',
            'keterangan'   => 'nullable'
        ]);

        $wilayah->update([
            'kode_wilayah' => $request->kode_wilayah,
            'nama_wilayah' => $request->nama_wilayah,
            'keterangan'   => $request->keterangan
        ]);

        return redirect()->route('wilayah.index')
            ->with('success', 'Wilayah berhasil diubah.');
    }

    public function destroy(Wilayah $wilayah)
    {
        $wilayah->delete();

        return redirect()->route('wilayah.index')
            ->with('success', 'Wilayah berhasil dihapus.');
    }
    public function edit(Wilayah $wilayah)
{
    return view('wilayah.edit', compact('wilayah'));
}

}