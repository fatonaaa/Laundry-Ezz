<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use Illuminate\Http\Request;

class DetailTransaksiController extends Controller
{
    public function index()
    {
        $detail_transaksi = DetailTransaksi::all();

        return view('admin.detail_transaksi.index', compact('detail_transaksi'));
    }

    public function create()
    {
        return view('admin.detail_transaksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required',
            'id_paket'     => 'required',
            'qty'          => 'required|numeric',
            'subtotal'     => 'required|numeric',
        ]);

        DetailTransaksi::create([
            'id_transaksi' => $request->id_transaksi,
            'id_paket'     => $request->id_paket,
            'qty'          => $request->qty,
            'subtotal'     => $request->subtotal,
        ]);

        return redirect()->route('detail_transaksi.index')
            ->with('success', 'Data detail transaksi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $detail_transaksi = DetailTransaksi::findOrFail($id);

        return view('admin.detail_transaksi.edit', compact('detail_transaksi'));
    }

    public function update(Request $request, $id)
    {
        $detail_transaksi = DetailTransaksi::findOrFail($id);

        $request->validate([
            'id_transaksi' => 'required',
            'id_paket'     => 'required',
            'qty'          => 'required|numeric',
            'subtotal'     => 'required|numeric',
        ]);

        $detail_transaksi->update([
            'id_transaksi' => $request->id_transaksi,
            'id_paket'     => $request->id_paket,
            'qty'          => $request->qty,
            'subtotal'     => $request->subtotal,
        ]);

        return redirect()->route('detail_transaksi.index')
            ->with('success', 'Data detail transaksi berhasil diupdate');
    }

    public function destroy($id)
    {
        $detail_transaksi = DetailTransaksi::findOrFail($id);

        $detail_transaksi->delete();

        return redirect()->route('detail_transaksi.index')
            ->with('success', 'Data detail transaksi berhasil dihapus');
    }
}