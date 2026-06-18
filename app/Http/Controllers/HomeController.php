<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\PaketLaundry;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;

class HomeController extends Controller
{
    public function index()
    {
        $jumlahPelanggan = Pelanggan::count();
        $jumlahPaket = PaketLaundry::count();
        $jumlahTransaksi = Transaksi::count();
        $jumlahDetailTransaksi = DetailTransaksi::count();

        // Total seluruh pendapatan
        $jumlahTotalPendapatan = Transaksi::sum('total_harga');

        // Pendapatan hari ini
        $jumlahPendapatanHarian = Transaksi::whereDate('tanggal_masuk', today())
                                           ->sum('total_harga');

        $detailTerbaru = DetailTransaksi::latest('id')
                        ->take(5)
                        ->get();

        return view('dashboard', compact(
            'jumlahPelanggan',
            'jumlahPaket',
            'jumlahTransaksi',
            'jumlahDetailTransaksi',
            'jumlahTotalPendapatan',
            'jumlahPendapatanHarian',
            'detailTerbaru'
        ));
    }
}