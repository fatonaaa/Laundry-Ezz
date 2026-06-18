<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\PaketLaundry;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::all();

        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $paket = PaketLaundry::all();

        $last = Transaksi::orderBy('id_transaksi', 'desc')->first();

        if ($last) {
            $nomor = (int) $last->id_transaksi + 1;
        } else {
            $nomor = 1;
        }

        $id_transaksi = str_pad($nomor, 2, '0', STR_PAD_LEFT);

        return view('admin.transaksi.create', compact('paket', 'id_transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi'     => 'required',
            'id_pelanggan'     => 'required',
            'id_pengguna'      => 'required',
            'id_paket'         => 'required',
            'tanggal_masuk'    => 'required',
            'tanggal_selesai'  => 'required',
            'berat'            => 'required|numeric',
        ]);

        $paket = PaketLaundry::findOrFail($request->id_paket);

        $totalHarga = $request->berat * $paket->harga_perkg;

        Transaksi::create([
            'id_transaksi'     => $request->id_transaksi,
            'tanggal_masuk'    => $request->tanggal_masuk,
            'tanggal_selesai'  => $request->tanggal_selesai,
            'berat'            => $request->berat,
            'total_harga'      => $totalHarga,
            'status'           => 'proses',
        ]);

        DetailTransaksi::create([
            'id_transaksi' => $request->id_transaksi,
            'id_paket'     => $request->id_paket,
            'qty'          => $request->berat,
            'subtotal'     => $totalHarga,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Data transaksi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $paket = PaketLaundry::all();

        return view('admin.transaksi.edit', compact('transaksi', 'paket'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'id_transaksi'     => 'required',
            'id_paket'         => 'required',
            'tanggal_masuk'    => 'required',
            'tanggal_selesai'  => 'required',
            'berat'            => 'required|numeric',
        ]);

        $paket = PaketLaundry::findOrFail($request->id_paket);

        $totalHarga = $request->berat * $paket->harga_perkg;

        $transaksi->update([
            'id_transaksi'     => $request->id_transaksi,
            'tanggal_masuk'    => $request->tanggal_masuk,
            'tanggal_selesai'  => $request->tanggal_selesai,
            'berat'            => $request->berat,
            'total_harga'      => $totalHarga,
            'status'           => $transaksi->status,
        ]);

        DetailTransaksi::where('id_transaksi', $request->id_transaksi)
            ->update([
                'id_paket' => $request->id_paket,
                'qty'      => $request->berat,
                'subtotal' => $totalHarga,
            ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Data transaksi berhasil diupdate');
    }

    // ===== FUNCTION BARU =====
    public function ambil($id)
    {
        $transaksi = Transaksi::where('id_transaksi', $id)->first();

        if (!$transaksi) {
            return redirect()->route('transaksi.index')
                ->with('error', 'Data transaksi tidak ditemukan.');
        }

        $transaksi->update([
            'status' => 'sudah diambil'
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Status transaksi berhasil diubah menjadi Sudah Diambil.');
    }
    // =========================

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        DetailTransaksi::where('id_transaksi', $transaksi->id_transaksi)->delete();

        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Data transaksi berhasil dihapus');
    }
}