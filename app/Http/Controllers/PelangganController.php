<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::all();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('admin.pelanggan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan'   => 'required|unique:pelanggan,id_pelanggan',
            'nama_pelanggan'  => 'required|max:100',
            'no_hp'           => 'required|max:15',
            'alamat'          => 'required',
        ]);

        Pelanggan::create([
            'id_pelanggan'   => $request->id_pelanggan,
            'nama_pelanggan'  => $request->nama_pelanggan,
            'no_hp'           => $request->no_hp,
            'alamat'          => $request->alamat,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan');
    }

    public function edit($id_pelanggan)
    {
        $pelanggan = Pelanggan::findOrFail($id_pelanggan);

        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id_pelanggan)
    {
        $pelanggan = Pelanggan::findOrFail($id_pelanggan);

        $request->validate([
            'nama_pelanggan'  => 'required|max:100',
            'no_hp'           => 'required|max:15',
            'alamat'          => 'required',
        ]);

        $pelanggan->update([
            'nama_pelanggan'  => $request->nama_pelanggan,
            'no_hp'           => $request->no_hp,
            'alamat'          => $request->alamat,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diupdate');
    }

    public function destroy($id_pelanggan)
    {
        $pelanggan = Pelanggan::findOrFail($id_pelanggan);

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus');
    }
}