<?php

namespace App\Http\Controllers;

use App\Models\PaketInternet;
use Illuminate\Http\Request;

class PaketInternetController extends Controller
{
    public function index()
    {
        $pakets = PaketInternet::latest()->get();

        return view('paket.index', compact('pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_paket' => 'required|unique:paket_internets',
            'nama_paket' => 'required',
            'bandwidth' => 'required|numeric',
            'harga' => 'required|numeric',
        ]);

        PaketInternet::create($request->all());

        return back()->with('success','Paket berhasil ditambahkan');
    }

    public function update(Request $request, PaketInternet $paket)
    {
        $request->validate([
            'kode_paket' => 'required|unique:paket_internets,kode_paket,'.$paket->id,
            'nama_paket' => 'required',
            'bandwidth' => 'required|numeric',
            'harga' => 'required|numeric',
        ]);

        $paket->update($request->all());

        return back()->with('success','Paket berhasil diubah');
    }

    public function destroy(PaketInternet $paket)
    {
        $paket->delete();

        return back()->with('success','Paket berhasil dihapus');
    }
}