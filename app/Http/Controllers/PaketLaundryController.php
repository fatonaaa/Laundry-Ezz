<?php

namespace App\Http\Controllers;

use App\Models\PaketLaundry;
use Illuminate\Http\Request;

class PaketLaundryController extends Controller
{
    public function index()
    {
        $paket_laundry = PaketLaundry::all();

        return view('admin.paket_laundry.index', compact('paket_laundry'));
    }

    public function create()
    {
        return view('admin.paket_laundry.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id'            => 'required|unique:paket_laundry,id',
            'nama_paket'    => 'required|max:50',
            'harga_perkg'   => 'required|numeric',
            'estimasi_hari' => 'required|numeric',
        ]);

        PaketLaundry::create([
            'id'            => $request->id,
            'nama_paket'    => $request->nama_paket,
            'harga_perkg'   => $request->harga_perkg,
            'estimasi_hari' => $request->estimasi_hari,
        ]);

        return redirect()->route('paket_laundry.index')
            ->with('success', 'Data paket laundry berhasil ditambahkan');
    }

    public function edit($id)
    {
        $paket_laundry = PaketLaundry::findOrFail($id);

        return view('admin.paket_laundry.edit', compact('paket_laundry'));
    }

    public function update(Request $request, $id)
    {
        $paket_laundry = PaketLaundry::findOrFail($id);

        $request->validate([
            'nama_paket'    => 'required|max:50',
            'harga_perkg'   => 'required|numeric',
            'estimasi_hari' => 'required|numeric',
        ]);

        $paket_laundry->update([
            'nama_paket'    => $request->nama_paket,
            'harga_perkg'   => $request->harga_perkg,
            'estimasi_hari' => $request->estimasi_hari,
        ]);

        return redirect()->route('paket_laundry.index')
            ->with('success', 'Data paket laundry berhasil diupdate');
    }

    public function destroy($id)
    {
        $paket_laundry = PaketLaundry::findOrFail($id);

        $paket_laundry->delete();

        return redirect()->route('paket_laundry.index')
            ->with('success', 'Data paket laundry berhasil dihapus');
    }
}