<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = Pengguna::all();

        return view('admin.pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pengguna'   => 'required|unique:pengguna,id_pengguna',
            'nama'  => 'required|max:100',
            'email'           => 'required|max:15',
            'password'          => 'required',
        ]);

        Pelanggan::create([
            'id_pengguna'   => $request->id_pengguna,
            'nama'  => $request->nama,
            'email'           => $request->email,
            'password'          => $request->password,
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil ditambahkan');
    }

    public function edit($id_pelanggan)
    {
        $pengguna = Pengguna::findOrFail($id_pengguna);

        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, $id_pengguna)
    {
        $pengguna = Pengguna::findOrFail($id_pengguna);

        $request->validate([
            'nama_pengguna'  => 'required|max:100',
            'email'           => 'required|max:15',
            'password'          => 'required',
        ]);

        $pengguna->update([
            'nama_pengguna'  => $request->nama_pengguna,
            'email'           => $request->email,
            'password'          => $request->password,
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil diupdate');
    }

    public function destroy($id_pengguna)
    {
        $pengguna = Pengguna::findOrFail($id_pengguna);

        $pengguna->delete();

        return redirect()->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil dihapus');
    }
}